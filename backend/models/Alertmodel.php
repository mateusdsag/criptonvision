<?php
/**
 * CryptoVision — Model de alertas de preço
 */
declare(strict_types=1);

class AlertModel
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function listByUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM alerts WHERE user_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function create(int $userId, string $cryptoId, string $tipo, float $valor): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO alerts (user_id, crypto_id, tipo_alerta, valor_alvo) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $cryptoId, $tipo, $valor]);
        return (int) $this->db->lastInsertId();
    }

    public function cancel(int $alertId, int $userId): bool
    {
        $stmt = $this->db->prepare("UPDATE alerts SET status='cancelled' WHERE id = ? AND user_id = ?");
        return $stmt->execute([$alertId, $userId]);
    }

    public function getActive(): array
    {
        $stmt = $this->db->prepare("SELECT * FROM alerts WHERE status='active'");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function trigger(int $alertId): bool
    {
        $stmt = $this->db->prepare("UPDATE alerts SET status='triggered', triggered_at=NOW() WHERE id = ?");
        return $stmt->execute([$alertId]);
    }
}