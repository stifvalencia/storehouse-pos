@extends('layout')

@section('title', 'Matriz de Permisos — Trabajadores')

@push('styles')
<style>
    .matrix-table {
        font-size: 12px;
    }
    .matrix-table th.perm-col {
        writing-mode: vertical-rl;
        text-orientation: mixed;
        min-width: 44px;
        max-width: 44px;
        height: 120px;
        vertical-align: bottom;
        padding: 4px 2px;
        font-size: 10px;
        font-weight: 600;
        position: sticky;
        top: 0;
        z-index: 10;
        background: #f8f9fa;
        border-right: 1px solid #dee2e6;
    }
    .matrix-table th.perm-col .perm-name {
        transform: rotate(180deg);
        white-space: nowrap;
        display: inline-block;
    }
    .matrix-table th.user-col {
        position: sticky;
        left: 0;
        z-index: 20;
        background: white;
        min-width: 180px;
    }
    .matrix-table td.perm-cell {
        width: 44px;
        text-align: center;
        vertical-align: middle;
    }
    .matrix-table td.user-cell {
        position: sticky;
        left: 0;
        z-index: 15;
        background: white;
        font-weight: 600;
    }
    .matrix-table .form-check-input {
        width: 1.1rem;
        height: 1.1rem;
        margin: 0;
        cursor: pointer;
    }
    .matrix-table .form-check-input:checked {
        background-color: var(--accent);
        border-color: var(--accent);
    }
    .group-header-row td {
        background: linear-gradient(135deg, var(--accent), var(--accent-light)) !important;
        color: white !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 11px;
        letter-spacing: 0.5px;
    }
    .group-header-row td:first-child {
        background: #343a40 !important;
    }
    .user-badge {
        font-size: 10px;
        padding: 2px 6px;
    }
    .sticky-col {
        position: sticky;
        left: 0;
        background: white;
        z-index: 5;
        box-shadow: 2px 0 5px -2px rgba(0,0,0,.1);
    }
    @media (max-width: 991px) {
        .matrix-container {
            overflow-x: auto;
        }
    }
</style>
@endpush

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Matriz de Permisos — <span class="text-warning">Trabajadores</span></h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Marca/desmarca los checkboxes para asignar o quitar permisos a cada usuario. <strong>Admin</strong> tiene todos los permisos por defecto y no aparece en esta tabla.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Volver a lista
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.permissions.bulkUpdate') }}" id="matrixForm">
        @csrf

        <div class="card shadow-sm matrix-container">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 matrix-table">
                        <thead class="bg-light">
                            <tr>
                                <th class="user-col sticky-col" style="width: 200px;">Usuario / Permiso</th>
                                @foreach($permissions as $group => $perms)
                                    @foreach($perms as $perm)
                                        <th class="perm-col text-center" title="{{ $perm->description ?? $perm->label }}">
                                            <span class="perm-name">{{ $perm->label }}</span>
                                        </th>
                                    @endforeach
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr class="{{ $user->isAdmin() ? 'table-light' : '' }}">
                                    <td class="user-cell sticky-col">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge rounded-pill user-badge" style="background: var(--bs-{{ $user->role_badge }});">
                                                {{ $user->role_display }}
                                            </span>
                                            <span>{{ $user->name }}</span>
                                            @if($user->isAdmin())
                                                <small class="text-muted">(Todos)</small>
                                            @endif
                                        </div>
                                    </td>
                                    @foreach($permissions as $group => $perms)
                                        @foreach($perms as $perm)
                                            <td class="perm-cell">
                                                <div class="form-check d-flex justify-content-center">
                                                    <input class="form-check-input"
                                                           type="checkbox"
                                                           name="users[{{ $user->id }}][]"
                                                           value="{{ $perm->name }}"
                                                           {{ in_array($perm->name, $userPermissions[$user->id] ?? []) ? 'checked' : '' }}
                                                           {{ $user->isAdmin() ? 'disabled' : '' }}>
                                                </div>
                                            </td>
                                        @endforeach
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-top d-flex justify-content-end gap-2 p-3 sticky-bottom" style="position: sticky; bottom: 0; z-index: 100;">
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle me-1"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-warning text-dark fw-bold px-4" id="saveMatrixBtn">
                    <i class="bi bi-save me-1"></i> Guardar cambios
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    let hasChanges = false;
    const form = document.getElementById('matrixForm');
    const saveBtn = document.getElementById('saveMatrixBtn');

    form.querySelectorAll('input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', () => {
            hasChanges = true;
            saveBtn.innerHTML = '<i class="bi bi-save me-1"></i> Guardar cambios *';
            saveBtn.classList.remove('btn-warning');
            saveBtn.classList.add('btn-danger');
        });
    });

    form.addEventListener('submit', (e) => {
        if (!hasChanges) {
            e.preventDefault();
            alert('No hay cambios para guardar.');
        }
    });

    document.querySelectorAll('input[type="checkbox"]').forEach(cb => {
        cb.title = cb.checked ? 'Click para QUITAR permiso' : 'Click para DAR permiso';
        cb.addEventListener('change', function() {
            this.title = this.checked ? 'Click para QUITAR permiso' : 'Click para DAR permiso';
        });
    });
</script>
@endpush