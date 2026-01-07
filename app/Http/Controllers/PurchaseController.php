<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\ProductBrand;
use App\Models\ProductType;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\ProductItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'employee'])->latest()->get();
        return view('purchases.index', compact('purchases'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        $products = Product::all();
        
        // --- NUEVO: TRAEMOS MARCAS Y TIPOS ---
        $brands = ProductBrand::all();
        $types = ProductType::all();

        return view('purchases.create', compact('suppliers', 'products', 'brands', 'types'));
    }
    public function show($id)
    {
        // Cargamos la compra con: Proveedor, Empleado, Detalles (y sus productos), y los Items (Series)
        $purchase = Purchase::with(['supplier', 'employee', 'details.product', 'productItems'])
                            ->findOrFail($id);

        return view('purchases.show', compact('purchase'));
    }

    public function store(Request $request)
    {
        // Validaciones (Añadimos 'serials' como array)
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
            'costs' => 'required|array',
            'serials' => 'nullable|array', // Nuevo campo
        ]);

        try {
        DB::transaction(function () use ($request) {
            
            // 1. Alinear los arrays para evitar desajustes de índices
            $products = array_values($request->products);
            $quantities = array_values($request->quantities);
            $costs = array_values($request->costs);
            $serials = $request->serials ? array_values($request->serials) : [];

            // 2. Calcular Total
            $totalAmount = 0;
            foreach ($quantities as $key => $qty) {
                $totalAmount += $qty * $costs[$key];
            }

                $purchase = Purchase::create([
                    'purchase_date' => $request->purchase_date,
                    'invoice_number' => $request->invoice_number,
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'supplier_id' => $request->supplier_id,
                    'employee_id' => Auth::id(),
                ]);

                // 2. Recorrer cada línea de producto
                // 3. Recorrer usando los arrays alineados
                foreach ($products as $key => $productId) {
                    $qty = $quantities[$key];
                    $cost = $costs[$key];
                    $rawSerials = $serials[$key] ?? ''; // Capturamos el texto de las series

                    // A. Guardar Detalle de Compra (Histórico)
                    PurchaseDetail::create([
                        'purchase_id' => $purchase->id,
                        'product_id' => $productId,
                        'quantity' => $qty,
                        'unit_cost' => $cost,
                        'total_cost' => $qty * $cost,
                    ]);

                    // B. Aumentar Stock General en la tabla Products
                    $product = Product::findOrFail($productId);
                    $product->increment('quantity', $qty);
                    // Actualizar costo promedio o último costo si lo deseas
                    $product->update(['cost' => $cost]);

                    // C. PROCESAR SERIES (Crear ProductItems)
                    if (!empty($rawSerials)) {
                        // Convertir "SN1, SN2,  SN3 " en array ["SN1", "SN2", "SN3"]
                        $serialList = array_filter(array_map('trim', explode(',', $rawSerials)));

                        foreach ($serialList as $sn) {
                            // Evitar duplicados vacíos
                            if($sn === "") continue;

                            ProductItem::create([
                                'product_id' => $productId,
                                'purchase_id' => $purchase->id,
                                'serial_number' => $sn,
                                'status' => 'available' // Estado por defecto
                            ]);
                        }
                    } 
                    // OJO: Si el producto NO tiene series (ej. un cable), 
                    // simplemente no escribes nada en el textarea y solo se suma al stock general (paso B).
                }
            });

            return redirect()->route('purchases.index')->with('success', 'Compra registrada exitosamente.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }
}