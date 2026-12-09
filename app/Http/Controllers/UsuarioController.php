<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Establecimiento;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = User::with('establecimiento')
            ->orderBy('name')
            ->paginate(10);

        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create', [
            'usuario'          => new User(),
            'establecimientos' => Establecimiento::orderBy('nombre')->get(),
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        User::create($request->validated());

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario)
    {
        return view('usuarios.edit', [
            'usuario'          => $usuario,
            'establecimientos' => Establecimiento::orderBy('nombre')->get(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $usuario)
    {
        $datos = $request->validated();

        if ($usuario->is($request->user()) && $datos['rol'] !== $usuario->rol) {
            return back()->withInput()
                ->withErrors(['rol' => 'No puedes cambiar tu propio rol.']);
        }

        if (blank($datos['password'] ?? null)) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario actualizado.');
    }

    public function destroy(Request $request, User $usuario)
    {
        if ($usuario->is($request->user())) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        try {
            $usuario->delete();
        } catch (QueryException $e) {
            return back()->with('error',
                'No se puede eliminar: este usuario tiene movimientos registrados en el sistema.');
        }

        return redirect()->route('usuarios.index')
            ->with('ok', 'Usuario eliminado.');
    }
}