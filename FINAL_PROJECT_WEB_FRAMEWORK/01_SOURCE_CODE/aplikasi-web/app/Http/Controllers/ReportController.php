<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $from = $request->from;
        $to = $request->to;

        $incidents = Incident::query()
            ->when($from, fn ($q) => $q->whereDate('occurred_on', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('occurred_on', '<=', $to));

        $transactions = StockTransaction::query()
            ->when($from, fn ($q) => $q->whereDate('trans_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('trans_date', '<=', $to));

        return view('reports.index', [
            'from' => $from,
            'to' => $to,
            'incidentSummary' => (clone $incidents)->select('status', DB::raw('count(*) as total'),
                DB::raw('coalesce(sum(downtime_hours),0) as downtime'), DB::raw('coalesce(sum(actual_loss_kusd),0) as loss'))
                ->groupBy('status')->orderByDesc('total')->get(),
            'plantSummary' => (clone $incidents)->select('plant', DB::raw('count(*) as total'),
                DB::raw('coalesce(sum(downtime_hours),0) as downtime'), DB::raw('coalesce(sum(actual_loss_kusd),0) as loss'))
                ->groupBy('plant')->orderByDesc('total')->get(),
            'transactionSummary' => (clone $transactions)->select('type', DB::raw('count(*) as total'), DB::raw('coalesce(sum(quantity),0) as qty'))
                ->groupBy('type')->get()->keyBy('type'),
            'lowStock' => Item::with('category')->whereColumn('stock', '<=', 'min_stock')->orderBy('stock')->get(),
        ]);
    }

    public function export(Request $request, string $type)
    {
        abort_unless(in_array($type, ['incidents', 'items', 'transactions'], true), 404);

        [$header, $rows] = match ($type) {
            'incidents' => [
                ['ID', 'Plant', 'Tag', 'Title', 'Status', 'Occurred on', 'Downtime (h)', 'Actual loss (k USD)', 'Priority'],
                Incident::orderBy('id')->cursor()->map(fn ($i) => [$i->id, $i->plant, $i->tag_number, $i->title, $i->status,
                    $i->occurred_on?->toDateString(), $i->downtime_hours, $i->actual_loss_kusd, $i->priority()['category']]),
            ],
            'items' => [
                ['SKU', 'Name', 'Category', 'Unit', 'Stock', 'Min stock', 'Unit price', 'Location'],
                Item::with('category')->orderBy('sku')->cursor()->map(fn ($i) => [$i->sku, $i->name, $i->category->name,
                    $i->unit, $i->stock, $i->min_stock, $i->unit_price, $i->location]),
            ],
            'transactions' => [
                ['Date', 'Type', 'SKU', 'Item', 'Quantity', 'Incident', 'User', 'Note'],
                StockTransaction::with(['item', 'user'])->orderBy('trans_date')->orderBy('id')->cursor()->map(fn ($t) => [
                    $t->trans_date->toDateString(), $t->type, $t->item->sku, $t->item->name, $t->quantity,
                    $t->incident_id, $t->user?->name, $t->note]),
            ],
        };

        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header);
            foreach ($rows as $row) {
                // Prefix a quote so spreadsheet apps do not run text that starts with = + - @ as a formula.
                fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v, $row));
            }
            fclose($out);
        }, "aether-{$type}-".now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
