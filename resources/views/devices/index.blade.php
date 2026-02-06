@extends('layouts.app')
@section('title', 'Equipos Registrados')
@section('header', 'Dispositivos de Clientes')

@section('content')
    <div style="text-align: right; margin-bottom: 20px;">
        <a href="{{ route('devices.create') }}" class="btn btn-primary">
            <x-icons.laptop-medical class="icon-sm" /> Registrar Equipo
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Cliente</th>
                    <th>Equipo (Tipo/Marca/Modelo)</th>
                    <th>Detalle / Estado</th>
                    <th>Serial / IMEI</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($devices as $device)
                <tr>
                    <td style="font-weight: bold; color: white;">
                        {{ $device->customer->fullname }}
                    </td>
                    <td>
                        <span class="badge" style="background:#374151; color:#e5e7eb; margin-right:5px;">
                            {{ $device->type->device_type }}
                        </span>
                        <span style="color: #3b82f6; font-weight: bold;">
                            {{ $device->model->manufacturer->manufacturer }} {{ $device->model->model }}
                        </span>
                    </td>
                    <td style="color: #aab8c5; font-size: 0.9em;">
                        {{Str::limit($device->device_detail, 40) }}
                    </td>
                    <td style="font-family: monospace;">
                        {{ $device->serial_number ?? '---' }}
                    </td>
                    <td>
                        <a href="{{ route('devices.show', $device->id) }}" class="btn btn-info btn-sm" title="Ver Historial del Equipo" style="background-color: #0ea5e9; border: none; color: white;">
                            <x-icons.eye class="icon-sm" />
                        </a>

                        <a href="{{ route('repairs.create', ['device_id' => $device->id]) }}" class="btn btn-success btn-sm" title="Nueva Reparación">
                            <x-icons.wrench class="icon-sm" />
                        </a>
                        
                        <a href="{{ route('devices.edit', $device->id) }}" class="btn btn-warning btn-sm">
                            <x-icons.pen class="icon-sm" />
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection