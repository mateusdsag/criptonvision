<?php
/**
 * CryptoVision — Model de utilizadores
 */
declare(strict_types=1);

class UserModel
{
    private  $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id,nome,email,idioma,tema,role,avatar,created_at FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(string $nome, string $email, string $senhaHash): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (nome, email, senha) VALUES (?, ?, ?)'
        );
        $stmt->execute([$nome, $email, $senhaHash]);
        return (int) $this->db->lastInsertId();
    }

    public function updateProfile(int $id, array $data): bool
    {
        $allowed = ['nome', 'idioma', 'tema', 'avatar'];
        $sets = [];
        $vals = [];
        foreach ($allowed as $field) {
            if (isset($data[$field])) {
                $sets[] = "$field = ?";
                $vals[] = $data[$field];
            }
        }
        if (empty($sets)) return false;
        $vals[] = $id;
        $stmt = $this->db->prepare('UPDATE users SET ' . implode(', ', $sets) . ' WHERE id = ?');
        return $stmt->execute($vals);
    }

    public function updatePassword(int $id, string $hash): bool
    {
        $stmt = $this->db->prepare('UPDATE users SET senha = ? WHERE id = ?');
        return $stmt->execute([$hash, $id]);
    }
}