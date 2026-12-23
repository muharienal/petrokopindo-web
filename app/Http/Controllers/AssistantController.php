<?php

namespace App\Http\Controllers;

use App\Models\WbsReport;
use App\Support\Assistant;
use App\Support\Notifier;
use App\Support\Tr;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Satu pintu untuk pengunjung: bertanya, meminta penawaran, dan melapor lewat HaloPCS. */
class AssistantController extends Controller
{
    public function ask(Request $request, Assistant $assistant)
    {
        $data = $request->validate(['question' => ['required', 'string', 'max:300'], 'context' => ['nullable', 'string', 'max:120']]);

        return response()->json($assistant->ask($data['question'], $data['context'] ?? null));
    }

    public function quote(Request $request, Assistant $assistant)
    {
        return response()->json($assistant->quote($request->validate([
            'service' => ['required', 'string', 'max:200'],
            'location' => ['required', 'string', 'max:300'],
            'schedule' => ['nullable', 'string', 'max:300'],
            'detail' => ['nullable', 'string', 'max:1000'],
        ])));
    }

    public function report(Request $request)
    {
        $request->merge(['category' => Tr::source((string) $request->input('category')) ?? $request->input('category')]);
        $data = $request->validate([
            'category' => ['required', Rule::in(WbsReport::CATEGORIES)],
            'what' => ['required', 'string', 'max:5000'],
            'who' => ['required', 'string', 'max:1000'],
            'when' => ['required', 'string', 'max:255'],
            'where' => ['required', 'string', 'max:255'],
            'how' => ['required', 'string', 'max:10000'],
            'reporter' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
        ]);
        $code = WbsReport::newCode();
        WbsReport::create($data + ['code_hash' => WbsReport::hashCode($code), 'files' => []]);
        Notifier::send(setting('notify_wbs'), 'Laporan WBS baru', [
            'Ada laporan pelanggaran baru. Demi kerahasiaan, isinya hanya bisa dibaca di CMS oleh auditor internal.', '', route('admin.wbs.index'),
        ]);

        return response()->json(['code' => $code]);
    }

    public function track(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']]);
        $report = WbsReport::where('code_hash', WbsReport::hashCode($data['code']))->first();

        return response()->json($report
            ? ['found' => true, 'status' => Tr::text(WbsReport::STATUSES[$report->status]), 'response' => $report->response, 'date' => tanggal($report->created_at), 'updated' => tanggal($report->updated_at)]
            : ['found' => false]);
    }
}
