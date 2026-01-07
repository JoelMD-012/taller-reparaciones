@extends('layouts.app')

@section('title', 'Orden de Reparación #' . $repair->id)
@section('header', 'Detalle de Servicio Técnico')

@section('content')

    <style>
        .info-card { background-color: var(--bg-card); border-radius: 8px; padding: 25px; margin-bottom: 20px; border: 1px solid rgba(255,255,255,0.05); }
        .section-title { color: #aab8c5; font-size: 0.9rem; margin-bottom: 10px; border-bottom: 1px solid #444; padding-bottom: 5px; text-transform: uppercase; letter-spacing: 1px; }
        .data-label { color: #6b7280; font-size: 0.85em; display: block; }
        .data-value { color: white; font-weight: bold; font-size: 1.1em; margin-bottom: 15px; }
        
        /* Galería de Imágenes */
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-top: 15px; }
        .gallery-item { position: relative; border-radius: 8px; overflow: hidden; border: 1px solid #555; aspect-ratio: 1/1; cursor: pointer; transition: transform 0.2s; }
        .gallery-item:hover { transform: scale(1.02); border-color: #3b82f6; }
        .gallery-item img { width: 100%; height: 100%; object-fit: cover; }
        
        /* Estilos Impresión */
        @media print {
            .btn-area, .sidebar, .status-selector-container { display: none !important; }
            .main-content { margin: 0; width: 100%; }
            body { background: white; color: black; }
            .info-card { border: 1px solid #ddd; background: white; color: black; }
            .data-value { color: black; }
            /* Mostrar badge estático al imprimir en lugar del select */
            .print-status-badge { display: block !important; border: 1px solid #000; padding: 5px; }
        }
        .print-status-badge { display: none; }
    </style>

    @if(session('success'))
        <div class="alert alert-success" style="margin-bottom: 20px; background: rgba(16,185,129,0.2); color: #10b981; padding: 10px; border-radius: 5px; border: 1px solid #10b981;">
            {{ session('success') }}
        </div>
    @endif

    <div class="btn-area" style="margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
        <a href="{{ route('repairs.index') }}" class="btn btn-secondary">
            <x-icons.arrow-left class="icon-sm" /> Volver
        </a>
        
        <div style="display: flex; gap: 10px;">
            <button onclick="window.print()" class="btn btn-secondary">
                <x-icons.print class="icon-sm" /> Imprimir
            </button>
            
            @if($repair->repair_status !== App\Enums\RepairStatus::DELIVERED)
                <form action="{{ route('repairs.update-status', $repair->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <input type="hidden" name="status" value="delivered">
                    <button type="submit" class="btn btn-success" onclick="return confirm('¿Confirmar entrega del equipo?')">
                        <x-icons.check class="icon-sm" /> Entregar Equipo
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="info-card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
            <div>
                <h2 style="margin: 0; color: #3b82f6;">Orden #{{ str_pad($repair->id, 6, '0', STR_PAD_LEFT) }}</h2>
                <span style="color: #aab8c5; font-size: 0.9em;">
                    Ingreso: {{ $repair->admission_date->format('d/m/Y H:i') }}
                </span>
            </div>
            
            <div style="text-align: right;">
                <div class="data-label" style="margin-bottom: 5px;">Estado Actual:</div>
                
                <div class="status-selector-container">
                    <form action="{{ route('repairs.update-status', $repair->id) }}" method="POST">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" 
                        style="background-color: {{ $repair->repair_status->color() }}; 
                            color: white; 
                            border: 1px solid rgba(255,255,255,0.2); 
                            padding: 8px 15px; 
                            border-radius: 20px; 
                            font-size: 0.9rem; 
                            font-weight: bold; 
                            cursor: pointer;
                            outline: none;
                            text-align: center;
                            min-width: 150px;
                            -webkit-appearance: none; /* Importante para Chrome/Safari */
                            -moz-appearance: none;    /* Importante para Firefox */
                            appearance: none;">
                    
                    @foreach(App\Enums\RepairStatus::cases() as $status)
                        <option value="{{ $status->value }}" 
                                style="background-color: #1f2937; color: white;" 
                                {{ $repair->repair_status === $status ? 'selected' : '' }}>
                            {{ $status->label() }}
                        </option>
                    @endforeach
                </select>
                    </form>
                </div>

                <div class="print-status-badge">
                    {{ $repair->repair_status->label() }}
                </div>

                @if($repair->estimated_delivery_date)
                    <div style="margin-top: 8px; color: #f59e0b; font-size: 0.85em;">
                        <i class="fa-regular fa-clock"></i> Entrega Est.: {{ $repair->estimated_delivery_date->format('d/m/Y H:i') }}
                    </div>
                @endif
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
            <div>
                <div class="section-title">Datos del Cliente</div>
                <div class="data-label">Cliente:</div>
                <div class="data-value">{{ $repair->customer->fullname }}</div>
                
                <div class="data-label">Teléfono:</div>
                <div class="data-value">{{ $repair->customer->phone_number }}</div>

                <div class="section-title" style="margin-top: 20px;">Datos del Dispositivo</div>
                <div class="data-label">Equipo:</div>
                <div class="data-value">
                    {{ $repair->device->model->manufacturer->manufacturer ?? '' }} 
                    {{ $repair->device->model->model ?? 'Modelo Desconocido' }}
                </div>
                
                <div class="data-label">Serial / IMEI:</div>
                <div class="data-value" style="font-family: monospace;">
                    {{ $repair->device->serial_number ?? '---' }}
                </div>
            </div>

            <div>
                <div class="section-title">Reporte de Falla</div>
                <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                    <p style="margin: 0; color: #e5e7eb;">{{ $repair->reported_defects }}</p>
                </div>

                <div class="section-title">Observaciones de Recepción</div>
                <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px;">
                    <p style="margin: 0; color: #aab8c5; font-style: italic;">
                        {{ $repair->observations ?? 'Sin observaciones.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container">
        <h3 class="section-title" style="margin: 15px 0; border: none; color: white;">Desglose de Costos</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Descripción (Servicio / Repuesto)</th>
                    <th style="text-align: center;">Tipo</th>
                    <th style="text-align: center;">Cant.</th>
                    <th style="text-align: right;">Costo Unit.</th>
                    <th style="text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                {{-- 1. LISTAR SERVICIOS (MANO DE OBRA) --}}
                @foreach($repair->details as $detail)
                <tr>
                    <td>{{ $detail->detail }}</td>
                    <td style="text-align: center;"><span style="color: #aab8c5; font-size: 0.85em;">Servicio</span></td>
                    <td style="text-align: center;">1</td>
                    <td style="text-align: right;">Bs. {{ number_format($detail->price, 2) }}</td>
                    <td style="text-align: right; font-weight: bold;">Bs. {{ number_format($detail->price, 2) }}</td>
                </tr>
                @endforeach

                {{-- 2. LISTAR REPUESTOS (MATERIALES) --}}
                @foreach($repair->materials as $material)
                <tr>
                    <td>
                        {{ $material->product->name }} 
                        <small style="color: #6b7280;">({{ $material->product->code ?? 'S/C' }})</small>
                    </td>
                    <td style="text-align: center;"><span style="color: #3b82f6; font-size: 0.85em;">Repuesto</span></td>
                    <td style="text-align: center;">{{ $material->quantity }}</td>
                    <td style="text-align: right;">Bs. {{ number_format($material->unit_price, 2) }}</td>
                    <td style="text-align: right; font-weight: bold;">Bs. {{ number_format($material->unit_price * $material->quantity, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background: rgba(16, 185, 129, 0.1);">
                    <td colspan="4" style="text-align: right; font-weight: bold; padding: 15px; color: #aab8c5;">TOTAL FINAL:</td>
                    <td style="text-align: right; font-weight: bold; color: #10b981; font-size: 1.4em; padding: 15px;">
                        Bs. {{ number_format($repair->total_amount, 2) }}
                    </td>
                </tr>
            </tfoot>
        </table>
        <div class="section-title" style="margin-top: 20px;">Especificaciones Técnicas</div>

        @if(!empty($repair->device->specifications))
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px;">
                @foreach($repair->device->specifications as $key => $value)
                    <div>
                        <span style="color: #aab8c5; font-size: 0.85em; text-transform: uppercase;">{{ $key }}:</span>
                        <div style="color: white; font-weight: bold;">{{ $value }}</div>
                    </div>
                @endforeach
            </div>
        @else
            <p style="color: #666; font-style: italic;">Sin especificaciones registradas.</p>
        @endif
            </div>

    @if($repair->images->count() > 0)
        <div class="info-card" style="margin-top: 20px;">
            <h3 class="section-title" style="border: none; margin-bottom: 0;">Evidencia Fotográfica</h3>
            <div class="gallery-grid">
                @foreach($repair->images as $img)
                    <div class="gallery-item" onclick="window.open('{{ asset('storage/' . $img->file_path) }}', '_blank')">
                        <img src="{{ asset('storage/' . $img->file_path) }}" alt="Evidencia">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

@endsection