<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

final class User extends Model
{
    public function create(string $fullname, string $email, string $passwordHash): int
    {
        $stmt = $this->db()->prepare(
            'INSERT INTO users (fullname, email, password, is_verified, created_at)
             VALUES (:fullname, :email, :password, 0, NOW())'
        );
        $stmt->execute([
            ':fullname' => $fullname,
            ':email' => $email,
            ':password' => $passwordHash,
        ]);

        return (int)$this->db()->lastInsertId();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db()->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function setVerified(int $userId): void
    {
        $stmt = $this->db()->prepare('UPDATE users SET is_verified = 1 WHERE id = :id');
        $stmt->execute([':id' => $userId]);
    }

    public function createOauthVerified(string $fullname, string $email): int
    {
        $randomPassword = bin2hex(random_bytes(32));
        $passwordHash = password_hash($randomPassword, PASSWORD_DEFAULT);

        $stmt = $this->db()->prepare(
            'INSERT INTO users (fullname, email, password, is_verified, created_at)
             VALUES (:fullname, :email, :password, 1, NOW())'
        );
        $stmt->execute([
            ':fullname' => $fullname,
            ':email' => $email,
            ':password' => $passwordHash,
        ]);

        return (int)$this->db()->lastInsertId();
    }

    public function createOauthUnverified(string $fullname, string $email): int
    {
        $randomPassword = bin2hex(random_bytes(32));
        $passwordHash = password_hash($randomPassword, PASSWORD_DEFAULT);

        return $this->create($fullname, $email, $passwordHash);
    }
}
