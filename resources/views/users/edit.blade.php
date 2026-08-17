@extends('layout')

@section('title', 'Editar usuario')

@push('styles')
<style>
    .role-card {
        cursor: pointer;
        border: 2px solid #e5e7eb;
        border-radius: 14px;
        padding: 14px 12px;
        text-align: center;
        transition: all .18s ease;
        background: #fff;
        height: 100%;
        position: relative;
        user-select: none;
    }
    .role-card:hover { border-color: var(--accent, #0d6efd); transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,.08); }
    .role-card .rc-icon {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 20px;
        color: #fff;
        margin-bottom: 8px;
    }
    .role-card .rc-name { font-weight: 800; font-size: .95rem; }
    .role-card .rc-desc { font-size: .75rem; color: #6b7280; margin-top: 2px; line-height: 1.35; }
    .role-card.selected { border-color: var(--accent, #0d6efd); box-shadow: 0 0 0 3px rgba(13,110,253,.15); }
    .role-card.selected .rc-check {
        opacity: 1;
        transform: scale(1);
    }
    .role-card .rc-check {
        position: absolute; top: -8px; right: -8px;
        width: 22px; height: 22px;
        border-radius: 50%;
        background: var(--accent, #0d6efd);
        color: #fff; font-size: 13px;
        display: flex; align-items: center; justify-content: center;
        opacity: 0; transform: scale(.5);
        transition: all .18s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,.25);
    }
    .role-card input { display: none; }
    .role-card.disabled { opacity: .55; pointer-events: none; }

    .perm-toggle {
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1.5px solid #e5e7eb;
        border-radius: 10px;
        padding: 9px 12px;
        background: #fff;
        cursor: pointer;
        transition: all .15s ease;
        height: 100%;
        user-select: none;
    }
    .perm-toggle:hover { border-color: var(--accent, #0d6efd); }
    .perm-toggle.on { border-color: var(--accent, #0d6efd); background: color-mix(in srgb, var(--accent, #0d6efd) 7%, #fff); }
    .perm-toggle input { display: none; }
    .perm-toggle .pt-check {
        width: 20px; height: 20px; flex: 0 0 20px;
        border-radius: 6px;
        border: 2px solid #cbd5e1;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; color: #fff;
        transition: all .15s ease;
    }
    .perm-toggle.on .pt-check { background: var(--accent, #0d6efd); border-color: var(--accent, #0d6efd); }
    .perm-toggle .pt-label { font-weight: 600; font-size: .82rem; line-height: 1.25; }
    .perm-toggle .pt-slug { display: block; font-size: .68rem; color: #9ca3af; font-weight: 500; }
    .group-title { display: flex; align-items: center; gap: 8px; }
    .group-title .badge-count { font-size: .68rem; font-weight: 700; }
    .select-all {
        font-size: .72rem; font-weight: 700;
        color: var(--accent, #0d6efd);
        cursor: pointer;
        border: none; background: none; padding: 0;
        text-decoration: underline dotted;
    }
</style>
@endpush

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Editar Usuario</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Actualiza datos, asigna el rol y da o quita permisos con un clic</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Volver
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Corrige los siguientes errores:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $isSelf = $user->id === auth()->id();
        $isAdminUser = $user->isAdmin();
        $userPermissionNames = $user->permissions->pluck('name')->toArray();
        $roles = [
            'admin' => ['icon' => 'bi-shield-lock', 'color' => '#dc3545', 'desc' => 'Acceso total a todo el sistema'],
            'cajero' => ['icon' => 'bi-cash-coin', 'color' => '#f59e0b', 'desc' => 'Punto de venta (POS) y facturación'],
            'empresa' => ['icon' => 'bi-building', 'color' => '#198754', 'desc' => 'Gestión de productos y empresa'],
            'usuario' => ['icon' => 'bi-person-badge', 'color' => '#0d6efd', 'desc' => 'Consulta y lectura de información'],
            'estudiante' => ['icon' => 'bi-mortarboard', 'color' => '#0dcaf0', 'desc' => 'Acceso limitado de aprendizaje'],
        ];
    @endphp

    <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data" id="userForm">
        @csrf
        @method('PUT')

        <div class="row g-3">
            {{-- ═══ DATOS BÁSICOS ═══ --}}
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Datos básicos</h6>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Nombre</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-bold">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>

                        <div class="mb-2">
                            <label for="photo" class="form-label fw-bold">Foto de perfil</label>
                            @if($user->photo)
                                <div class="d-flex align-items-center gap-3 mb-2">
                                    <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto actual" width="64" height="64" class="rounded-circle object-fit-cover border">
                                    <small class="text-secondary">Foto actual</small>
                                </div>
                            @endif
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <h6 class="fw-bold mb-2"><i class="bi bi-grid-1x2 me-2 text-primary"></i>Resumen de accesos</h6>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge rounded-pill" style="background: var(--bs-{{ $user->role_badge }}); font-size:.8rem;">
                                {{ $user->role_display }}
                            </span>
                            <span class="text-secondary" style="font-size:.85rem;">
                                <strong id="permCounter">{{ count($userPermissionNames) }}</strong> de {{ $permissions->flatten()->count() }} permisos asignados
                            </span>
                        </div>
                        <div class="progress" style="height:8px;">
                            <div class="progress-bar" id="permBar" style="width: {{ $isAdminUser ? 100 : round(count($userPermissionNames) / max(1, $permissions->flatten()->count()) * 100) }}%; background: var(--accent, #0d6efd);"></div>
                        </div>
                        @if($isAdminUser)
                            <div class="alert alert-warning p-2 mt-3 mb-0" style="font-size:.8rem;">
                                <i class="bi bi-shield-lock me-1"></i> El rol <strong>Administrador</strong> siempre tiene todos los permisos.
                            </div>
                        @endif
                        @if($isSelf)
                            <div class="alert alert-info p-2 mt-3 mb-0" style="font-size:.8rem;">
                                <i class="bi bi-info-circle me-1"></i> No puedes cambiar el rol de tu propia cuenta.
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card shadow-sm border-0">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <span class="text-secondary" style="font-size:.8rem;">
                            <i class="bi bi-magic me-1"></i> La matriz de permisos también está en <strong>Permisos → Matriz</strong>
                        </span>
                        <a href="{{ route('admin.permissions.matrix') }}" class="btn btn-sm btn-outline-warning">
                            <i class="bi bi-people-gear me-1"></i> Matriz
                        </a>
                    </div>
                </div>
            </div>

            {{-- ═══ ROL + PERMISOS ═══ --}}
            <div class="col-lg-7">
                {{-- Rol en tarjetas --}}
                <div class="card shadow-sm border-0 mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-person-vcard me-2 text-primary"></i>Rol del usuario</h6>
                            <small class="text-secondary" style="font-size:.75rem;">Haz clic en una tarjeta para seleccionar</small>
                        </div>

                        <div class="row g-2" id="roleCards">
                            @foreach($roles as $value => $meta)
                            <div class="col-6 col-md-4">
                                <label class="role-card {{ $isSelf ? 'disabled' : '' }} {{ old('role', $user->role) === $value ? 'selected' : '' }}" data-role="{{ $value }}">
                                    <input type="radio" name="role" value="{{ $value }}" {{ $isSelf ? 'disabled' : '' }} {{ old('role', $user->role) === $value ? 'checked' : '' }}>
                                    <span class="rc-check"><i class="bi bi-check-lg"></i></span>
                                    <span class="rc-icon" style="background: {{ $meta['color'] }};"><i class="bi {{ $meta['icon'] }}"></i></span>
                                    <div class="rc-name">{{ match($value) { 'admin' => 'Administrador', 'cajero' => 'Cajero', 'empresa' => 'Empresa', 'usuario' => 'Usuario', 'estudiante' => 'Estudiante' } }}</div>
                                    <div class="rc-desc">{{ $meta['desc'] }}</div>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Permisos --}}
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="fw-bold mb-0"><i class="bi bi-toggle2-on me-2 text-primary"></i>Permisos del usuario</h6>
                            <div class="d-flex align-items-center gap-3">
                                <small class="text-secondary" style="font-size:.75rem;">Marca o desmarca para dar/quitar permisos</small>
                            </div>
                        </div>
                        <p class="text-secondary mb-3" style="font-size:.8rem;">
                            Los permisos se asignan por usuario, no por rol. Si el usuario es <strong>Administrador</strong> no necesita permisos: los tiene todos.
                        </p>

                        @if($isAdminUser)
                            <div class="text-center py-4 text-secondary">
                                <i class="bi bi-shield-lock-check fs-1 opacity-25 d-block mb-2"></i>
                                El usuario <strong>{{ $user->name }}</strong> es Administrador y tiene acceso total.<br>
                                <span style="font-size:.8rem;">Si cambias su rol a otro, podrás asignarle permisos aquí.</span>
                            </div>
                        @else
                            @foreach($permissions as $group => $perms)
                            <div class="mb-3">
                                <div class="group-title mb-2">
                                    <i class="bi bi-folder2-open text-primary"></i>
                                    <strong class="text-uppercase" style="font-size:.8rem; letter-spacing:.5px;">{{ $group }}</strong>
                                    <span class="badge badge-count bg-light text-dark border" id="badge-{{ $group }}">{{ collect($userPermissionNames)->intersect($perms->pluck('name'))->count() }}/{{ $perms->count() }}</span>
                                    <button type="button" class="select-all" data-group="{{ $group }}">marcar todo</button>
                                    <button type="button" class="select-none ms-2 select-all" data-group="{{ $group }}" data-none="1">ninguno</button>
                                </div>
                                <div class="row g-2" data-group="{{ $group }}">
                                    @foreach($perms as $perm)
                                    <div class="col-6 col-xl-4">
                                        <label class="perm-toggle {{ in_array($perm->name, (array) old('permissions', $userPermissionNames)) ? 'on' : '' }}" data-perm="{{ $perm->name }}">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" {{ in_array($perm->name, (array) old('permissions', $userPermissionNames)) ? 'checked' : '' }}>
                                            <span class="pt-check"><i class="bi bi-check-lg"></i></span>
                                            <span>
                                                <span class="pt-label">{{ $perm->label }}</span>
                                                <span class="pt-slug">{{ $perm->name }}</span>
                                            </span>
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-lg flex-fill">
                        <i class="bi bi-save me-1"></i> Guardar cambios
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg">
                        <i class="bi bi-x-circle me-1"></i> Cancelar
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const roleCards = document.querySelectorAll('.role-card input[name="role"]');
    roleCards.forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.role-card').forEach(c => {
                c.classList.toggle('selected', c.dataset.role === radio.value);
            });
        });
    });

    const permInputs = document.querySelectorAll('input[name="permissions[]"]');
    const totalPerms = permInputs.length;
    const counter = document.getElementById('permCounter');
    const bar = document.getElementById('permBar');

    function updateCounter() {
        const checked = document.querySelectorAll('input[name="permissions[]"]:checked').length;
        if (counter) counter.textContent = checked;
        if (bar) bar.style.width = Math.round(checked / Math.max(1, totalPerms) * 100) + '%';

        permInputs.forEach(cb => {
            cb.closest('.perm-toggle').classList.toggle('on', cb.checked);
            const groupRow = cb.closest('[data-group]');
            if (groupRow) {
                const group = groupRow.dataset.group;
                const badge = document.getElementById('badge-' + group);
                if (badge) {
                    const total = groupRow.querySelectorAll('input').length;
                    const on = groupRow.querySelectorAll('input:checked').length;
                    badge.textContent = on + '/' + total;
                }
            }
        });
    }

    permInputs.forEach(cb => {
        cb.addEventListener('change', updateCounter);
    });

    document.querySelectorAll('.select-all').forEach(btn => {
        btn.addEventListener('click', () => {
            const group = btn.dataset.group;
            const none = btn.dataset.none === '1';
            document.querySelectorAll('[data-group="' + group + '"] input[name="permissions[]"]').forEach(cb => {
                cb.checked = !none;
            });
            updateCounter();
        });
    });
</script>
@endpush
