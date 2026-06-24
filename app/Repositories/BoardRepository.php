<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Services\DatabaseService;

/**
 * BoardRepository
 *
 * Full CRUD Query for the `boards` resource.
 */
class BoardRepository
{
    public function __construct(private DatabaseService $db)
    {}

    public function total(): ?int {
        return (int) ($this->db->fetchOne(
            'SELECT COUNT(*) as total FROM boards'
        )['total'] ?? 0);
    }

    public function get(int $page, int $limit): ?array {
        $offset = (int) (($page - 1) * $limit);
        $limit  = (int) $limit;
        return $this->db->fetchAll(
            "SELECT * FROM boards LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    public function find (int $id): array|false
    {
        $query = $this->db->fetchOne(
            'SELECT * FROM boards WHERE id = ?',
            [$id]
        );

        if (!$query) {
            return false;
        }

        return $query;
    }

    public function create(array $data): ?array
    {
        $id = $this->db->insert('boards', $data);
        if (!$id) {
            return null;
        }

        return $this->db->fetchOne(
            'SELECT * FROM boards WHERE id = ?',
            [$id]
        );
    }

    public function update(int $id, array $data): bool
    {
        $affected = $this->db->update(
            'boards',
            $data,
            'id = ?',
            [$id]
        );
        return $affected > 0;
    }

    public function delete(int $id): bool
    {
        $affected = $this->db->delete(
            'boards',
            'id = ?',
            [$id]
        );
        return $affected > 0;
    }
}