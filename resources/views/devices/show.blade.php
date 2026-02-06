@extends('layouts.app')

@section('title', 'Detalles del Dispositivo')
@section('header', 'Ficha Técnica e Historial')

@section('content')

<style>
    .info-card {
        background-color: #1f2937;
        border: 1px solid #374151;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
    }
    
    .label-text {
        color: #9ca3af;
        font-size: 0.85em;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 5px;
    }

    .value-text {
        color: #f3f4f6;
        font-size: 1.1em;
        font-weight: 500;
    }

    .specs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #374151;
    }

    .spec-item {
        background: rgba(255,255,255,0.03);
        padding: 10px;
        border-radius: 6px;
    }
</style>

<div class="row">
    <div class="col-md-4">
        <div class="info-card" style="text-align: center; padding: 40px 20px;">
            <div style="font-size: 5em; color: #4b5563; margin-bottom: 10px;">
                @if($device->type->device_type == 'Laptop') <x-icons.laptop class="icon-lg" />
                @elseif($device->type->device_type == 'Celular') <x-icons.mobile-screen class="icon-lg" />
                @elseif($device->type->device_type == 'Impresora') <x-icons.print class="icon-lg" />
                @elseif($device->type->device_type == 'PC Escritorio') <x-icons.desktop class="icon-lg" />
                @else <i class="fa-solid fa-plug"></i> @endif
            </div>
            <h2 style="color: white; margin: 0;">{{ $device->model->manufacturer->manufacturer }}{{ $device->model->model }}</h2>
            <div style="color: #3b82f6; font-weight: bold; font-size: 1.2em;">
                {{$device->type->device_type}}
            </div>
            <div style="margin-top: 10px; background: #374151; display: inline-block; padding: 5px 15px; border-radius: 20px; font-family: monospace;">
                S/N: {{ $device->serial_number ?? 'No Registrado' }}
            </div>
        </div>
        
        <div class="info-card">
            <h4 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 15px;">
                Propietario
            </h4>
            <div class="label-text">Nombre Completo</div>
            <div class="value-text">{{ $device->customer->fullname }}</div>
            
            <div class="label-text" style="margin-top: 15px;">Contacto</div>
            <div class="value-text">
                <i class="fa-solid fa-phone" style="font-size: 0.8em;"></i> {{ $device->customer->phone_number }} <br>
                
            </div>
        </div>
    </div>

    <div class="col-md-8">
        
        <div class="info-card">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h4 style="color: #aab8c5; margin: 0;">Especificaciones Técnicas</h4>
                <a href="{{ route('devices.edit', $device->id) }}" class="btn btn-sm btn-secondary">
                    <x-icons.pen class="icon-sm" /> Editar
                </a>
            </div>

            @if(!empty($device->specifications))
                <div class="specs-grid">
                    @foreach($device->specifications as $key => $value)
                        <div class="spec-item">
                            <div class="label-text">{{ $key }}</div>
                            <div class="value-text" style="font-size: 1em;">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="color: #6b7280; margin-top: 15px; font-style: italic;">
                    No se han registrado especificaciones detalladas.
                </p>
            @endif
        </div>

        <div class="info-card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h4 style="color: #aab8c5; margin: 0;">Historial de Servicios</h4>
                <a href="{{ route('repairs.create', ['device_id' => $device->id]) }}" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-plus"></i> Nueva Orden
                </a>
            </div>

            <div class="table-container" style="border: none; background: transparent;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo / Problema</th>
                            <th>Estado</th>
                            <th>Técnico</th>
                            <th class="text-right">Monto</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($device->repairs as $repair)
                            <tr>
                                <td>{{ $repair->admission_date->format('d/m/Y') }}</td>
                                <td>
                                    <span style="font-weight: bold; font-size: 0.85em; color: {{ $repair->type == 'repair' ? '#f87171' : '#60a5fa' }}">
                                        {{ $repair->type->label()}}
                                    </span>
                                    <div style="font-size: 0.85em; color: #9ca3af; max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        {{ $repair->reported_defects }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge" style="background-color: {{ $repair->repair_status->color() }}">
                                        {{ $repair->repair_status->label() }}
                                    </span>
                                </td>
                                <td style="font-size: 0.85em;">{{ $repair->employee->name }}</td>
                                <td class="text-right">Bs. {{ number_format($repair->total_amount, 2) }}</td>
                                <td class="text-right">
                                    <a href="{{ route('repairs.show', $repair->id) }}" class="btn btn-sm btn-info" title="Ver Orden">
                                        <i class="fa-solid fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align: center; color: #6b7280; padding: 20px;">
                                    Este equipo no tiene historial de reparaciones.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('devices.index') }}" class="btn btn-secondary">
        <i class="fa-solid fa-arrow-left"></i> Volver a Lista
    </a>
</div>

@endsection