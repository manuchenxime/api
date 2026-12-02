<?php

declare(strict_types=1);

use App\Controllers\DoadorController;

/** @var Haki\Haki $app */

$app->get('/', static fn(): array => [
    'status' => 'online',
    'message' => 'API de doadores funcionando'
]);

$app->get('/doadores', [DoadorController::class, 'index']);
$app->post('/doadores', [DoadorController::class, 'store']);
$app->put('/doadores', [DoadorController::class, 'update']);
$app->delete('/doadores', [DoadorController::class, 'destroy']);
$app->get('/doadores/{id}', [DoadorController::class, 'show']);