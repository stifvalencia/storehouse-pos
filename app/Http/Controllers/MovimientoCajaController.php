<?php

namespace App\Http\Controllers;

use App\Models\MovimientoCaja;
use App\Models\Venta;
use Illuminate\Http\Request;

class MovimientoCajaController extends Controller
{
    public function index()
    {
        $fechaHoy = now()->toDateString();

        // Obtener todos los movimientos de hoy para mostrarlos (incluyendo anulados para auditoría)
        $movimientos = MovimientoCaja::whereDate('fecha', $fechaHoy)
            ->latest()
            ->get();

        // Las sumas solo consideran movimientos activos
        $entradasHoy = MovimientoCaja::whereDate('fecha', $fechaHoy)
            ->where('tipo', 'entrada')
            ->where('estado', 'activo')
            ->sum('valor');

        $salidasHoy = MovimientoCaja::whereDate('fecha', $fechaHoy)
            ->where('tipo', 'salida')
            ->where('estado', 'activo')
            ->sum('valor');

        $ventasHoy = Venta::whereDate('fecha', $fechaHoy)
            ->where('estado', 'pagada')
            ->sum('total');

        $saldoCaja = $ventasHoy + $entradasHoy - $salidasHoy;

        return view('movimientos_caja.index', compact(
            'movimientos',
            'entradasHoy',
            'salidasHoy',
            'ventasHoy',
            'saldoCaja'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipo' => ['required', 'in:entrada,salida'],
            'concepto' => ['required', 'string', 'max:255'],
            'categoria' => [
                'required',
                'in:aporte,prestamo,ajuste_caja,arriendo,servicios,transporte,compra_insumos,nomina,mantenimiento,otro'
            ],
            'valor' => ['required', 'numeric', 'min:1'],
            'metodo_pago' => ['nullable', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string'],
        ]);

        MovimientoCaja::create([
            'tipo' => $request->tipo,
            'concepto' => $request->concepto,
            'categoria' => $request->categoria,
            'valor' => $request->valor,
            'metodo_pago' => $request->metodo_pago,
            'descripcion' => $request->descripcion,
            'fecha' => now()->toDateString(),
            'estado' => 'activo',
        ]);

        return redirect()
            ->route('movimientos-caja.index')
            ->with('success', 'Movimiento registrado correctamente.');
    }

    public function anular(MovimientoCaja $movimiento)
    {
        $movimiento->update([
            'estado' => 'anulado',
        ]);

        return redirect()
            ->route('movimientos-caja.index')
            ->with('success', 'Movimiento anulado correctamente.');
    }
}
