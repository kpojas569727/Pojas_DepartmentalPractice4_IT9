<?php

namespace App\Http\Controllers;

use App\Models\MuralInspection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $inspections = $this->filteredInspections($request);
        $title = $this->reportTitle($request);
        $codes = MuralInspection::orderBy('mural_code')->distinct()->pluck('mural_code');

        return view('reports.index', compact('inspections', 'title', 'codes'));
    }

    public function pdf(Request $request)
    {
        $inspections = $this->filteredInspections($request);
        $title = $this->reportTitle($request);

        return Pdf::loadView('reports.pdf', compact('inspections', 'title'))
            ->setPaper('a4', 'landscape')
            ->download('inspection-report.pdf');
    }

    public function csv(Request $request)
    {
        $inspections = $this->filteredInspections($request);

        return response()->streamDownload(function () use ($inspections) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Mural Code', 'Mural Name', 'Site Type', 'Inspection Date', 'Condition', 'Affected Area (%)', 'Follow-up Priority'], ',', '"', '\\');

            foreach ($inspections as $inspection) {
                fputcsv($out, [
                    $inspection->mural_code,
                    $inspection->mural_name,
                    $inspection->site_type,
                    $inspection->inspection_date->format('Y-m-d'),
                    $inspection->condition,
                    $inspection->affected_area_percent,
                    $inspection->follow_up_priority,
                ], ',', '"', '\\');
            }

            fclose($out);
        }, 'inspection-report.csv', ['Content-Type' => 'text/csv']);
    }

    // Shared report filtering: the screen, PDF and CSV all use this one method,
    // so they always show the same records. Site type, priority and mural code can be combined.
    private function filteredInspections(Request $request)
    {
        $request->validate([
            'site_type' => ['nullable', Rule::in(MuralInspection::SITE_TYPES)],
            'follow_up_priority' => ['nullable', Rule::in(MuralInspection::PRIORITIES)],
            'mural_code' => ['nullable', 'string', 'max:50'],
        ]);

        $query = MuralInspection::query();

        if ($request->filled('site_type')) {
            $query->where('site_type', $request->site_type);
        }

        if ($request->filled('follow_up_priority')) {
            $query->where('follow_up_priority', $request->follow_up_priority);
        }

        if ($request->filled('mural_code')) {
            $query->where('mural_code', $request->mural_code);
        }

        // Newest inspection dates first
        return $query->orderByDesc('inspection_date')->orderBy('mural_code')->get();
    }

    // Picks the report name based on the selected filters
    private function reportTitle(Request $request): string
    {
        $filters = array_filter([
            'site_type' => $request->input('site_type'),
            'follow_up_priority' => $request->input('follow_up_priority'),
            'mural_code' => $request->input('mural_code'),
        ]);

        if (count($filters) === 0) {
            return 'Inspection Register';
        }

        if (count($filters) === 1) {
            $value = reset($filters);

            return match (array_key_first($filters)) {
                'site_type' => "Inspections by Site Type: {$value}",
                'follow_up_priority' => "{$value} Follow-up Report",
                'mural_code' => "Mural Inspection History: {$value}",
            };
        }

        return 'Filtered Inspections: '.implode(' / ', $filters);
    }
}