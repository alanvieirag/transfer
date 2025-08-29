<?php
// Arquivo de debug para testar o Router
require_once 'vendor/autoload.php';

echo "<h1>Debug do Sistema</h1>";

// Testar o Router
echo "<h2>Teste do Router</h2>";
try {
    $router = new App\Core\Router();
    echo "<p>✅ Router criado com sucesso!</p>";
    
    // Simular variáveis de servidor
    $_SERVER['REQUEST_METHOD'] = 'GET';
    $_SERVER['REQUEST_URI'] = '/login';
    
    echo "<p>Método HTTP: " . $router->getRequestMethod() . "</p>";
    echo "<p>Path: " . $router->getRequestPath() . "</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Erro no Router: " . $e->getMessage() . "</p>";
}

// Mostrar todas as variáveis de servidor
echo "<h2>Variáveis de Servidor</h2>";
echo "<pre>";
print_r($_SERVER);
echo "</pre>";

// Testar autoload
echo "<h2>Teste do Autoload</h2>";
$classes = [
    'App\Core\Config',
    'App\Core\Database',
    'App\Core\Auth',
    'App\Core\Router'
];

foreach ($classes as $class) {
    if (class_exists($class)) {
        echo "<p>✅ $class - OK</p>";
    } else {
        echo "<p>❌ $class - FALHOU</p>";
    }
}

// Testar banco de dados
echo "<h2>Teste do Banco de Dados</h2>";
try {
    $db = App\Core\Database::getInstance();
    echo "<p>✅ Conexão com banco OK</p>";
    
    // Verificar se as tabelas existem
    $pdo = $db->getConnection();
    $stmt = $pdo->prepare("SELECT name FROM sqlite_master WHERE type='table'");
    $stmt->execute();
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<p>Tabelas encontradas: " . implode(', ', $tables) . "</p>";
    
} catch (Exception $e) {
    echo "<p>❌ Erro no banco: " . $e->getMessage() . "</p>";
}
?>
