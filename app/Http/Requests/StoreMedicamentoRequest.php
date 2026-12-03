<?php

namespace App\Http\Requests;


use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;


class StoreMedicamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'requiere_receta' => $this->boolean('requiere_receta'),
        ]);
    }

    public function rules(): array
    {
        return [
            'codigo_digemid'     => ['required', 'string', 'max:20', 'unique:medicamentos,codigo_digemid'],
            'nombre_generico'    => ['required', 'string', 'max:120'],
            'nombre_comercial'   => ['nullable', 'string', 'max:120'],
            'forma_farmaceutica' => ['required', 'string', 'max:60'],
            'concentracion'      => ['required', 'string', 'max:50'],
            'requiere_receta'    => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'              => 'El campo :attribute es obligatorio.',
            'max'                   => 'El campo :attribute admite hasta :max caracteres.',
            'codigo_digemid.unique' => 'Ya existe un medicamento registrado con este código DIGEMID.',
        ];
    }

    public function attributes(): array
    {
        return [
            'codigo_digemid'     => 'código DIGEMID',
            'nombre_generico'    => 'nombre genérico',
            'nombre_comercial'   => 'nombre comercial',
            'forma_farmaceutica' => 'forma farmacéutica',
            'concentracion'      => 'concentración',
            'requiere_receta'    => 'requiere receta médica',
        ];
    }
}
