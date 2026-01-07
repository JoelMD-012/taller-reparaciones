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
        // 1. Validamos nombres (strings) en lugar de IDs
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'device_type_id' => 'required|exists:device_types,id',
            'manufacturer_name' => 'required|string|max:100', // Antes era ID
            'model_name' => 'required|string|max:100',        // Antes era ID
            'serial_number' => 'nullable|string|max:100',
            'device_detail' => 'required|string|max:255',
        ]);

        // 2. Buscar o Crear Fabricante
        // Usamos Str::title para que "samsung" se guarde como "Samsung"
        $manufacturer = Manufacturer::firstOrCreate(
            ['manufacturer' => $request->manufacturer_name]
        );

        // 3. Buscar o Crear Modelo (Vinculado al fabricante)
        $model = DeviceModel::firstOrCreate(
            [
                'manufacturer_id' => $manufacturer->id,
                'model' => $request->model_name
            ]
        );

        // 4. Crear el Dispositivo
        Device::create([
            'customer_id' => $request->customer_id,
            'device_type_id' => $request->device_type_id,
            'model_id' => $model->id, // Usamos el ID del modelo encontrado/creado
            'serial_number' => $request->serial_number,
            'device_detail' => $request->device_detail,
        ]);

        return redirect()->route('devices.index')->with('success', 'Dispositivo registrado correctamente.');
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

        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'device_type_id' => 'required|exists:device_types,id',
            'model_id' => 'required|exists:models,id',
            'serial_number' => 'nullable|string|max:100',
            'device_detail' => 'required|string|max:255',
        ]);

        $device->update($request->all());

        return redirect()->route('devices.index')->with('success', 'Dispositivo actualizado correctamente.');
    }

    public function destroy($id)
    {
        $device = Device::findOrFail($id);
        // Opcional: Validar si tiene reparaciones antes de borrar
        $device->delete();
        
        return redirect()->route('devices.index')->with('success', 'Dispositivo eliminado.');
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
            ->get(['id', 'manufacturer']); // Solo traemos lo necesario
            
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
}