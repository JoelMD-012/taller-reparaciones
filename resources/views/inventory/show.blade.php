@extends('layouts.app')

@section('title', 'Detalle de Inventario')
@section('header', 'Stock por Series')

@section('content')

    <div style="margin-bottom: 20px;">
        <a href="{{ route('inventory.index') }}" class="btn" style="background-color: #4b5563; color: white;">
            <i class="fa-solid fa-arrow-left"></i> Volver al Inventario
        </a>
    </div>

    <div class="card" style="padding: 20px; margin-bottom: 20px; border-left: 5px solid #3b82f6;">
        <h2 style="margin: 0; color: white;">{{ $product->name }}</h2>
        <div style="display: flex; gap: 20px; margin-top: 10px; color: #aab8c5;">
            <span><i class="fa-solid fa-barcode"></i> {{ $product->code }}</span>
            <span><i class="fa-solid fa-tag"></i> {{ $product->type->product_type ?? 'N/A' }}</span>
            <span><i class="fa-solid fa-box"></i> Stock Total: <strong>{{ $product->quantity }}</strong></span>
        </div>
    </div>

    <h3 style="margin-bottom: 15px; color: #aab8c5;">Números de Serie Disponibles</h3>

    @if($availableSerials->count() > 0)
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
            @foreach($availableSerials as $item)
                <div style="background-color: var(--bg-card); padding: 15px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); text-align: center;">
                    <div style="font-family: monospace; font-size: 1.1em; color: #10b981; margin-bottom: 5px;">
                        {{ $item->serial_number }}
                    </div>
                    <div style="font-size: 0.75em; color: #6b7280;">
                        Ingreso: {{ $item->created_at->format('d/m/Y') }}
                    </div>
                    <div style="font-size: 0.75em; color: #6b7280;">
                        Compra #{{ $item->purchase_id }}
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="text-align: center; padding: 40px; background: var(--bg-card); border-radius: 10px; color: #6b7280;">
            <i class="fa-solid fa-box-open fa-3x" style="margin-bottom: 15px;"></i>
            <p>Este producto tiene stock registrado, pero no tiene números de serie individuales asociados o disponibles.</p>
        </div>
    @endif

@endsection