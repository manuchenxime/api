<?php

declare(strict_types=1);

use App\Database\Connection;
use App\Middleware\Cors;
use Haki\Haki;
use Haki\Support\Env;

require __DIR__ . '/../vendor/autoload.php';

$app = new Haki(dirname(__DIR__));

// Uma única conexão PDO compartilhada pela aplicação.
$app->container()->singleton(Connection::class, function () use ($app): Connection {
    return Connection::fromEnv($app->basePath());
});

// DoadorRepositoryInterface será resolvida para DoadorRepository.
$app->container()->discover('App\\Contracts', 'App\\Repositories');

// Permite chamadas do frontend React durante o desenvolvimento.
$origem = (string) Env::get('CORS_ORIGIN', 'http://localhost:5173');
$app->middleware(new Cors($origem));

$app->requireTypes();
$app->routes(__DIR__ . '/../routes/api.php');

return $app;
