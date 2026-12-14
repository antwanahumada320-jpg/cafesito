@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
@php
    $usuario = auth()->user();
    $modulos = [
        'MOD-02' => 'Productos', 'MOD-03' => 'Mesas',   'MOD-04' => 'Pedidos',
        'MOD-05' => 'Cuentas',   'MOD-06' => 'Pagos',   'MOD-07' => 'Eventos',
        'MOD-08' => 'Ropa',      'MOD-09' => 'Ventas',  'MOD-10' => 'Reportes',
        'MOD-11' => 'App móvil', 'MOD-12' => 'Auditoría',
    ];
@endphp

<header class="cafe-nav">
    <div class="container py-3 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <a href="{{ route('dashboard') }}" class="marca">
            <span class="icono-cafe">☕</span> Cafesito
        </a>

        <div class="d-flex align-items-center gap-3 ms-auto">
            <div class="text-end lh-sm d-none d-sm-block">
                <div class="small fw-semibold">{{ $usuario->name }}</div>
                <div class="etiqueta" style="font-size:.62rem">{{ $usuario->email }}</div>
            </div>
            <span class="cafe-insignia">{{ $usuario->role->nombre }}</span>

            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-cafe-linea">Cerrar sesión</button>
            </form>
        </div>
    </div>
</header>

<main class="container py-5">
    <p class="etiqueta mb-1">Panel administrativo</p>
    <h1 class="display-6 mb-1" style="font-family: var(--fuente-titulo);">Hola, {{ $usuario->name }} 👋</h1>
    <p class="texto-suave mb-5">Rol: <strong style="color: var(--cafe-oscuro)">{{ ucfirst($usuario->role->nombre) }}</strong></p>

    <div class="row g-3 mb-5">
        <div class="col-12 col-md-4">
            <div class="cafe-tarjeta">
                <div class="etiqueta">Rol</div>
                <div class="valor">{{ ucfirst($usuario->role->nombre) }}</div>
                <div class="small texto-suave mt-1">{{ $usuario->role->descripcion }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="cafe-tarjeta">
                <div class="etiqueta">Estado</div>
                <div class="valor"><span class="cafe-punto"></span>{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</div>
                <div class="small texto-suave mt-1">Sesión protegida y cifrada</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="cafe-tarjeta">
                <div class="etiqueta">Último acceso</div>
                <div class="valor">
                    {{ $usuario->ultimo_acceso?->timezone(config('app.timezone'))->format('d/m/Y H:i') ?? '—' }}
                </div>
                <div class="small texto-suave mt-1">La sesión expira tras {{ config('session.lifetime') }} min sin actividad</div>
            </div>
        </div>
    </div>

    <h2 class="h6 etiqueta mb-3">Módulos del sistema</h2>
    <div class="row g-3">
        @foreach ($modulos as $codigo => $nombre)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="cafe-modulo">
                    <div class="codigo">{{ $codigo }}</div>
                    <div class="nombre">{{ $nombre }}</div>
                    <div class="small texto-suave mt-1">Próximamente</div>
                </div>
            </div>
        @endforeach
    </div>
</main>
@endsection
