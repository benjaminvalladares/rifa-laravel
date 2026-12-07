<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RifaController extends Controller
{
    private const PRECIO = 2000;

    public function index(): View
    {
        $numeros = session('numeros', []);

        return view('rifa', [
            'numeros'  => $numeros,
            'cantidad' => count($numeros),
            'precio'   => self::PRECIO,
            'total'    => count($numeros) * self::PRECIO,
        ]);
    }

    public function agregar(Request $request): RedirectResponse
    {
        // min:1 evita negativos y cero
        $request->validate(['numero' => 'required|integer|min:1']);
        $numero = (int) $request->input('numero');

        $numeros = session('numeros', []);
        if (in_array($numero, $numeros, true)) {
            return back()->with('error', "El número $numero ya está reservado.");
        }

        $numeros[] = $numero;
        sort($numeros);
        session(['numeros' => $numeros]);

        return redirect()->route('rifa')->with('ok', "Número $numero reservado.");
    }

    public function quitar(int $numero): RedirectResponse
    {
        $numeros = array_values(array_diff(session('numeros', []), [$numero]));
        session(['numeros' => $numeros]);

        return redirect()->route('rifa')->with('ok', "Número $numero eliminado de la reserva.");
    }
}
