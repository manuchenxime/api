<?php

declare(strict_types=1);

namespace App\Controllers;

use Haki\Http\Request;

final class TipoSangController
{
    public function index(Request $request): array
    {
        $pagina = (int) $request->query('pagina', 1);

        return ['pagina' => $pagina, 'tipo_sanguineo' => []];
    }

    public function show(int $id): array
    {
        return ['tipo_sanguineo' => ['id' => $id]];
    }

    public function store(CriarTipoSangRequest $request, Response $response): Response
    {
        $produto = $this->criarProduto->executar($request->validated());

        return $response->json(['produto' => $produto], 201);
    }
}