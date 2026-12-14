@extends('layouts.app')

@section('titulo', 'Ingresar')

@section('contenido')
<main class="container-fluid">
    <div class="row min-vh-100">

        {{-- Panel de marca --}}
        <section class="col-lg-5 login-lado-marca d-none d-lg-flex flex-column justify-content-between p-5">
            <a href="{{ route('inicio') }}" class="marca text-white">
                <span class="icono-cafe">☕</span> Cafesito
            </a>
            <div>
                <div class="login-gigante">Tu café,<br><span>tu ritmo</span></div>
                <p class="mt-4 mb-0 opacity-75" style="max-width:340px; font-size:1.05rem">
                    Café, música y buena vibra en un solo sistema. Acceso exclusivo para el equipo.
                </p>
            </div>
            <div class="etiqueta text-white opacity-50">Gestión comercial y administrativa</div>
        </section>

        {{-- Formulario --}}
        <section class="col-12 col-lg-7 d-flex align-items-center justify-content-center p-4 p-md-5" style="background: var(--cafe-crema);">
            <div class="login-caja">
                <div class="text-center d-lg-none mb-4">
                    <a href="{{ route('inicio') }}" class="marca">
                        <span class="icono-cafe">☕</span> Cafesito
                    </a>
                </div>

                <p class="etiqueta mb-1">Bienvenido de nuevo</p>
                <h1 class="h3 mb-4" style="font-family: var(--fuente-titulo);">Iniciar sesión</h1>

                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control cafe-input @error('email') is-invalid @enderror"
                               placeholder="correo@ejemplo.com"
                               autocomplete="username" required autofocus>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <div class="input-group">
                            <input type="password" id="password" name="password"
                                   class="form-control cafe-input @error('password') is-invalid @enderror"
                                   autocomplete="current-password" required>
                            <button type="button" class="btn btn-ojo" id="alternar-clave"
                                    aria-label="Mostrar u ocultar contraseña">Ver</button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="recordar" name="recordar" value="1">
                        <label class="form-check-label small texto-suave" for="recordar">Mantener sesión iniciada</label>
                    </div>

                    <button type="submit" class="btn btn-cafe w-100">Ingresar</button>
                </form>
            </div>
        </section>
    </div>
</main>
@endsection

@push('scripts')
<script>
    const campoClave = document.getElementById('password');
    const botonOjo = document.getElementById('alternar-clave');
    botonOjo.addEventListener('click', () => {
        const visible = campoClave.type === 'text';
        campoClave.type = visible ? 'password' : 'text';
        botonOjo.textContent = visible ? 'Ver' : 'Ocultar';
    });
</script>
@endpush
