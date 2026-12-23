<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WbsReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class WbsController extends Controller
{
    public function index()
    {
        return view('admin.wbs.index', ['records' => WbsReport::latest()->paginate(25)]);
    }

    public function show(WbsReport $report)
    {
        return view('admin.wbs.show', ['record' => $report]);
    }

    public function update(Request $request, WbsReport $report)
    {
        $report->update($request->validate([
            'status' => ['required', Rule::in(array_keys(WbsReport::STATUSES))],
            'response' => ['nullable', 'string', 'max:5000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('ok', 'Laporan diperbarui.');
    }

    public function file(WbsReport $report, int $index)
    {
        $file = $report->files[$index] ?? abort(404);

        return Storage::disk('local')->download($file['path'], 'bukti-'.$report->id.'-'.($index + 1).'.'.pathinfo($file['path'], PATHINFO_EXTENSION));
    }
}
