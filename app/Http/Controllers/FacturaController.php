<?php

namespace App\Http\Controllers;

use App\Models\Factura;
use App\Models\FacturaDetalle;
use App\Models\NotaCredito;
use App\Models\NotaCreditoDetalle;
use App\Models\products;
use App\Models\Venta;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class FacturaController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $facturas = Factura::with(['customer', 'venta', 'detalles.product', 'notasCredito', 'company'])
            ->when(!$user->isAdmin() && $user->company_id, fn($q) => $q->where('company_id', $user->company_id))
            ->latest()
            ->paginate(25);

        return view('facturas.index', compact('facturas'));
    }

    public function generarDesdeVenta(Venta $venta)
    {
        $venta->load(['customer', 'detalles.product']);

        $facturaExistente = Factura::where('venta_id', $venta->id)->first();

        if ($facturaExistente) {
            return redirect()
                ->route('facturas.index')
                ->with('error', 'Esta venta ya tiene una factura generada.');
        }

        if ($venta->estado !== 'pagada') {
            return redirect()
                ->route('facturas.index')
                ->with('error', 'Solo se pueden facturar ventas pagadas.');
        }

        $factura = null;
        DB::transaction(function () use ($venta, &$factura) {
            $firstDetail = $venta->detalles->first();
            $companyId = $firstDetail?->product?->company_id;

            $factura = Factura::create([
                'venta_id' => $venta->id,
                'customer_id' => $venta->customer_id,
                'company_id' => $companyId,
                'numero_factura' => $this->generarNumeroFactura(),
                'subtotal' => $venta->subtotal,
                'total' => $venta->total,
                'estado' => 'emitida',
                'fecha_emision' => now()->toDateString(),
            ]);

            foreach ($venta->detalles as $detalle) {
                FacturaDetalle::create([
                    'factura_id' => $factura->id,
                    'product_id' => $detalle->product_id,
                    'cantidad' => $detalle->cantidad,
                    'precio_unitario' => $detalle->precio_unitario,
                    'subtotal' => $detalle->subtotal,
                ]);
            }
        });

        // Si viene del punto de venta, redirigir allí con la factura reciente para imprimir en el lugar
        if (str_contains(url()->previous(), 'caja')) {
            return redirect()
                ->route('caja.index')
                ->with('success', 'Factura generada correctamente.')
                ->with('factura_id', $factura->id);
        }

        return redirect()
            ->route('facturas.index')
            ->with('success', 'Factura generada correctamente.');
    }

    public function anular(Request $request, Factura $factura)
    {
        $request->validate([
            'motivo_anulacion' => ['required', 'string', 'max:500'],
        ]);

        if ($factura->estado === 'anulada') {
            return redirect()
                ->route('facturas.index')
                ->with('error', 'Esta factura ya fue anulada.');
        }

        $factura->load('detalles.product');

        DB::transaction(function () use ($factura, $request) {
            $notaCredito = NotaCredito::create([
                'factura_id' => $factura->id,
                'numero_nota_credito' => $this->generarNumeroNotaCredito(),
                'subtotal' => $factura->subtotal,
                'total' => $factura->total,
                'motivo' => $request->motivo_anulacion,
                'fecha' => now()->toDateString(),
            ]);

            foreach ($factura->detalles as $detalle) {
                NotaCreditoDetalle::create([
                    'nota_credito_id' => $notaCredito->id,
                    'product_id' => $detalle->product_id,
                    'cantidad' => $detalle->cantidad,
                    'precio_unitario' => $detalle->precio_unitario,
                    'subtotal' => $detalle->subtotal,
                ]);

                products::where('id', $detalle->product_id)
                    ->increment('stock', $detalle->cantidad);
            }

            $factura->update([
                'estado' => 'anulada',
                'fecha_anulacion' => now()->toDateString(),
                'motivo_anulacion' => $request->motivo_anulacion,
            ]);

            $factura->venta()->update([
                'estado' => 'anulada',
            ]);
        });

        return redirect()
            ->route('facturas.index')
            ->with('success', 'Factura anulada, nota crédito generada e inventario reintegrado correctamente.');
    }

    public function show(Factura $factura)
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || !$user->company_id || (int) $user->company_id === (int) $factura->company_id, 403, 'No tienes acceso a esta factura.');

        $factura->load(['customer', 'venta', 'detalles.product', 'notasCredito', 'company']);

        $barcodeGenerator = new \Picqer\Barcode\BarcodeGeneratorSVG();

        $factura->barcode_data = 'data:image/svg+xml;base64,' . base64_encode(
            $barcodeGenerator->getBarcode($factura->numero_factura, $barcodeGenerator::TYPE_CODE_128, 2, 50)
        );

        foreach ($factura->detalles as $detalle) {
            $prodCode = $detalle->product?->barcode
                ?? 'SH-' . str_pad($detalle->product_id ?? 0, 6, '0', STR_PAD_LEFT);
            $tipo = $this->esEan13Valido($prodCode) ? $barcodeGenerator::TYPE_EAN_13 : $barcodeGenerator::TYPE_CODE_128;
            $detalle->barcode_data = 'data:image/svg+xml;base64,' . base64_encode(
                $barcodeGenerator->getBarcode($prodCode, $tipo, 2, 50)
            );
        }

        // QR → factura virtual pública (validez 30 días)
        $publicUrl = URL::temporarySignedRoute(
            'facturas.publico',
            now()->addDays(30),
            ['factura' => $factura->id]
        );
        $qrRenderer = new ImageRenderer(
            new RendererStyle(320, 2),
            new SvgImageBackEnd()
        );
        $factura->qr_data = 'data:image/svg+xml;base64,' . base64_encode(
            (new Writer($qrRenderer))->writeString($publicUrl)
        );

        return view('facturas.show', compact('factura'));
    }

    public function publico(Request $request, Factura $factura)
    {
        if (!$request->hasValidSignature()) {
            abort(403, 'El enlace de la factura no es válido o ha expirado.');
        }

        $factura->load(['customer', 'venta', 'detalles.product', 'notasCredito', 'company']);

        return view('facturas.publica', compact('factura'));
    }

    public function apiBuscar($codigo)
    {
        $factura = Factura::with(['customer', 'venta', 'detalles.product', 'company'])
            ->where('numero_factura', strtoupper(trim($codigo)))
            ->first();

        if (!$factura) {
            return response()->json(['error' => 'Factura no encontrada'], 404);
        }

        return response()->json([
            'id'             => $factura->id,
            'numero_factura' => $factura->numero_factura,
            'estado'         => $factura->estado,
            'fecha_emision'  => $factura->fecha_emision->format('d/m/Y'),
            'hora'           => $factura->created_at->setTimezone('America/Bogota')->format('h:i A'),
            'metodo_pago'    => ucfirst($factura->venta?->metodo_pago ?? '—'),
            'cliente'        => $factura->customer?->name ?? 'Consumidor Final',
            'documento'      => $factura->customer?->document ?? '—',
            'total'          => number_format($factura->total, 0, ',', '.'),
            'subtotal'       => number_format($factura->subtotal, 0, ',', '.'),
            'total_items'    => $factura->detalles->sum('cantidad'),
            'productos'      => $factura->detalles->map(function ($d) {
                return $d->product?->name . ' x' . $d->cantidad;
            })->toArray(),
            'show_url'       => route('facturas.show', $factura->id),
        ]);
    }

    public function buscarPorCodigo($codigo)
    {
        $factura = Factura::where('numero_factura', strtoupper(trim($codigo)))->first();

        if (!$factura) {
            return redirect()
                ->route('facturas.index')
                ->with('error', "Factura no encontrada: {$codigo}");
        }

        return redirect()->route('facturas.show', $factura->id);
    }

    public function notasCredito()
    {
        $notasCredito = NotaCredito::with(['factura.customer', 'detalles.product'])
            ->latest()
            ->get();

        return view('notas_credito.index', compact('notasCredito'));
    }

    private function esEan13Valido(string $code): bool
    {
        if (!preg_match('/^\d{13}$/', $code)) {
            return false;
        }
        $sum = 0;
        for ($i = 0; $i < 12; $i++) {
            $sum += ($i % 2 === 1) ? (int)$code[$i] * 3 : (int)$code[$i];
        }
        return (int)$code[12] === (10 - ($sum % 10)) % 10;
    }

    private function generarNumeroFactura(): string
    {
        $ultimaFactura = Factura::latest('id')->first();
        $siguiente = $ultimaFactura ? $ultimaFactura->id + 1 : 1;

        return 'FAC-' . str_pad($siguiente, 6, '0', STR_PAD_LEFT);
    }

    private function generarNumeroNotaCredito(): string
    {
        $ultimaNota = NotaCredito::latest('id')->first();
        $siguiente = $ultimaNota ? $ultimaNota->id + 1 : 1;

        return 'NC-' . str_pad($siguiente, 6, '0', STR_PAD_LEFT);
    }
}
