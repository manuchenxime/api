<?php


declare(strict_types=1);

namespace App\Controllers;

use App\Repositories\DoadorRepository;
use App\Database\Connection;
use PDOException;
use Throwable;

final class DoadoresController
{
    private DoadorRepository $repository;

    public function __construct(Connection $connection)
    {
        $this->repository = new DoadorRepository($connection);
    }

    // GET /doadores
    public function index(): void
    {
        try {
            $pagina = max(1, (int)($_GET['pagina'] ?? 1));
            $porPagina = max(1, (int)($_GET['por_pagina'] ?? 10));

            $filtros = array_intersect_key(
                $_GET,
                array_flip(['busca', 'cidade', 'tipo_sanguineo', 'status'])
            );

            $doadores = $this->repository->listar(
                $pagina,
                $porPagina,
                $filtros
            );

            $total = $this->repository->contar($filtros);

            $this->json([
                'dados' => $doadores,
                'total' => $total,
                'pagina' => $pagina,
                'por_pagina' => $porPagina
            ]);

        } catch (Throwable $e) {
            $this->erro('Erro ao listar doadores.', 500);
        }
    }

    // GET /doadores/{id}
    public function show(int $id): void
    {
        try {
            $doador = $this->repository->buscar($id);

            if ($doador === null) {
                $this->erro('Doador não encontrado.', 404);
                return;
            }

            $this->json($doador);

        } catch (Throwable $e) {
            $this->erro('Erro ao buscar doador.', 500);
        }
    }

    // POST /doadores
    public function store(): void
    {
        try {
            $dados = $this->receberDados();

            $obrigatorios = [
                'nome',
                'data_nascimento',
                'tipo_sanguineo',
                'telefone',
                'cidade'
            ];

            foreach ($obrigatorios as $campo) {
                if (empty($dados[$campo])) {
                    $this->erro("O campo {$campo} é obrigatório.", 422);
                    return;
                }
            }

            if (!empty($dados['email']) &&
                $this->repository->emailExiste($dados['email'])) {
                $this->erro('Este email já está cadastrado.', 409);
                return;
            }

            $dados['email'] = $dados['email'] ?? null;
            $dados['cep'] = $dados['cep'] ?? null;
            $dados['status'] = $dados['status'] ?? 'ativo';

            $doador = $this->repository->criar($dados);

            $this->json($doador, 201);

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $this->json([
                'erro' => 'Erro interno do servidor',
                'detalhes' => $e->getMessage()
            ], 500);
        }
    }

    // PUT /doadores/{id}
    public function update(int $id): void
    {
        try {
            $doador = $this->repository->buscar($id);

            if ($doador === null) {
                $this->erro('Doador não encontrado.', 404);
                return;
            }

            $dados = $this->receberDados();

            $obrigatorios = [
                'nome',
                'data_nascimento',
                'tipo_sanguineo',
                'telefone',
                'cidade'
            ];

            foreach ($obrigatorios as $campo) {
                if (empty($dados[$campo])) {
                    $this->erro("O campo {$campo} é obrigatório.", 422);
                    return;
                }
            }

            if (!empty($dados['email']) &&
                $this->repository->emailExiste($dados['email'], $id)) {
                $this->erro('Este email já está cadastrado.', 409);
                return;
            }

            $dados['email'] = $dados['email'] ?? null;
            $dados['cep'] = $dados['cep'] ?? null;
            $dados['status'] = $dados['status'] ?? 'ativo';

            $this->repository->atualizar($id, $dados);

            $this->json($this->repository->buscar($id));

        } catch (Throwable $e) {
            $this->erro('Erro ao atualizar doador.', 500);
        }
    }

    // DELETE /doadores/{id}
    public function destroy(int $id): void
    {
        try {
            $apagado = $this->repository->apagar($id);

            if (!$apagado) {
                $this->erro('Doador não encontrado.', 404);
                return;
            }

            $this->json([
                'mensagem' => 'Doador excluído com sucesso.'
            ]);

        } catch (Throwable $e) {
            $this->erro('Erro ao excluir doador.', 500);
        }
    }

    private function receberDados(): array
    {
        $conteudo = file_get_contents('php://input');

        $dados = json_decode($conteudo ?: '', true);

        if (!is_array($dados)) {
            $this->erro('JSON inválido.', 400);
            exit;
        }

        return $dados;
    }

    private function json(mixed $dados, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $dados,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
    }

    private function erro(string $mensagem, int $status): void
    {
        $this->json([
            'erro' => $mensagem,
            'status' => $status
        ], $status);
    }
}
