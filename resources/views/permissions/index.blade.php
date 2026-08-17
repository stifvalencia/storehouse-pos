@extends('layout')

@section('title', 'Permisos — Storehouse')

@push('styles')
<style>
    .permission-card {
        transition: all .2s;
    }
    .permission-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,.1);
    }
    .group-header {
        background: linear-gradient(135deg, var(--accent), var(--accent-light));
        color: white;
        border-radius: 8px 8px 0 0;
    }
</style>
@endpush

@section('content')
<div class="fade-in-up">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-0" style="font-size:1.5rem;">Gestión de Permisos</h1>
            <p class="text-secondary mb-0" style="font-size:.85rem;">Administra los permisos del sistema</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.permissions.matrix') }}" class="btn btn-warning text-dark fw-bold">
                <i class="bi bi-people-gear me-1"></i> Matriz de Roles (Trabajadores)
            </a>
            <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Nuevo Permiso
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @forelse($permissions as $group => $perms)
        <div class="card shadow-sm mb-4 permission-card">
            <div class="card-header group-header py-2">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-tag-fill me-2"></i> {{ ucfirst($group) }} 
                    <span class="badge bg-light text-dark ms-2">{{ $perms->count() }}</span>
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 40%;">Nombre (Clave)</th>
                                <th style="width: 30%;">Etiqueta</th>
                                <th>Descripción</th>
                                <th style="width: 120px;" class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($perms as $perm)
                            <tr>
                                <td class="fw-medium font-monospace small">{{ $perm->name }}</td>
                                <td>{{ $perm->label }}</td>
                                <td class="text-secondary small">{{ $perm->description ?? '—' }}</td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.permissions.edit', $perm) }}" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.permissions.destroy', $perm) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar el permiso {{ $perm->label }}?');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5">
            <i class="bi bi-shield-lock fs-1 text-secondary opacity-25 mb-3 d-block"></i>
            <p class="text-secondary">No hay permisos creados.</p>
            <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary mt-2">
                <i class="bi bi-plus-circle me-1"></i> Crear primer permiso
            </a>
        </div>
    @endforelse
</div>
@endsection