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
use App\Enums\RepairType;
use Illuminate\Validation\Rules\Enum;
use Carbon\Carbon;
use Illuminate\Validation\Rule;

class RepairController extends Controller
{
    /**
     * Muestra el listado de reparaciones con filtros de fecha.
     */
    public function index(Request $request)
    {
        // 1. Carga ansiosa de relaciones
        $query = Repair::with([
            'customer', 
            'device.model.manufacturer', 
            'employee'
        ]);

        // 2. Filtros de Fecha
        if ($request->has('date_filter')) {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('admission_date', Carbon::today());
                    break;

                case 'week':
                    // Semana Actual
                    $query->whereBetween('admission_date', [
                        Carbon::now()->startOfWeek(), 
                        Carbon::now()->endOfWeek()
                    ]);
                    break;

                // --- NUEVO CASO: SEMANA PASADA ---
                case 'last_week':
                    $query->whereBetween('admission_date', [
                        Carbon::now()->subWeek()->startOfWeek(), 
                        Carbon::now()->subWeek()->endOfWeek()
                    ]);
                    break;
                // ---------------------------------

                case 'month':
                    $query->whereMonth('admission_date', Carbon::now()->month)
                          ->whereYear('admission_date', Carbon::now()->year);
                    break;

                case 'last_month':
                    $query->whereMonth('admission_date', Carbon::now()->subMonth()->month)
                          ->whereYear('admission_date', Carbon::now()->subMonth()->year);
                    break;

                case 'year':
                    $query->whereYear('admission_date', Carbon::now()->year);
                    break;
            }
        }

        $repairs = $query->latest()->get();

        return view('repairs.index', compact('repairs'));
    }

    /**
     * Muestra el formulario para crear una nueva orden.
     */
    public function create(Request $request)
    {
        $selectedDevice = null;
        
        // Si venimos desde el botón "Nueva Reparación" en la lista de dispositivos
        if ($request->has('device_id')) {
            $selectedDevice = Device::with('customer', 'model')->find($request->device_id);
        }

        $customers = Customer::all();
        $devices = Device::with('customer', 'model')->get();
        
        // Solo productos con stock para la sección de repuestos
        $products = Product::where('quantity', '>', 0)->select('id', 'name', 'sale_price', 'quantity')->get();

        return view('repairs.create', compact('selectedDevice', 'customers', 'devices', 'products'));
    }

    /**
     * Guarda la nueva orden en la base de datos.
     */
    public function store(Request $request)
    {
        // 1. Validaciones (Igual que antes)
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'admission_date' => 'required|date',
            'type' => ['required', Rule::enum(RepairType::class)],
            'details' => 'nullable|string', 

            'details_list' => 'required|array', 
            'details_list.*' => 'required|string', // Validar que cada item no esté vacío
            'prices' => 'required|array',
            'service_costs' => 'nullable|array',

            'materials' => 'nullable|array',
            'material_quantities' => 'nullable|array',
            'material_prices' => 'nullable|array',
            'material_prices.*' => 'numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request) {
                
                $totalAmount = 0;

                // A. Sumar Mano de Obra (Iteramos sobre los precios enviados)
                if($request->has('prices')){
                    foreach ($request->prices as $price) {
                        $totalAmount += floatval($price);
                    }
                }

                // B. Procesar Materiales (Sin cambios, tu lógica estaba bien aquí)
                $materialsData = [];
                if ($request->has('materials')) {
                    // Usamos array_values para reindexar y evitar desfaces
                    $reqMaterials = array_values($request->materials);
                    $reqQuantities = $request->has('material_quantities') ? array_values($request->material_quantities) : [];
                    $reqPrices = $request->has('material_prices') ? array_values($request->material_prices) : [];

                    foreach ($reqMaterials as $index => $productId) {
                        if (empty($productId)) continue; 

                        $product = Product::findOrFail($productId);
                        $qty = $reqQuantities[$index] ?? 1;
                        $customPrice = $reqPrices[$index] ?? 0;

                        if ($product->quantity < $qty) {
                            throw new \Exception("Stock insuficiente para: " . $product->name);
                        }
                        $totalAmount += ($customPrice * $qty);
                        $materialsData[] = [
                            'product' => $product, 'qty' => $qty, 'price' => $customPrice
                        ];
                    }
                }

                // C. Crear Reparación
                $device = Device::findOrFail($request->device_id);
                
                $repair = Repair::create([
                    'admission_date' => $request->admission_date,
                    'estimated_delivery_date' => $request->estimated_delivery_date,
                    'total_amount' => $totalAmount,
                    'type' => $request->type,
                    'details' => $request->details,
                    'repair_status' => RepairStatus::IN_PROCESS,
                    'employee_id' => Auth::id(),
                    'device_id' => $device->id,
                    'customer_id' => $device->customer_id,
                ]);

                // D. Guardar Detalles (CORREGIDO PARA MÚLTIPLES FILAS)
                if($request->has('details_list')){
                    // Obtenemos los arrays crudos
                    $detailsRaw = $request->details_list;
                    $pricesRaw = $request->prices;
                    $costsRaw = $request->service_costs ?? [];

                    // Iteramos usando el índice original del array 'details_list'
                    // Esto asegura que si borraste la fila 2 en el HTML, los índices coincidan
                    foreach ($detailsRaw as $key => $detailItem) {
                        if(!empty($detailItem)) {
                            RepairDetail::create([
                                'repair_id' => $repair->id,
                                'detail' => $detailItem,
                                // Usamos el mismo $key para buscar en los otros arrays
                                'price' => $pricesRaw[$key] ?? 0,
                                'cost' => $costsRaw[$key] ?? 0,
                            ]);
                        }
                    }
                }

                // E. Guardar Materiales
                foreach ($materialsData as $item) {
                    $product = $item['product'];
                    RepairMaterial::create([
                        'repair_id' => $repair->id,
                        'product_id' => $product->id,
                        'quantity' => $item['qty'],
                        'unit_price' => $item['price'],
                        'unit_cost' => $product->cost,
                    ]);
                    $product->decrement('quantity', $item['qty']);
                }

                // F. Imágenes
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
            // ¡ESTO ERA LO QUE FALTABA!
            // Si hay error, volvemos atrás mostrando el error para que sepas qué pasó.
            return back()->with('error', 'Error al guardar: ' . $e->getMessage())->withInput();
        }
    }
    public function searchServices(Request $request)
    {
        $term = $request->term;
        
        // Busca en los detalles que ya has guardado antes para sugerirlos
        // Usamos distinct() para no repetir "Formateo" 500 veces
        $services = RepairDetail::select('detail')
            ->where('detail', 'like', "%$term%")
            ->distinct()
            ->limit(10)
            ->pluck('detail'); // Devuelve solo un array de strings: ['Formateo', 'Cambio Pantalla']
            
        return response()->json($services);
    }

    /**
     * Muestra el detalle completo de una orden.
     */
    public function show($id)
    {
        $repair = Repair::with([
            'serviceDetails', // <--- AQUÍ EL CAMBIO
            'materials.product', 
            'images', 
            'device.model.manufacturer', 
            'customer'
        ])->findOrFail($id);

        return view('repairs.show', compact('repair'));
    }

    /**
     * Actualiza el estado (Kanban / Select).
     */
    public function updateStatus(Request $request, $id)
    {
        $repair = Repair::findOrFail($id);

        $request->validate([
            'status' => ['required', new Enum(RepairStatus::class)],
        ]);

        $repair->update([
            'repair_status' => $request->status
        ]);

        return back()->with('success', 'El estado ha sido actualizado.');
    }
}