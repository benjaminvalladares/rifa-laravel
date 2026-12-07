<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BuscarController extends Controller
{
    public function index(Request $request): View
    {
        $resultado = null;
        $campos = ['nombre', 'apellido', 'ciudad', 'categoria'];

        if ($request->hasAny($campos)) {
            $datos = $request->validate(array_fill_keys($campos, 'required|string|max:100'));

            // Deben cumplirse TODAS las condiciones (sin distinguir mayúsculas)
            $consulta = Participante::query();
            foreach ($campos as $campo) {
                $consulta->whereRaw("lower($campo) = ?", [mb_strtolower(trim($datos[$campo]))]);
            }
            $resultado = $consulta->exists();
        }

        return view('buscar', ['resultado' => $resultado]);
    }
}
