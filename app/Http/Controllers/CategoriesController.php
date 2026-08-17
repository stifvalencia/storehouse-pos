<?php

namespace App\Http\Controllers;

// Importamos el modelo categories para interactuar con la tabla de la base de datos
use App\Models\categories;
// Importamos Request para manejar los datos enviados desde los formularios
use Illuminate\Http\Request;

// El controlador maneja todo el CRUD (Crear, Leer, Actualizar, Eliminar) de categorías
class CategoriesController extends Controller
{
    /**
     * Muestra el listado de todas las categorías.
     * CORRECCIÓN: antes se pasaba compact('category') que no ex    istía,
     * provocando un error. Se corrige a compact('categories').
     */
    public function index()
    {
        // Obtenemos todos los registros de la tabla categories
        $categories = categories::all();
        // CORRECCIÓN CLAVE: se usaba compact('category') pero la variable
        // declarada arriba es $categories (plural). Eso causaba el error fatal.
        return view('categories.index', compact('categories'));
    }

    /**
     * Muestra el formulario para crear una nueva categoría.
     */
    public function create()
    {
        // Solo retorna la vista del formulario de creación
        return view('categories.create');
    }

    /**
     * Guarda en la base de datos una nueva categoría recibida desde el formulario.
     */
    public function store(Request $request)
    {
        // Validamos que los campos 'name' y 'state' sean obligatorios
        $validatedData = $request->validate([
            'name'  => 'required',
            'state' => 'required',
        ]);
        // Creamos el registro usando asignación masiva (los campos están en $fillable del modelo)
        categories::create($validatedData);
        // Redirigimos al listado tras guardar
        return redirect()->route('categories.index');
    }

    /**
     * Muestra los detalles de una categoría específica (vista de solo lectura).
     * Laravel resuelve automáticamente el modelo por su ID gracias al Route Model Binding.
     */
    public function show(categories $category)
    {
        // Pasamos la categoría encontrada a la vista show
        return view('categories.show', compact('category'));
    }

    /**
     * Muestra el formulario para editar una categoría existente.
     */
    public function edit(categories $category)
    {
        // Pasamos la categoría a la vista para pre-llenar el formulario
        return view('categories.edit', compact('category'));
    }

    /**
     * Actualiza en la base de datos una categoría existente.
     *
     * CORRECCIÓN: el parámetro se llamaba $categories (plural) pero Route::resource
     * genera la ruta con el parámetro {category} (singular).
     * El Route Model Binding de Laravel conecta el nombre del parámetro en la URL
     * con el nombre del argumento en el método. Si no coinciden → 404.
     * Se renombra a $category para que Laravel pueda resolver el modelo.
     */
    public function update(Request $request, categories $category)
    {
        // Validamos los campos antes de actualizar
        $validatedData = $request->validate([
            'name'  => 'required',
            'state' => 'required',
        ]);
        // Actualizamos solo los campos validados con el modelo correctamente resuelto
        $category->update($validatedData);
        // Redirigimos al listado tras actualizar
        return redirect()->route('categories.index');
    }

    /**
     * Elimina una categoría de la base de datos.
     *
     * CORRECCIÓN: mismo problema que update(). El parámetro $categories (plural)
     * no coincidía con el {category} (singular) que genera Route::resource.
     * Por eso Laravel no encontraba el registro y el delete no hacía nada / daba 404.
     * Se renombra a $category para que el Route Model Binding funcione correctamente.
     */
    public function destroy(categories $category)
    {
        // Borramos el registro de la base de datos correctamente resuelto
        $category->delete();
        // Redirigimos al listado tras eliminar
        return redirect()->route('categories.index');
    }
}
