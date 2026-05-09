<?php
/**
 * CryptoVision — Model de histórico do utilizador
 */
declare(strict_types=1);

class HistoryModel
{
    private  $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function add(int $userId, string $cryptoId, string $acao = 'view'): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO history (user_id, crypto_id, acao) VALUES (?, ?, ?)'
        );
        $stmt->execute([$userId, $cryptoId, $acao]);
    }

    public function listByUser(int $userId, int $limit = 30): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM history WHERE user_id = ? ORDER BY data_visualizacao DESC LIMIT ?'
        );
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }

    public function clearByUser(int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM history WHERE user_id = ?');
        return $stmt->execute([$userId]);
    }
}