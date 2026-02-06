@extends('layouts.app')

@section('title', 'Nuevo Empleado')
@section('header', 'Registrar Empleado')

@section('content')
<div class="form-card">
    <form action="{{ route('employees.store') }}" method="POST">
        @csrf
        
        <h3 style="margin-bottom: 20px; border-bottom: 1px solid #444; padding-bottom: 10px;">Datos Personales</h3>
        
        <div class="form-grid">
            <div class="form-group">
                <label>Nombre:</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Apellidos:</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Género:</label>
                <select name="gender" class="form-control">
                    <option value="Masculino">Masculino</option>
                    <option value="Femenino">Femenino</option>
                </select>
            </div>
            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" name="phone_number" class="form-control" required>
            </div>
            
            <div class="form-group full-width">
                <label>Correo Electrónico:</label>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>

        <h3 style="margin: 20px 0; border-bottom: 1px solid #444; padding-bottom: 10px;">Datos de Acceso</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Nombre de Usuario (Login):</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Rol / Cargo:</label>
                <select name="role" class="form-control">
                    <option value="administrador">Administrador</option>
                    <option value="vendedor">Vendedor</option>
                    <option value="tecnico">Técnico</option>
                </select>
            </div>
            <div class="form-group full-width">
                <label>Contraseña:</label>
                <input type="password" name="password" class="form-control" required>
            </div>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('employees.index') }}" class="btn" style="background-color: #4b5563; color: white;">Cancelar</a>
            <button type="submit" class="btn btn-success">Guardar Empleado</button>
        </div>
    </form>
</div>
@endsection