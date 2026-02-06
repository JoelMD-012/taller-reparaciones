@extends('layouts.app')
@section('title', 'Reparaciones')
@section('header', 'Gestión de Servicio Técnico')

@section('content')

<style>
    /* --- ESTILOS GENERALES Y TABLA --- */
    .filter-container {
        margin-bottom: 20px;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        background-color: #1f2937; /* Fondo oscuro panel */
        padding: 15px;
        border-radius: 8px;
        border: 1px solid #374151;
    }

    .filter-label {
        color: #e5e7eb;
        font-weight: 500;
    }

    .filter-select {
        background-color: #374151;
        color: white;
        border: 1px solid #4b5563;
        padding: 8px 12px;
        border-radius: 6px;
        outline: none;
        cursor: pointer;
    }
    
    .filter-select:focus {
        border-color: #3b82f6;
    }

    .table-container {
        background-color: #1f2937;
        border-radius: 8px;
        border: 1px solid #374151;
        overflow: hidden;
    }

    .cell-id {
        font-family: monospace;
        color: #9ca3af;
        font-weight: bold;
    }

    .cell-date-sub {
        color: #6b7280;
        font-size: 0.85em;
        margin-top: 2px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .cell-customer {
        font-weight: bold;
        color: #e5e7eb;
    }

    .cell-device {
        display: block;
        color: #9ca3af;
        font-size: 0.85em;
    }

    .cell-desc {
        max-width: 250px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        color: #d1d5db;
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.75em;
        font-weight: bold;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .cell-total {
        font-weight: bold;
        font-size: 1.05em;
        /* El color es dinámico, se aplica inline */
    }

    .action-buttons {
        display: flex;
        justify-content: flex-end;
        gap: 5px;
    }

    .icon-user {
        width: 12px; 
        height: 12px;
    }
</style>

<div class="filter-container">
    <form action="{{ route('repairs.index') }}" method="GET" id="filterForm">
        <label for="date_filter" class="filter-label">Filtrar por Fecha:</label>
        <select name="date_filter" id="date_filter" class="filter-select" onchange="document.getElementById('filterForm').submit()">
            <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Hoy</option>
            <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>Semana Actual (Lun-Dom)</option>
            <option value="last_week" {{ request('date_filter') == 'last_week' ? 'selected' : '' }}>Semana Pasada</option>
            <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>Mes Actual</option>
            <option value="last_month" {{ request('date_filter') == 'last_month' ? 'selected' : '' }}>Mes Anterior</option>
            <option value="year" {{ request('date_filter') == 'year' ? 'selected' : '' }}>Este Año</option>
            <option value="all" {{ request('date_filter') == 'all' ? 'selected' : '' }}>Histórico Completo</option>
            
        </select>
    </form>
</div>

<div class="table-container">
    <table class="table">
        <thead>
            <tr>
                <th>Orden #</th>
                <th>Fecha Ingreso / Recepcionista</th> 
                <th>Cliente / Equipo</th>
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
                    <div class="cell-date-sub">
                        <x-icons.user class="icon-sm icon-user" />
                        {{ $repair->employee->name }}
                        {{$repair->employee->last_name}}
                    </div>
                </td>
                
                <td>
                    <div class="cell-customer">{{ $repair->customer->fullname }}</div>
                    <small class="cell-device">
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
                    {{-- El color de fondo del badge sigue siendo dinámico --}}
                    <span class="status-badge" style="background-color: {{ $repair->repair_status->color() }}">
                        {{ $repair->repair_status->label() }}
                    </span>
                </td>
                
                {{-- AQUÍ EL CAMBIO: El color del texto ahora hereda el color del estado --}}
                <td class="cell-total text-right" style="color: {{ $repair->repair_status->color() }}">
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

            @if($repairs->isEmpty())
            <tr>
                <td colspan="7" style="text-align: center; padding: 20px; color: #9ca3af;">
                    No se encontraron reparaciones para el filtro seleccionado.
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>

@endsection