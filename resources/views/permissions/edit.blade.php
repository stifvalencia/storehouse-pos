@extends('layout')

@section('title', 'Editar Permiso: {{ $permission->label }}')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0"><i class="bi bi-pencil me-2"></i>Editar Permiso</h3>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.permissions.update', $permission) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label fw-bold">Nombre (clave única) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $permission->name) }}" required placeholder="ej: products.create, invoices.view, users.delete">
                            <div class="form-text">Solo letras, números, puntos y guiones. Formato: <code>modulo.accion</code></div>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="label" class="form-label fw-bold">Etiqueta visible <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('label') is-invalid @enderror" id="label" name="label" value="{{ old('label', $permission->label) }}" required placeholder="ej: Crear productos, Ver facturas, Eliminar usuarios">
                            @error('label')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="group" class="form-label fw-bold">Grupo/Categoría <span class="text-danger">*</span></label>
                            <select class="form-select @error('group') is-invalid @enderror" id="group" name="group" required>
                                @foreach($groups as $g)
                                    <option value="{{ $g }}" {{ old('group', $permission->group) === $g ? 'selected' : '' }}>{{ ucfirst($g) }}</option>
                                @endforeach
                                <option value="nuevo" {{ old('group') === 'nuevo' ? 'selected' : '' }}>+ Crear nuevo grupo...</option>
                            </select>
                            <div id="newGroupField" class="mt-2 {{ old('group', $permission->group) !== 'nuevo' ? 'd-none' : '' }}">
                                <input type="text" class="form-control" id="new_group" name="new_group" placeholder="Nombre del nuevo grupo" value="{{ old('new_group') }}">
                            </div>
                            @error('group')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label fw-bold">Descripción</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" placeholder="Descripción opcional del permiso">{{ old('description', $permission->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> Guardar cambios
                            </button>
                            <a href="{{ route('admin.permissions.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('group').addEventListener('change', function() {
    const newGroupField = document.getElementById('newGroupField');
    if (this.value === 'nuevo') {
        newGroupField.classList.remove('d-none');
        newGroupField.querySelector('input').required = true;
    } else {
        newGroupField.classList.add('d-none');
        newGroupField.querySelector('input').required = false;
    }
});
</script>
@endpush