<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\JobApplication;
use App\Models\Page;
use App\Models\Vacancy;
use App\Models\WbsReport;
use App\Support\Notifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FormController extends Controller
{
    public const WBS_CATEGORIES = [
        'Korupsi, kolusi, dan nepotisme (KKN)', 'Suap dan gratifikasi', 'Penyalahgunaan wewenang atau jabatan',
        'Kecurangan (fraud)', 'Penggelapan atau penyalahgunaan aset', 'Benturan kepentingan', 'Pelanggaran peraturan perusahaan',
        'Pelanggaran kode etik', 'Pelanggaran K3, keamanan, atau lingkungan', 'Pemalsuan dokumen atau data',
        'Pelecehan, intimidasi, atau diskriminasi', 'Pelanggaran hukum lainnya',
    ];

    private const PHONE = ['required', 'string', 'max:30', 'regex:/^[0-9+()\-\s.]{8,30}$/'];

    /** Kolom jebakan: tidak terlihat manusia, tetapi sering diisi bot. */
    private function isBot(Request $request): bool
    {
        return filled($request->input('website'));
    }

    public function quote(Request $request)
    {
        return view('templates.quote', [
            'services' => Page::published()->ofType('service')->pluck('title'),
            'products' => Page::published()->ofType('product')->pluck('title'),
            'selected' => (string) $request->query('layanan'),
        ]);
    }

    public function storeQuote(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => self::PHONE,
            'service' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        return $this->saveInquiry($request, $data + ['kind' => 'penawaran'], 'Permintaan penawaran terkirim. Tim PCS akan menghubungi Anda melalui telepon atau WhatsApp.');
    }

    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => self::PHONE,
            'message' => ['required', 'string', 'max:5000'],
        ]);

        return $this->saveInquiry($request, $data + ['kind' => 'pesan'], 'Pesan terkirim. Tim PCS akan menghubungi Anda.');
    }

    private function saveInquiry(Request $request, array $data, string $message)
    {
        if (! $this->isBot($request)) {
            $inquiry = Inquiry::create($data);
            Notifier::send(setting('notify_inquiry'), ($data['kind'] === 'penawaran' ? 'Permintaan penawaran: ' : 'Pesan website: ').$inquiry->name, [
                'Nama: '.$inquiry->name,
                'Perusahaan: '.($inquiry->company ?: '-'),
                'Telepon: '.$inquiry->phone,
                'Email: '.($inquiry->email ?: '-'),
                $inquiry->service ? 'Layanan: '.$inquiry->service : null,
                $inquiry->location ? 'Lokasi: '.$inquiry->location : null,
                $inquiry->schedule ? 'Jadwal: '.$inquiry->schedule : null,
                '', $inquiry->message, '',
                'Buka di CMS: '.route('admin.inquiries.show', $inquiry),
            ]);
        }

        return redirect()->to(url()->previous().'#formulir')->with('sent', $message);
    }

    public function apply(Request $request, string $slug)
    {
        $vacancy = Vacancy::open()->where('slug', $slug)->firstOrFail();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => self::PHONE,
            'message' => ['nullable', 'string', 'max:5000'],
            'cv' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        if (! $this->isBot($request)) {
            $data['cv'] = $request->file('cv')->store('cv', 'local');
            $application = JobApplication::create($data + ['vacancy_id' => $vacancy->id, 'position' => $vacancy->title]);
            Notifier::send(setting('notify_career'), 'Lamaran baru: '.$vacancy->title, [
                'Nama: '.$application->name, 'Posisi: '.$vacancy->title, '', 'Buka di CMS: '.route('admin.applications.show', $application),
            ]);
        }

        return redirect()->to($vacancy->url.'#formulir')->with('sent', 'Lamaran terkirim. Terima kasih sudah melamar di PCS.');
    }

    public function storeWbs(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(self::WBS_CATEGORIES)],
            'what' => ['required', 'string', 'max:5000'],
            'who' => ['required', 'string', 'max:1000'],
            'when' => ['required', 'string', 'max:255'],
            'where' => ['required', 'string', 'max:255'],
            'why' => ['nullable', 'string', 'max:3000'],
            'how' => ['required', 'string', 'max:10000'],
            'reporter' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'string', 'max:255'],
            'files' => ['nullable', 'array', 'max:5'],
            'files.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp,doc,docx,xls,xlsx,mp3,m4a,mp4', 'max:20480'],
        ]);

        $code = WbsReport::newCode();
        if (! $this->isBot($request)) {
            // Nama asli berkas tidak disimpan karena bisa mengungkap identitas pelapor.
            $data['files'] = collect($request->file('files', []))
                ->map(fn ($f) => ['path' => $f->store('wbs', 'local'), 'size' => $f->getSize()])->values()->all();
            WbsReport::create($data + ['code_hash' => WbsReport::hashCode($code)]);
            Notifier::send(setting('notify_wbs'), 'Laporan WBS baru', [
                'Ada laporan pelanggaran baru. Demi kerahasiaan, isinya hanya bisa dibaca di CMS oleh auditor internal.', '', route('admin.wbs.index'),
            ]);
        }

        return redirect()->to('/pelaporan-pelanggaran#formulir')->with('wbs_code', $code);
    }

    public function trackWbs(Request $request)
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:40']], [], ['code' => 'kode lacak']);
        $report = WbsReport::where('code_hash', WbsReport::hashCode($data['code']))->first();

        return redirect()->to('/pelaporan-pelanggaran#lacak')->with('wbs_track', $report
            ? ['status' => WbsReport::STATUSES[$report->status], 'response' => $report->response, 'date' => $report->created_at->translatedFormat('d F Y'), 'updated' => $report->updated_at->translatedFormat('d F Y')]
            : false);
    }
}
