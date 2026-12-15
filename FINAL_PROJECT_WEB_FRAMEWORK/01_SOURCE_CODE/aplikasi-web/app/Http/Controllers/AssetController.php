<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssetController extends Controller
{
    public function index()
    {
        return view('assets.index', ['assets' => Asset::withCount('incidents')->orderBy('tag')->paginate(15)]);
    }

    public function create()
    {
        return view('assets.form', ['asset' => new Asset]);
    }

    public function store(Request $request)
    {
        Asset::create($this->validated($request));

        return redirect()->route('assets.index')->with('success', 'Asset created.');
    }

    public function show(Asset $asset)
    {
        return view('assets.show', [
            'asset' => $asset,
            'incidents' => $asset->incidents()->orderByDesc('occurred_on')->paginate(10),
        ]);
    }

    public function edit(Asset $asset)
    {
        return view('assets.form', compact('asset'));
    }

    public function update(Request $request, Asset $asset)
    {
        $asset->update($this->validated($request, $asset));

        return redirect()->route('assets.show', $asset)->with('success', 'Asset updated.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete(); // linked incidents keep their data, asset_id becomes NULL

        return redirect()->route('assets.index')->with('success', 'Asset deleted. Linked incidents were kept.');
    }

    private function validated(Request $request, ?Asset $asset = null): array
    {
        return $request->validate([
            'tag' => ['required', 'string', 'max:40', Rule::unique('assets', 'tag')->ignore($asset)],
            'name' => ['required', 'string', 'max:150'],
            'type' => ['nullable', 'string', 'max:80'],
            'plant_unit' => ['nullable', 'string', 'max:100'],
            'criticality' => ['nullable', Rule::in(['Low', 'Medium', 'High'])],
        ]);
    }
}
