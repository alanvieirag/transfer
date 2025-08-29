<?php

namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT id, username, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    public function findByUsername($username)
    {
        $stmt = $this->db->prepare("SELECT id, username, password_hash, created_at FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
    public function create($username, $password)
    {
        // Verificar se o usuário já existe
        if ($this->findByUsername($username)) {
            return ['success' => false, 'message' => 'Nome de usuário já existe'];
        }
        
        // Validar entrada
        if (strlen($username) < 3) {
            return ['success' => false, 'message' => 'Nome de usuário deve ter pelo menos 3 caracteres'];
        }
        
        if (strlen($password) < 6) {
            return ['success' => false, 'message' => 'Senha deve ter pelo menos 6 caracteres'];
        }
        
        try {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $this->db->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
            $stmt->execute([$username, $passwordHash]);
            
            return [
                'success' => true, 
                'message' => 'Usuário criado com sucesso',
                'id' => $this->db->lastInsertId()
            ];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao criar usuário'];
        }
    }
    
    public function update($id, $data)
    {
        $allowedFields = ['username'];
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
        $sql = "UPDATE users SET " . implode(', ', $updates) . " WHERE id = ?";
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);
            
            return ['success' => true, 'message' => 'Usuário atualizado com sucesso'];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao atualizar usuário'];
        }
    }
    
    public function delete($id)
    {
        try {
            $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            
            return ['success' => true, 'message' => 'Usuário excluído com sucesso'];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro ao excluir usuário'];
        }
    }
    
    public function getAll()
    {
        $stmt = $this->db->prepare("SELECT id, username, created_at FROM users ORDER BY username");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    public function count()
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM users");
        $stmt->execute();
        return $stmt->fetchColumn();
    }
}
