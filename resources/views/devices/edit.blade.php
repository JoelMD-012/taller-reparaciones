@extends('layouts.app')

@section('title', 'Editar Dispositivo')
@section('header', 'Editar: ' . $device->model->model)

@section('content')

<div class="form-card">
    <form action="{{ route('devices.update', $device->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="form-group full-width">
            <label>Dueño del Equipo:</label>
            <select name="customer_id" class="form-control" required>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}" {{ $device->customer_id == $customer->id ? 'selected' : '' }}>
                        {{ $customer->fullname }}
                    </option>
                @endforeach
            </select>
        </div>

        <hr style="border-color: #444; margin: 20px 0;">

        <div class="form-grid">
            <div class="form-group">
                <label>Tipo:</label>
                <select name="device_type_id" class="form-control" required>
                    @foreach($types as $type)
                        <option value="{{ $type->id }}" {{ $device->device_type_id == $type->id ? 'selected' : '' }}>
                            {{ $type->device_type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Fabricante:</label>
                <select name="manufacturer_id" id="manufacturerSelect" class="form-control" required>
                    @foreach($manufacturers as $man)
                        {{-- Comparamos con el fabricante del modelo actual --}}
                        <option value="{{ $man->id }}" {{ $device->model->manufacturer_id == $man->id ? 'selected' : '' }}>
                            {{ $man->manufacturer }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Modelo:</label>
                <select name="model_id" id="modelSelect" class="form-control" required>
                    @foreach($models as $model)
                        <option value="{{ $model->id }}" {{ $device->model_id == $model->id ? 'selected' : '' }}>
                            {{ $model->model }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Serial / IMEI:</label>
                <input type="text" name="serial_number" class="form-control" value="{{ $device->serial_number }}">
            </div>

            <div class="form-group full-width">
                <label>Detalles Físicos:</label>
                <input type="text" name="device_detail" class="form-control" required value="{{ $device->device_detail }}">
            </div>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <a href="{{ route('devices.index') }}" class="btn btn-secondary">Cancelar</a>
            <button type="submit" class="btn btn-warning">Actualizar Dispositivo</button>
        </div>
    </form>
</div>

<script>
    document.getElementById('manufacturerSelect').addEventListener('change', function() {
        const manufacturerId = this.value;
        const modelSelect = document.getElementById('modelSelect');

        modelSelect.innerHTML = '<option value="">Cargando...</option>';
        modelSelect.disabled = true;

        if (manufacturerId) {
            fetch(`/manufacturers/${manufacturerId}/models`)
                .then(response => response.json())
                .then(data => {
                    modelSelect.innerHTML = '<option value="">Seleccione un modelo</option>';
                    data.forEach(model => {
                        modelSelect.innerHTML += `<option value="${model.id}">${model.model}</option>`;
                    });
                    modelSelect.disabled = false;
                });
        }
    });
</script>

@endsection