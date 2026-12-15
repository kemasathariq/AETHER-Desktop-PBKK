<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $incidents = Incident::query()
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$s}%")->orWhere('tag_number', 'like', "%{$s}%")))
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->plant, fn ($q, $p) => $q->where('plant', $p))
            ->orderByDesc('occurred_on')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        return view('incidents.index', [
            'incidents' => $incidents,
            'plants' => Incident::select('plant')->distinct()->orderBy('plant')->pluck('plant'),
        ]);
    }

    public function create()
    {
        return view('incidents.form', ['incident' => new Incident(['status' => 'NEW REGISTERED']), 'assets' => Asset::orderBy('tag')->get()]);
    }

    public function store(Request $request)
    {
        $incident = Incident::create($this->validated($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('incidents.show', $incident)->with('success', 'Incident created.');
    }

    public function show(Incident $incident)
    {
        $incident->load(['asset', 'reporter', 'actions', 'stockTransactions.item']);

        return view('incidents.show', ['incident' => $incident, 'priority' => $incident->priority()]);
    }

    public function edit(Incident $incident)
    {
        return view('incidents.form', ['incident' => $incident, 'assets' => Asset::orderBy('tag')->get()]);
    }

    public function update(Request $request, Incident $incident)
    {
        $incident->update($this->validated($request));

        return redirect()->route('incidents.show', $incident)->with('success', 'Incident updated.');
    }

    public function destroy(Incident $incident)
    {
        $count = $incident->actions()->count();
        $incident->delete(); // actions are deleted by the database (cascade)

        return redirect()->route('incidents.index')
            ->with('success', "Incident deleted together with {$count} action(s).");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'plant' => ['required', 'string', 'max:20'],
            'tag_number' => ['required', 'string', 'max:40'],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'title' => ['required', 'string', 'max:255'],
            'component' => ['nullable', 'string', 'max:100'],
            'failure_mechanism' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(Incident::STATUSES)],
            'occurred_on' => ['nullable', 'date', 'before_or_equal:today'],
            'downtime_hours' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'actual_loss_kusd' => ['nullable', 'numeric', 'min:0', 'max:100000000'],
            'pre_risk' => ['nullable', Rule::in(['I', 'II', 'III', 'IV'])],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
