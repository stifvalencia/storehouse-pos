<?php

namespace App\Http\Controllers;

use App\Models\customers;
use App\Models\Factura;
use App\Models\FacturaDetalle;
use App\Models\products;
use App\Models\Venta;
use App\Models\VentaDetalle;
use App\Models\CajaAperturaCierre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CajaController extends Controller
{
    public function index()
    {
        $clientes = customers::orderBy('name')->get();

        $productos = products::where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $ventasHoy = Venta::with(['customer', 'detalles.product', 'factura'])
            ->whereDate('fecha', now()->toDateString())
            ->latest()
            ->get();

        $totalVentasHoy = Venta::whereDate('fecha', now()->toDateString())
            ->where('estado', 'pagada')
            ->sum('total');

        $totalEfectivoHoy = Venta::whereDate('fecha', now()->toDateString())
            ->where('estado', 'pagada')
            ->where('metodo_pago', 'efectivo')
            ->sum('total');

        $totalTarjetaHoy = Venta::whereDate('fecha', now()->toDateString())
            ->where('estado', 'pagada')
            ->where('metodo_pago', 'tarjeta')
            ->sum('total');

        $cantidadVentasHoy = Venta::whereDate('fecha', now()->toDateString())
            ->where('estado', 'pagada')
            ->count();

        // Si viene de una venta recién guardada, cargamos la factura para el modal
        $facturaReciente = null;
        if (session('factura_id')) {
            $facturaReciente = Factura::find(session('factura_id'));
        }

        $cajaAbierta = CajaAperturaCierre::where('estado', 'abierta')->exists();
        $errorCaja = session('error_caja_cerrada');

        return view('caja.index', compact(
            'clientes',
            'productos',
            'ventasHoy',
            'totalVentasHoy',
            'totalEfectivoHoy',
            'totalTarjetaHoy',
            'cantidadVentasHoy',
            'facturaReciente',
            'cajaAbierta',
            'errorCaja'
        ));
    }

    public function store(Request $request)
    {
        $cajaAbierta = CajaAperturaCierre::where('estado', 'abierta')->exists();
        if (!$cajaAbierta) {
            return redirect()
                ->route('caja.index')
                ->with('error_caja_cerrada', 'No puedes registrar ventas porque no hay una caja abierta. Abre la caja primero para comenzar a operar.');
        }

        $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'nombre_cliente' => ['nullable', 'string', 'max:255'],
            'documento_cliente' => ['nullable', 'string', 'max:50'],
            'metodo_pago' => ['required', 'in:efectivo,transferencia,tarjeta,nequi,daviplata'],
            'dinero_recibido' => ['nullable', 'numeric', 'min:0'],
            'productos' => ['required', 'array', 'min:1'],
            'productos.*.product_id' => ['required', 'exists:products,id'],
            'productos.*.cantidad' => ['required', 'integer', 'min:1'],
        ]);

        $ventaCreada = null;

        DB::transaction(function () use ($request, &$ventaCreada) {
            $customerId = $request->customer_id;

            // Si no seleccionó un cliente existente pero escribió un nombre, crear uno nuevo
            if (!$customerId && $request->filled('nombre_cliente')) {
                $cliente = customers::create([
                    'name'          => $request->nombre_cliente,
                    'document'      => $request->documento_cliente ?? '',
                    'document_type' => 'CC',
                    'email'         => null,
                    'phone'         => null,
                    'address'       => null,
                    'photo'         => null,
                    'quota'         => '0',
                ]);

                $customerId = $cliente->id;
            }

            $items = collect($request->productos);
            $subtotalVenta = 0;
            $detallesCalculados = [];

            foreach ($items as $item) {
                $producto = products::lockForUpdate()->findOrFail($item['product_id']);
                $cantidad = (int) $item['cantidad'];

                $stockActual = (int) $producto->stock;
                if ($stockActual < $cantidad) {
                    throw ValidationException::withMessages([
                        'productos' => "No hay stock suficiente para el producto: {$producto->name}. Stock disponible: {$stockActual}",
                    ]);
                }

                $precioUnitario = (float) $producto->price;
                $subtotalProducto = $precioUnitario * $cantidad;
                $subtotalVenta += $subtotalProducto;

                $detallesCalculados[] = [
                    'producto' => $producto,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotalProducto,
                ];
            }

            $totalVenta = $subtotalVenta;
            $dineroRecibido = (float) ($request->dinero_recibido ?? 0);
            $cambio = 0;

            if ($request->metodo_pago === 'efectivo') {
                if ($dineroRecibido < $totalVenta) {
                    throw ValidationException::withMessages([
                        'dinero_recibido' => 'El dinero recibido no puede ser menor al total de la venta.',
                    ]);
                }

                $cambio = $dineroRecibido - $totalVenta;
            }

            if ($request->metodo_pago !== 'efectivo') {
                $dineroRecibido = $totalVenta;
                $cambio = 0;
            }

            $venta = Venta::create([
                'customer_id' => $customerId,
                'numero_venta' => 'V-' . now()->format('YmdHis'),
                'metodo_pago' => $request->metodo_pago,
                'subtotal' => $subtotalVenta,
                'total' => $totalVenta,
                'dinero_recibido' => $dineroRecibido,
                'cambio' => $cambio,
                'estado' => 'pagada',
                'fecha' => now()->toDateString(),
            ]);

            foreach ($detallesCalculados as $detalle) {
                VentaDetalle::create([
                    'venta_id' => $venta->id,
                    'product_id' => $detalle['producto']->id,
                    'cantidad' => $detalle['cantidad'],
                    'precio_unitario' => $detalle['precio_unitario'],
                    'subtotal' => $detalle['subtotal'],
                ]);

                $detalle['producto']->decrement('stock', $detalle['cantidad']);
            }

            // Capturamos la venta creada para usarla fuera del closure
            $ventaCreada = $venta;
        });

        // Generar factura automáticamente después de registrar la venta
        $facturaId = null;
        if ($ventaCreada && !Factura::where('venta_id', $ventaCreada->id)->exists()) {
            $ventaCreada->load('detalles.product');
            $firstDetail = $ventaCreada->detalles->first();
            $companyId   = $firstDetail?->product?->company_id;

            $factura = Factura::create([
                'venta_id'       => $ventaCreada->id,
                'customer_id'    => $ventaCreada->customer_id,
                'company_id'     => $companyId,
                'numero_factura' => $this->generarNumeroFactura(),
                'subtotal'       => $ventaCreada->subtotal,
                'total'          => $ventaCreada->total,
                'estado'         => 'emitida',
                'fecha_emision'  => now()->toDateString(),
            ]);

            foreach ($ventaCreada->detalles as $detalle) {
                FacturaDetalle::create([
                    'factura_id'      => $factura->id,
                    'product_id'      => $detalle->product_id,
                    'cantidad'        => $detalle->cantidad,
                    'precio_unitario' => $detalle->precio_unitario,
                    'subtotal'        => $detalle->subtotal,
                ]);
            }

            $facturaId = $factura->id;
        }

        return redirect()
            ->route('caja.index')
            ->with('success', 'Venta registrada correctamente.')
            ->with('factura_id', $facturaId);
    }

    private function generarNumeroFactura(): string
    {
        $ultimaFactura = Factura::latest('id')->first();
        $siguiente = $ultimaFactura ? $ultimaFactura->id + 1 : 1;
        return 'FAC-' . str_pad($siguiente, 6, '0', STR_PAD_LEFT);
    }
}
