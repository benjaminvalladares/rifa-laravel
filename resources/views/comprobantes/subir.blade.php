@extends('layouts.app')
@section('titulo', 'Subir comprobante')
@section('contenido')
<h1>Subir comprobante</h1>
<form method="POST" action="{{ route('comprobantes.store') }}" enctype="multipart/form-data">
    @csrf
    <label for="comprobante">Archivo (pdf, jpg, png, gif, txt - máx. 5 MB)</label>
    <input type="file" id="comprobante" name="comprobante" required>
    <button type="submit">Subir</button>
</form>
<p><a href="{{ route('archivos') }}">Ver archivos cargados</a></p>
@endsection
