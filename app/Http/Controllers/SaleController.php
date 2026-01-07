<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleProduct;
use App\Models\Product;
use App\Models\ProductItem;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Enums\SaleStatus;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'employee'])->latest()->get();
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $customers = Customer::all();
        // Solo traemos productos con stock > 0
        $products = Product::where('quantity', '>', 0)->get(); 
        return view('sales.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'sale_date' => 'required|date',
            'payment_method' => 'required',
            'products' => 'required|array',
            'products.*' => 'exists:products,id',
            'quantities' => 'required|array',
            'prices' => 'required|array', // Precio de venta real
            'serials' => 'nullable|array', // Series vendidas
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                // 1. Calcular Total
                $totalAmount = 0;
                foreach ($request->quantities as $key => $qty) {
                    $totalAmount += $qty * $request->prices[$key];
                }

                // 2. Crear Cabecera de Venta
                $sale = Sale::create([
                    'sale_date' => $request->sale_date,
                    'customer_id' => $request->customer_id,
                    'employee_id' => Auth::id(),
                    'total_amount' => $totalAmount,
                    'payment_method' => $request->payment_method,
                    'sale_status' => SaleStatus::COMPLETED,
                ]);

                // 3. Procesar Productos
                foreach ($request->products as $key => $productId) {
                    $qty = $request->quantities[$key];
                    $price = $request->prices[$key]; // Precio venta
                    $product = Product::findOrFail($productId);

                    // A. Validar Stock
                    if ($product->quantity < $qty) {
                        throw new \Exception("Stock insuficiente para el producto: " . $product->name);
                    }

                    // B. Calcular Garantía (Ejemplo: 6 meses por defecto, o podrías enviarlo desde el form)
                    $warrantyDate = now()->addMonths(6); 

                    // C. Crear Detalle
                    SaleProduct::create([
                        'sale_id' => $sale->id,
                        'product_id' => $productId,
                        'quantity' => $qty,
                        'unit_price' => $price,
                        'unit_cost' => $product->cost, // Guardamos el costo histórico para calcular ganancia luego
                        'warranty_expires_at' => $warrantyDate,
                    ]);

                    // D. Descontar Stock General
                    $product->decrement('quantity', $qty);

                    // E. Gestionar Series (Si enviaron series)
                    $rawSerials = $request->serials[$key] ?? '';
                    if (!empty($rawSerials)) {
                        $serialList = array_filter(array_map('trim', explode(',', $rawSerials)));
                        
                        foreach ($serialList as $sn) {
                            // Buscar la serie y marcarla como vendida
                            $item = ProductItem::where('serial_number', $sn)
                                               ->where('product_id', $productId)
                                               ->where('status', 'available')
                                               ->first();

                            if ($item) {
                                $item->update(['status' => 'sold']);
                            } else {
                                // Opcional: Lanzar error si intentan vender una serie que no existe o ya se vendió
                                // throw new \Exception("La serie $sn no está disponible.");
                            }
                        }
                    }
                }
            });

            return redirect()->route('sales.index')->with('success', 'Venta registrada correctamente.');

        } catch (\Exception $e) {
            return back()->with('error', 'Error al registrar venta: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $sale = Sale::with(['customer', 'employee', 'products.product'])->findOrFail($id);
        return view('sales.show', compact('sale'));
    }
    public function searchCustomers(Request $request)
    {
        $term = $request->term ?: '';
        
        $customers = \App\Models\Customer::where('fullname', 'like', "%$term%")
                        ->orWhere('phone_number', 'like', "%$term%")
                        ->limit(20) // Limitamos para no saturar
                        ->get();

        $results = [];
        foreach ($customers as $c) {
            $results[] = [
                'id' => $c->id,
                'text' => $c->fullname . ' - ' . $c->phone_number, // Lo que se ve en la lista
            ];
        }

        return response()->json(['results' => $results]);
    }

    public function searchProducts(Request $request)
    {
        $term = $request->term ?: '';
        
        $products = \App\Models\Product::where('quantity', '>', 0) // Solo con stock
                        ->where(function($query) use ($term) {
                            $query->where('name', 'like', "%$term%")
                                ->orWhere('code', 'like', "%$term%");
                        })
                        ->limit(20)
                        ->get();

        $results = [];
        foreach ($products as $p) {
            $results[] = [
                'id' => $p->id,
                'text' => ($p->code ? $p->code . ' - ' : '') . $p->name . ' (Stock: '.$p->quantity.')',
                // ENVIAMOS DATOS EXTRA PARA JAVASCRIPT:
                'price' => $p->sale_price,
                'stock' => $p->quantity
            ];
        }

        return response()->json(['results' => $results]);
    }
}