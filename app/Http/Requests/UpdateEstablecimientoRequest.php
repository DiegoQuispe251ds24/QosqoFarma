<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;

class UpdateEstablecimientoRequest extends StoreEstablecimientoRequest
{
    public function rules(): array
    {
        $reglas = parent::rules();
        $id = $this->route('establecimiento');

        $reglas['codigo'] = [
            'required',
            'string',
            'max:15',
            Rule::unique('establecimientos', 'codigo')->ignore($id),
        ];

        return $reglas;
    }
}