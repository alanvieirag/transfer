<?php

namespace App\Core;

class Config
{
    // Configurações do banco de dados
    const DB_PATH = __DIR__ . '/../../database/database.sqlite';
    
    // Configurações de upload
    const MAX_FILE_SIZE = 100 * 1024 * 1024; // 100MB
    const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'application/vnd.ms-excel',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'application/vnd.ms-powerpoint',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'text/plain',
        'text/csv',
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp',
        'application/zip',
        'application/x-rar-compressed',
        'application/x-7z-compressed',
        'video/mp4',
        'video/webm',
        'audio/mpeg',
        'audio/wav'
    ];
    
    // Configurações de sessão
    const SESSION_NAME = 'FileManagerSession';
    const SESSION_LIFETIME = 3600; // 1 hora
    
    // Configurações de segurança
    const TOKEN_LENGTH = 32;
    const PASSWORD_MIN_LENGTH = 6;
    
    // Configurações de diretórios
    const UPLOADS_DIR = __DIR__ . '/../../uploads/';
    const VIEWS_DIR = __DIR__ . '/../Views/';
    
    public static function init()
    {
        // Configurar timezone
        date_default_timezone_set('America/Sao_Paulo');
        
        // Configurar sessão segura
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 0); // 0 para desenvolvimento local, 1 para produção
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Strict');
        
        // Configurar sessão
        session_name(self::SESSION_NAME);
        session_set_cookie_params(self::SESSION_LIFETIME);
        session_start();
        
        // Headers de segurança
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: DENY');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
