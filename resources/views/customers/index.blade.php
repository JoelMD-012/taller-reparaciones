@extends('layouts.app')

@section('title', 'Clientes - DFASTORE')
@section('header', 'Directorio de Clientes')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div style="margin-bottom: 20px; text-align: right;">
        <a href="{{ route('customers.create') }}" class="btn btn-primary">
            <x-icons.plus class="icon-sm" /> Nuevo Cliente
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Nombre Completo</th>
                    <th>Datos Personales</th> 
                    <th>Contacto</th>
                    <th class="text-right">Acciones</th> </tr>
            </thead>

            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td style="font-weight: bold; color: white;">
                        {{ $customer->fullname }}
                    </td>
                    <td>
                        <div style="margin-bottom: 4px;">
                            <x-icons.calendar class="icon-sm" />
                            {{ $customer->birth_date ? $customer->birth_date->format('d/m/Y') : 'N/A' }}
                        </div>
                        <div style="font-size: 0.85em; color: #aab8c5;">
                            <x-icons.person-half-dress class="icon-sm" /> {{ $customer->gender }}
                        </div>
                    </td>
                    <td>
                        <div style="margin-bottom: 4px;">
                            <x-icons.phone class="icon-sm" />
                            <a href="https://wa.me/591{{ $customer->phone_number }}" target="_blank" style="color: inherit; text-decoration: none;">
                                {{ $customer->phone_number }}
                            </a>
                        </div>
                        <div>
                            <x-icons.envelope class="icon-sm" /> {{ $customer->email }}
                        </div>
                    </td>
                    
                    <td>
                        <div class="action-buttons"> <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning btn-sm" title="Editar">
                                <x-icons.pen class="icon-sm" />
                            </a>

                            <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de eliminar a este cliente?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                    <x-icons.trash class="icon-sm" />
                                </button>
                            </form>
                        </div>
                    </td>
                    
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection