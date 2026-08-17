<?php

namespace App\Http\Controllers;

use App\Models\products;
use Illuminate\Http\Request;

class productsController extends Controller
{
    /**
     * Muestra el listado de todos los productos.
     */
    public function index()
    {
        $user = auth()->user();
        $products = products::when(!$user->isAdmin(), fn($q) => $q->where('company_id', $user->company_id))
            ->latest()
            ->get();
        return view('products.index', compact('products'));
    }

    /**
     * Muestra la página de etiquetas imprimibles con código de barras.
     */
    public function labels()
    {
        $user = auth()->user();
        $products = products::when(!$user->isAdmin(), fn($q) => $q->where('company_id', $user->company_id))
            ->orderBy('name')
            ->get();

        $barcodeGenerator = new \Picqer\Barcode\BarcodeGeneratorSVG();

        foreach ($products as $product) {
            $code = $product->barcode ?? 'SH-' . str_pad($product->id, 6, '0', STR_PAD_LEFT);
            $tipo = $this->esEan13Valido($code) ? $barcodeGenerator::TYPE_EAN_13 : $barcodeGenerator::TYPE_CODE_128;
            $product->label_barcode = 'data:image/svg+xml;base64,' . base64_encode(
                $barcodeGenerator->getBarcode($code, $tipo, 2, 50)
            );
            $product->label_code = $code;
        }

        return view('products.labels', compact('products'));
    }

    /**
     * Muestra el formulario para crear un nuevo producto.
     */
    public function create()
    {
        $user = auth()->user();
        $companies = $user->isAdmin()
            ? \App\Models\companies::orderBy('name')->get()
            : \App\Models\companies::where('id', $user->company_id)->get();
        return view('products.create', compact('companies'));
    }

    /**
     * Guarda un nuevo producto en la base de datos.
     *
     * CORRECCIÓN: antes se asignaba $request->photo directamente (texto plano).
     * Ahora se verifica si hay un archivo y se guarda correctamente en storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|max:255',
            'category'           => 'required|max:255',
            'price'              => 'required|numeric',
            'cost'               => 'required|numeric',
            'stock'              => 'required|integer',
            'supplier'           => 'required|max:255',
            'barcode'            => 'nullable|string|max:50|unique:products,barcode',
            // La foto es opcional al crear
            'photo'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'unit_of_measurement'=> 'required|max:255',
            'company_id'         => 'nullable|exists:companies,id',
        ]);

        $product = new products();
        $product->name                = $request->name;
        $product->category            = $request->category;
        $product->price               = $request->price;
        $product->cost                = $request->cost;
        $product->stock               = $request->stock;
        $product->supplier            = $request->supplier;
        $product->barcode             = $request->filled('barcode') ? trim($request->barcode) : null;
        $product->unit_of_measurement = $request->unit_of_measurement;
        $product->company_id          = auth()->user()->isAdmin() ? $request->company_id : auth()->user()->company_id;

        // CORRECCIÓN: solo guardamos la foto si el usuario subió un archivo real
        if ($request->hasFile('photo')) {
            $product->photo = $request->file('photo')->store('products', 'public');
        }

        $product->save();

        return redirect()->route('products.index')
            ->with('success', 'Producto creado correctamente');
    }

    /**
     * Muestra los detalles de un producto específico (solo lectura).
     */
    public function show(products $product)
    {
        abort_unless(auth()->user()->isAdmin() || !auth()->user()->company_id || (int) auth()->user()->company_id === (int) $product->company_id, 403, 'No tienes acceso a este producto.');
        return view('products.show', compact('product'));
    }

    /**
     * Muestra el formulario para editar un producto existente.
     *
     * CORRECCIÓN: el parámetro se llamaba $products (plural), no coincidía
     * con el {product} (singular) que genera Route::resource → 404.
     * Se renombra a $product y se actualiza el compact.
     */
    public function edit(products $product)
    {
        abort_unless(auth()->user()->isAdmin() || !auth()->user()->company_id || (int) auth()->user()->company_id === (int) $product->company_id, 403, 'No tienes acceso a este producto.');
        $user = auth()->user();
        $companies = $user->isAdmin()
            ? \App\Models\companies::orderBy('name')->get()
            : \App\Models\companies::where('id', $user->company_id)->get();
        return view('products.edit', compact('product', 'companies'));
    }

    /**
     * Actualiza un producto en la base de datos.
     *
     * CORRECCIÓN: $products → $product (Route Model Binding).
     * CORRECCIÓN: la foto era 'required' en update, lo que obligaba a re-subirla
     * siempre aunque no se quisiera cambiar. Ahora es 'nullable'.
     */
    public function update(Request $request, products $product)
    {
        abort_unless(auth()->user()->isAdmin() || auth()->user()->company_id === $product->company_id, 403, 'No tienes acceso a este producto.');

        $request->validate([
            'name'               => 'required|max:255',
            'category'           => 'required|max:255',
            'price'              => 'required|numeric',
            'cost'               => 'required|numeric',
            'stock'              => 'required|integer',
            'supplier'           => 'required|max:255',
            'barcode'            => 'nullable|string|max:50|unique:products,barcode,' . $product->id,
            // CORRECCIÓN: nullable — no obliga a re-subir la foto en cada edición
            'photo'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'unit_of_measurement'=> 'required|max:255',
            'company_id'         => 'nullable|exists:companies,id',
        ]);

        $product->name                = $request->name;
        $product->category            = $request->category;
        $product->price               = $request->price;
        $product->cost                = $request->cost;
        $product->stock               = $request->stock;
        $product->supplier            = $request->supplier;
        $product->barcode             = $request->filled('barcode') ? trim($request->barcode) : null;
        $product->unit_of_measurement = $request->unit_of_measurement;
        $product->company_id          = auth()->user()->isAdmin() ? $request->company_id : auth()->user()->company_id;

        // Solo reemplazamos la foto si el usuario subió una nueva
        if ($request->hasFile('photo')) {
            $product->photo = $request->file('photo')->store('products', 'public');
        }

        $product->save();

        return redirect()->route('products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina un producto de la base de datos.
     *
     * CORRECCIÓN: $products → $product (Route Model Binding).
     */
    public function destroy(products $product)
    {
        abort_unless(auth()->user()->isAdmin() || !auth()->user()->company_id || (int) auth()->user()->company_id === (int) $product->company_id, 403, 'No tienes acceso a este producto.');
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado correctamente.');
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
}
