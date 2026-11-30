<?php

declare(strict_types=1);

namespace App\Database;

use Haki\Support\Env;
use PDO;
use RuntimeException;

final class Connection
{
    private ?PDO $pdo = null;

    public function __construct(
        private readonly string $driver,
        private readonly string $database,
        private readonly string $host = '127.0.0.1',
        private readonly int $port = 3306,
        private readonly ?string $username = null,
        #[\SensitiveParameter] private readonly ?string $password = null,
    ) {
    }

    public static function fromEnv(string $basePath): self
    {
        $driver = (string) Env::get('DB_CONNECTION', 'mysql');
        $database = (string) Env::get('DB_DATABASE', 'sistema_doadores');

        if ($driver === 'sqlite' && !preg_match('#^([A-Za-z]:[\\\\/]|/)#', $database)) {
            $database = rtrim($basePath, '/\\') . DIRECTORY_SEPARATOR . $database;
        }

        return new self(
            $driver,
            $database,
            (string) Env::get('DB_HOST', '127.0.0.1'),
            (int) Env::get('DB_PORT', 3306),
            Env::get('DB_USERNAME'),
            Env::get('DB_PASSWORD'),
        );
    }

    public function pdo(): PDO
    {
        return $this->pdo ??= $this->connect();
    }

    private function connect(): PDO
    {
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];

        return match ($this->driver) {
            'mysql' => new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->database};charset=utf8mb4",
                $this->username,
                $this->password,
                $options,
            ),
            'sqlite' => new PDO('sqlite:' . $this->database, null, null, $options),
            default => throw new RuntimeException(
                "DB_CONNECTION \"{$this->driver}\" não suportado. Use mysql ou sqlite."
            ),
        };
    }
}
