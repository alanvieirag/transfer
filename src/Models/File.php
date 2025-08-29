<?php

namespace App\Models;

use App\Core\Database;
use App\Core\Config;
use PDO;

class File
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function create($data)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO files (
                    original_filename, stored_filename, file_size, mime_type, 
                    share_token, access_password, expires_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['original_filename'],
                $data['stored_filename'],
                $data['file_size'],
                $data['mime_type'],
                $data['share_token'],
                $data['access_password'],
                $data['expires_at']
            ]);
            
            return [
                'success' => true,
                'id' => $this->db->lastInsertId()
            ];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao criar arquivo no banco'];
        }
    }
    
    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM files WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByToken($token)
    {
        $stmt = $this->db->prepare("SELECT * FROM files WHERE share_token = ?");
        $stmt->execute([$token]);
        return $stmt->fetch();
    }
    
    public function getAll()
    {
        $stmt = $this->db->prepare("
            SELECT * FROM files 
            ORDER BY upload_date DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function update($id, $data)
    {
        $allowedFields = ['share_token', 'access_password', 'expires_at'];
        $updates = [];
        $values = [];
        
        foreach ($data as $field => $value) {
            if (in_array($field, $allowedFields)) {
                $updates[] = "$field = ?";
                $values[] = $value;
            }
        }
        
        if (empty($updates)) {
            return ['success' => false, 'message' => 'Nenhum campo válido para atualizar'];
        }
        
        $values[] = $id;
        $sql = "UPDATE files SET " . implode(', ', $updates) . " WHERE id = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            
            return ['success' => true, 'message' => 'Arquivo atualizado com sucesso'];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao atualizar arquivo'];
        }
    }
    
    public function delete($id)
    {
        try {
            // Primeiro, obter informações do arquivo para excluir o arquivo físico
            $file = $this->findById($id);
            if ($file) {
                $filePath = Config::UPLOADS_DIR . $file['stored_filename'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
            
            // Excluir do banco de dados
            $stmt = $this->db->prepare("DELETE FROM files WHERE id = ?");
            $stmt->execute([$id]);
            
            return ['success' => true, 'message' => 'Arquivo excluído com sucesso'];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao excluir arquivo'];
        }
    }
    
    public function incrementDownloadCount($id)
    {
        try {
            $stmt = $this->db->prepare("UPDATE files SET download_count = download_count + 1 WHERE id = ?");
            $stmt->execute([$id]);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
    
    public function isExpired($file)
    {
        if (empty($file['expires_at'])) {
            return false; // Sem data de expiração
        }
        
        $expiresAt = new \DateTime($file['expires_at']);
        $now = new \DateTime();
        
        return $now > $expiresAt;
    }
    
    public function validatePassword($file, $password)
    {
        if (empty($file['access_password'])) {
            return true; // Sem senha definida
        }
        
        return password_verify($password, $file['access_password']);
    }
    
    public function generateShareToken()
    {
        do {
            $token = bin2hex(random_bytes(Config::TOKEN_LENGTH / 2));
            $exists = $this->findByToken($token);
        } while ($exists);
        
        return $token;
    }
    
    public function getStats()
    {
        try {
            $stmt = $this->db->prepare("
                SELECT 
                    COUNT(*) as total_files,
                    SUM(file_size) as total_size,
                    SUM(download_count) as total_downloads
                FROM files
            ");
            $stmt->execute();
            return $stmt->fetch();
        } catch (\Exception $e) {
            return null;
        }
    }
    
    public function search($query)
    {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM files 
                WHERE original_filename LIKE ? 
                ORDER BY upload_date DESC
            ");
            $stmt->execute(['%' . $query . '%']);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }
}
