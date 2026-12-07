<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ComprobanteController extends Controller
{
    public function create(): View
    {
        return view('comprobantes.subir');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'comprobante' => 'required|file|mimes:pdf,jpg,jpeg,png,gif,txt|max:5120', // 5 MB
        ]);

        $archivo = $request->file('comprobante');
        $nombre = now()->format('Ymd_His').'_'.preg_replace('/[^A-Za-z0-9_-]/', '_', pathinfo($archivo->getClientOriginalName(), PATHINFO_FILENAME))
            .'.'.$archivo->getClientOriginalExtension();

        $archivo->storeAs('comprobantes', $nombre);

        return back()->with('ok', "Archivo cargado correctamente: $nombre");
    }

    public function index(): View
    {
        $archivos = collect(Storage::files('comprobantes'))->map(fn ($ruta) => [
            'nombre' => basename($ruta),
            'kb'     => round(Storage::size($ruta) / 1024, 1),
        ]);

        return view('comprobantes.index', ['archivos' => $archivos]);
    }

    public function descargar(string $archivo)
    {
        $ruta = 'comprobantes/'.basename($archivo); // basename evita rutas maliciosas
        abort_unless(Storage::exists($ruta), 404);

        return Storage::download($ruta);
    }
}
