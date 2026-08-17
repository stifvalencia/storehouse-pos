@extends('layout')

@section('title', 'Editar Producto')

@section('content')

<div class="card shadow-sm"><div class="card-header bg-primary text-white"><h3 class="mb-0">Editar Producto</h3></div><div class="card-body">

<form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3"><input class="form-control" type="text" name="name" value="{{ $product->name }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="category" value="{{ $product->category }}"></div>

    <!-- Selector de Compañía con buscador y desplegable -->
    @if(auth()->user()->isAdmin())
    <div class="mb-3 position-relative">
        <label class="form-label fw-semibold text-secondary">Compañía asociada</label>
        <input type="text" id="company_search" class="form-control" placeholder="🔍 Escribe para buscar una compañía o despliega la lista..." autocomplete="off" value="{{ old('company_name', $product->company?->name) }}">
        <input type="hidden" name="company_id" id="company_id" value="{{ old('company_id', $product->company_id) }}">
        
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
        <input type="text" class="form-control" value="{{ $product->company?->name ?? 'Sin empresa asignada' }}" disabled>
        <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
        <div class="form-text">Los productos se asignan automáticamente a tu empresa.</div>
    </div>
    @endif

    <div class="mb-3"><input class="form-control" type="number" name="price" value="{{ $product->price }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="cost" value="{{ $product->cost }}"></div>
    <div class="mb-3"><input class="form-control" type="number" name="stock" value="{{ $product->stock }}"></div>
    <div class="mb-3"><input class="form-control" type="text" name="supplier" value="{{ $product->supplier }}"></div>
    <div class="mb-3">
        <label class="form-label fw-semibold text-secondary">Código de barras</label>
        <input class="form-control" type="text" name="barcode" placeholder="Escanee o escriba el código de barras del producto" value="{{ old('barcode', $product->barcode) }}" autocomplete="off">
        <div class="form-text">Déjelo vacío para usar el código interno (SH-000001).</div>
    </div>
    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input class="form-control" type="file" accept="image/*" name="photo">
        @if($product->photo)
            <img src="{{ asset('storage/' . $product->photo) }}" width="100" class="mt-2">
        @endif
    </div>
    <div class="mb-3"><input class="form-control" type="text" name="unit_of_measurement" value="{{ $product->unit_of_measurement }}"></div>
    <button type="submit" class="btn btn-primary">Actualizar</button> <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancelar</a>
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