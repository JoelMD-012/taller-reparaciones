@extends('layouts.app')
@section('title', 'Reparaciones')
@section('header', 'Gestión de Servicio Técnico')

@section('content')

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Orden #</th>
                <th>Fecha Ingreso / Recepcionista</th> <th>Cliente / Equipo</th>
                <th>Problema</th>
                <th>Estado</th>
                <th class="text-right">Total Est.</th>
                <th class="text-right">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($repairs as $repair)
            <tr>
                <td class="cell-id">#{{ str_pad($repair->id, 5, '0', STR_PAD_LEFT) }}</td>
                
                <td>
                    <div>{{ $repair->admission_date->format('d/m/y H:i') }}</div>
                    <div style="color: #6b7280; font-size: 0.85em; margin-top: 2px;">
                        <x-icons.user class="icon-sm" style="width: 12px; height: 12px; display:inline;" />
                        {{ $repair->employee->name }}
                    </div>
                </td>
                
                <td>
                    <div class="cell-customer">{{ $repair->customer->fullname }}</div>
                    <small class="cell-device">
                        {{-- Accedemos a Fabricante -> Fabricante y luego Modelo -> Modelo --}}
                        {{ $repair->device->model->manufacturer->manufacturer ?? '' }} 
                        {{ $repair->device->model->model ?? 'Dispositivo' }}
                    </small>
                </td>
                
                <td>
                    <div class="cell-desc" title="{{ $repair->reported_defects }}">
                        {{ $repair->reported_defects }}
                    </div>
                </td>
                
                <td>
                    <span class="status-badge" style="background-color: {{ $repair->repair_status->color() }}">
                        {{ $repair->repair_status->label() }}
                    </span>
                </td>
                
                <td class="cell-total">
                    Bs. {{ number_format($repair->total_amount, 2) }}
                </td>
                
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('repairs.show', $repair->id) }}" class="btn btn-warning btn-sm" title="Ver Detalles">
                            <x-icons.eye class="icon-sm" />
                        </a>
                        <a href="#" class="btn btn-primary btn-sm" title="Checklist">
                            <x-icons.list-check class="icon-sm" />
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection