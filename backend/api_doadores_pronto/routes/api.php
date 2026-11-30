<?php

declare(strict_types=1);

use App\Database\DoadorController;
use Haki\Haki;

/** @var Haki $app */

$app->get('/', function (): array {
    return [
        'api' => 'Sistema de Doadores',
        'status' => 'online',
        'versao' => '1.0.0',
    ];
});

$app->get('/health', function (): array {
    return ['status' => 'ok'];
});

$app->get('/doadores', [DoadorController::class, 'index']);
$app->get('/doadores/{id}', [DoadorController::class, 'show']);
$app->post('/doadores', [DoadorController::class, 'store']);
$app->put('/doadores/{id}', [DoadorController::class, 'update']);
$app->patch('/doadores/{id}', [DoadorController::class, 'patch']);
$app->delete('/doadores/{id}', [DoadorController::class, 'destroy']);
