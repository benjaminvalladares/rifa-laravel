<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        // CAPTCHA: suma aleatoria; el resultado se guarda en la sesión de Laravel
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        session(['captcha' => $a + $b]);

        return view('auth.login', ['a' => $a, 'b' => $b]);
    }

    public function login(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'usuario' => 'required|string',
            'clave'   => 'required|string',
            'captcha' => 'required|integer',
        ]);

        $esperado = session('captcha');
        $request->session()->forget('captcha'); // se genera uno nuevo en cada intento

        if ($esperado === null || (int) $datos['captcha'] !== (int) $esperado) {
            return back()->withInput($request->only('usuario'))
                ->withErrors(['captcha' => 'CAPTCHA incorrecto.']);
        }

        if (Auth::attempt(['usuario' => $datos['usuario'], 'password' => $datos['clave']])) {
            $request->session()->regenerate();

            return redirect()->intended(route('panel'));
        }

        return back()->withInput($request->only('usuario'))
            ->withErrors(['usuario' => 'Usuario o contraseña incorrectos.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
