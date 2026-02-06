@extends('layouts.app')

@section('title', 'Dashboard - Taller')
@section('header', 'DFASTORE - TALLER')

@section('content')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* Grid Layout */
    .dashboard-grid-top {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .dashboard-grid-bottom {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 20px;
    }

    /* Cards */
    .card {
        background-color: #1f2937;
        border: 1px solid #374151;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
        display: flex;
        flex-direction: column;
        height: 100%;
    }

    .card-header-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card-title {
        color: #9ca3af;
        font-size: 0.9em;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .card-select {
        background-color: #374151;
        color: #e5e7eb;
        border: 1px solid #4b5563;
        border-radius: 5px;
        padding: 2px 8px;
        font-size: 0.8em;
        outline: none;
        cursor: pointer;
    }

    .card-value {
        font-size: 2em;
        font-weight: bold;
        color: #f3f4f6;
        margin-bottom: 10px;
    }

    .card-value.money {
        color: #10b981; /* Verde dinero */
    }

    /* Listas */
    .repair-list, .product-list {
        margin-top: 10px;
        flex-grow: 1;
        overflow-y: auto;
        max-height: 200px;
    }

    .list-item {
        display: flex;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #374151;
        font-size: 0.9em;
        color: #d1d5db;
    }

    .list-item:last-child {
        border-bottom: none;
    }

    /* Indicadores de estado */
    .dot {
        height: 10px;
        width: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 10px;
    }

    /* Contenedores de Gráficos */
    .chart-container {
        position: relative;
        height: 150px; /* Altura fija para graficos de linea/barra */
        width: 100%;
        margin-top: auto;
    }
    
    .pie-container {
        position: relative;
        height: 250px;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    /* Helpers */
    .text-muted { color: #6b7280; font-size: 0.8em; margin-left: auto; }
</style>

<div style="padding: 10px;">
    
    <div class="dashboard-grid-top">
        
        <div class="card">
            <div class="card-header-row">
                <span class="card-title">Reparaciones Pendientes</span>
                <i class="fa-solid fa-clock text-muted" style="font-size: 1.2em;"></i>
            </div>
            <div class="card-value">{{ $pendingCount }}</div>
            <div class="repair-list">
                @foreach($pendingRepairs as $repair)
                    <div class="list-item">
                        {{-- Usamos el color del Enum --}}
                        <span class="dot" style="background-color: {{ $repair->repair_status->color() }}"></span>
                        <div>
                            <strong>{{ $repair->device->model->model ?? 'Equipo' }}</strong> <br>
                            <span style="font-size: 0.85em; color: #9ca3af;">
                                {{ $repair->customer->fullname }} - {{ $repair->repair_status->label() }}
                            </span>
                        </div>
                    </div>
                @endforeach
                @if($pendingRepairs->isEmpty())
                    <div class="list-item">No hay reparaciones pendientes.</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <span class="card-title">Ventas</span>
                <select class="card-select" id="salesFilter" onchange="updateChart('sales')">
                    <option value="week">Esta Semana</option>
                    <option value="month" selected>Este Mes</option>
                    <option value="last_month">Mes Anterior</option>
                    <option value="year">Este Año</option>
                </select>
            </div>
            <div class="card-value money" id="salesTotal">Bs. 0.00</div>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <span class="card-title">Ingresos Taller</span>
                <select class="card-select" id="repairsFilter" onchange="updateChart('repairs')">
                    <option value="week">Esta Semana</option>
                    <option value="month" selected>Este Mes</option>
                    <option value="last_month">Mes Anterior</option>
                    <option value="year">Este Año</option>
                </select>
            </div>
            <div class="card-value money" id="repairsTotal">Bs. 0.00</div>
            <div class="chart-container">
                <canvas id="repairsChart"></canvas>
            </div>
        </div>
    </div>

    <div class="dashboard-grid-bottom">
        
        <div class="card">
            <div class="card-header-row">
                <span class="card-title">Estado de Reparaciones</span>
            </div>
            <div class="pie-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header-row">
                <span class="card-title">Top Productos (Ventas + Taller)</span>
            </div>
            <div class="product-list">
                @foreach($topProducts as $prod)
                    <div class="list-item">
                        <div style="flex-grow: 1;">
                            <strong>{{ $prod->name }}</strong>
                            <br>
                            <small style="color: #6b7280;">
                                {{-- Opcional: Mostrar desglose --}}
                                <i class="fa-solid fa-store"></i> {{ $prod->sales_qty ?? 0 }} | 
                                <i class="fa-solid fa-screwdriver-wrench"></i> {{ $prod->repairs_qty ?? 0 }}
                            </small>
                        </div>
                        <div style="font-weight: bold; color: #10b981;">
                            {{ $prod->total_sold }} unds.
                        </div>
                    </div>
                @endforeach
                @if($topProducts->isEmpty())
                    <div class="list-item">No hay movimientos recientes.</div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    // Configuración global de ChartJS (Estilo oscuro)
    Chart.defaults.color = '#9ca3af';
    Chart.defaults.borderColor = '#374151';

    // VARIABLES GLOBALES PARA LOS CHARTS
    let salesChartInstance = null;
    let repairsChartInstance = null;
    let statusChartInstance = null;

    document.addEventListener('DOMContentLoaded', function() {
        
        // 1. INICIALIZAR GRAFICO DE ESTADOS (DONA) - DATOS ESTÁTICOS DE PHP
        const ctxStatus = document.getElementById('statusChart').getContext('2d');
        statusChartInstance = new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: @json($pieLabels),
                datasets: [{
                    data: @json($pieData),
                    backgroundColor: @json($pieColors),
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                }
            }
        });

        // 2. CARGAR GRÁFICOS INICIALES (AJAX)
        updateChart('sales');
        updateChart('repairs');
    });

    // FUNCIÓN PARA ACTUALIZAR GRÁFICOS DINÁMICAMENTE
    function updateChart(type) {
        // Obtener el periodo seleccionado
        const selectId = type === 'sales' ? 'salesFilter' : 'repairsFilter';
        const period = document.getElementById(selectId).value;
        const totalId = type === 'sales' ? 'salesTotal' : 'repairsTotal';
        const canvasId = type === 'sales' ? 'salesChart' : 'repairsChart';

        // Fetch Data
        fetch(`{{ route('api.dashboard.chart') }}?type=${type}&period=${period}`)
            .then(response => response.json())
            .then(data => {
                // Actualizar Texto del Total
                document.getElementById(totalId).innerText = 'Bs. ' + data.total;

                // Crear o Actualizar Gráfico
                const ctx = document.getElementById(canvasId).getContext('2d');
                
                // Configuración específica según tipo
                const chartType = type === 'sales' ? 'bar' : 'line';
                const chartColor = type === 'sales' ? '#3b82f6' : '#10b981'; // Azul ventas, Verde taller
                const bgGradient = type === 'repairs' ? true : false; 

                // Destruir instancia anterior si existe
                if (type === 'sales' && salesChartInstance) salesChartInstance.destroy();
                if (type === 'repairs' && repairsChartInstance) repairsChartInstance.destroy();

                const config = {
                    type: chartType,
                    data: {
                        labels: data.labels,
                        datasets: [{
                            label: type === 'sales' ? 'Ventas' : 'Ingresos',
                            data: data.data,
                            backgroundColor: chartColor,
                            borderColor: chartColor,
                            borderWidth: 2,
                            tension: 0.4, // Curva suave para líneas
                            fill: bgGradient // Relleno bajo la línea
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, grid: { display: true, color: '#374151' } },
                            x: { grid: { display: false } }
                        }
                    }
                };

                if (type === 'sales') salesChartInstance = new Chart(ctx, config);
                else repairsChartInstance = new Chart(ctx, config);
            })
            .catch(error => console.error('Error cargando gráfico:', error));
    }
</script>
@endsection