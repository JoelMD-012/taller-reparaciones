@extends('layouts.app')

@section('title', 'Historial de Ventas')
@section('header', 'Ventas Realizadas')

@section('content')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="action-bar">
        <a href="{{ route('sales.create') }}" class="btn btn-primary">
            <x-icons.cash-register class="icon-sm" /> Nueva Venta
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Vendedor</th>
                    <th>Método</th>
                    <th class="text-right">Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sales as $sale)
                <tr>
                    <td>{{ $sale->sale_date->format('d/m/Y H:i') }}</td>
                    <td class="font-bold text-white">{{ $sale->customer->fullname }}</td>
                    <td>{{ $sale->employee->name }}</td>
                    <td>{{ $sale->payment_method }}</td>
                    <td class="text-right font-bold text-primary">
                        Bs. {{ number_format($sale->total_amount, 2) }}
                    </td>
                    <td>
                        <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-warning btn-sm">
                            <x-icons.eye class="icon-sm" />
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center">No hay ventas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection