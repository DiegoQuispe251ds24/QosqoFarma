<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Establecimiento;
use Illuminate\Validation\Rule;

class StoreEstablecimientoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo'         => ['required', 'string', 'max:15', 'unique:establecimientos,codigo'],
            'nombre'         => ['required', 'string', 'max:150'],
            'distrito_id'    => ['required', Rule::exists('ubigeos', 'id')->whereNotNull('padre_id')],
            'nivel_atencion' => ['required', Rule::in(Establecimiento::NIVELES_ATENCION)],
            'lat'            => ['nullable', 'numeric', 'between:-90,90'],
            'lng'            => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'          => 'El campo :attribute es obligatorio.',
            'max'               => 'El campo :attribute admite hasta :max caracteres.',
            'numeric'           => 'El campo :attribute debe ser un valor numérico.',
            'between'           => 'El campo :attribute debe estar entre :min y :max.',
            'codigo.unique'     => 'Ya existe un establecimiento registrado con este código.',
            'distrito_id.exists'=> 'El distrito seleccionado no es válido.',
            'nivel_atencion.in' => 'Seleccione un nivel de atención de la lista.',
        ];
    }

    public function attributes(): array
    {
        return [
            'codigo'         => 'código RENAES',
            'nombre'         => 'nombre del establecimiento',
            'distrito_id'    => 'distrito',
            'nivel_atencion' => 'nivel de atención',
            'lat'            => 'latitud',
            'lng'            => 'longitud',
        ];
    }
}
