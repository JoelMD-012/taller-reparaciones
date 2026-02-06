@extends('layouts.app')

@section('title', 'Nueva Orden')
@section('header', 'Orden de Servicio Técnico')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Estilo para los radio buttons de tipo */
    .type-selector {
        display: flex;
        gap: 15px;
        margin-bottom: 15px;
    }
    .type-option {
        flex: 1;
        position: relative;
    }
    .type-option input {
        position: absolute;
        opacity: 0;
        cursor: pointer;
    }
    .type-card {
        padding: 15px;
        border: 1px solid #374151;
        border-radius: 8px;
        text-align: center;
        background: #1f2937;
        color: #9ca3af;
        cursor: pointer;
        transition: all 0.2s;
    }
    .type-option input:checked + .type-card {
        background: rgba(59, 130, 246, 0.1);
        border-color: #3b82f6;
        color: #3b82f6;
        font-weight: bold;
    }
    .type-card i {
        font-size: 1.5em;
        display: block;
        margin-bottom: 5px;
    }
    .service-suggestions {
        position: absolute;
        background: #1f2937;
        border: 1px solid #374151;
        border-radius: 4px;
        z-index: 1000;
        list-style: none;
        padding: 0;
        margin: 0;
        max-height: 150px;
        overflow-y: auto;
        width: 100%; /* Se adapta al ancho del input */
        display: none;
    }
    .service-suggestions li {
        padding: 8px 12px;
        cursor: pointer;
        color: #d1d5db;
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }
    .service-suggestions li:hover {
        background: #3b82f6;
        color: white;
    }
</style>

