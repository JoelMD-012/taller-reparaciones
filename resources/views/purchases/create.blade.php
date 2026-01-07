@extends('layouts.app')

@section('title', 'Nueva Compra')
@section('header', 'Registrar Ingreso de Mercadería')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
    /* --- ESTILOS MODAL --- */
    .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.7); }
    .modal-content { background-color: #314056; margin: 5% auto; padding: 25px; border: 1px solid #4b5563; width: 50%; border-radius: 8px; color: white; box-shadow: 0 10px 25px rgba(0,0,0,0.5); }
    .close-modal { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
    .close-modal:hover { color: white; }
    .row-total { font-weight: bold; color: #10b981; }

    /* --- ESTILOS SELECT2 MODO OSCURO --- */
    .select2-container { width: 100% !important; }
    .select2-container--default .select2-selection--single { background-color: #1f2937; border: 1px solid #374151; border-radius: 4px; height: 38px; color: white; }
    .select2-container--default .select2-selection--single .select2-selection__rendered { color: #e5e7eb; line-height: 36px; }
    .select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
    .select2-dropdown { background-color: #1f2937; border: 1px solid #374151; color: white; }
    .select2-search__field { background-color: #374151 !important; color: white !important; border: 1px solid #4b5563 !important; }
    .select2-container--default .select2-results__option--selected { background-color: #374151; }
    .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable { background-color: #3b82f6; color: white; }

    /* --- ESTILOS AUTOCOMPLETE (PARA EL MODAL) --- */
    .autocomplete-wrapper { position: relative; }
    .suggestions-list {
        position: absolute; top: 100%; left: 0; right: 0;
        background-color: #1f2937; border: 1px solid #374151;
        border-radius: 0 0 5px 5px; z-index: 3000; /* Z-index alto para estar sobre el modal */
        list-style: none; padding: 0; margin: 0;
        max-height: 150px; overflow-y: auto; display: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.3);
    }
    .suggestions-list li { padding: 10px; cursor: pointer; color: #e5e7eb; border-bottom: 1px solid rgba(255,255,255,0.05); }
    .suggestions-list li:hover { background-color: #3b82f6; color: white; }
</style>

<div class="form-card" style="max-width: 100%;">
    <form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm" autocomplete="off">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label>Proveedor:</label>
                <select name="supplier_id" class="form-control" required>
                    <option value="">Seleccione Proveedor</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Fecha de Compra:</label>
                <input type="datetime-local" name="purchase_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
            </div>

            <div class="form-group">
                <label>Nro. Factura / Recibo (Opcional):</label>
                <input type="text" name="invoice_number" class="form-control">
            </div>

            <div class="form-group">
                <label>Método de Pago:</label>
                <select name="payment_method" class="form-control">
                    <option value="Efectivo">Efectivo</option>
                    <option value="QR">QR</option>
                    <option value="Tarjeta">Tarjeta</option>
                </select>
            </div>
        </div>

        <hr style="border-color: #444; margin: 20px 0;">

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
            <h3>Detalle de Productos</h3>
        </div>
        
        <table class="table" id="detailsTable">
            <thead>
                <tr>
                    <th width="30%">Producto</th>
                    <th width="25%">Números de Serie (Sep. por comas)</th>
                    <th width="10%">Cant.</th>
                    <th width="15%">Costo Unit.</th>
                    <th width="15%">Subtotal</th>
                    <th width="5%"></th>
                </tr>
            </thead>
            <tbody>
                </tbody>
        </table>

        <div style="margin-top: 10px; display: flex; gap: 10px;">
            <button type="button" class="btn btn-primary btn-sm" onclick="addRow()">
                <x-icons.plus class="icon-sm" /> Agregar Fila
            </button>
            
            <button type="button" class="btn btn-warning btn-sm" onclick="openModal()">
                <x-icons.star class="icon-sm" /> Crear Nuevo Producto
            </button>
        </div>

        <div style="text-align: right; margin-top: 20px; font-size: 1.5em; font-weight: bold;">
            Total Compra: <span id="grandTotal" style="color: #10b981;">0.00</span>
        </div>

        <div style="margin-top: 30px; text-align: right;">
            <button type="submit" class="btn btn-success">Registrar Compra</button>
        </div>
    </form>
</div>

<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close-modal" onclick="closeModal()">&times;</span>
        <h3 style="margin-bottom: 20px;">Nuevo Producto Rápido</h3>
        
        <div class="form-group">
            <label>Nombre del Producto:</label>
            <input type="text" id="new_prod_name" class="form-control" placeholder="Ej: Disco SSD 480GB">
        </div>

        <div class="form-group autocomplete-wrapper" style="margin-top: 10px;">
            <label>Tipo de Producto:</label>
            <input type="text" id="new_prod_type" class="form-control" placeholder="Escriba o seleccione (Ej: Disco Duro)">
            <ul id="typeList" class="suggestions-list"></ul>
        </div>

        <div class="form-group autocomplete-wrapper" style="margin-top: 10px;">
            <label>Marca:</label>
            <input type="text" id="new_prod_brand" class="form-control" placeholder="Escriba o seleccione (Ej: Kingston)">
            <ul id="brandList" class="suggestions-list"></ul>
        </div>
        
        <div class="form-group" style="margin-top: 10px;">
            <label>Código (Opcional):</label>
            <input type="text" id="new_prod_code" class="form-control" placeholder="Código de barras o referencia">
        </div>

        <div class="form-group" style="margin-top: 10px;">
            <label>Precio de Venta Sugerido:</label>
            <input type="number" id="new_prod_price" class="form-control" placeholder="0.00">
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <button type="button" class="btn btn-secondary" onclick="closeModal()">Cancelar</button>
            <button type="button" class="btn btn-success" onclick="saveProductAjax()">Guardar Producto</button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // Variable global de productos
    let productsList = @json($products ?? []);

    // --- FUNCIONES DEL MODAL (Globales) ---
    const modal = document.getElementById("productModal");
    
    function openModal() { 
        if(modal) modal.style.display = "block"; 
    }
    
    function closeModal() { 
        if(modal) modal.style.display = "none"; 
    }

    window.onclick = function(event) {
        if (event.target == modal) closeModal();
        // Cerrar listas de sugerencias si clic fuera
        const brandList = document.getElementById('brandList');
        const typeList = document.getElementById('typeList');
        if (event.target.id !== 'new_prod_brand') brandList.style.display = 'none';
        if (event.target.id !== 'new_prod_type') typeList.style.display = 'none';
    }

    // --- INICIALIZACIÓN ---
    $(document).ready(function() {
        addRow(); 
        setupAutocomplete(); // Iniciar lógica de sugerencias
    });

    // --- LÓGICA DE AUTOCOMPLETE DEL MODAL ---
    function setupAutocomplete() {
        // MARCAS
        const brandInput = document.getElementById('new_prod_brand');
        const brandList = document.getElementById('brandList');

        brandInput.addEventListener('input', function() {
            const query = this.value;
            if(query.length < 1) { brandList.style.display = 'none'; return; }

            fetch(`/api/product-brands/search?term=${query}`)
                .then(res => res.json())
                .then(data => {
                    brandList.innerHTML = '';
                    if(data.length > 0) {
                        data.forEach(item => {
                            const li = document.createElement('li');
                            li.innerHTML = item.brand;
                            li.onclick = () => { brandInput.value = item.brand; brandList.style.display = 'none'; };
                            brandList.appendChild(li);
                        });
                        brandList.style.display = 'block';
                    } else { brandList.style.display = 'none'; }
                });
        });

        // TIPOS
        const typeInput = document.getElementById('new_prod_type');
        const typeList = document.getElementById('typeList');

        typeInput.addEventListener('input', function() {
            const query = this.value;
            if(query.length < 1) { typeList.style.display = 'none'; return; }

            fetch(`/api/product-types/search?term=${query}`)
                .then(res => res.json())
                .then(data => {
                    typeList.innerHTML = '';
                    if(data.length > 0) {
                        data.forEach(item => {
                            const li = document.createElement('li');
                            li.innerHTML = item.product_type;
                            li.onclick = () => { typeInput.value = item.product_type; typeList.style.display = 'none'; };
                            typeList.appendChild(li);
                        });
                        typeList.style.display = 'block';
                    } else { typeList.style.display = 'none'; }
                });
        });
    }

    // --- LÓGICA DE TABLA ---
    function addRow() {
        const tableBody = document.querySelector('#detailsTable tbody');
        const row = document.createElement('tr');
        
        let optionsHTML = '<option value="">-- Buscar Producto --</option>';
        productsList.forEach(p => {
            optionsHTML += `<option value="${p.id}" data-cost="${p.cost}">${p.code ? p.code + ' - ' : ''}${p.name}</option>`;
        });

        row.innerHTML = `
            <td>
                <select name="products[]" class="product-select" required onchange="updateCost(this)">
                    ${optionsHTML}
                </select>
            </td>
            <td><textarea name="serials[]" class="form-control" rows="1" placeholder="SN1, SN2..." style="resize:vertical;"></textarea></td>
            <td><input type="number" name="quantities[]" class="form-control qty-input" value="1" min="1" oninput="calculateRow(this)"></td>
            <td><input type="number" name="costs[]" class="form-control cost-input" step="0.01" value="0.00" oninput="calculateRow(this)"></td>
            <td><span class="row-total">0.00</span></td>
            <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><x-icons.trash class="icon-sm" /></button></td>
        `;

        tableBody.appendChild(row);

        $(row).find('.product-select').select2({
            width: '100%', 
            placeholder: "-- Buscar Producto --",
            allowClear: true
        });
    }

    function updateCost(select) {
        const $select = $(select);
        const cost = $select.find(':selected').data('cost') || 0;
        const row = select.closest('tr');
        const costInput = row.querySelector('.cost-input');
        
        if(costInput.value == 0 || costInput.value == '') {
            costInput.value = cost;
        }
        calculateRow(costInput);
    }

    function removeRow(btn) {
        const row = btn.closest('tr');
        $(row).find('.product-select').select2('destroy');
        row.remove();
        calculateGrandTotal();
    }

    function calculateRow(input) {
        const row = input.closest('tr');
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const cost = parseFloat(row.querySelector('.cost-input').value) || 0;
        
        const total = qty * cost;
        row.querySelector('.row-total').innerText = total.toFixed(2);
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.row-total').forEach(span => {
            grandTotal += parseFloat(span.innerText) || 0;
        });
        document.getElementById('grandTotal').innerText = grandTotal.toFixed(2);
    }

    // --- AJAX GUARDAR PRODUCTO NUEVO ---
    function saveProductAjax() {
        const name = document.getElementById('new_prod_name').value;
        const code = document.getElementById('new_prod_code').value;
        const price = document.getElementById('new_prod_price').value;
        
        // Ahora tomamos el VALOR DEL TEXTO, no el ID
        const typeName = document.getElementById('new_prod_type').value;
        const brandName = document.getElementById('new_prod_brand').value;

        if(!name || !typeName || !brandName) { 
            alert('Nombre, Marca y Tipo son obligatorios'); return; 
        }

        const data = {
            name: name,
            code: code,
            selling_price: price,
            type_name: typeName,   // Enviamos nombre
            brand_name: brandName, // Enviamos nombre
            _token: '{{ csrf_token() }}'
        };

        fetch("{{ route('products.quick_store') }}", {
            method: "POST",
            headers: { "Content-Type": "application/json", "Accept": "application/json" },
            body: JSON.stringify(data)
        })
        .then(response => {
            if (!response.ok) throw new Error('Error al guardar');
            return response.json();
        })
        .then(newProduct => {
            productsList.push(newProduct);

            const selects = document.querySelectorAll('.product-select');
            selects.forEach(select => {
                let option = new Option((newProduct.code ? newProduct.code + ' - ' : '') + newProduct.name, newProduct.id);
                option.setAttribute('data-cost', 0); 
                select.add(option);
            });
            
            if(selects.length > 0) {
                const lastSelect = selects[selects.length - 1];
                $(lastSelect).val(newProduct.id).trigger('change');
            }

            // Limpiar
            document.getElementById('new_prod_name').value = '';
            document.getElementById('new_prod_code').value = '';
            document.getElementById('new_prod_price').value = '';
            document.getElementById('new_prod_type').value = '';
            document.getElementById('new_prod_brand').value = '';
            closeModal();
        })
        .catch(error => {
            console.error(error);
            alert('Error al crear. Verifique que no exista el código o falten datos.');
        });
    }
</script>

@endsection