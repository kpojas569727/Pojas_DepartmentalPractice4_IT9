<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MuralInspectionController extends Controller
{
    public function index()
    {
        $inspections = MuralInspection::orderByDesc('inspection_date')->orderBy('mural_code')->get();

        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        return view('inspections.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        // The priority is calculated on the server, never typed in by the user
        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'],
            (int) $data['affected_area_percent']
        );

        // Associate the new inspection with the logged-in administrator (user_id comes from the server, not the form)
        $request->user()->muralInspections()->create($data);

        return redirect()->route('inspections.index')->with('success', 'Inspection added successfully.');
    }

    public function show(MuralInspection $inspection)
    {
        return view('inspections.show', compact('inspection'));
    }

    public function edit(MuralInspection $inspection)
    {
        return view('inspections.edit', compact('inspection'));
    }

    public function update(Request $request, MuralInspection $inspection)
    {
        $data = $this->validated($request, $inspection);

        // Recalculate the priority whenever an inspection is updated
        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'],
            (int) $data['affected_area_percent']
        );

        $inspection->update($data);

        return redirect()->route('inspections.index')->with('success', 'Inspection updated successfully.');
    }

    public function destroy(MuralInspection $inspection)
    {
        // Only this inspection is removed; other inspections of the same mural stay
        $inspection->delete();

        return redirect()->route('inspections.index')->with('success', 'Inspection deleted successfully.');
    }

    // Server-side validation shared by store and update
    private function validated(Request $request, ?MuralInspection $inspection = null): array
    {
        // Store mural codes in uppercase so MUR-001 and mur-001 count as the same mural
        $request->merge(['mural_code' => strtoupper((string) $request->input('mural_code'))]);

        return $request->validate([
            'mural_code' => ['required', 'string', 'max:50'],
            'mural_name' => ['required', 'string', 'max:255'],
            'site_type' => ['required', Rule::in(MuralInspection::SITE_TYPES)],
            'inspection_date' => [
                'bail',
                'required',
                'date',
                'before_or_equal:today',
                // Same mural code + same date is not allowed; when editing, the current record is ignored
                Rule::unique('mural_inspections', 'inspection_date')
                    ->where('mural_code', $request->input('mural_code'))
                    ->ignore($inspection?->id),
            ],
            'condition' => ['required', Rule::in(MuralInspection::CONDITIONS)],
            'affected_area_percent' => ['required', 'integer', 'between:0,100'],
            'inspection_notes' => ['required', 'string'],
        ], [
            'inspection_date.unique' => 'An inspection for this mural code on this date already exists.',
            'inspection_date.before_or_equal' => 'The inspection date must be today or earlier.',
        ]);
    }
}