<div class="form-card">
    @if ($errors->any())
        <div class="alert alert-danger" style="background: rgba(220, 38, 38, 0.2); color: #f87171; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('repairs.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf

        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 20px;">
            1. Datos Generales
        </h3>

        @if(isset($selectedDevice) && $selectedDevice)
            <input type="hidden" name="device_id" value="{{ $selectedDevice->id }}">
            <div style="background: rgba(59, 130, 246, 0.1); padding: 15px; border-radius: 8px; border: 1px solid #3b82f6; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <div style="font-weight: bold; color: white; font-size: 1.1em;">
                        {{ $selectedDevice->model->manufacturer->manufacturer }} {{ $selectedDevice->model->model }}
                    </div>
                    <div style="color: #aab8c5;">Dueño: {{ $selectedDevice->customer->fullname }}</div>
                </div>
                <a href="{{ route('repairs.create') }}" class="btn btn-sm btn-secondary">Cambiar</a>
            </div>
        @else
            <div class="form-group full-width autocomplete-wrapper" style="margin-bottom: 20px;">
                <label>Buscar Dispositivo:</label>
                <input type="text" id="deviceSearchInput" class="form-control" placeholder="Buscar por Cliente, Modelo o Serial..." required>
                <input type="hidden" name="device_id" id="selectedDeviceId" required>
                <ul id="deviceResultsList" class="suggestions-list"></ul>
                <div style="margin-top: 5px; text-align: right; font-size: 0.85em;">
                    ¿No aparece? <a href="{{ route('devices.create') }}" style="color: #3b82f6;">Registrar nuevo</a>
                </div>
            </div>
        @endif

        <label>Tipo de Trabajo:</label>
        <div class="type-selector">
            @foreach(App\Enums\RepairType::cases() as $type)
                <label class="type-option">
                    <input type="radio" name="type" value="{{ $type->value }}" {{ $loop->first ? 'checked' : '' }}>
                    <div class="type-card">
                        <i class="{{ $type->icon() }}"></i>
                        {{ $type->label() }}
                    </div>
                </label>
            @endforeach
        </div>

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
            <label>Detalles / Observaciones del Servicio (Opcional):</label>
            <textarea name="details" class="form-control" rows="3" placeholder="Escribe aquí cualquier nota, condición del equipo o solicitud específica..."></textarea>
        </div>
        
        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin: 30px 0 15px 0;">
            2. Servicios a Realizar
        </h3>
        <table class="table" id="servicesTable">
            <thead>
                <tr>
                    <th width="50%">Descripción</th>
                    <th width="20%">Costo (Terceros)</th> 
                    <th width="20%">Precio (Cliente)</th>
                    <th width="10%"></th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>
        <button type="button" class="btn btn-primary btn-sm" onclick="addServiceRow()" style="margin-top: 10px;">
            <i class="fa-solid fa-plus"></i> Agregar Fila
        </button>


        <h3 style="color: #aab8c5; border-bottom: 1px solid #444; padding-bottom: 10px; margin: 30px 0 15px 0;">
            3. Repuestos (Inventario)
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
            4. Evidencia (Opcional)
        </h3>
        <div class="form-group full-width" style="border: 2px dashed #444; padding: 20px; text-align: center; border-radius: 8px;">
            <i class="fa-solid fa-camera fa-2x" style="color: #666; margin-bottom: 10px;"></i>
            <br>
            <label for="images" style="cursor: pointer; color: #3b82f6; text-decoration: underline;">
                Seleccionar Imágenes
            </label>
            <input type="file" name="images[]" id="images" multiple accept="image/*" style="display: none;">
            <div id="imagePreview" style="display: flex; gap: 10px; flex-wrap: wrap; justify-content: center; margin-top: 15px;"></div>
            <button type="button" class="btn btn-sm btn-danger" id="clearImagesBtn" style="display: none; margin-top: 10px;" onclick="clearImages()">Limpiar</button>
        </div>

        <div style="margin-top: 30px; text-align: right;">
            <button type="submit" class="btn btn-success">Guardar Orden</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Variable global de productos (Inyectada desde Laravel)
    const products = @json($products ?? []);

    // Variable para acumular archivos de imagen
    const dt = new DataTransfer();

    document.addEventListener('DOMContentLoaded', function() {
        
        // -------------------------------------------------
        // 1. INICIALIZAR TABLA DE SERVICIOS (1ra Fila)
        // -------------------------------------------------
        addServiceRow();

        // -------------------------------------------------
        // 2. LÓGICA DE IMÁGENES
        // -------------------------------------------------
        const inputImages = document.getElementById('images');
        const clearBtn = document.getElementById('clearImagesBtn');

        if(inputImages) {
            inputImages.addEventListener('change', function() { handleFiles(this.files); });
        }

        // -------------------------------------------------
        // 3. LÓGICA DE BÚSQUEDA DE DISPOSITIVOS
        // -------------------------------------------------
        const searchInput = document.getElementById('deviceSearchInput');
        const resultsList = document.getElementById('deviceResultsList');
        const hiddenIdInput = document.getElementById('selectedDeviceId');

        if(searchInput) {
            searchInput.addEventListener('input', function() {
                const query = this.value;
                if(query.length === 0) hiddenIdInput.value = '';
                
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
                                li.innerHTML = `<span class="device-main">${item.text}</span>
                                                <span class="device-sub">
                                                    <i class="fa-solid fa-user"></i> ${item.customer} &bull; 
                                                    <i class="fa-solid fa-barcode"></i> ${item.serial}
                                                </span>`;
                                li.onclick = () => {
                                    searchInput.value = `${item.text} - ${item.customer}`;
                                    hiddenIdInput.value = item.id;
                                    resultsList.style.display = 'none';
                                    searchInput.style.borderColor = '#10b981';
                                };
                                resultsList.appendChild(li);
                            });
                            resultsList.style.display = 'block';
                        } else {
                            resultsList.style.display = 'none';
                        }
                    });
            });

            document.addEventListener('click', function(e) {
                if (e.target !== searchInput) resultsList.style.display = 'none';
            });
        }
    });

    // =========================================================
    // FUNCIONES GLOBALES (TABLAS Y LÓGICA DE NEGOCIO)
    // =========================================================

    // --- A. SERVICIOS (CON SUGERENCIAS) ---
    function addServiceRow() {
        const tableBody = document.querySelector('#servicesTable tbody');
        const row = document.createElement('tr');
        
        row.innerHTML = `
            <td style="position: relative;">
                <input type="text" name="details_list[]" class="form-control service-input" placeholder="Ej: Mantenimiento, Pantalla..." required autocomplete="off">
                <ul class="service-suggestions"></ul>
            </td>
            <td><input type="number" name="service_costs[]" class="form-control" placeholder="0.00" value="0" step="0.50"></td>
            <td><input type="number" name="prices[]" class="form-control service-price" placeholder="0.00" step="0.50" oninput="calculateTotal()" required></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa-solid fa-trash"></i></button></td>
        `;
        
        tableBody.appendChild(row);

        // Activar sugerencias para este nuevo input
        const newInput = row.querySelector('.service-input');
        attachServiceSuggestions(newInput);
    }

    function attachServiceSuggestions(input) {
        const list = input.nextElementSibling; // El <ul> hermano

        input.addEventListener('input', debounce(function() {
            const query = this.value;
            if(query.length < 2) { list.style.display = 'none'; return; }

            fetch(`/api/services/search?term=${query}`)
                .then(res => res.json())
                .then(data => {
                    list.innerHTML = '';
                    if(data.length > 0) {
                        data.forEach(serviceText => {
                            const li = document.createElement('li');
                            li.textContent = serviceText;
                            li.onclick = () => {
                                input.value = serviceText;
                                list.style.display = 'none';
                            };
                            list.appendChild(li);
                        });
                        list.style.display = 'block';
                    } else {
                        list.style.display = 'none';
                    }
                })
                .catch(err => console.error(err));
        }, 300));

        // Ocultar al hacer click fuera
        document.addEventListener('click', function(e) {
            if (e.target !== input) list.style.display = 'none';
        });
    }

    // --- B. REPUESTOS (MATERIALES) ---
    function addMaterialRow() {
        const table = document.querySelector('#materialsTable tbody');
        const row = table.insertRow();
        
        let options = '<option value="">Seleccione Repuesto...</option>';
        products.forEach(p => {
            options += `<option value="${p.id}" data-price="${p.sale_price}" data-stock="${p.quantity}">
                            ${p.name} (Stock: ${p.quantity})
                        </option>`;
        });

        row.innerHTML = `
            <td>
                <select name="materials[]" class="product-select" style="width:100%" onchange="updateMaterialPrice(this)">
                    ${options}
                </select>
            </td>
            <td><input type="text" class="form-control stock-display" readonly disabled style="background: rgba(255,255,255,0.05); border:none; text-align:center;"></td>
            <td><input type="number" name="material_quantities[]" class="form-control mat-qty" value="1" min="1" oninput="calculateTotal()"></td>
            <td><input type="number" name="material_prices[]" class="form-control mat-price" step="0.50" oninput="calculateTotal()"></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa-solid fa-trash"></i></button></td>
        `;

        $(row).find('.product-select').select2({
            placeholder: "Buscar repuesto...",
            allowClear: true
        });
    }

    function updateMaterialPrice(select) {
        const row = select.closest('tr');
        const $option = $(select).find(':selected');
        
        const price = $option.data('price') || 0;
        const stock = $option.data('stock') || 0;

        const priceInput = row.querySelector('.mat-price');
        // Solo actualizamos el precio si está vacío o es 0 (para no borrar cambios manuales)
        if(priceInput.value == "" || priceInput.value == 0) {
            priceInput.value = price;
        }

        row.querySelector('.stock-display').value = stock;
        calculateTotal();
    }

    // --- C. UTILIDADES ---
    function removeRow(btn) {
        const row = btn.closest('tr');
        if ($(row).find('.product-select').length) {
            $(row).find('.product-select').select2('destroy');
        }
        row.remove();
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.service-price').forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        document.querySelectorAll('#materialsTable tbody tr').forEach(row => {
            const price = parseFloat(row.querySelector('.mat-price').value) || 0;
            const qty = parseFloat(row.querySelector('.mat-qty').value) || 0;
            total += (price * qty);
        });
        document.getElementById('totalAmount').innerText = total.toFixed(2);
    }

    // --- D. FUNCIONES DE IMÁGENES ---
    function handleFiles(files) {
        const previewContainer = document.getElementById('imagePreview');
        const clearBtn = document.getElementById('clearImagesBtn');
        const inputImages = document.getElementById('images');

        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            let isDuplicate = false;
            for (let j = 0; j < dt.files.length; j++) {
                if (dt.files[j].name === file.name && dt.files[j].size === file.size) {
                    isDuplicate = true; break;
                }
            }
            
            if (!isDuplicate) {
                dt.items.add(file);
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.style.position = 'relative';
                    div.style.display = 'inline-block';
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.height = 80;
                    img.style.borderRadius = '5px';
                    img.style.border = '1px solid #555';
                    
                    const btn = document.createElement('span');
                    btn.innerHTML = '&times;';
                    btn.style.cssText = 'position:absolute; top:-8px; right:-8px; background:red; color:white; border-radius:50%; width:20px; height:20px; text-align:center; line-height:18px; cursor:pointer; font-weight:bold; font-size:14px; box-shadow: 0 2px 4px rgba(0,0,0,0.5);';
                    btn.onclick = function() { removeFile(file.name); div.remove(); };

                    div.appendChild(img);
                    div.appendChild(btn);
                    previewContainer.appendChild(div);
                };
                reader.readAsDataURL(file);
            }
        }
        inputImages.files = dt.files;
        if (dt.files.length > 0) clearBtn.style.display = 'inline-block';
    }

    function removeFile(fileName) {
        const newDt = new DataTransfer();
        for (let i = 0; i < dt.files.length; i++) {
            if (dt.files[i].name !== fileName) newDt.items.add(dt.files[i]);
        }
        dt.items.clear();
        for (let i = 0; i < newDt.files.length; i++) { dt.items.add(newDt.files[i]); }
        
        document.getElementById('images').files = dt.files;
        if (dt.files.length === 0) document.getElementById('clearImagesBtn').style.display = 'none';
    }

    window.clearImages = function() {
        dt.items.clear();
        document.getElementById('images').files = dt.files;
        document.getElementById('imagePreview').innerHTML = '';
        document.getElementById('clearImagesBtn').style.display = 'none';
    };
    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            const context = this;
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(context, args), wait);
        };
    }
</script>

@endsection