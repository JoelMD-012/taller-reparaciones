@extends('layouts.app')

@section('title', 'Nuevo Proveedor')
@section('header', 'Registrar Proveedor')

@section('content')
<div class="form-card">
    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf
        
        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 20px;">
            Datos de la Empresa
        </h3>

        <div class="form-grid">
            <div class="form-group full-width">
                <label>Nombre de la Empresa / Proveedor:</label>
                <input type="text" name="name" class="form-control" required placeholder="Ej: Electrónica del Sur S.R.L.">
            </div>
            
            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" name="phone_number" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>Correo Electrónico:</label>
                <input type="email" name="email" class="form-control" required>
            </div>
        </div>

        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin: 30px 0 20px 0;">
            Ubicación
        </h3>

        <div class="form-grid">
            <div class="form-group full-width">
                <label>Dirección Física:</label>
                <input type="text" name="address" class="form-control" placeholder="Av. Principal #123...">
            </div>

            <div class="form-group">
                <label>Latitud (Opcional):</label>
                <input type="text" name="latitude" class="form-control" placeholder="-17.12345">
            </div>

            <div class="form-group">
                <label>Longitud (Opcional):</label>
                <input type="text" name="longitude" class="form-control" placeholder="-63.12345">
            </div>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('suppliers.index') }}" class="btn" style="background-color: #4b5563; color: white;">Cancelar</a>
            <button type="submit" class="btn btn-success">Guardar Proveedor</button>
        </div>
    </form>
</div>
@endsection