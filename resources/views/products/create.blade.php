@extends('layout')

@section('title', 'Crear Producto')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Crear Producto</h3></div><div class="card-body">

<form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3"><input class="form-control" type="text" name="name" placeholder="Nombre" value="{{ old('name') }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="category" placeholder="Categoría" value="{{ old('category') }}"></div>
    
    <!-- Selector de Compañía con buscador y desplegable -->
    @if(auth()->user()->isAdmin())
    <div class="mb-3 position-relative">
        <label class="form-label fw-semibold text-secondary">Compañía asociada</label>
        <input type="text" id="company_search" class="form-control" placeholder="🔍 Escribe para buscar una compañía o despliega la lista..." autocomplete="off" value="{{ old('company_name') }}">
        <input type="hidden" name="company_id" id="company_id" value="{{ old('company_id') }}">
        
        <div id="company_dropdown" class="dropdown-menu w-100 shadow" style="display: none; max-height: 200px; overflow-y: auto; position: absolute; z-index: 1000; background: #fff; border: 1px solid #ced4da;">
            <button type="button" class="dropdown-item company-option text-muted" data-id="" data-name="">-- Sin compañía (Ninguna) --</button>
            @foreach($companies as $company)
                <button type="button" class="dropdown-item company-option" data-id="{{ $company->id }}" data-name="{{ $company->name }}">
                    {{ $company->name }} (NIT: {{ $company->nit }})
                </button>
            @endforeach
        </div>
    </div>
    @else
    <div class="mb-3">
        <label class="form-label fw-semibold text-secondary">Compañía asociada</label>
        <input type="text" class="form-control" value="{{ $companies->first()->name ?? 'Sin empresa asignada' }}" disabled>
        <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
        <div class="form-text">Los productos se asignan automáticamente a tu empresa.</div>
    </div>
    @endif

    <div class="mb-3"><input class="form-control" type="number" name="price" placeholder="Precio" value="{{ old('price') }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="cost" placeholder="Costo" value="{{ old('cost') }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="stock" placeholder="Stock" value="{{ old('stock') }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="supplier" placeholder="Proveedor" value="{{ old('supplier') }}"></div>
    <div class="mb-3">
        <label class="form-label fw-semibold text-secondary">Código de barras</label>
        <input class="form-control" type="text" name="barcode" placeholder="Escanee o escriba el código de barras del producto" value="{{ old('barcode') }}" autocomplete="off">
        <div class="form-text">Opción al: si lo deja vacío, el sistema usa un código interno (SH-000001).</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input class="form-control" type="file" accept="image/*" name="photo">
    </div>
    <div class="mb-3"><input class="form-control" type="text" name="unit_of_measurement" placeholder="Unidad de medida" value="{{ old('unit_of_measurement') }}"></div>

    <button type="submit" class="btn btn-primary">Guardar</button> <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

</div></div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('company_search');
    const dropdown = document.getElementById('company_dropdown');
    const hiddenInput = document.getElementById('company_id');
    const options = dropdown.querySelectorAll('.company-option');

    // Mostrar dropdown al hacer click o focus
    searchInput.addEventListener('focus', function() {
        dropdown.style.display = 'block';
    });

    // Cerrar al clickear fuera
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !dropdown.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    });

    // Buscar localmente al escribir
    searchInput.addEventListener('input', function() {
        const query = searchInput.value.toLowerCase().trim();
        options.forEach(option => {
            const name = option.getAttribute('data-name').toLowerCase();
            const id = option.getAttribute('data-id');
            if (name.includes(query) || id === "") {
                option.style.display = 'block';
            } else {
                option.style.display = 'none';
            }
        });
        dropdown.style.display = 'block';
    });

    // Seleccionar una opción
    options.forEach(option => {
        option.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            hiddenInput.value = id;
            searchInput.value = name ? name : '';
            dropdown.style.display = 'none';
        });
    });
});
</script>
@endpush
@endsection