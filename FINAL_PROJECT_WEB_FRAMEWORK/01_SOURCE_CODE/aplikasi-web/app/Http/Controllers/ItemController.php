<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $items = Item::with('category')
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$s}%")->orWhere('sku', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->when($request->boolean('low'), fn ($q) => $q->whereColumn('stock', '<=', 'min_stock'))
            ->orderBy('name')->paginate(12)->withQueryString();

        return view('items.index', ['items' => $items, 'categories' => Category::orderBy('name')->get()]);
    }

    public function create()
    {
        return view('items.form', ['item' => new Item(['unit' => 'pcs']), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        Item::create($this->validated($request));

        return redirect()->route('items.index')->with('success', 'Item created.');
    }

    public function show(Item $item)
    {
        $item->load('category');

        return view('items.show', [
            'item' => $item,
            'transactions' => $item->transactions()->with(['user', 'incident'])->latest('trans_date')->latest('id')->paginate(10),
        ]);
    }

    public function edit(Item $item)
    {
        return view('items.form', ['item' => $item, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Item $item)
    {
        // Stock is changed only through stock transactions, so the history stays correct.
        $item->update($this->validated($request, $item));

        return redirect()->route('items.show', $item)->with('success', 'Item updated.');
    }

    public function destroy(Item $item)
    {
        if ($item->transactions()->exists()) {
            return back()->with('error', 'This item has stock transactions and cannot be deleted.');
        }
        $item->delete();

        return redirect()->route('items.index')->with('success', 'Item deleted.');
    }

    private function validated(Request $request, ?Item $item = null): array
    {
        $rules = [
            'sku' => ['required', 'string', 'max:40', Rule::unique('items', 'sku')->ignore($item)],
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'unit' => ['required', 'string', 'max:20'],
            'min_stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'location' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
        if (! $item) {
            $rules['stock'] = ['required', 'integer', 'min:0', 'max:1000000'];
        }

        return $request->validate($rules);
    }
}
