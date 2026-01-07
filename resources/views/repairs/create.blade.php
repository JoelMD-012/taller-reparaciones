@extends('layouts.app')

@section('title', 'Nueva Reparación')
@section('header', 'Orden de Servicio Técnico')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Estilos Select2 Modo Oscuro */
    .select2-container--default .select2-selection--single { background-color: #1f2937; border: 1px solid #374151; color: #fff; height: 38px; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color: #e5e7eb; line-height: 36px; padding-left: 12px; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
    .select2-dropdown { background-color: #1f2937; border: 1px solid #374151; color: #e5e7eb; }
    .select2-search__field { background-color: #374151; color: white; border: 1px solid #4b5563; }
    .select2-results__option--highlighted { background-color: #3b82f6 !important; color: white !important; }
    .select2-container--default .select2-results__option--selected { background-color: #374151; }

    /* Estilos Autocomplete (Buscador de Dispositivos) */
    .autocomplete-wrapper { position: relative; }
    .suggestions-list {
        position: absolute;
        top: 100%; left: 0; right: 0;
        background-color: #1f2937;
        border: 1px solid #374151;
        border-radius: 0 0 5px 5px;
        z-index: 1000;
        list-style: none;
        padding: 0; margin: 0;
        max-height: 250px;
        overflow-y: auto;
        display: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }
    .suggestions-list li {
        padding: 12px;
        cursor: pointer;
        color: #e5e7eb;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        display: flex; flex-direction: column;
    }
    .suggestions-list li:hover { background-color: #3b82f6; color: white; }
    .device-main { font-weight: bold; font-size: 1em; color: white; }
    .device-sub { font-size: 0.85em; color: #9ca3af; margin-top: 2px; }
    .suggestions-list li:hover .device-sub { color: #d1d5db; }
</style>

<div class="form-card">
    <form action="{{ route('repairs.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf

        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 20px;">
            1. Datos del Equipo
        </h3>

        @if(isset($selectedDevice) && $selectedDevice)
            <input type="hidden" name="device_id" value="{{ $selectedDevice->id }}">
            
            <div style="background: rgba(59, 130, 246, 0.1); padding: 15px; border-radius: 8px; border: 1px solid #3b82f6; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-weight: bold; color: white; font-size: 1.1em;">
                        {{ $selectedDevice->model->manufacturer->manufacturer }} {{ $selectedDevice->model->model }}
                    </div>
                    <div style="color: #aab8c5;">Dueño: {{ $selectedDevice->customer->fullname }}</div>
                    <div style="color: #aab8c5;">Serial: {{ $selectedDevice->serial_number ?? 'N/A' }}</div>
                </div>
                <a href="{{ route('repairs.create') }}" class="btn btn-sm btn-secondary">Cambiar</a>
            </div>

        @else
            <div class="form-group full-width autocomplete-wrapper">
                <label>Buscar Dispositivo (Cliente, Modelo o Serial):</label>
                
                <input type="text" id="deviceSearchInput" class="form-control" 
                       placeholder="Escribe para buscar... (Ej: Juan, Samsung, S/N...)" required>
                
                <input type="hidden" name="device_id" id="selectedDeviceId" required>

                <ul id="deviceResultsList" class="suggestions-list"></ul>
                
                <div style="margin-top: 5px; text-align: right; font-size: 0.85em;">
                    ¿No aparece? <a href="{{ route('devices.create') }}" style="color: #3b82f6; text-decoration: underline;">Registrar nuevo dispositivo</a>
                </div>
            </div>
        @endif

        <div class="form-grid">
            <div class="form-group">
                <label>Fecha de Ingreso:</label>
                <input type="datetime-local" name="admission_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
            </div>
            <div class="form-group">
                <label>Fecha Estimada Entrega:</label>
                <input type="datetime-local" name="estimated_delivery_date" class="form-control">
            </div>
        </div>

        <div class="form-group full-width" style="margin-top: 15px;">
            <label>Defectos Reportados:</label>
            <textarea name="reported_defects" class="form-control" rows="2" required placeholder="Ej: Pantalla rota, no carga..."></textarea>
        </div>
        
        <div class="form-group full-width" style="margin-top: 15px;">
            <label>Observaciones:</label>
            <textarea name="observations" class="form-control" rows="2" placeholder="Ej: Rayones previos en tapa trasera..."></textarea>
        </div>


        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin: 30px 0 15px 0;">
            2. Servicios (Mano de Obra)
        </h3>
        <table class="table" id="servicesTable">
            <thead>
                <tr>
                    <th width="70%">Descripción del Servicio</th>
                    <th width="20%">Costo (Bs)</th>
                    <th width="10%"></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><input type="text" name="details[]" class="form-control" placeholder="Ej: Revisión Técnica / Cambio de Display" required></td>
                    <td><input type="number" name="prices[]" class="form-control service-price" placeholder="0.00" step="0.50" oninput="calculateTotal()" required></td>
                    <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa-solid fa-trash"></i></button></td>
                </tr>
            </tbody>
        </table>
        <button type="button" class="btn btn-primary btn-sm" onclick="addServiceRow()" style="margin-top: 10px;">
            <i class="fa-solid fa-plus"></i> Agregar Servicio
        </button>


        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin: 30px 0 15px 0;">
            3. Repuestos / Materiales de Inventario
        </h3>
        <table class="table" id="materialsTable">
            <thead>
                <tr>
                    <th width="50%">Producto</th>
                    <th width="15%">Stock</th>
                    <th width="15%">Cant.</th>
                    <th width="15%">Precio Unit.</th>
                    <th width="5%"></th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
        <button type="button" class="btn btn-warning btn-sm" onclick="addMaterialRow()" style="margin-top: 10px;">
            <i class="fa-solid fa-box-open"></i> Agregar Repuesto
        </button>


        <div style="text-align: right; font-size: 1.4em; font-weight: bold; margin-top: 25px; color: #10b981; border-top: 2px solid #444; padding-top: 10px;">
            Total Estimado: Bs. <span id="totalAmount">0.00</span>
        </div>


        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin: 30px 0 15px 0;">
            4. Evidencia Fotográfica
        </h3>
        <div class="form-group full-width" style="border: 2px dashed #444; padding: 20px; text-align: center; border-radius: 8px;">
            <i class="fa-solid fa-camera fa-2x" style="color: #666; margin-bottom: 10px;"></i>
            <br>
            <label for="images" style="cursor: pointer; color: #3b82f6; text-decoration: underline;">
                Seleccionar Imágenes
            </label>
            <input type="file" name="images[]" id="images" multiple accept="image/*" style="display: none;" onchange="previewImages()">
            <div id="imagePreview" style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-top: 15px;"></div>
        </div>


        <div style="margin-top: 30px; text-align: right;">
            <button type="submit" class="btn btn-success">Crear Orden de Reparación</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Variable global con los productos (para el select de repuestos)
    const products = @json($products ?? []);

    document.addEventListener('DOMContentLoaded', function() {
        
        // --- 1. LÓGICA DE BÚSQUEDA DE DISPOSITIVOS ---
        const searchInput = document.getElementById('deviceSearchInput');
        const resultsList = document.getElementById('deviceResultsList');
        const hiddenIdInput = document.getElementById('selectedDeviceId');

        if(searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value;
                if(query.length === 0) hiddenIdInput.value = ''; // Reset ID
                
                if(query.length < 2) { 
                    resultsList.style.display = 'none'; 
                    return; 
                }

                fetch(`/api/devices/search?term=${query}`)
                    .then(res => res.json())
                    .then(data => {
                        resultsList.innerHTML = '';
                        if(data.length > 0) {
                            data.forEach(item => {
                                const li = document.createElement('li');
                                li.innerHTML = `
                                    <span class="device-main">${item.text}</span>
                                    <span class="device-sub">
                                        <i class="fa-solid fa-user"></i> ${item.customer} &bull; 
                                        <i class="fa-solid fa-barcode"></i> ${item.serial}
                                    </span>
                                `;
                                li.onclick = () => {
                                    searchInput.value = `${item.text} - ${item.customer}`;
                                    hiddenIdInput.value = item.id;
                                    resultsList.style.display = 'none';
                                    searchInput.style.borderColor = '#10b981'; // Verde visual
                                };
                                resultsList.appendChild(li);
                            });
                            resultsList.style.display = 'block';
                        } else {
                            const li = document.createElement('li');
                            li.innerHTML = '<span style="color: #ef4444;">No se encontraron dispositivos.</span>';
                            resultsList.appendChild(li);
                            resultsList.style.display = 'block';
                        }
                    });
            });

            // Cerrar lista al hacer clic fuera
            document.addEventListener('click', function(e) {
                if (e.target !== searchInput) resultsList.style.display = 'none';
            });
        }
    });

    // --- 2. LÓGICA DE TABLAS ---

    // Agregar Fila de Servicio (Mano de Obra)
    function addServiceRow() {
        const table = document.getElementById('servicesTable').getElementsByTagName('tbody')[0];
        const row = table.insertRow();
        row.innerHTML = `
            <td><input type="text" name="details[]" class="form-control" placeholder="Otro servicio"></td>
            <td><input type="number" name="prices[]" class="form-control service-price" placeholder="0.00" step="0.50" oninput="calculateTotal()"></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa-solid fa-trash"></i></button></td>
        `;
    }

    // Agregar Fila de Material (Repuesto)
    function addMaterialRow() {
        const table = document.getElementById('materialsTable').getElementsByTagName('tbody')[0];
        const row = table.insertRow();
        
        let options = '<option value="">Seleccione Repuesto...</option>';
        products.forEach(p => {
            options += `<option value="${p.id}" data-price="${p.sale_price}" data-stock="${p.quantity}">
                            ${p.name} (Stock: ${p.quantity})
                        </option>`;
        });

        // NOTA: Aquí NO ponemos 'form-control' al select para que Select2 funcione bien visualmente
        row.innerHTML = `
            <td>
                <select name="materials[]" class="product-select" style="width:100%" onchange="updateMaterialPrice(this)">
                    ${options}
                </select>
            </td>
            <td><input type="text" class="form-control stock-display" readonly disabled style="background: rgba(255,255,255,0.05); border:none;"></td>
            <td><input type="number" name="material_quantities[]" class="form-control mat-qty" value="1" min="1" oninput="calculateTotal()"></td>
            <td><input type="number" class="form-control mat-price" readonly style="background: rgba(255,255,255,0.05);"></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa-solid fa-trash"></i></button></td>
        `;

        // Inicializar Select2 en el nuevo select
        $(row).find('.product-select').select2({
            placeholder: "Buscar repuesto...",
            allowClear: true
        });
    }

    // Actualizar precios al seleccionar repuesto
    function updateMaterialPrice(select) {
        const row = select.closest('tr');
        const option = select.options[select.selectedIndex];
        
        const price = option.getAttribute('data-price') || 0;
        const stock = option.getAttribute('data-stock') || 0;

        row.querySelector('.mat-price').value = price;
        row.querySelector('.stock-display').value = stock;
        
        calculateTotal();
    }

    function removeRow(btn) {
        const row = btn.closest('tr');
        // Destruir Select2 para evitar fugas de memoria si es un repuesto
        if ($(row).find('.product-select').length) {
            $(row).find('.product-select').select2('destroy');
        }
        row.remove();
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;

        // Sumar Servicios
        document.querySelectorAll('.service-price').forEach(input => {
            total += parseFloat(input.value) || 0;
        });

        // Sumar Materiales (Cantidad * Precio)
        document.querySelectorAll('#materialsTable tbody tr').forEach(row => {
            const price = parseFloat(row.querySelector('.mat-price').value) || 0;
            const qty = parseFloat(row.querySelector('.mat-qty').value) || 0;
            total += (price * qty);
        });

        document.getElementById('totalAmount').innerText = total.toFixed(2);
    }

    // --- 3. PREVISUALIZACIÓN DE IMÁGENES ---
    function previewImages() {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        const files = document.getElementById('images').files;

        if (files) {
            [].forEach.call(files, function(file) {
                const reader = new FileReader();
                reader.addEventListener("load", function() {
                    const image = new Image();
                    image.height = 80;
                    image.title = file.name;
                    image.src = this.result;
                    image.style.borderRadius = '5px';
                    image.style.border = '1px solid #555';
                    preview.appendChild(image);
                }, false);
                reader.readAsDataURL(file);
            });
        }
    }
</script>

@endsection