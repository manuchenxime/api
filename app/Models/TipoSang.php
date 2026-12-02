<?php


namespace App\Models;

use Elo\Modelo;

class TipoSang extends Modelo
{
    protected bool $exclusaoLogica = true;

    protected array $temMuitos = [
        'doador' => [Doador::class, 'fk' => 'usuario_id'],
    ];
}