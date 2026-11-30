<?php

declare(strict_types=1);

namespace App\Models;

use JsonSerializable;

/**
 * Objeto de dados de um doador.
 * O acesso ao MySQL fica no DoadorRepository; esta classe não usa Elo ORM.
 */
final class Doador implements JsonSerializable
{
    public function __construct(
        public readonly int $id,
        public readonly string $nome,
        public readonly string $dataNascimento,
        public readonly string $tipoSanguineo,
        public readonly string $telefone,
        public readonly ?string $email,
        public readonly string $cidade,
        public readonly ?string $cep,
        public readonly string $status,
        public readonly ?string $criadoEm,
    ) {
    }

    /** @return array<string, int|string|null> */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'data_nascimento' => $this->dataNascimento,
            'tipo_sanguineo' => $this->tipoSanguineo,
            'telefone' => $this->telefone,
            'email' => $this->email,
            'cidade' => $this->cidade,
            'cep' => $this->cep,
            'status' => $this->status,
            'criado_em' => $this->criadoEm,
        ];
    }

    /** @return array<string, int|string|null> */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
