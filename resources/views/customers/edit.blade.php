@extends('layouts.app')

@section('title', 'Editar Cliente')
@section('header', 'Editar: ' . $customer->fullname)

@section('content')
<div class="form-card">
    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Nombre Completo:</label>
                <input type="text" name="fullname" class="form-control" value="{{ $customer->fullname }}" required>
            </div>

            <div class="form-group">
                <label>Fecha de Nacimiento:</label>
                <input type="date" name="birth_date" class="form-control" 
                    value="{{ $customer->birth_date ? $customer->birth_date->format('Y-m-d') : '' }}" required>
            </div>

            <div class="form-group">
                <label>Género:</label>
                <select name="gender" class="form-control" required>
                    <option value="Masculino" {{ $customer->gender == 'Masculino' ? 'selected' : '' }}>Masculino</option>
                    <option value="Femenino" {{ $customer->gender == 'Femenino' ? 'selected' : '' }}>Femenino</option>
                    <option value="Otro" {{ $customer->gender == 'Otro' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Teléfono / WhatsApp:</label>
                <input type="text" name="phone_number" class="form-control" value="{{ $customer->phone_number }}" required>
            </div>
            
            <div class="form-group">
                <label>Correo Electrónico:</label>
                <input type="email" name="email" class="form-control" value="{{ $customer->email }}" required>
            </div>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('customers.index') }}" class="btn" style="background-color: #4b5563; color: white;">Cancelar</a>
            <button type="submit" class="btn btn-warning">Actualizar Datos</button>
        </div>
    </form>
</div>
@endsection