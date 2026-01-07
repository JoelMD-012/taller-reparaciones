@extends('layouts.app')

@section('title', 'Empleados - DFASTORE')
@section('header', 'Gestión de Empleados')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin-bottom: 20px; text-align: right;">
        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            <x-icons.plus class="icon-sm" /> Nuevo Empleado
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre Completo</th>
                    <th>Usuario / Cargo</th>
                    <th>Contacto</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td>
                        <div style="font-weight: bold; color: white;">{{ $employee->name }} {{ $employee->last_name }}</div>
                        <small style="font-size: 0.8em;">{{ $employee->gender }}</small>
                    </td>
                    <td>
                        <div><x-icons.user-tag class="icon-sm" /> {{ $employee->username }}</div>
                        <span style="background: #4b5563; padding: 2px 6px; border-radius: 4px; font-size: 0.7em;">
                            {{ strtoupper($employee->role) }}
                        </span>
                    </td>
                    <td>
                        <div>
                            <x-icons.phone class="icon-sm" /><a href="https://wa.me/591{{ $employee->phone_number }}" target="_blank"> {{ $employee->phone_number }}</a>
                        </div>
                        <div>
                            <x-icons.envelope class="icon-sm" /> {{ $employee->email }}
                        </div>
                    </td>
                    <td>
                        <span style="color: #10b981;">● Activo</span>
                    </td>
                    <td>
                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning btn-sm">
                            <x-icons.pen class="icon-sm" />
                        </a>
                        
                        <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Estás seguro de eliminar a este empleado?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <x-icons.trash class="icon-sm" />
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection