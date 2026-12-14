<?php

namespace App\Http\Requests;

use App\Models\Inventario;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class InventarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Si es QF, forzamos su establecimiento asignado en el servidor (RN04)
        if ($this->user()?->tieneRol('QF')) {
            $this->merge([
                'establecimiento_id' => $this->user()->establecimiento_id,
            ]);
        }

        if ($this->filled('lote')) {
            $this->merge([
                'lote' => mb_strtoupper(trim((string) $this->input('lote'))),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'establecimiento_id' => [
                'required',
                Rule::exists('establecimientos', 'id')->where('activo', true),
            ],
            'medicamento_id'    => ['required', 'exists:medicamentos,id'],
            'lote'              => ['required', 'string', 'max:30'],
            'fecha_vencimiento' => ['required', 'date_format:Y-m-d', 'after:today'],
            'stock'             => ['required', 'integer', 'min:1', 'max:100000'],
            'precio_unitario'   => ['required', 'numeric', 'min:0.01', 'max:999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'establecimiento_id.required'   => 'Selecciona un establecimiento.',
            'establecimiento_id.exists'     => 'El establecimiento no existe o está inactivo y no puede recibir inventario.',
            'medicamento_id.required'       => 'Selecciona un medicamento.',
            'medicamento_id.exists'         => 'El medicamento seleccionado no existe.',
            'lote.required'                 => 'Escribe el número de lote.',
            'lote.max'                      => 'El lote admite hasta 30 caracteres.',
            'fecha_vencimiento.required'    => 'Elige la fecha de vencimiento.',
            'fecha_vencimiento.date_format' => 'La fecha de vencimiento no tiene un formato válido.',
            'fecha_vencimiento.after'       => 'La fecha de vencimiento debe ser posterior a hoy (RN03).',
            'stock.required'                => 'Indica la cantidad de stock inicial.',
            'stock.integer'                 => 'El stock debe ser un número entero.',
            'stock.min'                     => 'El stock debe ser al menos 1 unidad.',
            'precio_unitario.required'      => 'Indica el precio unitario.',
            'precio_unitario.numeric'       => 'El precio unitario debe ser numérico.',
            'precio_unitario.min'           => 'El precio unitario debe ser mayor a S/ 0.00.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $actual = $this->route('inventario'); // null al crear, el lote al editar

            $duplicado = Inventario::query()
                ->queSeCruzan(
                    (int) $this->input('establecimiento_id'),
                    (int) $this->input('medicamento_id'),
                    (string) $this->input('lote')
                )
                ->when($actual, fn ($q) => $q->whereKeyNot($actual->getKey()))
                ->exists();

            if ($duplicado) {
                $validator->errors()->add(
                    'lote',
                    'Este establecimiento ya tiene registrado ese número de lote para el medicamento seleccionado (RN02).'
                );
            }
        });
    }
}