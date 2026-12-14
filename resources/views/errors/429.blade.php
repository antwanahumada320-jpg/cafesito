@extends('layouts.app')

@section('titulo', 'Demasiados intentos')

@section('contenido')
<main class="container min-vh-100 d-flex align-items-center justify-content-center text-center">
    <div style="max-width:420px">
        <div class="marca mb-4">
            <span class="icono-cafe">☕</span> Cafesito
        </div>
        <p class="etiqueta mb-1">Error 429</p>
        <h1 class="h3 mb-3" style="font-family: var(--fuente-titulo);">Demasiados intentos</h1>
        <p class="texto-suave mb-4">
            Por seguridad bloqueamos temporalmente el acceso. Espera un minuto e inténtalo de nuevo.
        </p>
        <a href="{{ route('login') }}" class="btn btn-cafe">Volver al inicio de sesión</a>
    </div>
</main>
@endsection
