<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;
use App\Models\File;
use App\Models\DownloadLog;

class DashboardController
{
    private $auth;
    private $fileModel;
    private $downloadLogModel;
    
    public function __construct()
    {
        $this->auth = new Auth();
        $this->fileModel = new File();
        $this->downloadLogModel = new DownloadLog();
    }
    
    public function index()
    {
        $currentUser = $this->auth->getCurrentUser();
        
        // Obter estatísticas
        $fileStats = $this->fileModel->getStats();
        $downloadStats = $this->downloadLogModel->getStats();
        $recentDownloads = $this->downloadLogModel->getRecentDownloads(5);
        
        $this->renderView('dashboard/index', [
            'currentUser' => $currentUser,
            'fileStats' => $fileStats,
            'downloadStats' => $downloadStats,
            'recentDownloads' => $recentDownloads
        ]);
    }
    
    public function files()
    {
        $currentUser = $this->auth->getCurrentUser();
        
        // Busca
        $search = $_GET['search'] ?? '';
        $files = $search ? $this->fileModel->search($search) : $this->fileModel->getAll();
        
        $this->renderView('dashboard/files', [
            'currentUser' => $currentUser,
            'files' => $files,
            'search' => $search
        ]);
    }
    
    public function upload()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método não permitido']);
            return;
        }
        
        try {
            if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
                throw new \Exception('Erro no upload do arquivo');
            }
            
            $file = $_FILES['file'];
            
            // Validações
            if ($file['size'] > Config::MAX_FILE_SIZE) {
                throw new \Exception('Arquivo muito grande. Tamanho máximo: ' . $this->formatBytes(Config::MAX_FILE_SIZE));
            }
            
            if (!in_array($file['type'], Config::ALLOWED_MIME_TYPES)) {
                throw new \Exception('Tipo de arquivo não permitido');
            }
            
            // Gerar nome único para o arquivo
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $storedFilename = uniqid() . '_' . time() . '.' . $extension;
            $uploadPath = Config::UPLOADS_DIR . $storedFilename;
            
            // Mover arquivo
            if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
                throw new \Exception('Erro ao salvar arquivo');
            }
            
            // Gerar token de compartilhamento
            $shareToken = $this->fileModel->generateShareToken();
            
            // Salvar no banco
            $fileData = [
                'original_filename' => $file['name'],
                'stored_filename' => $storedFilename,
                'file_size' => $file['size'],
                'mime_type' => $file['type'],
                'share_token' => $shareToken,
                'access_password' => null,
                'expires_at' => null
            ];
            
            $result = $this->fileModel->create($fileData);
            
            if (!$result['success']) {
                // Se falhou no banco, excluir arquivo
                unlink($uploadPath);
                throw new \Exception($result['message']);
            }
            
            echo json_encode([
                'success' => true,
                'message' => 'Arquivo enviado com sucesso',
                'file_id' => $result['id'],
                'share_token' => $shareToken
            ]);
            
        } catch (\Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function deleteFile($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método não permitido']);
            return;
        }
        
        try {
            $result = $this->fileModel->delete($id);
            
            if ($result['success']) {
                echo json_encode(['success' => true, 'message' => 'Arquivo excluído com sucesso']);
            } else {
                echo json_encode(['success' => false, 'message' => $result['message']]);
            }
            
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erro interno do servidor']);
        }
    }
    
    public function updateFile($id)
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Método não permitido']);
            return;
        }
        
        try {
            $data = [];
            
            // Gerar novo token se solicitado
            if (isset($_POST['regenerate_token']) && $_POST['regenerate_token'] === '1') {
                $data['share_token'] = $this->fileModel->generateShareToken();
            }
            
            // Definir senha se fornecida
            if (isset($_POST['access_password']) && !empty($_POST['access_password'])) {
                $data['access_password'] = password_hash($_POST['access_password'], PASSWORD_DEFAULT);
            } elseif (isset($_POST['access_password']) && empty($_POST['access_password'])) {
                $data['access_password'] = null;
            }
            
            // Definir data de expiração
            if (isset($_POST['expires_at']) && !empty($_POST['expires_at'])) {
                $data['expires_at'] = $_POST['expires_at'];
            } elseif (isset($_POST['unlimited_access']) && $_POST['unlimited_access'] === '1') {
                $data['expires_at'] = null;
            }
            
            if (empty($data)) {
                echo json_encode(['success' => false, 'message' => 'Nenhuma alteração solicitada']);
                return;
            }
            
            $result = $this->fileModel->update($id, $data);
            
            if ($result['success']) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Arquivo atualizado com sucesso',
                    'data' => $data
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => $result['message']]);
            }
            
        } catch (\Exception $e) {
            echo json_encode(['success' => false, 'message' => 'Erro interno do servidor']);
        }
    }
    
    public function fileDetails($id)
    {
        $currentUser = $this->auth->getCurrentUser();
        $file = $this->fileModel->findById($id);
        
        if (!$file) {
            header('Location: /dashboard/files?error=' . urlencode('Arquivo não encontrado'));
            exit;
        }
        
        $downloadLogs = $this->downloadLogModel->findByFileId($id);
        
        $this->renderView('dashboard/file-details', [
            'currentUser' => $currentUser,
            'file' => $file,
            'downloadLogs' => $downloadLogs
        ]);
    }
    
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
    
    private function renderView($view, $data = [])
    {
        extract($data);
        
        $viewPath = Config::VIEWS_DIR . $view . '.php';
        
        if (!file_exists($viewPath)) {
            throw new \Exception("View não encontrada: $viewPath");
        }
        
        ob_start();
        include $viewPath;
        $content = ob_get_clean();
        
        // Incluir layout
        $layoutPath = Config::VIEWS_DIR . 'layouts/main.php';
        if (file_exists($layoutPath)) {
            include $layoutPath;
        } else {
            echo $content;
        }
    }
}
