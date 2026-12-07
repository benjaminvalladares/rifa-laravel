@extends('layouts.app')
@section('titulo', 'Reserva de números')
@section('contenido')
<h1>Reserva de números</h1>

<form method="POST" action="{{ route('rifa.agregar') }}">
    @csrf
    <label for="numero">Número de rifa a reservar</label>
    <input type="number" id="numero" name="numero" min="1" step="1" required>
    <button type="submit">Agregar número</button>
</form>

<h2>Números reservados</h2>
@if ($cantidad === 0)
    <p>No hay números reservados.</p>
@else
    <table>
        <tr><th>Número</th><th>Acción</th></tr>
        @foreach ($numeros as $n)
            <tr>
                <td>{{ $n }}</td>
                <td>
                    <form method="POST" action="{{ route('rifa.quitar', $n) }}" style="margin:0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rojo">Quitar</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endif

<h2>Resumen</h2>
<p>Cantidad de números reservados: <strong>{{ $cantidad }}</strong></p>
<p>Precio por número: <strong>${{ number_format($precio, 0, ',', '.') }}</strong></p>
<p>Total a pagar: <strong>${{ number_format($total, 0, ',', '.') }}</strong></p>
@endsection
