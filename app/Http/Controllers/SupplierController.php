<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        // Traemos los proveedores (sin softDeletes porque tu migración no lo tenía)
        $suppliers = Supplier::all(); 
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        // 1. Validamos todo junto
        $validated = $request->validate([
            // Datos del Proveedor
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',            
            // Datos de la Dirección (Opcionales o Requeridos según tu lógica)
            'email' => 'nullable|email',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        // 2. Crear el Proveedor
        $supplier = Supplier::create([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'email' => $request->email ?: null,
        ]);

        // 3. Crear la Dirección Polimórfica asociada
        // Usamos la relación address() definida en el modelo
        if ($request->filled('address')) {
            $supplier->address()->create([
                'address' => $request->address,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
            ]);
        }

        return redirect()->route('suppliers.index')->with('success', 'Proveedor registrado correctamente.');
    }

    public function edit($id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, $id)
    {
        $supplier = Supplier::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
        ]);

        // 1. Actualizar Proveedor
        $supplier->update([
            'name' => $request->name,
            'phone_number' => $request->phone_number,
            'email' => $request->email ?: null,
        ]);

        // 2. Actualizar o Crear Dirección
        // updateOrCreate busca si ya existe una dirección para este modelo.
        // Si existe, la actualiza. Si no, la crea.
        if ($request->filled('address')) {
            $supplier->address()->updateOrCreate(
                [], // Condición de búsqueda (vacío porque usamos la relación directa)
                [
                    'address' => $request->address,
                    'latitude' => $request->latitude,
                    'longitude' => $request->longitude,
                ]
            );
        }

        return redirect()->route('suppliers.index')->with('success', 'Proveedor actualizado.');
    }

    public function destroy($id)
    {
        $supplier = Supplier::findOrFail($id);
        
        // Al borrar el proveedor, deberíamos borrar su dirección (si no tienes cascada en BD)
        $supplier->address()->delete(); 
        
        $supplier->delete();
        return redirect()->route('suppliers.index')->with('success', 'Proveedor eliminado.');
    }
}