<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\BoardRepository;

/**
 * BoardService
 *
 * Full CRUD Service for the `boards` resource.
 */
class BoardService
{
    public function __construct(private BoardRepository $repository)
    {}

    /**
     * Fetch a paginated list of boards.
     *
     * @return object{data: array, total: int}
     */
    public function fetchPagination(int $page, int $limit): object
    {
        $data  = $this->repository->get($page, $limit);
        $total = $this->repository->total();

        return (object) [
            'data'  => $data ?? [],
            'total' => $total ?? 0,
        ];
    }

    /**
     * Create a new board.
     *
     * @param array $data The board data.
     * @return array The created board with ID.
     */
    public function create(array $data): array
    {
        $result = $this->repository->create($data);
        if (!$result) {
            throw new \Exception('Failed to create board');
        }
        return $result;
    }

    /**
     * Details of board.
     *
     * @param int $id The board ID.
     * @return array|null The board details, or null if not found.
     */
    public function show(int $id): array|false
    {
        $board = $this->repository->find($id);

        if (!$board) {
            return false;
        }

        return $board;
    }

    /**
     * Update an existing board.
     *
     * @param int $id The board ID.
     * @param array $data The board data.
     * @return array The updated board.
     */

    /**
     * Update an existing board.
     *
     * @param int $id The board ID.
     * @param array $data The board data.
     * @return array The updated board.
     */
    public function update(int $id, array $data): array
    {
        $updated = $this->repository->update($id, $data);
        if (!$updated) {
            return [];
        }

        return $this->repository->get($id, 1)[0] ?? [];
    }

    /**
     * Delete a board.
     *
     * @param int $id The board ID.
     * @return bool Whether the board was deleted successfully.
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}