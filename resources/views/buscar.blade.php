@extends('layouts.app')
@section('titulo', 'Buscar participantes')
@section('contenido')
<h1>Búsqueda de participantes</h1>
<form method="GET" action="{{ route('buscar') }}">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" value="{{ request('nombre') }}" required>
    <label for="apellido">Apellido</label>
    <input type="text" id="apellido" name="apellido" value="{{ request('apellido') }}" required>
    <label for="ciudad">Ciudad</label>
    <input type="text" id="ciudad" name="ciudad" value="{{ request('ciudad') }}" required>
    <label for="categoria">Categoría</label>
    <input type="text" id="categoria" name="categoria" value="{{ request('categoria') }}" required>
    <button type="submit">Buscar</button>
</form>

@if ($resultado === true)
    <div class="ok"><strong>Participante encontrado</strong></div>
@elseif ($resultado === false)
    <div class="error"><strong>Participante no encontrado</strong></div>
@endif
@endsection
