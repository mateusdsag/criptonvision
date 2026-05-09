<?php
/**
 * CryptoVision — Middleware CORS
 */
declare(strict_types=1);

class CorsMiddleware
{
    public static function handle(): void
    {
        $allowed = explode(',', env('CORS_ORIGINS', '*'));
        $origin  = $_SERVER['HTTP_ORIGIN'] ?? '*';

        if (in_array($origin, $allowed, true) || in_array('*', $allowed, true)) {
            header("Access-Control-Allow-Origin: $origin");
        }
        header('Access-Control-Allow-Credentials: true');
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(204);
            exit;
        }
    }
}