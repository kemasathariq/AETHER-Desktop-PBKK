<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Incident;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ActionController extends Controller
{
    public function index(Request $request)
    {
        $actions = Action::with('incident')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->orderByRaw("CASE status WHEN 'Closed' THEN 1 ELSE 0 END")
            ->orderBy('target_date')->paginate(15)->withQueryString();

        return view('actions.index', compact('actions'));
    }

    public function create(Request $request)
    {
        return view('actions.form', [
            'action' => new Action(['incident_id' => $request->incident, 'status' => 'Open']),
            'incidents' => $this->incidentOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $action = Action::create($this->validated($request));

        return redirect()->route('incidents.show', $action->incident_id)->with('success', 'Action created.');
    }

    public function edit(Action $action)
    {
        return view('actions.form', ['action' => $action, 'incidents' => $this->incidentOptions()]);
    }

    public function update(Request $request, Action $action)
    {
        $action->update($this->validated($request));

        return redirect()->route('actions.index')->with('success', 'Action updated.');
    }

    public function destroy(Action $action)
    {
        $action->delete();

        return back()->with('success', 'Action deleted.');
    }

    private function incidentOptions()
    {
        return Incident::orderByDesc('occurred_on')->orderByDesc('id')->limit(500)->get(['id', 'tag_number', 'title']);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'incident_id' => ['required', 'exists:incidents,id'],
            'description' => ['required', 'string', 'max:500'],
            'owner' => ['required', 'string', 'max:100'],
            'target_date' => ['nullable', 'date'],
            'status' => ['required', Rule::in(Action::STATUSES)],
        ]);
    }
}
