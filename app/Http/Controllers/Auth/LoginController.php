<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Procesar el login
    public function login(Request $request)
    {
        $request->validate([
            'codigo' => 'required|string',
            'password' => 'required|string',
        ]);

        // Buscar usuario por código
        $user = User::where('codigo', $request->codigo)->first();

        // Verificar si existe y la contraseña es correcta
        if ($user && Hash::check($request->password, $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();

            // Redirigir según el rol
            return $this->redirectByRole($user);
        }

        return back()->withErrors([
            'codigo' => 'Las credenciales no coinciden con nuestros registros.',
        ])->onlyInput('codigo');
    }

    // Redirigir según el rol del usuario
    protected function redirectByRole($user)
    {
        switch ($user->rol) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'docente':
                return redirect()->route('docente.dashboard');
            case 'estudiante':
                return redirect()->route('estudiante.dashboard');
            default:
                return redirect('/');
        }
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}