<?php

namespace App\Core;

use PDO;

class Auth
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }
    
    public function login($username, $password)
    {
        // Sanitizar entrada
        $username = trim($username);
        
        if (empty($username) || empty($password)) {
            return ['success' => false, 'message' => 'Usuário e senha são obrigatórios'];
        }
        
        try {
            $stmt = $this->db->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Login bem-sucedido
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['logged_in'] = true;
                $_SESSION['last_activity'] = time();
                
                // Regenerar ID da sessão para prevenir session fixation
                session_regenerate_id(true);
                
                return ['success' => true, 'message' => 'Login realizado com sucesso'];
            } else {
                return ['success' => false, 'message' => 'Usuário ou senha inválidos'];
            }
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro interno do servidor'];
        }
    }
    
    public function logout()
    {
        // Limpar todas as variáveis de sessão
        $_SESSION = array();
        
        // Destruir a sessão
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        session_destroy();
    }
    
    public function isLoggedIn()
    {
        if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
            return false;
        }
        
        // Verificar se a sessão não expirou
        if (isset($_SESSION['last_activity']) && 
            (time() - $_SESSION['last_activity']) > Config::SESSION_LIFETIME) {
            $this->logout();
            return false;
        }
        
        // Atualizar última atividade
        $_SESSION['last_activity'] = time();
        
        return true;
    }
    
    public function getCurrentUser()
    {
        if (!$this->isLoggedIn()) {
            return null;
        }
        
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username']
        ];
    }
    
    public function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            header('Location: /login');
            exit;
        }
    }
    
    public function changePassword($userId, $currentPassword, $newPassword)
    {
        if (strlen($newPassword) < Config::PASSWORD_MIN_LENGTH) {
            return ['success' => false, 'message' => 'A nova senha deve ter pelo menos ' . Config::PASSWORD_MIN_LENGTH . ' caracteres'];
        }
        
        try {
            // Verificar senha atual
            $stmt = $this->db->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();
            
            if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
                return ['success' => false, 'message' => 'Senha atual incorreta'];
            }
            
            // Hash da nova senha
            $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Atualizar senha
            $stmt = $this->db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
            $stmt->execute([$newPasswordHash, $userId]);
            
            return ['success' => true, 'message' => 'Senha alterada com sucesso'];
            
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Erro interno do servidor'];
        }
    }
}
