<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class UserRepository
{
    public function __construct(private readonly ?PDO $db = null)
    {
    }

    private function pdo(): PDO
    {
        return $this->db ?? Database::connection();
    }

    public function findPublicById(int $id): ?array
    {
        $statement = $this->pdo()->prepare(
            'SELECT id, full_name, username, email, role, created_at
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findByUsernameOrEmail(string $identity): ?array
    {
        $statement = $this->pdo()->prepare(
            'SELECT id, full_name, username, email, password_hash, role
             FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $statement->execute([
            'username' => $identity,
            'email' => $identity,
        ]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function emailOrUsernameExists(string $username, string $email): bool
    {
        $statement = $this->pdo()->prepare(
            'SELECT 1 FROM users
             WHERE username = :username OR email = :email
             LIMIT 1'
        );
        $statement->execute([
            'username' => $username,
            'email' => $email,
        ]);

        return (bool) $statement->fetchColumn();
    }
}
