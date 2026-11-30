<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\ApiResponse;
use App\Core\Auth;
use App\Repositories\MaterialRepository;
use App\Core\Database;

final class MaterialController
{
    public function teacherIndex(): void
    {
        $user = Auth::requireRole(['teacher']);

        $statement = Database::connection()->prepare(
            'SELECT id FROM teachers WHERE user_id = :user_id LIMIT 1'
        );
        $statement->execute(['user_id' => (int) $user['id']]);
        $teacherId = (int) $statement->fetchColumn();

        if ($teacherId < 1) {
            ApiResponse::error('teacher_profile_missing', 'Teacher profile is not configured.', 403);
        }

        $items = (new MaterialRepository())->listForTeacher($teacherId);
        ApiResponse::success($items);
    }

    public function show(int $id): void
    {
        Auth::requireUser();

        $material = (new MaterialRepository())->findById($id);

        if (!$material) {
            ApiResponse::error('material_not_found', 'Material not found.', 404);
        }

        // Authorization for full material visibility must be completed
        // when school/group access rules are defined.
        ApiResponse::success($material);
    }
}
