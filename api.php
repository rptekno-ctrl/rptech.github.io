<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';
require dirname(__DIR__) . '/app\InventoryRepository.php';

$user = require_api_login();
$repository = new InventoryRepository(db());
$action = $_GET['action'] ?? '';

try {
    if ($action === 'dashboard') {
        json_response(['ok' => true, 'data' => $repository->dashboard()]);
    }

    if ($action === 'products') {
        json_response([
            'ok' => true,
            'data' => $repository->searchProducts((string) ($_GET['q'] ?? ''), (int) ($_GET['limit'] ?? 40)),
        ]);
    }

    if ($action === 'sales') {
        json_response(['ok' => true, 'data' => $repository->recentSales((int) ($_GET['limit'] ?? 25))]);
    }

    if ($action === 'checkout' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $payload = read_json_body();
        $payload['cashier'] = $user['name'];
        json_response(['ok' => true, 'data' => $repository->checkout($payload)]);
    }

    json_response(['ok' => false, 'message' => 'Aksi API tidak dikenal.'], 404);
} catch (Throwable $error) {
    json_response(['ok' => false, 'message' => $error->getMessage()], 422);
}
