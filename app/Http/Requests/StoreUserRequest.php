<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'               => ['required', 'string', 'max:100'],
            'email'              => ['required', 'email', 'max:150', 'unique:users,email'],
            'rol'                => ['required', Rule::in(array_keys(User::ROLES))],
            'establecimiento_id' => [
                Rule::requiredIf(fn () => in_array($this->input('rol'), ['QF', 'MEDICO'], true)),
                Rule::prohibitedIf(fn () => $this->input('rol') === 'ADMIN_CENTRAL'),
                'nullable',
                Rule::exists('establecimientos', 'id'),
            ],
            'cmp_numero'         => ['nullable', 'string', 'max:20'],
            'password'           => ['required', 'confirmed', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                 => 'Escribe el nombre del usuario.',
            'email.required'                => 'Escribe el correo electrónico.',
            'email.email'                   => 'El correo no tiene un formato válido.',
            'email.unique'                  => 'Ya existe un usuario con ese correo.',
            'rol.required'                  => 'Selecciona un rol.',
            'rol.in'                        => 'Selecciona un rol de la lista.',
            'establecimiento_id.required'   => 'Selecciona un establecimiento para este rol.',
            'establecimiento_id.prohibited' => 'El Administrador Central no debe tener un establecimiento asignado.',
            'establecimiento_id.exists'     => 'El establecimiento seleccionado no existe.',
            'password.required'             => 'Escribe una contraseña.',
            'password.min'                  => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed'            => 'Las contraseñas no coinciden.',
        ];
    }
}