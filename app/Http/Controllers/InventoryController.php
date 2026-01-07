<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // Vista General del Inventario
    public function index()
    {
        // Traemos productos con sus marcas y tipos para filtrar o mostrar
        $products = Product::with(['type', 'brand'])->get();

        // Cálculos para tarjetas de resumen
        $totalItems = $products->sum('quantity');
        $totalValue = $products->sum(function($prod) {
            return $prod->quantity * $prod->cost;
        });

        return view('inventory.index', compact('products', 'totalItems', 'totalValue'));
    }

    // Ver detalle de un producto (Números de Serie)
    public function show($id)
    {
        $product = Product::with(['type', 'brand'])->findOrFail($id);
        
        // Traemos solo los items disponibles de este producto
        $availableSerials = ProductItem::where('product_id', $id)
                                       ->where('status', 'available')
                                       ->get();

        return view('inventory.show', compact('product', 'availableSerials'));
    }
}