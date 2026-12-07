@extends('layouts.app')
@section('titulo', 'Panel')
@section('contenido')
<h1>Panel principal</h1>
<p>Bienvenido, <strong>{{ auth()->user()->usuario }}</strong>. Seleccione una función:</p>
<ul>
    <li><a href="{{ route('rifa') }}">Reservar números de la rifa</a></li>
    <li><a href="{{ route('buscar') }}">Buscar participantes</a></li>
    <li><a href="{{ route('comprobantes.create') }}">Subir comprobante</a></li>
    <li><a href="{{ route('archivos') }}">Ver archivos cargados</a></li>
</ul>
@endsection
