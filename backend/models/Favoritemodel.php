<?php
/**
 * CryptoVision — Model de favoritos
 */
declare(strict_types=1);

class FavoriteModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function listByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT f.id, f.crypto_id, f.created_at FROM favorites f WHERE f.user_id = ? ORDER BY f.created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function exists(int $userId, string $cryptoId): bool
    {
        $stmt = $this->db->prepare('SELECT id FROM favorites WHERE user_id = ? AND crypto_id = ? LIMIT 1');
        $stmt->execute([$userId, $cryptoId]);
        return (bool) $stmt->fetch();
    }

    public function add(int $userId, string $cryptoId): bool
    {
        $stmt = $this->db->prepare(
            'INSERT IGNORE INTO favorites (user_id, crypto_id) VALUES (?, ?)'
        );
        return $stmt->execute([$userId, $cryptoId]);
    }

    public function remove(int $userId, string $cryptoId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM favorites WHERE user_id = ? AND crypto_id = ?');
        return $stmt->execute([$userId, $cryptoId]);
    }
}