<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
// IMPORTANTE: Importamos la clase Auth para manejar las sesiones
use Illuminate\Support\Facades\Auth;

class AutenticacionController extends Controller
{
    // Muestra la vista del formulario de Login
    public function verLogin()
    {
        return view('login');
    }

    // Procesa el intento de inicio de sesión
    public function autenticar(Request $request)
    {
        // Validamos que el usuario envíe los datos requeridos
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Intentamos loguear al usuario con las credenciales
        if (Auth::attempt($credenciales)) {
            // Si es correcto, regeneramos la sesión por seguridad
            $request->session()->regenerate();
            // Lo redirigimos al dashboard (donde está tu CRUD de frutas)
            return redirect()->intended('dashboard');
        }

        // Si falla, lo regresa al login con un mensaje de error amigable
        return back()->withErrors([
            'error' => 'Las credenciales proporcionadas no son correctas o el usuario no existe.',
        ]);
    }

    // Procesa el cierre de sesión
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidar y borrar tokens de la sesión actual
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirigir al formulario de login limpio
        return redirect('/login');
    }
}