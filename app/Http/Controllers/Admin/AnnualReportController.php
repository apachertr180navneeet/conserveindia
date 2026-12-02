<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnnualReport;
use Illuminate\Http\Request;

class AnnualReportController extends Controller
{
    public function index()
    {
        $reports = AnnualReport::orderByDesc('reporting_year')->orderBy('order')->get();
        return view('admin.annual-reports.index', compact('reports'));
    }

    public function create()
    {
        return view('admin.annual-reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'financial_year' => 'required|string|max:30',
            'reporting_year' => 'required|integer|min:1990|max:2100',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'pdf_file' => 'required|file|mimes:pdf|max:25600',
        ]);

        $file = $request->file('pdf_file');
        $cleanName = 'Conserve-India-Annual-Report-' . preg_replace('/[^A-Za-z0-9\-]/', '-', $validated['financial_year']) . '.pdf';
        $bytes = $file->getSize();
        $file->move(public_path('website/assets/documents/annual-reports'), $cleanName);

        AnnualReport::create([
            'title' => $validated['title'],
            'financial_year' => $validated['financial_year'],
            'reporting_year' => $validated['reporting_year'],
            'description' => $validated['description'] ?? null,
            'file_path' => 'assets/documents/annual-reports/' . $cleanName,
            'download_filename' => $cleanName,
            'file_size' => $this->formatBytes($bytes),
            'order' => $request->input('order', 0),
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.annual-reports.index')->with('success', 'Annual Report uploaded successfully!');
    }

    public function edit(AnnualReport $annualReport)
    {
        return view('admin.annual-reports.edit', compact('annualReport'));
    }

    public function update(Request $request, AnnualReport $annualReport)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'financial_year' => 'required|string|max:30',
            'reporting_year' => 'required|integer|min:1990|max:2100',
            'description' => 'nullable|string',
            'order' => 'nullable|integer',
            'pdf_file' => 'nullable|file|mimes:pdf|max:25600',
        ]);

        $data = [
            'title' => $validated['title'],
            'financial_year' => $validated['financial_year'],
            'reporting_year' => $validated['reporting_year'],
            'description' => $validated['description'] ?? null,
            'order' => $request->input('order', 0),
            'is_active' => $request->has('is_active'),
        ];

        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $cleanName = 'Conserve-India-Annual-Report-' . preg_replace('/[^A-Za-z0-9\-]/', '-', $validated['financial_year']) . '.pdf';
            $bytes = $file->getSize();
            $file->move(public_path('website/assets/documents/annual-reports'), $cleanName);
            $data['file_path'] = 'assets/documents/annual-reports/' . $cleanName;
            $data['download_filename'] = $cleanName;
            $data['file_size'] = $this->formatBytes($bytes);
        }

        $annualReport->update($data);

        return redirect()->route('admin.annual-reports.index')->with('success', 'Annual Report updated successfully!');
    }

    public function destroy(AnnualReport $annualReport)
    {
        $annualReport->delete();
        return redirect()->route('admin.annual-reports.index')->with('success', 'Annual Report deleted successfully!');
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 1) . ' MB';
        }
        return round($bytes / 1024) . ' KB';
    }
}
