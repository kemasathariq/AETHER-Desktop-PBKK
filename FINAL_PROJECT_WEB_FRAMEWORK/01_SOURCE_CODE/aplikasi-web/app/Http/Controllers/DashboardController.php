<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Incident;
use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $incidentRows = Incident::select('status', 'plant', 'occurred_on')->get();

        $byStatus = $incidentRows->groupBy('status')->map->count()->sortDesc();
        $byPlant = $incidentRows->groupBy('plant')->map->count()->sortDesc();
        $byMonth = $incidentRows->whereNotNull('occurred_on')
            ->groupBy(fn ($i) => $i->occurred_on->format('Y-m'))
            ->map->count()->sortKeys()->take(-12);

        return view('dashboard', [
            'stats' => [
                'items' => Item::count(),
                'low_stock' => Item::whereColumn('stock', '<=', 'min_stock')->count(),
                'stock_value' => (float) Item::sum(DB::raw('stock * unit_price')),
                'incidents' => $incidentRows->count(),
                'open_incidents' => Incident::open()->count(),
                'downtime' => (float) Incident::sum('downtime_hours'),
                'loss' => (float) Incident::sum('actual_loss_kusd'),
                'open_actions' => Action::where('status', '!=', 'Closed')->count(),
            ],
            'byStatus' => $byStatus,
            'byPlant' => $byPlant->take(8),
            'byMonth' => $byMonth,
            'latestIncidents' => Incident::orderByDesc('occurred_on')->orderByDesc('id')->limit(6)->get(),
            'lowStockItems' => Item::with('category')->whereColumn('stock', '<=', 'min_stock')->orderBy('stock')->limit(6)->get(),
            'recentTransactions' => StockTransaction::with(['item', 'user'])->latest('trans_date')->latest('id')->limit(6)->get(),
        ]);
    }
}
