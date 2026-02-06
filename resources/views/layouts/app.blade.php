<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'DFASTORE')</title>
    <link rel="stylesheet" href="/css/index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>

<div class="wrapper">
    <aside class="sidebar">
        <div class="logo-area">
            <x-icons.logo class="icon-xlg" />
        </div>

        <nav class="nav-links">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <x-icons.dashboard class="icon-md" />
                <span>Dashboard</span>
            </a>
            <a href="{{ route('devices.index') }}" class="nav-item {{ request()->routeIs('devices.*') ? 'active' : '' }}">
                <x-icons.desktop class="icon-md" />
                <span>Dispositivos</span>
            </a>
            <a href="{{ route('repairs.index') }}" class="nav-item {{ request()->routeIs('repairs.*') ? 'active' : '' }}">
                <x-icons.wrench class="icon-md" />
                <span>Reparaciones</span>
            </a>
            <a href="{{ route('sales.index') }}" class="nav-item request()->routeIs('sales.*') ? 'active' : '' }}">
                <x-icons.cart-shopping class="icon-md" />
                <span>Ventas</span>
            </a>
            <a href="{{ route('purchases.index') }}" class="nav-item">
                <x-icons.bag-shopping class="icon-md" />
                <span>Compras</span>
            </a>
            <a href="{{ route('inventory.index') }}" class="nav-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                <x-icons.boxes-stacked class="icon-md" />
                <span>Inventario</span>
            </a>
            <a href="{{ route('customers.index') }}" class="nav-item {{ request()->routeIs('customers.*') ? 'active' : '' }}">
                <x-icons.users class="icon-md" />
                <span>Clientes</span>
            </a>
            @if(auth()->user()->role === 'administrador')
                <a href="{{ route('employees.index') }}" 
                class="nav-item {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                    <x-icons.id-card class="icon-md" />
                    <span>Empleados</span>
                </a>
            @endif
            @if(in_array(auth()->user()->role, ['administrador', 'vendedor']))
                <a href="{{ route('suppliers.index') }}" 
                class="nav-item {{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <x-icons.truck-field class="icon-md" />
                    <span>Proveedores</span>
                </a>
            @endif
            <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
                @csrf
                <button type="submit" class="nav-item logout-btn" style="background:none; border:none; width:100%; cursor:pointer;">
                    <x-icons.right-from-bracket class="icon-md" />
                    <span>Salir</span>
                </button>
            </form>
        </nav>
    </aside>


    <main class="main-content">
        <header style="display:flex; justify-content:space-between; margin-bottom: 20px;">
            <h1 class="page-title">@yield('header')</h1>
            <div>Hola, <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</div>
        </header>

        @yield('content')
    
    </main>
</div>

</body>
</html>