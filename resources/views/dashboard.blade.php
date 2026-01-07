@extends('layouts.app')

@section('title', 'Dashboard - Taller')
@section('header', 'DFASTORE - TALLER')

@section('content')
    <div class="dashboard-grid-top">
        <div class="card">
            <div class="card-header">Reparaciones Pendientes</div>
            <div class="card-value">12</div>
                <div class="repair-list">
                    <div class="repair-item">
                        <span class="dot yellow"></span> iPhone 13 (Pantalla) - En proceso
                    </div>
                    <div class="repair-item">
                        <span class="dot red"></span> Lenovo Legion (Batería) - Espera repuesto
                    </div>
                    <div class="repair-item">
                        <span class="dot yellow"></span> Samsung Book 3 (Pantalla) - En proceso
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Ventas del Mes</div>
                <div class="card-value money">Bs. 25.400</div>
                
                <div class="bar-chart">
                    <div class="bar" style="height: 40%;"></div>
                    <div class="bar" style="height: 60%;"></div>
                    <div class="bar" style="height: 30%;"></div>
                    <div class="bar" style="height: 80%;"></div>
                    <div class="bar" style="height: 45%;"></div>
                    <div class="bar" style="height: 70%;"></div>
                    <div class="bar" style="height: 50%;"></div>
                    <div class="bar" style="height: 90%;"></div>
                    <div class="bar" style="height: 85%;"></div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Ingresos Reparaciones Mes</div>
                <div class="line-chart-container">
                    <svg class="line-chart-svg" viewBox="0 0 200 100" preserveAspectRatio="none">
                        <path class="chart-area" d="M0,100 L0,80 C50,80 60,60 100,50 S150,30 200,10 V100 Z" />
                        <path class="chart-line" d="M0,80 C50,80 60,60 100,50 S150,30 200,10" />
                    </svg>
                    <div class="chart-axis"></div>
                </div>
            </div>

        </div>

        <div class="dashboard-grid-bottom">
            
            <div class="card">
                <div class="card-header">Estado de Reparaciones</div>
                <div class="placeholder-text">
                    <i class="fa-solid fa-chart-pie fa-2x" style="margin-right: 10px;"></i>
                    Gráfico de dona aquí...
                </div>
            </div>

            <div class="card">
                <div class="card-header">Top Productos Vendidos</div>
                <div class="placeholder-text">
                    <i class="fa-solid fa-list-ol fa-2x" style="margin-right: 10px;"></i>
                    Lista de productos aquí...
                </div>
            </div>

        </div>
    </main>
</div>
@endsection