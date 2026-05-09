<?php
/**
 * CryptoVision — Middleware de Autenticação por sessão
 */
declare(strict_types=1);

class AuthMiddleware
{
    public static function require(): void
    {
        self::startSession();
        if (empty($_SESSION['user_id'])) {
            Response::error('Não autenticado.', 401);
            exit;
        }
    }

    public static function optionalUser(): ?int
    {
        self::startSession();
        return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
    }

    public static function currentUserId(): int
    {
        self::startSession();
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    private static function startSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $lifetime = (int) env('SESSION_LIFETIME', 7200);
            session_set_cookie_params([
                'lifetime' => $lifetime,
                'path'     => '/',
                'secure'   => false,  // true em produção com HTTPS
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
            session_name(env('SESSION_NAME', 'cv_session'));
            session_start();

            // Renovar ID periodicamente
            if (!isset($_SESSION['created_at'])) {
                $_SESSION['created_at'] = time();
            } elseif (time() - $_SESSION['created_at'] > 1800) {
                session_regenerate_id(true);
                $_SESSION['created_at'] = time();
            }
        }
    }
}