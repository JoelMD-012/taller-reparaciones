@extends('layouts.app')

@section('title', 'Editar Empleado')
@section('header', 'Editar: ' . $employee->name)

@section('content')
<div class="form-card">
    <form action="{{ route('employees.update', $employee->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="name" class="form-control" value="{{ $employee->name }}" required>
            </div>
            <div class="form-group">
                <label>Apellidos:</label>
                <input type="text" name="last_name" class="form-control" value="{{ $employee->last_name }}" required>
            </div>
            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" name="phone_number" class="form-control" value="{{ $employee->phone_number }}" required>
            </div>
            <div class="form-group">
                <label>Correo:</label>
                <input type="email" name="email" class="form-control" value="{{ $employee->email }}" required>
            </div>
            <div class="form-group">
                <label>Género:</label>
                <select name="gender" class="form-control">
                    <option value="Masculino" {{ $employee->gender == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Femenino" {{ $employee->gender == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                </select>
            </div>

            <div class="form-group">
                <label>Usuario:</label>
                <input type="text" name="username" class="form-control" value="{{ $employee->username }}" required>
            </div>
            <div class="form-group">
                <label>Rol:</label>
                <select name="role" class="form-control">
                    <option value="admin" {{ $employee->role == 'admin' ? 'selected' : '' }}>Administrador</option>
                    <option value="vendedor" {{ $employee->role == 'vendedor' ? 'selected' : '' }}>Vendedor</option>
                    <option value="tecnico" {{ $employee->role == 'tecnico' ? 'selected' : '' }}>Técnico</option>
                </select>
            </div>
            
            <div class="form-group full-width">
                <label>Nueva Contraseña (Dejar en blanco para no cambiar):</label>
                <input type="password" name="password" class="form-control" placeholder="******">
            </div>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('employees.index') }}" class="btn" style="background-color: #4b5563; color: white;">Cancelar</a>
            <button type="submit" class="btn btn-warning">Actualizar Datos</button>
        </div>
    </form>
</div>
@endsection