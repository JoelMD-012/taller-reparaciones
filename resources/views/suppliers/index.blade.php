@extends('layouts.app')

@section('title', 'Proveedores')
@section('header', 'Lista de Proveedores')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="action-bar">
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            <x-icons.plus class="icon-sm" /> Nuevo Proveedor
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Empresa / Nombre</th>
                    <th>Contacto</th>
                    <th>Dirección (Ubicación)</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $supplier)
                <tr>
                    <td class="font-bold text-white">
                        {{ $supplier->name }}
                    </td>
                    <td>
                        <div class="contact-row">
                            <x-icons.phone class="icon-sm" />
                            <a href="https://wa.me/591{{ $supplier->phone_number }}" target="_blank">
                                {{ $supplier->phone_number }}
                            </a>
                        </div>
                        <div class="contact-row">
                            <x-icons.envelope class="icon-sm" /> 
                            {{ $supplier->email }}
                        </div>
                    </td>
                    <td>
                        @if($supplier->address)
                            <div class="contact-row">
                                <x-icons.location-dot class="icon-sm" /> 
                                {{ $supplier->address->address }}
                            </div>

                            @if($supplier->address->latitude && $supplier->address->longitude)
                                <div style="margin-top: 5px;">
                                    <a href="http://googleusercontent.com/maps.google.com/?q={{ $supplier->address->latitude }},{{ $supplier->address->longitude }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer"
                                       class="link-map">
                                        
                                        <x-icons.map-location-dot class="icon-sm" /> Ver en Mapa
                                    </a>
                                </div>
                            @endif
                        @else
                            <span class="text-subtle">Sin dirección</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm">
                            <x-icons.pen class="icon-sm" />
                        </a>
                        
                        <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="form-inline" onsubmit="return confirm('¿Borrar proveedor?');">
                            @csrf @method('DELETE')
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