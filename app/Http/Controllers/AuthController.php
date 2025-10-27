<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuario;

class AuthController extends Controller
{
    // Mostrar formulario de login
    public function loginForm()
    {
        return view('auth.login');
    }

    // Validar credenciales
    public function login(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'contraseña' => 'required|string',
        ]);

        $usuario = Usuario::where('correo', $request->correo)
                          ->where('contraseña', $request->contraseña)
                          ->where('estado', 'activo')
                          ->first();

        if ($usuario) {
            // Guardar datos en sesión
            session([
                'usuario_id' => $usuario->id,
                'nombre' => $usuario->nombre,
                'rol' => $usuario->rol,
            ]);

            return redirect()->route('dashboard');
        } else {
            return back()->withErrors(['error' => 'Correo o contraseña incorrectos, o usuario inactivo.']);
        }
    }

    // Cerrar sesión
    public function logout()
    {
        session()->flush();
        return redirect()->route('login.form');
    }
}
