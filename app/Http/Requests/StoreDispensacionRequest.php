<?php

namespace App\Http\Requests;

use App\Models\Establecimiento;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreDispensacionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()
            && ($this->user()->tieneRol('ADMIN_CENTRAL') || $this->user()->tieneRol('QF'));
    }

    protected function prepareForValidation(): void
    {
        if ($this->user() && $this->user()->tieneRol('QF')) {
            $this->merge([
                'establecimiento_id' => $this->user()->establecimiento_id,
            ]);
        }

        if ($this->has('paciente_dni')) {
            $this->merge([
                'paciente_dni' => strtoupper(trim((string) $this->input('paciente_dni'))),
            ]);
        }

        if ($this->has('paciente_nombre')) {
            $this->merge([
                'paciente_nombre' => trim((string) $this->input('paciente_nombre')),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'establecimiento_id' => [
                'required',
                'integer',
                function (string $attribute, mixed $value, Closure $fail) {
                    if (! Establecimiento::activos()->whereKey($value)->exists()) {
                        $fail('El establecimiento seleccionado no existe o está inactivo.');
                    }
                },
            ],
            'paciente_dni' => [
                'required',
                'string',
                'min:8',
                'max:15',
                'regex:/^[A-Z0-9]+$/',
            ],
            'paciente_nombre' => [
                'required',
                'string',
                'min:3',
                'max:150',
            ],
            'observaciones' => [
                'nullable',
                'string',
                'max:255',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.medicamento_id' => [
                'required',
                'integer',
                'distinct',
                'exists:medicamentos,id',
            ],
            'items.*.cantidad' => [
                'required',
                'integer',
                'min:1',
                'max:10000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'establecimiento_id.required'     => 'Selecciona el establecimiento.',
            'paciente_dni.required'           => 'Ingresa el DNI o documento del paciente.',
            'paciente_dni.min'                => 'El documento del paciente debe tener al menos 8 caracteres.',
            'paciente_dni.max'                => 'El documento del paciente no puede exceder 15 caracteres.',
            'paciente_dni.regex'              => 'El documento solo debe contener letras y números.',
            'paciente_nombre.required'        => 'Ingresa el nombre completo del paciente.',
            'paciente_nombre.min'             => 'El nombre del paciente debe tener al menos 3 caracteres.',
            'items.required'                  => 'Agrega al menos un medicamento a dispensar.',
            'items.min'                       => 'Agrega al menos un medicamento a dispensar.',
            'items.*.medicamento_id.required' => 'Selecciona un medicamento en cada fila.',
            'items.*.medicamento_id.distinct' => 'No repitas el mismo medicamento; suma la cantidad en una sola fila.',
            'items.*.medicamento_id.exists'   => 'Uno de los medicamentos seleccionados no es válido.',
            'items.*.cantidad.required'       => 'Ingresa la cantidad a dispensar.',
            'items.*.cantidad.integer'        => 'La cantidad debe ser un número entero.',
            'items.*.cantidad.min'            => 'La cantidad mínima a dispensar es 1 unidad.',
        ];
    }
}