<?php
/**
 * CryptoVision — Logger simples em ficheiro
 */
declare(strict_types=1);

class Logger
{
    private static function write(string $level, string $message): void
    {
        $logPath = __DIR__ . '/../logs/app.log';
        $line    = sprintf("[%s] [%s] %s\n", date('Y-m-d H:i:s'), strtoupper($level), $message);
        file_put_contents($logPath, $line, FILE_APPEND | LOCK_EX);
    }

    public static function info(string $msg): void  { self::write('info',  $msg); }
    public static function error(string $msg): void { self::write('error', $msg); }
    public static function warn(string $msg): void  { self::write('warn',  $msg); }
}