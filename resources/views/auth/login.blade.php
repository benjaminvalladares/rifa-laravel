@extends('layouts.app')
@section('titulo', 'Iniciar sesión')
@section('contenido')
<h1>Rifa UPLA - Iniciar sesión</h1>
<form method="POST" action="{{ route('login.post') }}" autocomplete="off">
    @csrf
    <label for="usuario">Usuario</label>
    <input type="text" id="usuario" name="usuario" value="{{ old('usuario') }}" required>
    <label for="clave">Contraseña</label>
    <input type="password" id="clave" name="clave" required>
    <label for="captcha">CAPTCHA: resuelva la operación</label>
    <div class="cap">{{ $a }} + {{ $b }} = ?</div>
    <input type="text" id="captcha" name="captcha" inputmode="numeric" required style="margin-top:8px">
    <button type="submit">Ingresar</button>
</form>
@endsection
