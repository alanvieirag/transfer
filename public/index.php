<?php

// Carregar autoloader do Composer
require_once __DIR__ . '/../vendor/autoload.php';

// Inicializar configurações
use App\Core\Config;
use App\Core\Router;

Config::init();

// Criar instância do router
$router = new Router();

// Rotas públicas
$router->get('/', function() {
    header('Location: /login');
    exit;
});

$router->get('/login', 'App\Controllers\AuthController@showLogin');
$router->post('/login', 'App\Controllers\AuthController@login');
$router->get('/logout', 'App\Controllers\AuthController@logout');

// Rota de download (pública)
$router->get('/download/{token}', 'App\Controllers\DownloadController@download');

// Rotas protegidas
$router->get('/dashboard', 'App\Controllers\DashboardController@index', true);
$router->get('/dashboard/files', 'App\Controllers\DashboardController@files', true);
$router->post('/dashboard/upload', 'App\Controllers\DashboardController@upload', true);
$router->post('/dashboard/files/{id}/delete', 'App\Controllers\DashboardController@deleteFile', true);
$router->post('/dashboard/files/{id}/update', 'App\Controllers\DashboardController@updateFile', true);
$router->get('/dashboard/files/{id}', 'App\Controllers\DashboardController@fileDetails', true);

// Rota para alterar senha
$router->post('/change-password', 'App\Controllers\AuthController@changePassword', true);

// Handler para página não encontrada
$router->notFound(function() {
    http_response_code(404);
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>Página não encontrada</title>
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
                            <h1 class="display-1">404</h1>
                            <h4>Página não encontrada</h4>
                            <p>A página que você está procurando não existe.</p>
                            <a href="/" class="btn btn-primary">Voltar ao início</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>';
});

// Executar router
$router->run();
