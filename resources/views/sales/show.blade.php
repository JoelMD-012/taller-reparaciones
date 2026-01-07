@extends('layouts.app')

@section('title', 'Detalle de Venta #' . $sale->id)
@section('header', 'Comprobante de Venta')

@section('content')

    <div class="action-bar" style="display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('sales.index') }}" class="btn btn-secondary">
            <x-icons.arrow-left class="icon-sm" /> Volver al Historial
        </a>
        
        <button onclick="window.print()" class="btn btn-primary">
            <x-icons.print class="icon-sm" /> Imprimir Comprobante
        </button>
    </div>

    <div class="info-card">
        <div class="info-grid">
            
            <div>
                <span class="info-label">Fecha de Emisión</span>
                <div class="info-value">
                    {{ $sale->sale_date->format('d/m/Y') }}
                    <small class="text-muted" style="font-weight: normal;">{{ $sale->sale_date->format('H:i') }}</small>
                </div>
            </div>

            <div>
                <span class="info-label">Cliente</span>
                <div class="info-value">{{ $sale->customer->fullname }}</div>
                <div class="text-muted" style="font-size: 0.85em; margin-top: 2px;">
                    <x-icons.phone class="icon-sm" /> {{ $sale->customer->phone_number }}
                </div>
            </div>

            <div>
                <span class="info-label">Vendedor</span>
                <div class="info-value">{{ $sale->employee->name }}</div>
            </div>

            <div class="text-right">
                <span class="info-label">Estado Actual</span>
                @php
                    $status = $sale->sale_status;
                    $val = is_object($status) ? $status->value : $status;
                @endphp
                
                <span class="badge {{ $val == 'Completado' ? 'badge-completed' : 'badge-canceled' }}">
                    {{ $val }}
                </span>
                
                <div class="text-muted" style="margin-top: 8px; font-size: 0.9em;">
                    Pago: <strong>{{ $sale->payment_method }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container receipt-table-container">
        <table class="table" style="margin-bottom: 0;">
            <thead class="receipt-thead">
                <tr>
                    <th class="receipt-th">Descripción del Producto</th>
                    <th class="text-center">Garantía Hasta</th>
                    <th class="text-center">Cant.</th>
                    <th class="text-right">Precio Unit.</th>
                    <th class="text-right" style="padding-right: 25px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->products as $detail)
                <tr class="receipt-row">
                    <td class="receipt-td">
                        <div class="font-bold text-white" style="font-size: 1.05em;">
                            {{ $detail->product->name }}
                        </div>
                        <div class="product-code">
                            Código: {{ $detail->product->code ?? 'S/C' }}
                        </div>
                    </td>
                    
                    <td class="text-center text-muted">
                        @if($detail->warranty_expires_at)
                            <i class="fa-solid fa-shield-halved text-success"></i> 
                            {{ $detail->warranty_expires_at->format('d/m/Y') }}
                        @else
                            <span>Sin Garantía</span>
                        @endif
                    </td>

                    <td class="text-center font-bold text-white">
                        {{ $detail->quantity }}
                    </td>
                    
                    <td class="text-right text-muted">
                        Bs. {{ number_format($detail->unit_price, 2) }}
                    </td>
                    
                    <td class="text-right font-bold text-white" style="padding-right: 25px;">
                        Bs. {{ number_format($detail->quantity * $detail->unit_price, 2) }}
                    </td>
                </tr>
                @endforeach
            </tbody>
            
            <tfoot class="receipt-footer">
                <tr>
                    <td colspan="4" class="total-label">
                        TOTAL A PAGAR:
                    </td>
                    <td class="total-value">
                        Bs. {{ number_format($sale->total_amount, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="text-center text-muted" style="margin-top: 30px; font-size: 0.85em;">
        <p>Gracias por su compra. Para reclamos de garantía es indispensable presentar este comprobante.</p>
    </div>

@endsection