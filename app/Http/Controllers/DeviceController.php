<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\Customer;
use App\Models\Manufacturer;
use App\Models\DeviceType;
use App\Models\DeviceModel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function index()
    {
        // Cargamos relaciones para evitar N+1 query problem
        $devices = Device::with(['customer', 'model.manufacturer', 'type'])->latest()->get();
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        $customers = Customer::all(); // Para seleccionar el dueño
        $types = DeviceType::all();   // Celular, Laptop, etc.
        $manufacturers = Manufacturer::all(); // Apple, Samsung, etc.
        
        return view('devices.create', compact('customers', 'types', 'manufacturers'));
    }

    public function store(Request $request)
    {
        // 1. Validaciones
        $request->validate([
            // Ya no validamos customer_id, sino el nombre y teléfono
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_gender' => 'required|string', // Necesario porque tu BD lo exige
            
            'device_type_id' => 'required|exists:device_types,id',
            'manufacturer_name' => 'required|string|max:100',
            'model_name' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'specs_keys' => 'nullable|array',
            'specs_values' => 'nullable|array',
        ]);

        // 2. BUSCAR O CREAR CLIENTE
        // Buscamos exactitud por nombre completo.
        // Si existe, actualizamos el teléfono si venía vacío. Si no existe, lo creamos.
        $customer = Customer::firstOrCreate(
            ['fullname' => trim($request->customer_name)], // Buscamos por nombre
            [
                'phone_number' => $request->customer_phone,
                'gender' => $request->customer_gender // Se usa solo si se crea uno nuevo
            ]
        );

        // Opcional: Si el cliente ya existía pero cambiaron el teléfono en el form, actualizamos
        if ($request->filled('customer_phone') && $customer->phone_number !== $request->customer_phone) {
            $customer->update(['phone_number' => $request->customer_phone]);
        }


        // 3. Procesar Fabricante y Modelo (Igual que antes)
        $manufacturer = Manufacturer::firstOrCreate(
            ['manufacturer' => Str::title($request->manufacturer_name)]
        );

        $model = DeviceModel::firstOrCreate([
            'manufacturer_id' => $manufacturer->id,
            'model' => $request->model_name
        ]);

        // 4. Procesar Especificaciones (Igual que antes)
        $specifications = [];
        if ($request->has('specs_keys') && $request->has('specs_values')) {
            foreach ($request->specs_keys as $index => $key) {
                $value = $request->specs_values[$index] ?? null;
                if (!empty($key) && !empty($value)) {
                    $specifications[$key] = $value;
                }
            }
        }

        // 5. Crear el Dispositivo
        Device::create([
            'customer_id' => $customer->id, // Usamos el ID del cliente encontrado/creado
            'device_type_id' => $request->device_type_id,
            'model_id' => $model->id,
            'serial_number' => $request->serial_number,
            'specifications' => count($specifications) > 0 ? $specifications : null,
        ]);

        return redirect()->route('devices.index')->with('success', 'Dispositivo y Cliente procesados correctamente.');
    }
    public function edit($id)
    {
        $device = Device::with('model')->findOrFail($id);
        
        $customers = Customer::all();
        $types = DeviceType::all();
        $manufacturers = Manufacturer::all();

        // Cargamos lols modelos del fabricante que tiene este dispositivo actuamente
        // para que el select no salga vacío.
        $currentManufacturerId = $device->model->manufacturer_id;
        $models = DeviceModel::where('manufacturer_id', $currentManufacturerId)->get();

        return view('devices.edit', compact('device', 'customers', 'types', 'manufacturers', 'models'));
    }

    public function update(Request $request, $id)
    {
        $device = Device::findOrFail($id);

        // 1. Validaciones (Idénticas al store)
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'device_type_id' => 'required|exists:device_types,id',
            // Validamos los nombres de texto, no el ID del modelo directamente
            'manufacturer_name' => 'required|string|max:100', 
            'model_name' => 'required|string|max:100',
            'serial_number' => 'nullable|string|max:100',
            'specs_keys' => 'nullable|array',
            'specs_values' => 'nullable|array',
        ]);

        // 2. Procesar Fabricante y Modelo (Por si el usuario corrige la marca o modelo)
        // Usamos Str::title para mantener consistencia (Ej: "samsung" -> "Samsung")
        $manufacturer = Manufacturer::firstOrCreate(
            ['manufacturer' => Str::title($request->manufacturer_name)]
        );

        $model = DeviceModel::firstOrCreate([
            'manufacturer_id' => $manufacturer->id,
            'model' => $request->model_name
        ]);

        // 3. PROCESAR ESPECIFICACIONES (JSON)
        // Reconstruimos el JSON a partir de los inputs editados
        $specifications = [];
        if ($request->has('specs_keys') && $request->has('specs_values')) {
            foreach ($request->specs_keys as $index => $key) {
                $value = $request->specs_values[$index] ?? null;
                if (!empty($key) && !empty($value)) {
                    $specifications[$key] = $value;
                }
            }
        }

        // 4. Actualizar el Dispositivo manualmente
        $device->update([
            'customer_id' => $request->customer_id,
            'device_type_id' => $request->device_type_id,
            'model_id' => $model->id, // Actualizamos el ID basado en el nombre de modelo encontrado/creado
            'serial_number' => $request->serial_number,
            'specifications' => count($specifications) > 0 ? $specifications : null,
        ]);

        return redirect()->route('devices.index')->with('success', 'Dispositivo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $device = Device::findOrFail($id);
        // Opcional: Validar si tiene reparaciones antes de borrar
        $device->delete();
        
        return redirect()->route('devices.index')->with('success', 'Dispositivo eliminado.');
    }
    public function searchCustomers(Request $request)
    {
        $term = $request->term;
        // Buscamos por nombre O por teléfono
        $customers = Customer::where('fullname', 'like', "%$term%")
            ->orWhere('phone_number', 'like', "%$term%")
            ->limit(10)
            ->get(['id', 'fullname', 'phone_number', 'gender']);
            
        return response()->json($customers);
    }

    // --- MÉTODO AJAX ---
    public function getModelsByManufacturer($manufacturerId)
    {
        $models = DeviceModel::where('manufacturer_id', $manufacturerId)->get();
        return response()->json($models);
    }
    // --- MÉTODOS AJAX DE BÚSQUEDA ---
    
    public function searchManufacturers(Request $request)
    {
        $term = $request->term;
        $manufacturers = Manufacturer::where('manufacturer', 'like', "%$term%")
            ->limit(10)
            ->get(['id', 'manufacturer']);
            
        return response()->json($manufacturers);
    }

    public function searchModels(Request $request)
    {
        $term = $request->term;
        $manufacturerName = $request->manufacturer_name;

        $query = DeviceModel::query();

        // Si ya escribió un fabricante, filtramos los modelos de ese fabricante
        if ($manufacturerName) {
            $query->whereHas('manufacturer', function($q) use ($manufacturerName) {
                $q->where('manufacturer', $manufacturerName);
            });
        }

        $models = $query->where('model', 'like', "%$term%")
            ->limit(10)
            ->get(['id', 'model']);

        return response()->json($models);
    }
    public function searchDevices(Request $request)
    {
        $term = $request->term;

        $devices = Device::with(['customer', 'model.manufacturer'])
            ->whereHas('customer', function($q) use ($term) {
                $q->where('fullname', 'like', "%$term%");
            })
            ->orWhereHas('model', function($q) use ($term) {
                $q->where('model', 'like', "%$term%");
            })
            ->orWhere('serial_number', 'like', "%$term%")
            ->limit(10) // Limitamos a 10 resultados
            ->get();

        // Formateamos la respuesta para que sea fácil de leer en JS
        $results = $devices->map(function($device) {
            return [
                'id' => $device->id,
                'text' => $device->model->manufacturer->manufacturer . ' ' . $device->model->model,
                'customer' => $device->customer->fullname,
                'serial' => $device->serial_number ?? 'S/N'
            ];
        });

        return response()->json($results);
    }
    public function show($id)
    {
        $device = Device::with([
            'customer', 
            'model.manufacturer', 
            'type',
            // Cargamos las reparaciones y sus relaciones necesarias para la tabla
            'repairs' => function($query) {
                $query->latest('admission_date')->with('employee'); 
            }
        ])->findOrFail($id);

        return view('devices.show', compact('device'));
    }
}