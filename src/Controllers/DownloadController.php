<?php

namespace App\Controllers;

use App\Core\Config;
use App\Models\File;
use App\Models\DownloadLog;

class DownloadController
{
    private $fileModel;
    private $downloadLogModel;
    
    public function __construct()
    {
        $this->fileModel = new File();
        $this->downloadLogModel = new DownloadLog();
    }
    
    public function download($token)
    {
        try {
            // Buscar arquivo pelo token
            $file = $this->fileModel->findByToken($token);
            
            if (!$file) {
                $this->showError('Arquivo não encontrado');
                return;
            }
            
            // Verificar se o arquivo expirou
            if ($this->fileModel->isExpired($file)) {
                $this->showError('Este link de download expirou');
                return;
            }
            
            // Verificar se precisa de senha
            if ($file['access_password']) {
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                    $password = $_POST['password'] ?? '';
                    
                    if (!$this->fileModel->validatePassword($file, $password)) {
                        $this->showPasswordForm($file, 'Senha incorreta');
                        return;
                    }
                } else {
                    $this->showPasswordForm($file);
                    return;
                }
            }
            
            // Verificar se o arquivo existe fisicamente
            $filePath = Config::UPLOADS_DIR . $file['stored_filename'];
            if (!file_exists($filePath)) {
                $this->showError('Arquivo não encontrado no servidor');
                return;
            }
            
            // Registrar download
            $this->downloadLogModel->create(
                $file['id'],
                $_SERVER['REMOTE_ADDR'] ?? 'unknown',
                $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
            );
            
            // Incrementar contador de downloads
            $this->fileModel->incrementDownloadCount($file['id']);
            
            // Forçar download
            $this->forceDownload($filePath, $file['original_filename'], $file['mime_type']);
            
        } catch (\Exception $e) {
            $this->showError('Erro interno do servidor');
        }
    }
    
    private function showPasswordForm($file, $error = '')
    {
        $this->renderView('download/password', [
            'file' => $file,
            'error' => $error
        ]);
    }
    
    private function showError($message)
    {
        $this->renderView('download/error', [
            'message' => $message
        ]);
    }
    
    private function forceDownload($filePath, $originalFilename, $mimeType)
    {
        // Limpar buffer de saída
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        // Headers para download
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $originalFilename . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        
        // Ler e enviar arquivo
        $handle = fopen($filePath, 'rb');
        if ($handle) {
            while (!feof($handle)) {
                echo fread($handle, 8192);
                flush();
            }
            fclose($handle);
        }
        
        exit;
    }
    
    private function renderView($view, $data = [])
    {
        extract($data);
        
        $viewPath = Config::VIEWS_DIR . $view . '.php';
        
        if (!file_exists($viewPath)) {
            // Fallback para uma mensagem simples
            echo '<!DOCTYPE html>
            <html>
            <head>
                <title>Download</title>
                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            </head>
            <body class="bg-dark text-light">
                <div class="container mt-5">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="card bg-dark border-secondary">
                                <div class="card-body text-center">
                                    <h4>Erro</h4>
                                    <p>' . htmlspecialchars($data['message'] ?? 'Erro desconhecido') . '</p>
                                    <a href="javascript:history.back()" class="btn btn-primary">Voltar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </body>
            </html>';
            return;
        }
        
        include $viewPath;
    }
}
