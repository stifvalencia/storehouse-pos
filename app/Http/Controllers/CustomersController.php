<?php

namespace App\Http\Controllers;

use App\Models\customers;
use Illuminate\Http\Request;

class CustomersController extends Controller
{
    /**
     * Muestra el listado de todos los clientes.
     */
    public function index()
    {
        $customers = customers::all();
        return view('customers.index', compact('customers'));
    }

    /**
     * Muestra el formulario de creación de un nuevo cliente.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Guarda un nuevo cliente en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'email'         => 'required|email',
            'document_type' => 'required',
            'document'      => 'required',
            'phone'         => 'required',
            'address'       => 'required',
            // La foto es opcional al crear
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quota'         => 'required',
        ]);

        $customer = new customers();

        $customer->name          = $request->name;
        $customer->email         = $request->email;
        $customer->document_type = $request->document_type;
        $customer->document      = $request->document;
        $customer->phone         = $request->phone;
        $customer->address       = $request->address;
        $customer->quota         = $request->quota;

        // Solo guardamos la foto si el usuario subió un archivo
        if ($request->hasFile('photo')) {
            $customer->photo = $request->file('photo')->store('customers', 'public');
        }

        $customer->save();

        return redirect()->route('customers.index')
            ->with('success', 'Cliente creado correctamente');
    }

    /**
     * Muestra los detalles de un cliente específico (solo lectura).
     *
     * CORRECCIÓN: el parámetro se llamaba $customers (plural), no coincidía
     * con el {customer} (singular) que genera Route::resource → 404.
     * Se renombra a $customer para que el Route Model Binding funcione.
     */
    public function show(customers $customer)
    {
        return view('customers.show', compact('customer'));
    }

    /**
     * Muestra el formulario para editar un cliente existente.
     *
     * CORRECCIÓN: mismo problema de Route Model Binding. $customers → $customer.
     */
    public function edit(customers $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Actualiza un cliente en la base de datos.
     *
     * CORRECCIÓN: $customers → $customer (Route Model Binding).
     * CORRECCIÓN: se usaba $request->all() que incluye el token CSRF y _method.
     * Ahora se actualizan solo los campos validados explícitamente.
     */
    public function update(Request $request, customers $customer)
    {
        $request->validate([
            'name'          => 'required',
            'email'         => 'required|email',
            'document_type' => 'required',
            'document'      => 'required',
            'phone'         => 'required',
            'address'       => 'required',
            // La foto es opcional en edición: no obligamos a re-subirla
            'photo'         => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'quota'         => 'required',
        ]);

        // Actualizamos solo los campos de texto directamente
        $customer->name          = $request->name;
        $customer->email         = $request->email;
        $customer->document_type = $request->document_type;
        $customer->document      = $request->document;
        $customer->phone         = $request->phone;
        $customer->address       = $request->address;
        $customer->quota         = $request->quota;

        // Solo reemplazamos la foto si el usuario subió una nueva
        if ($request->hasFile('photo')) {
            $customer->photo = $request->file('photo')->store('customers', 'public');
        }

        $customer->save();

        return redirect()->route('customers.index')
            ->with('success', 'Cliente actualizado correctamente');
    }

    /**
     * Elimina un cliente de la base de datos.
     *
     * CORRECCIÓN: $customers → $customer (Route Model Binding).
     */
    public function destroy(customers $customer)
    {
        $customer->delete();

        return redirect()->route('customers.index')
            ->with('success', 'Cliente eliminado correctamente');
    }
}
