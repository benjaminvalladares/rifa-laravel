<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Rifa UPLA')</title>
    <style>
        body{font-family:system-ui,Arial,sans-serif;background:#f4f6f9;margin:0;color:#222}
        nav{background:#0b3c6f;padding:12px 24px;display:flex;gap:18px;align-items:center}
        nav a{color:#fff;text-decoration:none;font-weight:600}
        nav a:hover{text-decoration:underline}
        nav form{margin:0 0 0 auto}
        nav button{margin:0;background:#b3261e;padding:6px 12px}
        main{max-width:640px;margin:32px auto;background:#fff;padding:28px;border-radius:10px;box-shadow:0 2px 8px #0002}
        h1{margin-top:0;color:#0b3c6f}
        label{display:block;margin:14px 0 4px;font-weight:600}
        input{width:100%;padding:9px;border:1px solid #bbb;border-radius:6px;box-sizing:border-box}
        button{margin-top:16px;padding:10px 18px;background:#0b3c6f;color:#fff;border:0;border-radius:6px;cursor:pointer}
        button.rojo{background:#b3261e;margin:0;padding:4px 10px}
        .ok{background:#e3f6e8;color:#1b6b34;padding:10px;border-radius:6px;margin:12px 0}
        .error{background:#fde7e7;color:#a11;padding:10px;border-radius:6px;margin:12px 0}
        table{width:100%;border-collapse:collapse;margin-top:14px}
        td,th{border-bottom:1px solid #ddd;padding:8px;text-align:left}
        .cap{font-size:1.4em;font-weight:700;background:#eef2f7;padding:8px 12px;border-radius:6px;display:inline-block}
    </style>
</head>
<body>
@auth
    <nav>
        <a href="{{ route('panel') }}">Panel</a>
        <a href="{{ route('rifa') }}">Rifa</a>
        <a href="{{ route('buscar') }}">Buscar</a>
        <a href="{{ route('comprobantes.create') }}">Subir comprobante</a>
        <a href="{{ route('archivos') }}">Archivos</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Salir</button>
        </form>
    </nav>
@endauth
<main>
    @if (session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @if (session('error'))<div class="error">{{ session('error') }}</div>@endif
    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif
    @yield('contenido')
</main>
</body>
</html>
