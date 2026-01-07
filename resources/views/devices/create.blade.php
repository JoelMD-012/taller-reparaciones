@extends('layouts.app')

@section('title', 'Nuevo Dispositivo')
@section('header', 'Registrar Equipo de Cliente')

@section('content')

<style>
    /* Estilos para el Autocomplete */
    .autocomplete-wrapper { position: relative; }
    
    .suggestions-list {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background-color: #1f2937; /* Fondo oscuro */
        border: 1px solid #374151;
        border-radius: 0 0 5px 5px;
        z-index: 1000;
        list-style: none;
        padding: 0;
        margin: 0;
        max-height: 200px;
        overflow-y: auto;
        display: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }

    .suggestions-list li {
        padding: 10px;
        cursor: pointer;
        color: #e5e7eb;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .suggestions-list li:hover {
        background-color: #3b82f6;
        color: white;
    }
    
    .suggestions-list li strong { color: white; }
</style>

<div class="form-card">
    <form action="{{ route('devices.store') }}" method="POST" autocomplete="off">
        @csrf
        
        <div class="form-group full-width">
            <label>Dueño del Equipo (Cliente):</label>
            <select name="customer_id" class="form-control select2" required>
                <option value="">-- Buscar Cliente --</option>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}">{{ $customer->fullname }} - {{ $customer->phone_number }}</option>
                @endforeach
            </select>
        </div>

        <hr style="border-color: #444; margin: 20px 0;">
        <h3 style="color: #aab8c5; margin-bottom: 15px;">Detalles del Equipo</h3>

        <div class="form-grid">
            
            <div class="form-group">
                <label>Tipo de Dispositivo:</label>
                <select name="device_type_id" id="deviceTypeSelect" class="form-control" required onchange="loadSpecsTemplate()">
                    <option value="">-- Seleccione --</option>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}" 
                                data-features='{{ json_encode($type->suggested_features ?? []) }}'>
                            {{ $type->device_type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group autocomplete-wrapper">
                <label>Fabricante / Marca:</label>
                <input type="text" name="manufacturer_name" id="manufacturerInput" 
                       class="form-control" required 
                       placeholder="Escriba la marca (Ej: Samsung)">
                <ul id="manufacturerList" class="suggestions-list"></ul>
            </div>

            <div class="form-group autocomplete-wrapper">
                <label>Modelo:</label>
                <input type="text" name="model_name" id="modelInput" 
                       class="form-control" required 
                       placeholder="Escriba el modelo (Ej: Galaxy S23)">
                <ul id="modelList" class="suggestions-list"></ul>
            </div>

            <div class="form-group">
                <label>Serial / IMEI (Opcional):</label>
                <input type="text" name="serial_number" class="form-control" placeholder="S/N del equipo">
            </div>

            <div class="form-group full-width">
                <label>Detalles Físicos / Color / Estado:</label>
                <input type="text" name="device_detail" class="form-control" required 
                       placeholder="Ej: Color Negro, pantalla con rayones leves...">
            </div>
        </div>

        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin: 30px 0 15px 0;">
            Características Técnicas
        </h3>

        <div id="specsContainer" style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 8px; margin-bottom: 15px;">
            <p style="color: #666; font-style: italic; text-align: center; margin: 0;" id="noSpecsMsg">
                Seleccione un tipo de dispositivo para cargar características.
            </p>
            </div>

        <button type="button" class="btn btn-sm" style="background-color: #4b5563; color: white;" onclick="addCustomSpec()">
            <i class="fa-solid fa-plus"></i> Agregar otra característica
        </button>

        <div style="margin-top: 30px; text-align: right;">
            <a href="{{ route('devices.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-success">Guardar Dispositivo</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // ==========================================
        // 1. LÓGICA DE AUTOCOMPLETE (Marcas/Modelos)
        // ==========================================
        const manufInput = document.getElementById('manufacturerInput');
        const manufList = document.getElementById('manufacturerList');
        const modelInput = document.getElementById('modelInput');
        const modelList = document.getElementById('modelList');

        // --- Fabricantes ---
        manufInput.addEventListener('input', function() {
            const query = this.value;
            if(query.length < 2) { manufList.style.display = 'none'; return; }

            fetch(`/api/manufacturers/search?term=${query}`)
                .then(res => res.json())
                .then(data => {
                    manufList.innerHTML = '';
                    if(data.length > 0) {
                        data.forEach(item => {
                            const li = document.createElement('li');
                            li.innerHTML = item.manufacturer;
                            li.onclick = () => {
                                manufInput.value = item.manufacturer;
                                manufList.style.display = 'none';
                            };
                            manufList.appendChild(li);
                        });
                        manufList.style.display = 'block';
                    } else {
                        manufList.style.display = 'none';
                    }
                });
        });

        // --- Modelos ---
        modelInput.addEventListener('input', function() {
            const query = this.value;
            const currentManuf = manufInput.value; 

            if(query.length < 1) { modelList.style.display = 'none'; return; }

            fetch(`/api/models/search?term=${query}&manufacturer_name=${currentManuf}`)
                .then(res => res.json())
                .then(data => {
                    modelList.innerHTML = '';
                    if(data.length > 0) {
                        data.forEach(item => {
                            const li = document.createElement('li');
                            li.innerHTML = item.model;
                            li.onclick = () => {
                                modelInput.value = item.model;
                                modelList.style.display = 'none';
                            };
                            modelList.appendChild(li);
                        });
                        modelList.style.display = 'block';
                    } else {
                        modelList.style.display = 'none';
                    }
                });
        });

        // Ocultar listas al hacer click fuera
        document.addEventListener('click', function(e) {
            if (e.target !== manufInput) manufList.style.display = 'none';
            if (e.target !== modelInput) modelList.style.display = 'none';
        });
    });

    // ==========================================
    // 2. LÓGICA DE ESPECIFICACIONES (Specs)
    // ==========================================
    function loadSpecsTemplate() {
        const select = document.getElementById('deviceTypeSelect');
        const container = document.getElementById('specsContainer');
        
        // Obtener características del option seleccionado (JSON parseado)
        const selectedOption = select.options[select.selectedIndex];
        let features = [];
        
        try {
            features = JSON.parse(selectedOption.getAttribute('data-features'));
        } catch (e) { features = []; }

        // Limpiar contenedor
        container.innerHTML = '';

        if (features.length > 0) {
            features.forEach(feature => {
                createSpecRow(feature, '');
            });
        } else {
            // Mensaje si no hay nada
            container.innerHTML = '<p style="color: #666; font-style: italic; text-align: center; margin: 0;" id="noSpecsMsg">No hay características sugeridas. Agregue una manualmente.</p>';
        }
    }

    function addCustomSpec() {
        const container = document.getElementById('specsContainer');
        const msg = document.getElementById('noSpecsMsg');
        if(msg) msg.remove(); // Quitar mensaje de vacío
        
        createSpecRow('', '');
    }

    function createSpecRow(keyName, valueData) {
        const container = document.getElementById('specsContainer');
        
        const row = document.createElement('div');
        row.style.display = 'grid';
        row.style.gridTemplateColumns = '1fr 1fr 40px';
        row.style.gap = '10px';
        row.style.marginBottom = '10px';
        
        // Si viene de plantilla es readonly (estético), si es custom es editable
        const isTemplate = keyName.length > 0;
        
        row.innerHTML = `
            <input type="text" name="specs_keys[]" class="form-control" 
                   placeholder="Característica (Ej: RAM)" 
                   value="${keyName}" 
                   ${isTemplate ? 'readonly style="background: #314056; color: #aab8c5; border-color: #374151;"' : ''} 
                   required>
                   
            <input type="text" name="specs_values[]" class="form-control" 
                   placeholder="Valor (Ej: 16GB)" 
                   value="${valueData}" 
                   required>
                   
            <button type="button" class="btn btn-danger btn-sm" onclick="this.parentElement.remove()">
                <i class="fa-solid fa-trash"></i>
            </button>
        `;
        
        container.appendChild(row);
    }
</script>

@endsection