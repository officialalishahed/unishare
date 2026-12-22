<?php
declare(strict_types=1);

final class UserModel extends BaseModel {
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([strtolower(trim($email))]);
        return $stmt->fetch() ?: null;
    }

    public function findById(int $id): ?array {
        $stmt = $this->db->prepare(
            'SELECT id, full_name, university, department, email, created_at FROM users WHERE id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $d): int {
        $hash = password_hash($d['pass'], PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            'INSERT INTO users (full_name, university, department, email, password_hash) VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$d['name'], $d['uni'], $d['dept'], strtolower($d['email']), $hash]);
        return (int)$this->db->lastInsertId();
    }
}
