@extends('layouts.app')

@section('title', 'Editar Proveedor')
@section('header', 'Editar: ' . $supplier->name)

@section('content')
<div class="form-card">
    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf @method('PUT')
        
        <h3 class="form-section-title first">
            Datos Generales
        </h3>
        
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Nombre:</label>
                <input type="text" name="name" class="form-control" value="{{ $supplier->name }}" required>
            </div>
            <div class="form-group">
                <label>Teléfono:</label>
                <input type="text" name="phone_number" class="form-control" value="{{ $supplier->phone_number }}" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" class="form-control" value="{{ $supplier->email }}">
            </div>
        </div>

        <h3 class="form-section-title">
            Ubicación
        </h3>

        <div class="form-grid">
            <div class="form-group full-width">
                <label>Dirección:</label>
                <input type="text" name="address" class="form-control" 
                       value="{{ $supplier->address?->address }}">
            </div>
            <div class="form-group">
                <label>Latitud:</label>
                <input type="text" name="latitude" class="form-control" 
                       value="{{ $supplier->address?->latitude }}">
            </div>
            <div class="form-group">
                <label>Longitud:</label>
                <input type="text" name="longitude" class="form-control" 
                       value="{{ $supplier->address?->longitude }}">
            </div>
        </div>

        <div class="form-footer">
            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-warning">Actualizar Datos</button>
        </div>
    </form>
</div>
@endsection