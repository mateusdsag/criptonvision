<?php
/**
 * CryptoVision — Entry Point do Backend
 * Todas as requisições à API passam por aqui.
 */
declare(strict_types=1);

// -----------------------------------------------------------------------
// Autoload de ficheiros (sem Composer)
// -----------------------------------------------------------------------
$autoloadDirs = [
    __DIR__ . '/config',
    __DIR__ . '/helpers',
    __DIR__ . '/middlewares',
    __DIR__ . '/validators',
    __DIR__ . '/models',
    __DIR__ . '/services',
    __DIR__ . '/controllers',
];

foreach ($autoloadDirs as $dir) {
    foreach (glob($dir . '/*.php') as $file) {
        require_once $file;
    }
}

// -----------------------------------------------------------------------
// Tratamento global de erros
// -----------------------------------------------------------------------
set_error_handler(function (int $errno, string $errstr, string $errfile, int $errline): bool {
    Logger::error("PHP Error [$errno]: $errstr in $errfile:$errline");
    return true;
});

set_exception_handler(function (Throwable $e): void {
    Logger::error('Uncaught: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    Response::error('Erro interno do servidor.', 500);
});

// -----------------------------------------------------------------------
// Middlewares globais
// -----------------------------------------------------------------------
CorsMiddleware::handle();

// -----------------------------------------------------------------------
// Roteamento
// -----------------------------------------------------------------------
$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Normalizar URI (remover prefixo se necessário)
$uri = '/' . ltrim($uri, '/');

$router = require __DIR__ . '/routes/api.php';
$router->dispatch($method, $uri);