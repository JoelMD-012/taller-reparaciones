<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    // Listar empleados
    public function index()
    {
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('employees.create');
    }

    // Guardar nuevo empleado
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'username' => 'required|unique:employees,username',
            'phone_number' => 'required',
            'gender' => 'required',
            'role' => 'required',
            'password' => 'required|min:6', // Laravel lo encriptará automático por el Modelo
        ]);

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'Empleado registrado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $employee = Employee::findOrFail($id);
        return view('employees.edit', compact('employee'));
    }

    // Actualizar empleado
    public function update(Request $request, $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('employees')->ignore($employee->id)],
            'username' => ['required', Rule::unique('employees')->ignore($employee->id)],
            'phone_number' => 'required',
            'gender' => 'required',
            'role' => 'required',
            'password' => 'nullable|min:6', // Opcional al editar
        ]);

        // Si el password viene vacío, lo quitamos del array para no borrar el actual
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'Empleado actualizado correctamente.');
    }

    // Eliminar empleado
    public function destroy($id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Empleado eliminado.');
    }
}