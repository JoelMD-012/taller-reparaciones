@extends('layouts.app')

@section('title', 'Inventario General')
@section('header', 'Control de Inventario')

@section('content')

    <div class="stats-grid">
        <div class="card stat-card">
            <div>
                <h3 class="stat-title">Total Unidades en Stock</h3>
                <span class="stat-value">{{ number_format($totalItems) }}</span>
            </div>
            <!-- <i class="fa-solid fa-boxes-stacked fa-3x stat-icon text-primary"></i> -->
             <x-icons.boxes-stacked class="icon-lg stat-icon text-primary" />
        </div>
        
        <div class="card stat-card">
            <div>
                <h3 class="stat-title">Valorización del Inventario (Costo)</h3>
                <span class="stat-value text-success">Bs. {{ number_format($totalValue, 2) }}</span>
            </div>
            <!-- <i class="fa-solid fa-sack-dollar fa-3x stat-icon text-success"></i> -->
             <x-icons.sack-dollar class="icon-lg stat-icon text-success" />
        </div>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Producto / Código</th>
                    <th>Categoría</th>
                    <th class="text-center">Stock</th>
                    <th class="text-right">Costo Prom.</th>
                    <th class="text-right">Precio Venta</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        <div class="font-bold text-white">{{ $product->name }}</div>
                        <div class="product-code">
                            <x-icons.barcode class="icon-sm" /> {{ $product->code ?? 'S/C' }}
                        </div>
                    </td>
                    <td>
                        <span class="badge-category">
                            {{ $product->type->product_type ?? 'Gral' }}
                        </span>
                        <div class="product-brand">
                            Marca: {{ $product->brand->brand ?? 'Genérica' }}
                        </div>
                    </td>
                    
                    <td class="text-center">
                        @if($product->quantity <= 2)
                            <span class="stock-badge stock-low">
                                <x-icons.circle-exclamation class="icon icon-sm" /> {{ $product->quantity }}
                            </span>
                        @else
                            <span class="stock-badge stock-ok">
                                {{ $product->quantity }}
                            </span>
                        @endif
                    </td>

                    <td class="text-right text-muted">
                        {{ number_format($product->cost, 2) }}
                    </td>

                    <td class="text-right font-bold text-white">
                        {{ number_format($product->sale_price, 2) }}
                    </td>

                    <td>
                        <a href="{{ route('inventory.show', $product->id) }}" class="btn btn-primary btn-sm" title="Ver Números de Serie">
                            <x-icons.list-ol class="icon-sm" />
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection