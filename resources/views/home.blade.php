@extends('layouts.app')

@section('titulo', 'Estado')

@section('contenido')
<main class="container py-5 text-center">
    <a href="{{ route('inicio') }}" class="marca h3 d-inline-flex">
        <span class="icono-cafe">☕</span> Cafesito
    </a>
    <p class="texto-suave mt-3">
        Conexión a la base de datos: <strong style="color: var(--cafe-oscuro)">{{ $baseDatos }}</strong>
    </p>
</main>
@endsection
