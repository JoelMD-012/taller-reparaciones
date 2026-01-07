<?php

namespace App\Http\Controllers;

use App\Models\Repair;
use App\Models\RepairDetail;
use App\Models\RepairImage;
use App\Models\RepairMaterial;
use App\Models\Device;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Enums\RepairStatus;
use Illuminate\Validation\Rules\Enum;

class RepairController extends Controller
{
    public function index()
    {
        $repairs = Repair::with([
        'customer', 
        'device.model.manufacturer', // <--- ESTO ACELERA LA CARGA DE LA MARCA
        'employee'
    ])->latest()->get();

    return view('repairs.index', compact('repairs'));
    }

    public function create(Request $request)
    {
        $selectedDevice = null;
        if ($request->has('device_id')) {
            $selectedDevice = Device::with('customer', 'model')->find($request->device_id);
        }

        $customers = Customer::all();
        $devices = Device::with('customer', 'model')->get();
        
        // Cargar productos con stock disponible para usar de repuestos
        $products = Product::where('quantity', '>', 0)->get(); 

        return view('repairs.create', compact('selectedDevice', 'customers', 'devices', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'admission_date' => 'required|date',
            'reported_defects' => 'required|string',
            
            // Validación de Servicios (Mano de obra)
            'details' => 'required|array',
            'details.*' => 'required|string',
            'prices' => 'required|array',
            'prices.*' => 'required|numeric|min:0',

            // Validación de Materiales (Opcional, puede que no use repuestos)
            'materials' => 'nullable|array',
            'materials.*' => 'exists:products,id',
            'material_quantities' => 'nullable|array',
            'material_quantities.*' => 'integer|min:1',
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                $totalAmount = 0;

                // 1. Sumar Mano de Obra
                foreach ($request->prices as $price) {
                    $totalAmount += $price;
                }

                // 2. Sumar Materiales (si hay) y validar stock
                $materialsData = [];
                if ($request->has('materials')) {
                    foreach ($request->materials as $index => $productId) {
                        if ($productId) {
                            $product = Product::findOrFail($productId);
                            $qty = $request->material_quantities[$index];
                            
                            if ($product->quantity < $qty) {
                                throw new \Exception("Stock insuficiente para: " . $product->name);
                            }

                            $totalAmount += ($product->sale_price * $qty);
                            
                            // Guardamos datos temporalmente para no consultar la BD dos veces
                            $materialsData[] = [
                                'product' => $product,
                                'qty' => $qty
                            ];
                        }
                    }
                }

                // 3. Crear Reparación
                $device = Device::findOrFail($request->device_id);
                
                $repair = Repair::create([
                    'admission_date' => $request->admission_date,
                    'estimated_delivery_date' => $request->estimated_delivery_date,
                    'total_amount' => $totalAmount,
                    'reported_defects' => $request->reported_defects,
                    'observations' => $request->observations ?? 'Ninguna',
                    'repair_status' => RepairStatus::IN_PROCESS,
                    'employee_id' => Auth::id(),
                    'device_id' => $device->id,
                    'customer_id' => $device->customer_id,
                ]);

                // 4. Guardar Detalles (Mano de Obra)
                foreach ($request->details as $key => $detail) {
                    RepairDetail::create([
                        'repair_id' => $repair->id,
                        'detail' => $detail,
                        'price' => $request->prices[$key],
                    ]);
                }

                // 5. Guardar Materiales y Descontar Stock
                foreach ($materialsData as $item) {
                    $product = $item['product'];
                    $qty = $item['qty'];

                    // Crear registro en repair_materials
                    RepairMaterial::create([
                        'repair_id' => $repair->id,
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'unit_price' => $product->sale_price, // Precio al cliente
                        'unit_cost' => $product->cost,        // Costo interno
                    ]);

                    // Descontar del inventario
                    $product->decrement('quantity', $qty);
                }

                // 6. Guardar Imágenes... (Mismo código anterior)
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $image) {
                        $path = $image->store('repairs', 'public');
                        RepairImage::create([
                            'repair_id' => $repair->id,
                            'file_path' => $path,
                            'description' => 'Ingreso',
                        ]);
                    }
                }
            });

            return redirect()->route('repairs.index')->with('success', 'Orden creada correctamente.');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        $repair = Repair::with(['details', 'images', 'device', 'customer'])->findOrFail($id);
        $repair = Repair::with(['details', 'materials.product', 'images', 'device.model', 'customer'])->findOrFail($id);
        return view('repairs.show', compact('repair'));
    }
    public function updateStatus(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        $request->validate([
            'status' => ['required', new Enum(RepairStatus::class)],
        ]);

        $repair->update([
            'repair_status' => $request->status
        ]);

        return back()->with('success', 'El estado de la reparación ha sido actualizado.');
    }
}