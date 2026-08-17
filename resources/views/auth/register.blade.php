@extends('layouts.guest')

@section('content')
<div class="auth-card">
    <div class="auth-brand">
        <div class="brand-icon">S</div>
        <h3>Crear Cuenta</h3>
        <p>Regístrate para acceder al sistema</p>
    </div>

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
        @csrf

        {{-- Name --}}
        <div class="mb-3">
            <label for="name" class="form-label">Nombre Completo</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                       name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Tu nombre">
            </div>
            @error('name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autocomplete="username"
                       placeholder="tu@email.com">
            </div>
            @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        {{-- Role --}}
        <div class="mb-3">
            <label for="type" class="form-label">Tipo de Cuenta</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                    <option value="usuario" {{ old('type') === 'usuario' ? 'selected' : '' }}>👤 Usuario</option>
                    <option value="empresa" {{ old('type') === 'empresa' ? 'selected' : '' }}>🏢 Empresa</option>
                </select>
            </div>
            @error('type')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        {{-- Password --}}
        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                       name="password" required autocomplete="new-password"
                       placeholder="Mínimo 8 caracteres">
            </div>
            @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        {{-- Photo (Optional) --}}
        <div class="mb-3">
            <label for="photo" class="form-label">Foto de Perfil <span class="text-secondary" style="font-size:0.8rem;">(Opcional)</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-image"></i></span>
                <input id="photo" type="file" class="form-control @error('photo') is-invalid @enderror"
                       name="photo" accept="image/*">
            </div>
            @error('photo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>

        {{-- Confirm Password --}}
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input id="password_confirmation" type="password" class="form-control"
                       name="password_confirmation" required autocomplete="new-password"
                       placeholder="Repite la contraseña">
            </div>
        </div>

        <button type="submit" class="btn btn-auth">
            <i class="bi bi-person-plus me-2"></i>Crear Cuenta
        </button>

        <div class="divider"><span>o</span></div>

        <div class="text-center">
            <span style="color:#64748b;font-size:.85rem;">¿Ya tienes cuenta?</span>
            <a href="{{ route('login') }}" class="auth-link ms-1">Inicia sesión</a>
        </div>
    </form>
</div>
@endsection
