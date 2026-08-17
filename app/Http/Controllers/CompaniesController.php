<?php

namespace App\Http\Controllers;

use App\Models\companies;
use Illuminate\Http\Request;

class CompaniesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $companies = companies::all();
        } elseif ($user->company_id) {
            $companies = companies::where('id', $user->company_id)->get();
        } else {
            $companies = collect();
        }

        return view('companies.index', compact('companies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|max:255',
            'nit'     => 'required|max:255',
            'address' => 'required|max:255',
            'phone'   => 'required',
            'email'   => 'required|email|max:255',
            'city'    => 'required|max:255',
            'logo'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $company = new companies();
        $company->name    = $request->name;
        $company->nit     = $request->nit;
        $company->address = $request->address;
        $company->phone   = $request->phone;
        $company->email   = $request->email;
        $company->city    = $request->city;

        if ($request->hasFile('logo')) {
            $company->logo = $request->file('logo')->store('companies', 'public');
        }

        $company->save();

        return redirect()->route('companies.index')
            ->with('success', 'Empresa creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(companies $company)
    {
        abort_unless(auth()->user()->esDeEmpresa($company), 403, 'No tienes acceso a esta empresa.');
        return view('companies.show', compact('company'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(companies $company)
    {
        abort_unless(auth()->user()->esDeEmpresa($company), 403, 'No tienes acceso a esta empresa.');
        return view('companies.edit', compact('company'));
    }

    /**
     * Actualiza una empresa en la base de datos.
     *
     * CORRECCIÓN: el parámetro se llamaba $companies (plural), no coincidía
     * con el {company} (singular) que genera Route::resource → 404.
     * Se renombra a $company para que el Route Model Binding funcione.
     */
    public function update(Request $request, companies $company)
    {
        abort_unless(auth()->user()->esDeEmpresa($company), 403, 'No tienes acceso a esta empresa.');

        $request->validate([
            'name'    => 'required|max:255',
            'nit'     => 'required|max:255',
            'address' => 'required|max:255',
            'phone'   => 'required',
            'email'   => 'required|email|max:255',
            'city'    => 'required|max:255',
            'logo'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $company->name    = $request->name;
        $company->nit     = $request->nit;
        $company->address = $request->address;
        $company->phone   = $request->phone;
        $company->email   = $request->email;
        $company->city    = $request->city;

        if ($request->hasFile('logo')) {
            $company->logo = $request->file('logo')->store('companies', 'public');
        }

        $company->save();

        return redirect()->route('companies.index')
            ->with('success', 'Empresa actualizada correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(companies $company)
    {
        abort_unless(auth()->user()->esDeEmpresa($company), 403, 'No tienes acceso a esta empresa.');
        $company->delete();
        return redirect()->route('companies.index');
    }
}
