<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Participante;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ParticipanteController extends Controller
{
    public function index(): JsonResponse
    {
        $participantes = Participante::orderBy('id')->get();

        return response()->json([
            'ok' => true,
            'total' => $participantes->count(),
            'participantes' => $participantes,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $v = Validator::make($request->all(), [
            'nombre'      => 'required|string|max:100',
            'apellido'    => 'required|string|max:100',
            'numero_rifa' => 'required|integer|min:1|unique:participantes,numero_rifa',
            'ciudad'      => 'nullable|string|max:100',
            'categoria'   => 'nullable|string|max:100',
        ]);
        if ($v->fails()) {
            return response()->json(['ok' => false, 'mensaje' => 'Datos inválidos.', 'errores' => $v->errors()], 422);
        }

        $participante = Participante::create($v->validated());

        return response()->json(['ok' => true, 'mensaje' => 'Participante registrado.', 'participante' => $participante], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $participante = Participante::find($id);
        if (! $participante) {
            return response()->json(['ok' => false, 'mensaje' => "No existe un participante con id $id."], 404);
        }

        $v = Validator::make($request->all(), [
            'nombre'      => 'sometimes|required|string|max:100',
            'apellido'    => 'sometimes|required|string|max:100',
            'numero_rifa' => ['sometimes', 'required', 'integer', 'min:1', Rule::unique('participantes', 'numero_rifa')->ignore($id)],
            'ciudad'      => 'sometimes|nullable|string|max:100',
            'categoria'   => 'sometimes|nullable|string|max:100',
        ]);
        if ($v->fails()) {
            return response()->json(['ok' => false, 'mensaje' => 'Datos inválidos.', 'errores' => $v->errors()], 422);
        }
        if (empty($v->validated())) {
            return response()->json(['ok' => false, 'mensaje' => 'Envíe al menos un campo a modificar.'], 400);
        }

        $participante->update($v->validated());

        return response()->json(['ok' => true, 'mensaje' => 'Participante actualizado.', 'participante' => $participante]);
    }

    public function destroy(int $id): JsonResponse
    {
        $participante = Participante::find($id);
        if (! $participante) {
            return response()->json(['ok' => false, 'mensaje' => "No existe un participante con id $id."], 404);
        }
        $participante->delete();

        return response()->json(['ok' => true, 'mensaje' => "Participante $id eliminado."]);
    }
}
