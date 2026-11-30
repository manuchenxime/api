<?php

declare(strict_types=1);

namespace App\Requests;

use Haki\Validation\FormRequest;
use Haki\Validation\Rule;

final class PatchDoadorRequest extends FormRequest
{
    public function rules(Rule $rule): array
    {
        return [
            'nome' => $rule->text()->length(3, 150)->optional(),
            'data_nascimento' => $rule->date()->optional(),
            'tipo_sanguineo' => $rule->text()->oneOf('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-')->optional(),
            'telefone' => $rule->phone()->optional(),
            'email' => $rule->email()->optional(),
            'cidade' => $rule->text()->length(2, 100)->optional(),
            'cep' => $rule->cep()->optional(),
            'status' => $rule->text()->oneOf('ATIVO', 'INATIVO')->optional(),
        ];
    }
}
