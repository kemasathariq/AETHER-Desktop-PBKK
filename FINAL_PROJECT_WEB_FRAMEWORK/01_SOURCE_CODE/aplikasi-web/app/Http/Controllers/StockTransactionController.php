<?php

namespace App\Http\Controllers;

use App\Models\Incident;
use App\Models\Item;
use App\Models\StockTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockTransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = StockTransaction::with(['item', 'user', 'incident'])
            ->when($request->type, fn ($q, $t) => $q->where('type', $t))
            ->when($request->item, fn ($q, $i) => $q->where('item_id', $i))
            ->latest('trans_date')->latest('id')->paginate(15)->withQueryString();

        return view('transactions.index', ['transactions' => $transactions, 'items' => Item::orderBy('name')->get(['id', 'name', 'sku'])]);
    }

    public function create(Request $request)
    {
        return view('transactions.form', [
            'transaction' => new StockTransaction(['item_id' => $request->item, 'incident_id' => $request->incident, 'type' => $request->type ?: 'in', 'trans_date' => now()->toDateString()]),
            'items' => Item::orderBy('name')->get(),
            'incidents' => Incident::orderByDesc('occurred_on')->orderByDesc('id')->limit(500)->get(['id', 'tag_number', 'title']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'incident_id' => ['nullable', 'exists:incidents,id'],
            'type' => ['required', Rule::in(['in', 'out'])],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000000'],
            'trans_date' => ['required', 'date', 'before_or_equal:today'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $item = Item::lockForUpdate()->findOrFail($data['item_id']);
            if ($data['type'] === 'out' && $data['quantity'] > $item->stock) {
                throw ValidationException::withMessages(['quantity' => "Only {$item->stock} {$item->unit} in stock."]);
            }
            $item->stock += $data['type'] === 'in' ? $data['quantity'] : -$data['quantity'];
            $item->save();
            StockTransaction::create($data + ['user_id' => $request->user()->id]);
        });

        return redirect()->route('transactions.index')->with('success', 'Stock transaction saved and stock updated.');
    }

    /** Deleting a transaction reverses its effect on stock. Transactions are not edited, to keep the ledger honest. */
    public function destroy(StockTransaction $transaction)
    {
        try {
            DB::transaction(function () use ($transaction) {
                $item = Item::lockForUpdate()->findOrFail($transaction->item_id);
                $item->stock += $transaction->type === 'in' ? -$transaction->quantity : $transaction->quantity;
                if ($item->stock < 0) {
                    throw ValidationException::withMessages(['transaction' => 'Deleting this receipt would make stock negative.']);
                }
                $item->save();
                $transaction->delete();
            });
        } catch (ValidationException $e) {
            return back()->with('error', $e->validator->errors()->first());
        }

        return back()->with('success', 'Transaction deleted and stock reversed.');
    }
}
