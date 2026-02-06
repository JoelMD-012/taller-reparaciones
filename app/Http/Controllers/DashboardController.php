<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Repair;
use App\Models\Sale;
use App\Models\Product;
use App\Enums\RepairStatus;
use App\Enums\SaleStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\RepairDetail;
    use App\Models\RepairMaterial;

class DashboardController extends Controller
{
    public function index()
    {
        // ... (El código del método index se mantiene IGUAL que el anterior) ...
        // Solo copia y pega la parte de index() que te pasé en la respuesta previa.
        $userId = Auth::id();

        // 1. Reparaciones Pendientes
        $pendingRepairs = Repair::with(['device.model', 'customer'])
            ->where('employee_id', $userId)
            ->whereNotIn('repair_status', [RepairStatus::DELIVERED, RepairStatus::CANCELLED]) 
            ->latest()
            ->take(5)
            ->get();

        $pendingCount = Repair::where('employee_id', $userId)
            ->whereNotIn('repair_status', [RepairStatus::DELIVERED, RepairStatus::CANCELLED])
            ->count();

        // 2. Estado de Reparaciones
        $repairStatusCounts = Repair::select('repair_status', DB::raw('count(*) as total'))
            ->where('employee_id', $userId)
            ->groupBy('repair_status')
            ->get();
        
        $pieLabels = []; $pieData = []; $pieColors = [];
        foreach($repairStatusCounts as $stat) {
            $statusEnum = $stat->repair_status; 
            $pieLabels[] = $statusEnum->label(); 
            $pieData[] = $stat->total;
            $pieColors[] = $statusEnum->color(); 
        }

        // 3. TOP PRODUCTOS (Ventas + Reparaciones)
        $topProducts = Product::query()
            ->withSum(['saleDetails as sales_qty' => function($query) use ($userId) {
                $query->whereHas('sale', function($q) use ($userId) {
                    $q->where('employee_id', $userId)
                      ->where('sale_status', '!=', SaleStatus::CANCELLED);
                });
            }], 'quantity')
            ->withSum(['repairMaterials as repairs_qty' => function($query) use ($userId) {
                $query->whereHas('repair', function($q) use ($userId) {
                    $q->where('employee_id', $userId)
                      ->where('repair_status', '!=', RepairStatus::CANCELLED);
                });
            }], 'quantity')
            ->get();

        $topProducts = $topProducts->map(function($product) {
            $product->total_sold = ($product->sales_qty ?? 0) + ($product->repairs_qty ?? 0);
            return $product;
        })
        ->where('total_sold', '>', 0)
        ->sortByDesc('total_sold')
        ->take(5);

        return view('dashboard', compact(
            'pendingRepairs', 'pendingCount', 'pieLabels', 'pieData', 'pieColors', 'topProducts'
        ));
    }

    public function getChartData(Request $request)
    {
        $userId = Auth::id();
        $period = $request->period ?? 'month';
        $type = $request->type; 

        // 1. Configurar Rango de Fechas
        $startDate = Carbon::now()->startOfDay();
        $endDate = Carbon::now()->endOfDay();
        $dateFormat = 'd/m'; 
        $groupByFormat = 'Y-m-d'; 

        switch ($period) {
            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                break;
            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                break;
            case 'last_month':
                $startDate = Carbon::now()->subMonth()->startOfMonth();
                $endDate = Carbon::now()->subMonth()->endOfMonth();
                break;
            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                $dateFormat = 'M'; 
                $groupByFormat = 'Y-m'; 
                break;
        }

        // Colecciones para almacenar datos agrupados
        $salesData = collect();
        $materialsData = collect();
        $laborData = collect();

        // ======================================================
        // LÓGICA 1: GRÁFICO DE VENTAS (Productos + Repuestos)
        // ======================================================
        if ($type === 'sales') {
            
            // A. Ventas Directas (Tabla Sales)
            $salesData = Sale::where('employee_id', $userId)
                ->where('sale_status', '!=', SaleStatus::CANCELLED)
                ->whereBetween('sale_date', [$startDate, $endDate])
                ->get()
                ->groupBy(function($item) use ($groupByFormat) {
                    return Carbon::parse($item->sale_date)->format($groupByFormat);
                })
                ->map(function ($row) {
                    return $row->sum('total_amount');
                });

            // B. Repuestos en Reparaciones (Tabla RepairMaterial)
            // Solo de reparaciones ENTREGADAS (DELIVERED)
            $materialsData = RepairMaterial::whereHas('repair', function($q) use ($userId, $startDate, $endDate) {
                    $q->where('employee_id', $userId)
                      ->where('repair_status', RepairStatus::DELIVERED) // Solo entregadas
                      ->whereBetween('admission_date', [$startDate, $endDate]); // Fecha admisión
                })
                ->with('repair') // Cargamos relación para obtener la fecha
                ->get()
                ->groupBy(function($item) use ($groupByFormat) {
                    return Carbon::parse($item->repair->admission_date)->format($groupByFormat);
                })
                ->map(function ($row) {
                    // Calculamos: Cantidad * Precio Unitario
                    return $row->sum(function($material) {
                        return $material->quantity * $material->unit_price;
                    });
                });
        }

        // ======================================================
        // LÓGICA 2: GRÁFICO DE REPARACIONES (Solo Mano de Obra Neta)
        // ======================================================
        if ($type === 'repairs') {
            
            // Tabla RepairDetails (Servicios)
            // Solo de reparaciones ENTREGADAS (DELIVERED)
            $laborData = RepairDetail::whereHas('repair', function($q) use ($userId, $startDate, $endDate) {
                    $q->where('employee_id', $userId)
                      ->where('repair_status', RepairStatus::DELIVERED) // Solo entregadas
                      ->whereBetween('admission_date', [$startDate, $endDate]);
                })
                ->with('repair')
                ->get()
                ->groupBy(function($item) use ($groupByFormat) {
                    return Carbon::parse($item->repair->admission_date)->format($groupByFormat);
                })
                ->map(function ($row) {
                    // Calculamos: Precio Cobrado - Costo (Tercerizado)
                    return $row->sum(function($detail) {
                        return $detail->price - $detail->cost;
                    });
                });
        }

        // ======================================================
        // 3. UNIFICAR Y RELLENAR DÍAS VACÍOS
        // ======================================================
        $labels = [];
        $values = [];
        $totalSum = 0;

        $current = $startDate->copy();
        
        while ($current <= $endDate) {
            $key = $current->format($groupByFormat);
            $label = $current->format($dateFormat);
            
            $dayTotal = 0;
            
            if ($type === 'sales') {
                // Sumamos Venta Directa + Venta de Repuestos
                $valSale = $salesData->get($key) ?? 0;
                $valMaterial = $materialsData->get($key) ?? 0;
                $dayTotal = $valSale + $valMaterial;
            } else {
                // Solo Mano de Obra (Utilidad)
                $dayTotal = $laborData->get($key) ?? 0;
            }

            $labels[] = $label;
            $values[] = $dayTotal;
            $totalSum += $dayTotal;

            if ($period == 'year') {
                $current->addMonth();
            } else {
                $current->addDay();
            }
        }

        return response()->json([
            'labels' => $labels,
            'data' => $values,
            'total' => number_format($totalSum, 2)
        ]);
    }
}