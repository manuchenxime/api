<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Requests\CriarDoadorRequest;
use Haki\Http\Request;

final class DoadorController
{
    public function index(Request $request): array
    {
        $pagina = (int) $request->query('pagina', 1);

        return ['pagina' => $pagina, 'doador' => []];
    }

    public function show(int $id): array
    {
        return ['doador' => ['id' => $id]];
    }

    public function store(CriarDoadorRequest $request, Response $response): Response
    {
        $doador = $this->criarDoador->executar($request->validated());

        return $response->json(['doador' => $doador], 201);
    }
}