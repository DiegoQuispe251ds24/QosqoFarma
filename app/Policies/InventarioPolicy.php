<?php

namespace App\Policies;

use App\Models\Inventario;
use App\Models\User;

class InventarioPolicy
{
    public function view(User $user, Inventario $inventario): bool
    {
        if ($user->tieneRol('ADMIN_CENTRAL')) {
            return true;
        }

        return $user->establecimiento_id === $inventario->establecimiento_id;
    }

    public function update(User $user, Inventario $inventario): bool
    {
        if (! $inventario->esEditable()) {
            return false;
        }

        if ($user->tieneRol('ADMIN_CENTRAL')) {
            return true;
        }

        return $user->tieneRol('QF')
            && $user->establecimiento_id === $inventario->establecimiento_id;
    }

    public function cambiarEstado(User $user, Inventario $inventario): bool
    {
        if (empty($inventario->transicionesPermitidas())) {
            return false;
        }

        if ($user->tieneRol('ADMIN_CENTRAL')) {
            return true;
        }

        return $user->tieneRol('QF')
            && $user->establecimiento_id === $inventario->establecimiento_id;
    }
}