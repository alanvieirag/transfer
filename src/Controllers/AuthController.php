<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Config;

class AuthController
{
    private $auth;
    
    public function __construct()
    {
        $this->auth = new Auth();
    }
    
    public function showLogin()
    {
        // Se já estiver logado, redirecionar para dashboard
        if ($this->auth->isLoggedIn()) {
            header('Location: /dashboard');
            exit;
        }
        
        $error = $_GET['error'] ?? '';
        $success = $_GET['success'] ?? '';
        
        $this->renderView('auth/login', [
            'error' => $error,
            'success' => $success
        ]);
    }
    
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /login');
            exit;
        }
        
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        
        $result = $this->auth->login($username, $password);
        
        if ($result['success']) {
            header('Location: /dashboard');
            exit;
        } else {
            header('Location: /login?error=' . urlencode($result['message']));
            exit;
        }
    }
    
    public function logout()
    {
        $this->auth->logout();
        header('Location: /login?success=' . urlencode('Logout realizado com sucesso'));
        exit;
    }
    
    public function changePassword()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /dashboard');
            exit;
        }
        
        $currentUser = $this->auth->getCurrentUser();
        if (!$currentUser) {
            header('Location: /login');
            exit;
        }
        
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validações
        if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
            header('Location: /dashboard?error=' . urlencode('Todos os campos são obrigatórios'));
            exit;
        }
        
        if ($newPassword !== $confirmPassword) {
            header('Location: /dashboard?error=' . urlencode('As senhas não coincidem'));
            exit;
        }
        
        if (strlen($newPassword) < Config::PASSWORD_MIN_LENGTH) {
            header('Location: /dashboard?error=' . urlencode('A nova senha deve ter pelo menos ' . Config::PASSWORD_MIN_LENGTH . ' caracteres'));
            exit;
        }
        
        $result = $this->auth->changePassword($currentUser['id'], $currentPassword, $newPassword);
        
        if ($result['success']) {
            header('Location: /dashboard?success=' . urlencode($result['message']));
        } else {
            header('Location: /dashboard?error=' . urlencode($result['message']));
        }
        exit;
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
