@extends('layouts.app')

@section('title', 'Detalle de Compra #' . $purchase->id)
@section('header', 'Detalle de Ingreso')

@section('content')

    <style>
        .info-card { background-color: var(--bg-card); border-radius: 8px; padding: 20px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.05); }
        .info-label { color: #aab8c5; font-size: 0.85rem; margin-bottom: 5px; display: block; }
        .info-value { color: white; font-weight: bold; font-size: 1rem; }
        .serial-tag { background-color: #374151; color: #e5e7eb; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem; margin-right: 4px; display: inline-block; margin-top: 2px; border: 1px solid #4b5563; }
        
        /* Badges de estado (mismos del index) */
        .badge { padding: 5px 10px; border-radius: 15px; font-size: 0.75rem; font-weight: bold; text-transform: uppercase; }
        .badge-success { background-color: rgba(16, 185, 129, 0.2); color: #10b981; border: 1px solid #10b981; }
        .badge-warning { background-color: rgba(245, 158, 11, 0.2); color: #f59e0b; border: 1px solid #f59e0b; }
        .badge-danger  { background-color: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; }
    </style>

    <div style="margin-bottom: 20px;">
        <a href="{{ route('purchases.index') }}" class="btn" style="background-color: #4b5563; color: white;">
            <i class="fa-solid fa-arrow-left"></i> Volver al Historial
        </a>
        
        <button onclick="window.print()" class="btn btn-secondary" style="float: right;">
            <i class="fa-solid fa-print"></i> Imprimir
        </button>
    </div>

    <div class="info-card">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            
            <div>
                <span class="info-label">Fecha de Compra</span>
                <div class="info-value">
                    <i class="fa-regular fa-calendar"></i> {{ $purchase->purchase_date->format('d/m/Y H:i') }}
                </div>
            </div>

            <div>
                <span class="info-label">Proveedor</span>
                <div class="info-value">{{ $purchase->supplier->name }}</div>
                <small style="color: #6b7280;">{{ $purchase->supplier->phone_number }}</small>
            </div>

            <div>
                <span class="info-label">Nro. Factura / Recibo</span>
                <div class="info-value">
                    {{ $purchase->invoice_number ?? '---' }}
                </div>
            </div>

            <div>
                <span class="info-label">Estado</span>
                @php
                    $status = $purchase->purchase_status;
                    $statusValue = is_object($status) ? $status->value : $status;
                    $badgeClass = match($statusValue) {
                        'Completado' => 'badge-success',
                        'Cancelado' => 'badge-danger',
                        default => 'badge-warning',
                    };
                @endphp
                <span class="badge {{ $badgeClass }}">{{ $statusValue }}</span>
            </div>
        </div>

        <hr style="border-color: rgba(255,255,255,0.1); margin: 15px 0;">

        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <div>
                <span class="info-label">Registrado Por</span>
                <div class="info-value">{{ $purchase->employee->name }}</div>
            </div>
            <div>
                <span class="info-label">Método de Pago</span>
                <div class="info-value">{{ $purchase->payment_method }}</div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <h3 style="margin-bottom: 15px; font-size: 1.1rem; color: #aab8c5;">Productos Adquiridos</h3>
        
        <table class="table">
            <thead>
                <tr>
                    <th width="40%">Producto / Descripción</th>
                    <th width="15%" style="text-align: center;">Cantidad</th>
                    <th width="20%" style="text-align: right;">Costo Unitario</th>
                    <th width="25%" style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($purchase->details as $detail)
                <tr>
                    <td>
                        <div style="font-weight: bold; color: white;">
                            {{ $detail->product->name }}
                        </div>
                        <div style="font-size: 0.85em; color: #6b7280;">
                            Código: {{ $detail->product->code }}
                        </div>

                        @php
                            $productSerials = $purchase->productItems->where('product_id', $detail->product_id);
                        @endphp

                        @if($productSerials->count() > 0)
                            <div style="margin-top: 8px;">
                                <small style="color: #aab8c5; display:block; margin-bottom:2px;">Números de Serie:</small>
                                @foreach($productSerials as $item)
                                    <span class="serial-tag">{{ $item->serial_number }}</span>
                                @endforeach
                            </div>
                        @endif
                    </td>
                    
                    <td style="text-align: center; font-size: 1.1em;">
                        {{ $detail->quantity }}
                    </td>
                    
                    <td style="text-align: right;">
                        Bs. {{ number_format($detail->unit_cost, 2) }}
                    </td>
                    
                    <td style="text-align: right; font-weight: bold;">
                        Bs. {{ number_format($detail->total_cost, 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background-color: rgba(255,255,255,0.05);">
                    <td colspan="3" style="text-align: right; padding: 20px; font-size: 1.2rem; color: #aab8c5;">
                        TOTAL COMPRA:
                    </td>
                    <td style="text-align: right; padding: 20px; font-size: 1.5rem; font-weight: bold; color: #10b981;">
                        Bs. {{ number_format($purchase->total_amount, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

@endsection