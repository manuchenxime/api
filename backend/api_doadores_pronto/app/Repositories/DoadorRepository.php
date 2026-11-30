<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Contracts\DoadorRepositoryInterface;
use App\Database\Connection;
use App\Models\Doador;
use PDO;

final class DoadorRepository implements DoadorRepositoryInterface
{
    private readonly PDO $pdo;

    public function __construct(Connection $connection)
    {
        $this->pdo = $connection->pdo();
    }

    /** @param array<string, string> $filtros
     *  @return list<Doador>
     */
    public function listar(int $pagina, int $porPagina, array $filtros = []): array
    {
        [$where, $parametros] = $this->montarFiltros($filtros);
        $sql = 'SELECT id, nome, data_nascimento, tipo_sanguineo, telefone, email, cidade, cep, status, criado_em
                FROM doadores' . $where . ' ORDER BY id DESC LIMIT :limite OFFSET :inicio';

        $stmt = $this->pdo->prepare($sql);
        foreach ($parametros as $chave => $valor) {
            $stmt->bindValue($chave, $valor, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limite', $porPagina, PDO::PARAM_INT);
        $stmt->bindValue(':inicio', ($pagina - 1) * $porPagina, PDO::PARAM_INT);
        $stmt->execute();

        $doadores = [];
        foreach ($stmt->fetchAll() as $linha) {
            $doadores[] = $this->hidratar($linha);
        }

        return $doadores;
    }

    /** @param array<string, string> $filtros */
    public function contar(array $filtros = []): int
    {
        [$where, $parametros] = $this->montarFiltros($filtros);
        $stmt = $this->pdo->prepare('SELECT COUNT(*) FROM doadores' . $where);
        $stmt->execute($parametros);

        return (int) $stmt->fetchColumn();
    }

    public function buscar(int $id): ?Doador
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nome, data_nascimento, tipo_sanguineo, telefone, email, cidade, cep, status, criado_em
             FROM doadores WHERE id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch();

        return $linha === false ? null : $this->hidratar($linha);
    }

    /** @param array{nome:string, data_nascimento:string, tipo_sanguineo:string, telefone:string, email:?string, cidade:string, cep:?string} $dados */
    public function criar(array $dados): Doador
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO doadores
                (nome, data_nascimento, tipo_sanguineo, telefone, email, cidade, cep, status)
             VALUES
                (:nome, :data_nascimento, :tipo_sanguineo, :telefone, :email, :cidade, :cep, :status)'
        );
        $stmt->execute([
            ':nome' => $dados['nome'],
            ':data_nascimento' => $dados['data_nascimento'],
            ':tipo_sanguineo' => $dados['tipo_sanguineo'],
            ':telefone' => $dados['telefone'],
            ':email' => $dados['email'],
            ':cidade' => $dados['cidade'],
            ':cep' => $dados['cep'],
            ':status' => $dados['status'],
        ]);

        $id = (int) $this->pdo->lastInsertId();
        return $this->buscar($id) ?? throw new \RuntimeException('Não foi possível recuperar o doador recém-criado.');
    }

    /** @param array{nome:string, data_nascimento:string, tipo_sanguineo:string, telefone:string, email:?string, cidade:string, cep:?string} $dados */
    public function atualizar(int $id, array $dados): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE doadores SET
                nome = :nome,
                data_nascimento = :data_nascimento,
                tipo_sanguineo = :tipo_sanguineo,
                telefone = :telefone,
                email = :email,
                cidade = :cidade,
                cep = :cep,
                status = :status
             WHERE id = :id'
        );
        $dados['id'] = $id;
        $stmt->execute([
            ':nome' => $dados['nome'],
            ':data_nascimento' => $dados['data_nascimento'],
            ':tipo_sanguineo' => $dados['tipo_sanguineo'],
            ':telefone' => $dados['telefone'],
            ':email' => $dados['email'],
            ':cidade' => $dados['cidade'],
            ':cep' => $dados['cep'],
            ':status' => $dados['status'],
            ':id' => $id,
        ]);
    }

    public function apagar(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM doadores WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function emailExiste(string $email, ?int $ignorarId = null): bool
    {
        $sql = 'SELECT 1 FROM doadores WHERE email = :email';
        $parametros = [':email' => $email];

        if ($ignorarId !== null) {
            $sql .= ' AND id <> :id';
            $parametros[':id'] = $ignorarId;
        }

        $sql .= ' LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchColumn() !== false;
    }

    /** @param array<string, mixed> $linha */
    private function hidratar(array $linha): Doador
    {
        return new Doador(
            (int) $linha['id'],
            (string) $linha['nome'],
            (string) $linha['data_nascimento'],
            (string) $linha['tipo_sanguineo'],
            (string) $linha['telefone'],
            $linha['email'] !== null ? (string) $linha['email'] : null,
            (string) $linha['cidade'],
            $linha['cep'] !== null ? (string) $linha['cep'] : null,
            (string) $linha['status'],
            $linha['criado_em'] !== null ? (string) $linha['criado_em'] : null,
        );
    }

    /** @param array<string, string> $filtros
     *  @return array{string, array<string, string>}
     */
    private function montarFiltros(array $filtros): array
    {
        $condicoes = [];
        $parametros = [];

        if (isset($filtros['busca']) && $filtros['busca'] !== '') {
            $condicoes[] = 'nome LIKE :busca';
            $parametros[':busca'] = '%' . $filtros['busca'] . '%';
        }

        if (isset($filtros['cidade']) && $filtros['cidade'] !== '') {
            $condicoes[] = 'cidade LIKE :cidade';
            $parametros[':cidade'] = '%' . $filtros['cidade'] . '%';
        }

        if (isset($filtros['tipo_sanguineo']) && $filtros['tipo_sanguineo'] !== '') {
            $condicoes[] = 'tipo_sanguineo = :tipo_sanguineo';
            $parametros[':tipo_sanguineo'] = $filtros['tipo_sanguineo'];
        }

        if (isset($filtros['status']) && $filtros['status'] !== '') {
            $condicoes[] = 'status = :status';
            $parametros[':status'] = $filtros['status'];
        }

        return [$condicoes === [] ? '' : ' WHERE ' . implode(' AND ', $condicoes), $parametros];
    }
}
