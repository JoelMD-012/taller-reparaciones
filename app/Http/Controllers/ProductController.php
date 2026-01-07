<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductBrand;
use App\Models\ProductType;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function searchBrands(Request $request)
    {
        $term = $request->term;
        $brands = ProductBrand::where('brand', 'like', "%$term%")
            ->limit(10)->get(['id', 'brand']);
        return response()->json($brands);
    }

    public function searchTypes(Request $request)
    {
        $term = $request->term;
        $types = ProductType::where('product_type', 'like', "%$term%")
            ->limit(10)->get(['id', 'product_type']);
        return response()->json($types);
    }
    public function storeQuick(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
            'selling_price' => 'nullable|numeric',
            // Ahora validamos strings, no IDs existentes
            'brand_name' => 'required|string|max:100', 
            'type_name' => 'required|string|max:100',
        ]);

        // --- LIMPIEZA DE DATOS ---
        
        // 1. Marca: "  samsung  " -> "Samsung"
        $cleanBrandName = Str::title(trim($request->brand_name));
        
        // 2. Tipo: " disco SSD " -> "Disco Ssd"
        $cleanTypeName = Str::title(trim($request->type_name));

        // 3. Nombre: "  disco duro 1tb  " -> "Disco Duro 1tb" (Opcional, o solo trim)
        $cleanName = trim($request->name); 
        // Si prefieres mayúsculas en el nombre también: $cleanName = Str::title(trim($request->name));

        // Buscar o Crear Marca (Usando el nombre limpio)
        $brand = ProductBrand::firstOrCreate(
            ['brand' => $cleanBrandName] 
        );

        // Buscar o Crear Tipo (Usando el nombre limpio)
        $type = ProductType::firstOrCreate(
            ['product_type' => $cleanTypeName]
        );

        // Crear Producto
        $product = Product::create([
            'name' => $cleanName,
            'code' => $request->code ? trim($request->code) : 'GEN-' . time(),
            'sale_price' => $request->selling_price ?? 0,
            'cost' => 0,
            'quantity' => 0,
            'product_brands_id' => $brand->id,
            'product_types_id' => $type->id,
        ]);

        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'code' => $product->code,
            'cost' => 0 
        ]);
    }
}
