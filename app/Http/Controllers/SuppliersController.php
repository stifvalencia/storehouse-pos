<?php

namespace App\Http\Controllers;

use App\Models\suppliers;
use Illuminate\Http\Request;

class SuppliersController extends Controller
{
    public function index()
    {
        $suppliers = suppliers::all();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'company_email' => 'required|email',
            'phone' => 'required',
            'company_phone' => 'required',
            'product' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'company' => 'required',
        ]);

        $supplier = new suppliers();

        $supplier->name = $request->name;
        $supplier->email = $request->email;
        $supplier->company_email = $request->company_email;
        $supplier->phone = $request->phone;
        $supplier->company_phone = $request->company_phone;
        $supplier->product = $request->product;
        $supplier->company = $request->company;

        if ($request->hasFile('photo')) {
            $supplier->photo = $request->file('photo')->store('suppliers', 'public');
        }

        $supplier->save();

        return redirect()->route('suppliers.index')
            ->with('success', 'Proveedor creado correctamente');
    }

    public function show(suppliers $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(suppliers $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, suppliers $supplier)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'company_email' => 'required|email',
            'phone' => 'required',
            'company_phone' => 'required',
            'product' => 'required',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'company' => 'required',
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('suppliers', 'public');
        }

        $supplier->update($data);

        return redirect()->route('suppliers.index')
            ->with('success', 'Proveedor actualizado correctamente');
    }

    public function destroy(suppliers $supplier)
    {
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Proveedor eliminado correctamente');
    }
}