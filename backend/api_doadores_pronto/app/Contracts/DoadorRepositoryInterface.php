<?php

declare(strict_types=1);

namespace App\Contracts;

use App\Models\Doador;

interface DoadorRepositoryInterface
{
    /** @param array<string, string> $filtros
     *  @return list<Doador>
     */
    public function listar(int $pagina, int $porPagina, array $filtros = []): array;

    /** @param array<string, string> $filtros */
    public function contar(array $filtros = []): int;

    public function buscar(int $id): ?Doador;

    /** @param array{nome:string, data_nascimento:string, tipo_sanguineo:string, telefone:string, email:?string, cidade:string, cep:?string, status:string} $dados */
    public function criar(array $dados): Doador;

    /** @param array{nome:string, data_nascimento:string, tipo_sanguineo:string, telefone:string, email:?string, cidade:string, cep:?string, status:string} $dados */
    public function atualizar(int $id, array $dados): void;

    public function apagar(int $id): bool;

    public function emailExiste(string $email, ?int $ignorarId = null): bool;
}
