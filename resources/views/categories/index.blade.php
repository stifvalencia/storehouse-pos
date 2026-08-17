{{-- 
    VISTA: categories/index.blade.php
    PROPÓSITO: Muestra el listado completo de todas las categorías.
    NOTA: Esta vista estaba bien estructuralmente, pero fallaba porque el controlador
    le pasaba $category (singular) en vez de $categories (plural).
    Ese bug fue corregido en el controlador. Aquí solo se agregan comentarios.
--}}
@extends('layout')

{{-- Título de la pestaña del navegador --}}
@section('title', 'Categorías')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Categorías</h3>
        </div>
        <div class="card-body">

            {{-- Botón para ir al formulario de creación de una nueva categoría --}}
            @if(Auth::user()->isAdmin())
            <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">Crear Categoría</a>
            @endif

            {{-- Tabla que lista todas las categorías obtenidas desde el controlador --}}
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- 
                        Iteramos sobre la colección $categories enviada desde index() del controlador.
                        Cada $category representa un registro de la tabla categories.
                    --}}
                    @foreach ($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>{{ $category->name }}</td>
                            <td>{{ $category->state }}</td>
                            <td>
                                {{-- Botón para ver los detalles (solo lectura) --}}
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-info btn-sm">Ver</a>

                                @if(Auth::user()->isAdmin())
                                {{-- Botón para ir al formulario de edición --}}
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning btn-sm">Editar</a>

                                {{-- 
                                    Formulario de eliminación.
                                    Se usa un formulario POST porque HTML no soporta DELETE directamente.
                                    @method('DELETE') simula el método DELETE que espera el controlador.
                                --}}
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">
                                        Eliminar
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
@endsection