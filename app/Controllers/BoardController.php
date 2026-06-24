<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\DatabaseService;
use App\Services\BoardService;
use App\Services\ResponseBuilderService;
use App\Utils\ResponseHelper;
use App\Utils\Validator;

/**
 * BoardController
 *
 * Full CRUD for the `boards` resource.
 * All routes are protected by AuthMiddleware – the authenticated user is
 * available via Flight::get('auth.user').
 */
class BoardController
{
    private BoardService $service;

    public function __construct()
    {
        $this->service = \Flight::boardService();
    }

    // ── Index  GET /boards ────────────────────────────────────────────────────

    public function index(): void
    {
        try {
            $page = max(1, (int) (\Flight::request()->query['page'] ?? 1));
            $per  = min(100, max(1, (int) (\Flight::request()->query['limit'] ?? 15)));

            // $service = \Flight::boardService();
            $boards  = $this->service->fetchPagination($page, $per);
            
            ResponseBuilderService::make()
                ->ok()
                ->data($boards->data)
                ->paginate($page, $per, $boards->total)
                ->send();

        } catch (\Throwable $t) {
            ResponseBuilderService::make()
                ->badRequest($t->getMessage() ?: "Internal Server Error")
                ->send();
            exit;
        }
    }

    // ── Store  POST /boards ───────────────────────────────────────────────────

    public function store(): void
    {
        try {
            $body = \Flight::request()->data->getData();

            $v = Validator::make($body)
                ->required(['model_name', 'type', 'length_cm', 'price', 'stock'])
                ->string('model_name', 2, 100)
                ->in('type', ['SHORTBOARD', 'FISH', 'LONGBOARD'])
                ->integer('length_cm', 'stock')
                ->float("price")
                ->min('length_cm', 0)
                ->max('length_cm', 200)
                ->min('price', 0)
                ->min('stock', 0);

            if ($v->fails()) {
                ResponseHelper::validationError($v->errors());
                return;
            }

            $payload = [
                'model_name'  => trim($body['model_name']),
                'type'        => trim($body['type']),
                'length_cm'   => (int) $body["length_cm"],
                'price'       => (float) $body["price"],
                'stock'       => (int) $body["stock"],
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ];

            $board = $this->service->create($payload);

            ResponseBuilderService::make()
                ->created()
                ->data($board)
                ->send();
        } catch (\Throwable $th) {
            ResponseBuilderService::make()
                ->badRequest($th->getMessage() ?: "Internal Server Error")
                ->send();
            exit;
        }
    }

    // ── Show  GET /boards/{id} ────────────────────────────────────────────────

    public function show(int $id): void
    {
        try {
            $board = $this->service->show($id);
        
            if (!$board) {
                ResponseBuilderService::make()
                    ->notFound("Board #{$id} not found.")
                    ->send();
                return;
            }

            ResponseBuilderService::make()
                ->ok()
                ->data($board)
                ->send();
        } catch (\Throwable $th) {
            ResponseBuilderService::make()
                ->badRequest($th->getMessage() ?: "Internal Server Error")
                ->send();
            exit;
        }
    }

    // ── Update  PUT /boards/{id} ──────────────────────────────────────────────

    public function update(int $id): void
    {
        try {
            $board = $this->service->show($id);

        if (!$board) {
                ResponseBuilderService::make()
                    ->notFound("Board #{$id} not found.")
                    ->send();
                return;
            }

        $body = \Flight::request()->data->getData();

            $v = Validator::make($body)
                ->required(['model_name', 'type', 'length_cm', 'price', 'stock'])
                ->string('model_name', 2, 100)
                ->in('type', ['SHORTBOARD', 'FISH', 'LONGBOARD'])
                ->integer('length_cm', 'stock')
                ->float("price")
                ->min('length_cm', 0)
                ->max('length_cm', 200)
                ->min('price', 0)
                ->min('stock', 0);

        if ($v->fails()) {
            ResponseHelper::validationError($v->errors());
            return;
        }

        $updatePayload = array_filter([
            'model_name'  => isset($body['model_name'])  ? trim($body['model_name'])  : null,
            'type'        => isset($body['type'])        ? trim($body['type'])        : null,
            'length_cm'   => isset($body['length_cm'])   ? (int) $body['length_cm']   : null,
            'price'       => isset($body['price'])          ? (float) $body['price']       : null,
            'stock'       => isset($body['stock'])       ? (int) $body['stock']       : null,
            'updated_at'  => date('Y-m-d H:i:s'),
        ], fn($v) => $v !== null);

        $updates = $this->service->update($id, $updatePayload);

        ResponseBuilderService::make()
            ->ok()
            ->data($updates)
            ->send();
        } catch (\Throwable $th) {
            ResponseBuilderService::make()
                ->badRequest($th->getMessage() ?: "Internal Server Error")
                ->send();
            exit;
        }

    }

    // ── Destroy  DELETE /boards/{id} ──────────────────────────────────────────

    public function destroy(int $id): void
    {
      try {
        $board = $this->service->show($id);

        if (!$board) {
                ResponseBuilderService::make()
                    ->notFound("Board #{$id} not found.")
                    ->send();
                return;
            }
        
        $deleted = $this->service->delete($id);


         ResponseBuilderService::make()
            ->ok()
            ->data($deleted ? "Board #{$id} deleted successfully." : "Failed to delete board #{$id}.")
            ->send();
      } catch (\Throwable $th) {
        //throw $th;
        ResponseBuilderService::make()
                ->badRequest($th->getMessage() ?: "Internal Server Error")
                ->send();
            exit;
      }
    }

}
