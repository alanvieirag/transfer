<?php

namespace App\Core;

class Router
{
    private $routes = [];
    private $notFoundHandler;

    public function addRoute($method, $path, $handler, $requireAuth = false)
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'requireAuth' => $requireAuth
        ];
    }

    public function get($path, $handler, $requireAuth = false)
    {
        $this->addRoute('GET', $path, $handler, $requireAuth);
    }

    public function post($path, $handler, $requireAuth = false)
    {
        $this->addRoute('POST', $path, $handler, $requireAuth);
    }

    public function notFound($handler)
    {
        $this->notFoundHandler = $handler;
    }

    public function run()
    {
        $method = $this->getRequestMethod();
        $path = $this->getRequestPath();

        // Debug
        error_log("Router Debug - Method: $method, Path: $path");

        // Remover trailing slash
        $path = rtrim($path, '/');
        if (empty($path)) {
            $path = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $this->matchPath($route['path'], $path)) {
                // Verificar autenticação se necessário
                if ($route['requireAuth']) {
                    $auth = new Auth();
                    $auth->requireAuth();
                }

                // Extrair parâmetros da URL
                $params = $this->extractParams($route['path'], $path);

                // Executar handler
                if (is_callable($route['handler'])) {
                    return call_user_func_array($route['handler'], $params);
                } else {
                    return $this->executeController($route['handler'], $params);
                }
            }
        }

        // Rota não encontrada
        if ($this->notFoundHandler) {
            return call_user_func($this->notFoundHandler);
        }

        http_response_code(404);
        echo 'Página não encontrada';
    }

    public function getRequestMethod()
    {
        // Fallbacks para diferentes ambientes
        if (isset($_SERVER['REQUEST_METHOD'])) {
            return $_SERVER['REQUEST_METHOD'];
        }
        
        if (isset($_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'])) {
            return $_SERVER['HTTP_X_HTTP_METHOD_OVERRIDE'];
        }
        
        if (isset($_POST['_method'])) {
            return strtoupper($_POST['_method']);
        }
        
        return 'GET';
    }

    public function getRequestPath()
    {
        // Fallbacks para diferentes ambientes
        if (isset($_SERVER['REQUEST_URI'])) {
            $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            if ($path !== null) {
                return $path;
            }
        }
        
        if (isset($_SERVER['PATH_INFO'])) {
            return $_SERVER['PATH_INFO'];
        }
        
        if (isset($_SERVER['ORIG_PATH_INFO'])) {
            return $_SERVER['ORIG_PATH_INFO'];
        }
        
        // Fallback para query string
        if (isset($_GET['url'])) {
            return '/' . $_GET['url'];
        }
        
        return '/';
    }

    private function matchPath($routePath, $requestPath)
    {
        // Converter rota com parâmetros para regex
        $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $routePath);
        $pattern = '#^' . $pattern . '$#';

        return preg_match($pattern, $requestPath);
    }

    private function extractParams($routePath, $requestPath)
    {
        $params = [];

        // Extrair nomes dos parâmetros da rota
        preg_match_all('/\{([^}]+)\}/', $routePath, $paramNames);

        if (!empty($paramNames[1])) {
            // Extrair valores dos parâmetros da request
            $pattern = preg_replace('/\{([^}]+)\}/', '([^/]+)', $routePath);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $requestPath, $matches)) {
                array_shift($matches); // Remover match completo
                $params = array_combine($paramNames[1], $matches);
            }
        }

        return $params;
    }

    private function executeController($handler, $params)
    {
        if (is_string($handler)) {
            // Formato: Controller@method
            $parts = explode('@', $handler);
            if (count($parts) === 2) {
                $controllerClass = 'App\\Controllers\\' . $parts[0];
                $method = $parts[1];

                if (class_exists($controllerClass)) {
                    $controller = new $controllerClass();
                    if (method_exists($controller, $method)) {
                        return call_user_func_array([$controller, $method], $params);
                    }
                }
            }
        }

        throw new \Exception("Invalid controller handler: $handler");
    }
}
