<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends StoreUserRequest
{
    public function rules(): array
    {
        $usuario = $this->route('usuario');

        return [
            'name'               => ['required', 'string', 'max:100'],
            'email'              => ['required', 'email', 'max:150',
                                     Rule::unique('users', 'email')->ignore($usuario)],
            'rol'                => ['required', Rule::in(array_keys(User::ROLES))],
            'establecimiento_id' => [
                Rule::requiredIf(fn () => in_array($this->input('rol'), ['QF', 'MEDICO'], true)),
                Rule::prohibitedIf(fn () => $this->input('rol') === 'ADMIN_CENTRAL'),
                'nullable',
                Rule::exists('establecimientos', 'id'),
            ],
            'cmp_numero'         => ['nullable', 'string', 'max:20'],
            'password'           => ['nullable', 'confirmed', 'min:8'],
        ];
    }
}