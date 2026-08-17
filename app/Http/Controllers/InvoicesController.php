<?php

namespace App\Http\Controllers;

use App\Models\invoices;
use Illuminate\Http\Request;

class InvoicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $invoices = invoices::all();
        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('invoices.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'description' => 'required',
            'amount' => 'required',
            'price' => 'required',
            'customer' => 'required',
            'date' => 'required',
            'state' => 'required',
        ]);

        $invoice = invoices::create($request->all());
        return redirect()->route('invoices.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(invoices $invoice)
    {
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(invoices $invoice)
    {
        return view('invoices.edit', compact('invoice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, invoices $invoice)
    {
        $request->validate([
            'description' => 'required',
            'amount' => 'required',
            'price' => 'required',
            'customer' => 'required',
            'date' => 'required',
            'state' => 'required',
        ]);

        $invoice->update($request->all());
        return redirect()->route('invoices.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(invoices $invoice)
    {
        $invoice->delete();
        return redirect()->route('invoices.index');
    }
}
