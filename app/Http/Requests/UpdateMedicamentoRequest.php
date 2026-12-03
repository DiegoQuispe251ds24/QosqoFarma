<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateMedicamentoRequest extends StoreMedicamentoRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();

        $reglas['codigo_digemid'] = [
            'required',
            'string',
            'max:20',
            Rule::unique('medicamentos', 'codigo_digemid')->ignore($this->route('medicamento')),
        ];

        return $reglas;
    }
}