@extends('layouts.app')

@section('title', 'Historial de Compras')
@section('header', 'Compras y Abastecimiento')

@section('content')

    <style>
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }
        .badge-success { background-color: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981; }
        .badge-warning { background-color: rgba(245, 158, 11, 0.2); color: #f59e0b; border: 1px solid #f59e0b; }
        .badge-danger  { background-color: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
        .text-muted { color: #6b7280; font-size: 0.85em; }
        .invoice-tag { background: #374151; padding: 2px 6px; border-radius: 4px; font-family: monospace; font-size: 0.9em; }
    </style>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div style="margin-bottom: 20px; text-align: right;">
        <a href="{{ route('purchases.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-cart-plus"></i> Registrar Nueva Compra
        </a>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Fecha / Factura</th>
                    <th>Proveedor</th>
                    <th>Registrado Por</th>
                    <th>Estado / Pago</th>
                    <th style="text-align: right;">Total</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchases as $purchase)
                <tr>
                    <td>
                        <div style="font-weight: bold; margin-bottom: 3px;">
                            {{ $purchase->purchase_date->format('d/m/Y') }}
                        </div>
                        <div class="text-muted">
                            {{ $purchase->purchase_date->format('H:i A') }}
                        </div>
                        @if($purchase->invoice_number)
                            <div style="margin-top: 5px;">
                                <span class="invoice-tag">
                                    <i class="fa-solid fa-file-invoice"></i> {{ $purchase->invoice_number }}
                                </span>
                            </div>
                        @endif
                    </td>

                    <td>
                        <div style="font-weight: bold; color: white;">
                            {{ $purchase->supplier->name }}
                        </div>
                        <div class="text-muted">
                            <i class="fa-solid fa-phone" style="font-size: 0.8em;"></i> {{ $supplier->phone_number ?? 'S/N' }}
                        </div>
                    </td>

                    <td>
                        <i class="fa-solid fa-user-tie"></i> {{ $purchase->employee->name ?? 'Sistema' }}
                    </td>

                    <td>
                        @php
                            $status = $purchase->purchase_status; // Puede ser objeto Enum o string
                            $statusValue = is_object($status) ? $status->value : $status;
                            
                            $badgeClass = 'badge-warning'; // Por defecto
                            if($statusValue === 'Completado') $badgeClass = 'badge-success';
                            if($statusValue === 'Cancelado') $badgeClass = 'badge-danger';
                        @endphp

                        <span class="badge {{ $badgeClass }}">
                            {{ $statusValue }}
                        </span>
                        
                        <div style="margin-top: 5px; font-size: 0.85em; color: #aab8c5;">
                            <i class="fa-solid fa-wallet"></i> {{ $purchase->payment_method }}
                        </div>
                    </td>

                    <td style="text-align: right;">
                        <div style="font-size: 1.1em; font-weight: bold; color: #10b981;">
                            Bs. {{ number_format($purchase->total_amount, 2) }}
                        </div>
                    </td>

                    <td>
                        <a href="{{ route('purchases.show', $purchase->id) }}" class="btn btn-warning btn-sm" title="Ver Detalles">
                            <i class="fa-solid fa-eye"></i>
                        </a>

                        @if($statusValue !== 'Cancelado')
                            <form action="#" method="POST" style="display:inline-block;" onsubmit="return confirm('¿Anular esta compra? Esto revertirá el stock.');">
                                @csrf
                                <button type="button" class="btn btn-danger btn-sm" title="Anular Compra" disabled style="opacity: 0.5; cursor: not-allowed;">
                                    <i class="fa-solid fa-ban"></i>
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 30px; color: #aaa;">
                        <i class="fa-solid fa-box-open fa-2x" style="margin-bottom: 10px;"></i><br>
                        No se han registrado compras todavía.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection