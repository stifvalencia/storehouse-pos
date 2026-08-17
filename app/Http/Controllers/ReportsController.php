<?php

namespace App\Http\Controllers;

use App\Models\reports;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    /**
     * Muestra el listado de todos los reportes.
     */
    public function index()
    {
        $reports = reports::all();
        return view('reports.index', compact('reports'));
    }

    /**
     * Muestra el formulario para crear un nuevo reporte.
     */
    public function create()
    {
        return view('reports.create');
    }

    /**
     * Guarda un nuevo reporte en la base de datos.
     */
    public function store(Request $request)
    {
        $request->validate([
            'type'    => 'required',
            'amount'  => 'required',
            'total'   => 'required',
            'date'    => 'required',
            'state'   => 'required',
            'invoice' => 'required',
            'cashier' => 'required',
        ]);

        reports::create($request->only(['type', 'amount', 'total', 'date', 'state', 'invoice', 'cashier']));

        return redirect()->route('reports.index')
            ->with('success', 'Reporte creado exitosamente');
    }

    /**
     * Muestra los detalles de un reporte específico (solo lectura).
     */
    public function show(reports $report)
    {
        return view('reports.show', compact('report'));
    }

    /**
     * Muestra el formulario para editar un reporte existente.
     */
    public function edit(reports $report)
    {
        return view('reports.edit', compact('report'));
    }

    /**
     * Actualiza un reporte en la base de datos.
     *
     * CORRECCIÓN: el parámetro se llamaba $reports (plural), no coincidía
     * con el {report} (singular) que genera Route::resource → 404.
     * Se renombra a $report para que el Route Model Binding funcione.
     */
    public function update(Request $request, reports $report)
    {
        $request->validate([
            'type'    => 'required',
            'amount'  => 'required',
            'total'   => 'required',
            'date'    => 'required',
            'state'   => 'required',
            'invoice' => 'required',
            'cashier' => 'required',
        ]);

        $report->update($request->only(['type', 'amount', 'total', 'date', 'state', 'invoice', 'cashier']));

        return redirect()->route('reports.index')
            ->with('success', 'Reporte actualizado exitosamente');
    }

    /**
     * Elimina un reporte de la base de datos.
     *
     * CORRECCIÓN: $reports → $report (Route Model Binding).
     */
    public function destroy(reports $report)
    {
        $report->delete();

        return redirect()->route('reports.index')
            ->with('success', 'Reporte eliminado exitosamente');
    }
}
