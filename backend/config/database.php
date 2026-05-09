<?php
/**
 * CryptoVision — Conexão PDO (Singleton)
 */
declare(strict_types=1);

require_once __DIR__ . '/env.php';

class Database
{
    /**
     * @var PDO|null
     */
    private static $instance = null;

    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                env('DB_HOST', '127.0.0.1'),
                env('DB_PORT', '3306'),
                env('DB_NAME', 'cryptovision')
            );
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            try {
                self::$instance = new PDO(
                    $dsn,
                    env('DB_USER', 'root'),
                    env('DB_PASS', ''),
                    $options
                );
            } catch (PDOException $e) {
                Logger::error('DB connection failed: ' . $e->getMessage());
                Response::json(['error' => 'Database connection failed'], 500);
                exit;
            }
        }
        return self::$instance;
    }
}