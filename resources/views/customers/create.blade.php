@extends('layouts.app')

@section('title', 'Nuevo Cliente')
@section('header', 'Registrar Cliente')

@section('content')
<div class="form-card">
    <form action="{{ route('customers.store') }}" method="POST">
        @csrf
        
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Nombre Completo:</label>
                <input type="text" name="fullname" class="form-control" required placeholder="Ej: Juan Pérez">
            </div>

            <div class="form-group">
                <label>Género:</label>
                <select name="gender" class="form-control" required>
                    <option value="" disabled selected>Seleccione una opción...</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Femenino">Femenino</option>
                    <option value="Otro">Otro</option> </select>
            </div>
            
            <div class="form-group">
                <label>Teléfono / WhatsApp:</label>
                <input type="text" name="phone_number" class="form-control" required placeholder="Ej: 70012345">
            </div>
            
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('customers.index') }}" class="btn" style="background-color: #4b5563; color: white;">Cancelar</a>
            <button type="submit" class="btn btn-success">Guardar Cliente</button>
        </div>
    </form>
</div>
@endsection