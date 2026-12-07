@extends('layouts.app')
@section('titulo', 'Archivos cargados')
@section('contenido')
<h1>Archivos cargados</h1>
@if ($archivos->isEmpty())
    <p>Aún no hay comprobantes cargados.</p>
@else
    <table>
        <tr><th>Nombre del archivo</th><th>Tamaño</th></tr>
        @foreach ($archivos as $a)
            <tr>
                <td><a href="{{ route('archivos.descargar', $a['nombre']) }}">{{ $a['nombre'] }}</a></td>
                <td>{{ number_format($a['kb'], 1, ',', '.') }} KB</td>
            </tr>
        @endforeach
    </table>
@endif
<p><a href="{{ route('comprobantes.create') }}">Subir otro comprobante</a></p>
@endsection
