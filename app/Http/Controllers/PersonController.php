<?php

namespace App\Http\Controllers;

use App\Models\persons;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function index()
    {
        $persons = persons::latest()->get();
        return view('persons.index', compact('persons'));
    }

    public function create()
    {
        return view('persons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'last_name' => 'required|max:255',
            'age' => 'required|integer',
            'email' => 'required|email|unique:persons,email',
            'phone' => 'required|max:20',
        ]);

        persons::create($request->all());

        return redirect()->route('persons.index')
            ->with('success', 'Persona creada correctamente.');
    }

    public function show(persons $person)
    {
        return view('persons.show', compact('person'));
    }

    public function edit(persons $person)
    {
        return view('persons.edit', compact('person'));
    }

    public function update(Request $request, persons $person)
    {
        $request->validate([
            'last_name' => 'required|max:255',
            'age' => 'required|integer',
            'email' => 'required|email|unique:persons,email,' . $person->id,
            'phone' => 'required|max:20',
        ]);

        $person->update($request->all());

        return redirect()->route('persons.index')
            ->with('success', 'Persona actualizada correctamente.');
    }

    public function destroy(persons $person)
    {
        $person->delete();

        return redirect()->route('persons.index')
            ->with('success', 'Persona eliminada correctamente.');
    }
}