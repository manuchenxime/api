<?php

declare(strict_types=1);

namespace App\Database;

use App\Contracts\DoadorRepositoryInterface;
use App\Models\Doador;
use App\Requests\CreateDoadorRequest;
use App\Requests\PatchDoadorRequest;
use App\Requests\UpdateDoadorRequest;
use DateTimeInterface;
use Haki\Exceptions\HttpException;
use Haki\Http\Request;
use Haki\Http\Response;

final class DoadorController
{
    public function __construct(private readonly DoadorRepositoryInterface $doadores)
    {
    }

    public function index(Request $request, Response $response): Response
    {
        $pagina = max(1, (int) $request->query('pagina', 1));
        $porPagina = min(100, max(1, (int) $request->query('por_pagina', 20)));
        $filtros = $this->lerFiltros($request);

        $dados = $this->doadores->listar($pagina, $porPagina, $filtros);
        $total = $this->doadores->contar($filtros);

        return $response->json([
            'dados' => $dados,
            'paginacao' => [
                'pagina' => $pagina,
                'por_pagina' => $porPagina,
                'total' => $total,
                'ultima_pagina' => max(1, (int) ceil($total / $porPagina)),
            ],
        ]);
    }

    public function show(int $id): array
    {
        return ['doador' => $this->encontrar($id)];
    }

    public function store(CreateDoadorRequest $request, Response $response): Response
    {
        $dados = $this->normalizarDados($request->validated());
        $this->verificarEmail($dados['email']);

        $doador = $this->doadores->criar($dados);

        return $response->json(['doador' => $doador], 201);
    }

    public function update(int $id, UpdateDoadorRequest $request): array
    {
        $this->encontrar($id);
        $dados = $this->normalizarDados($request->validated());
        $this->verificarEmail($dados['email'], $id);

        $this->doadores->atualizar($id, $dados);

        return ['doador' => $this->encontrar($id)];
    }

    public function patch(int $id, PatchDoadorRequest $request): array
    {
        $atual = $this->encontrar($id);
        $alteracoes = $request->validated();

        if ($alteracoes === []) {
            throw new HttpException(422, 'Informe pelo menos um campo para atualizar.');
        }

        $dadosAtuais = $atual->toArray();
        $campos = ['nome', 'data_nascimento', 'tipo_sanguineo', 'telefone', 'email', 'cidade', 'cep', 'status'];
        $dadosAtuais = array_intersect_key($dadosAtuais, array_flip($campos));
        $dados = $this->normalizarDados(array_replace($dadosAtuais, $alteracoes));
        $this->verificarEmail($dados['email'], $id);

        $this->doadores->atualizar($id, $dados);

        return ['doador' => $this->encontrar($id)];
    }

    public function destroy(int $id): null
    {
        if (!$this->doadores->apagar($id)) {
            throw new HttpException(404, 'Doador não encontrado.');
        }

        return null;
    }

    private function encontrar(int $id): Doador
    {
        if ($id < 1) {
            throw new HttpException(404, 'Doador não encontrado.');
        }

        return $this->doadores->buscar($id)
            ?? throw new HttpException(404, 'Doador não encontrado.');
    }

    /** @return array<string, string> */
    private function lerFiltros(Request $request): array
    {
        $filtros = [];

        foreach (['busca', 'cidade'] as $campo) {
            $valor = $request->query($campo);
            if (is_string($valor) && trim($valor) !== '') {
                $filtros[$campo] = trim($valor);
            }
        }

        $tipo = $request->query('tipo_sanguineo');
        if (is_string($tipo) && $tipo !== '') {
            $tipos = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
            if (!in_array(strtoupper($tipo), $tipos, true)) {
                throw new HttpException(422, 'Tipo sanguíneo inválido.');
            }
            $filtros['tipo_sanguineo'] = strtoupper($tipo);
        }

        $status = $request->query('status');
        if (is_string($status) && $status !== '') {
            $status = strtoupper($status);
            if (!in_array($status, ['ATIVO', 'INATIVO'], true)) {
                throw new HttpException(422, 'Status inválido. Use ATIVO ou INATIVO.');
            }
            $filtros['status'] = $status;
        }

        return $filtros;
    }

    /** @param array<string, mixed> $dados
     *  @return array{nome:string, data_nascimento:string, tipo_sanguineo:string, telefone:string, email:?string, cidade:string, cep:?string}
     */
    private function normalizarDados(array $dados): array
    {
        $data = $dados['data_nascimento'];
        if ($data instanceof DateTimeInterface) {
            $data = $data->format('Y-m-d');
        }

        $email = $dados['email'] ?? null;
        $cep = $dados['cep'] ?? null;

        return [
            'nome' => trim((string) $dados['nome']),
            'data_nascimento' => (string) $data,
            'tipo_sanguineo' => strtoupper((string) $dados['tipo_sanguineo']),
            'telefone' => (string) $dados['telefone'],
            'email' => $email === null || trim((string) $email) === '' ? null : strtolower(trim((string) $email)),
            'cidade' => trim((string) $dados['cidade']),
            'cep' => $cep === null || trim((string) $cep) === '' ? null : (string) $cep,
            'status' => strtoupper((string) ($dados['status'] ?? 'ATIVO')),
        ];
    }

    private function verificarEmail(?string $email, ?int $ignorarId = null): void
    {
        if ($email !== null && $this->doadores->emailExiste($email, $ignorarId)) {
            throw new HttpException(409, 'Este e-mail já está cadastrado para outro doador.');
        }
    }
}
