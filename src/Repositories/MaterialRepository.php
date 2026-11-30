<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Core\Database;
use PDO;

final class MaterialRepository
{
    public function __construct(private readonly ?PDO $db = null)
    {
    }

    private function pdo(): PDO
    {
        return $this->db ?? Database::connection();
    }

    public function findById(int $id): ?array
    {
        $statement = $this->pdo()->prepare(
            'SELECT m.id, m.teacher_id, m.subject_id, m.category_id,
                    m.title, m.description, m.created_at, m.updated_at
             FROM materials m
             WHERE m.id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        $material = $statement->fetch();

        return $material ?: null;
    }

    public function listForTeacher(int $teacherId, int $limit = 50, int $offset = 0): array
    {
        $limit = max(1, min(100, $limit));
        $offset = max(0, $offset);

        $statement = $this->pdo()->prepare(
            'SELECT m.id, m.title, m.description, m.subject_id,
                    m.category_id, m.created_at, m.updated_at
             FROM materials m
             WHERE m.teacher_id = :teacher_id
             ORDER BY m.created_at DESC
             LIMIT :limit OFFSET :offset'
        );

        $statement->bindValue(':teacher_id', $teacherId, PDO::PARAM_INT);
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
