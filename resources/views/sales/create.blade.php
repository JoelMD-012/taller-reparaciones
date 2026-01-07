@extends('layouts.app')

@section('title', 'Nueva Venta')
@section('header', 'Registrar Salida / Venta')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="form-card" style="max-width: 100%;">
    <form action="{{ route('sales.store') }}" method="POST" id="saleForm">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label>Cliente:</label>
                <select name="customer_id" id="customerSelect" class="form-control" required>
                    <option value="">Buscar Cliente...</option>
                </select>
            </div>

            <div class="form-group">
                <label>Fecha de Venta:</label>
                <input type="datetime-local" name="sale_date" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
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

        <h3 class="form-section-title first">Productos a Vender</h3>
        
        <table class="table" id="detailsTable">
            <thead>
                <tr>
                    <th width="35%">Producto (Buscar)</th>
                    <th width="20%">Series</th>
                    <th width="10%">Cant.</th>
                    <th width="15%">Precio Unit.</th>
                    <th width="15%">Subtotal</th>
                    <th width="5%"></th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>

        <div style="margin-top: 10px;">
            <button type="button" class="btn btn-primary btn-sm" onclick="addRow()">
                <x-icons.plus class="icon-sm" /> Agregar Producto
            </button>
        </div>

        <div class="sale-grand-total">
            Total Venta: <span id="grandTotal" class="text-primary">0.00</span>
        </div>

        <div class="form-footer">
            <button type="submit" class="btn btn-success">Finalizar Venta</button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Inicializar búsqueda de Clientes
        $('#customerSelect').select2({
            placeholder: 'Escriba nombre o teléfono...',
            allowClear: true,
            ajax: {
                url: '{{ route("api.customers.search") }}',
                dataType: 'json',
                delay: 250, // Esperar un poco al escribir
                data: function (params) {
                    return { term: params.term }; // Lo que escribe el usuario
                },
                processResults: function (data) {
                    return { results: data.results };
                }
            }
        });

        // Agregar primera fila
        addRow();
    });

    function addRow() {
        const table = document.getElementById('detailsTable').getElementsByTagName('tbody')[0];
        const row = table.insertRow();
        
        // 1. Celda Producto (Select2)
        let cellProd = row.insertCell(0);
        // Creamos un select con una clase específica 'product-select-ajax'
        cellProd.innerHTML = `<select name="products[]" class="form-control product-select-ajax" required style="width: 100%;">
                                <option value="">Buscar producto...</option>
                              </select>`;

        // 2. Series
        let cellSerial = row.insertCell(1);
        cellSerial.innerHTML = `<textarea name="serials[]" class="form-control" rows="1" placeholder="SN..." style="resize:vertical;"></textarea>`;

        // 3. Cantidad
        let cellQty = row.insertCell(2);
        cellQty.innerHTML = `<input type="number" name="quantities[]" class="form-control qty-input" value="1" min="1" oninput="calculateRow(this)">`;

        // 4. Precio
        let cellPrice = row.insertCell(3);
        cellPrice.innerHTML = `<input type="number" name="prices[]" class="form-control price-input" step="0.01" value="0.00" oninput="calculateRow(this)">`;

        // 5. Subtotal
        let cellTotal = row.insertCell(4);
        cellTotal.innerHTML = `<span class="row-total">0.00</span>`;

        // 6. Eliminar
        let cellDel = row.insertCell(5);
        cellDel.innerHTML = `<button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)"><i class="fa-solid fa-trash"></i></button>`;

        // --- INICIALIZAR SELECT2 EN ESTA NUEVA FILA ---
        // Buscamos el select que acabamos de crear dentro de esta fila
        const newSelect = $(row).find('.product-select-ajax');
        
        newSelect.select2({
            placeholder: 'Código o Nombre...',
            ajax: {
                url: '{{ route("api.products.search") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return { term: params.term };
                },
                processResults: function (data) {
                    return { results: data.results };
                }
            }
        });

        // Evento cuando se selecciona un producto
        newSelect.on('select2:select', function (e) {
            const data = e.params.data;
            // 'data' contiene lo que enviamos desde el controlador: price, stock, id, text
            
            // Buscamos los inputs en la misma fila usando jQuery traverse
            const $row = $(this).closest('tr');
            $row.find('.price-input').val(data.price); // Poner precio
            
            // Disparar cálculo manual porque cambiamos el valor con código
            // Llamamos a la función nativa pasando el input nativo
            calculateRow($row.find('.price-input')[0]);
        });
    }

    function removeRow(btn) {
        const row = btn.parentNode.parentNode;
        // Destruir Select2 para evitar fugas de memoria (buena práctica)
        $(row).find('.product-select-ajax').select2('destroy');
        
        row.parentNode.removeChild(row);
        calculateGrandTotal();
    }

    function calculateRow(input) {
        const row = input.parentNode.parentNode;
        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const total = qty * price;
        
        row.querySelector('.row-total').innerText = total.toFixed(2);
        calculateGrandTotal();
    }

    function calculateGrandTotal() {
        let grandTotal = 0;
        document.querySelectorAll('.row-total').forEach(span => {
            grandTotal += parseFloat(span.innerText);
        });
        document.getElementById('grandTotal').innerText = grandTotal.toFixed(2);
    }
</script>
@endsection