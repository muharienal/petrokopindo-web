<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class InboxController extends Controller
{
    public function inquiries(Request $request)
    {
        $status = $request->query('status');
        $records = Inquiry::latest()
            ->when(isset(Inquiry::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->when($request->query('q'), fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('company', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")))
            ->paginate(25)->withQueryString();

        return view('admin.inquiries.index', compact('records', 'status'));
    }

    public function inquiry(Inquiry $inquiry)
    {
        return view('admin.inquiries.show', ['record' => $inquiry]);
    }

    public function updateInquiry(Request $request, Inquiry $inquiry)
    {
        $inquiry->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Inquiry::STATUSES))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('ok', 'Pesan diperbarui.');
    }

    public function destroyInquiry(Inquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->route('admin.inquiries.index')->with('ok', 'Pesan dihapus.');
    }

    public function exportInquiries()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Tanggal', 'Jenis', 'Nama', 'Perusahaan', 'Email', 'Telepon', 'Layanan', 'Lokasi', 'Jadwal', 'Pesan', 'Status', 'Catatan'], ';', '"', '');
            // Awalan ' mencegah isi kiriman publik dijalankan sebagai rumus oleh Excel.
            $safe = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'".$v : $v;
            foreach (Inquiry::latest()->lazy() as $i) {
                fputcsv($out, array_map($safe, [$i->created_at->format('d/m/Y H:i'), $i->kind, $i->name, $i->company, $i->email, $i->phone, $i->service, $i->location, $i->schedule, $i->message, Inquiry::STATUSES[$i->status] ?? $i->status, $i->notes]), ';', '"', '');
            }
        }, 'pesan-masuk-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function applications(Request $request)
    {
        $status = $request->query('status');
        $records = JobApplication::latest()
            ->when(isset(JobApplication::STATUSES[$status]), fn ($q) => $q->where('status', $status))
            ->paginate(25)->withQueryString();

        return view('admin.applications.index', compact('records', 'status'));
    }

    public function application(JobApplication $application)
    {
        return view('admin.applications.show', ['record' => $application]);
    }

    public function updateApplication(Request $request, JobApplication $application)
    {
        $application->update($request->validate([
            'status' => ['required', Rule::in(array_keys(JobApplication::STATUSES))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('ok', 'Lamaran diperbarui.');
    }

    public function cv(JobApplication $application)
    {
        abort_unless(Storage::disk('local')->exists($application->cv), 404);

        return Storage::disk('local')->download($application->cv);
    }

    public function destroyApplication(JobApplication $application)
    {
        Storage::disk('local')->delete($application->cv);
        $application->delete();

        return redirect()->route('admin.applications.index')->with('ok', 'Lamaran dan berkas CV dihapus.');
    }
}
