<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\MessageTemplate;
use App\Models\Opd;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\ReportHistory;
use App\Models\ReportParty;
use App\Models\ReportTopic;
use App\Models\SiteContact;
use Illuminate\Http\Request;
use App\Services\WbsMailer;
use Illuminate\Support\Facades\DB;

class PublicController extends Controller
{
    public function index(Request $request)
    {
        $topics = ReportTopic::where('is_active', true)->orderBy('nama_topik')->get();
        $opds = Opd::where('is_active', true)->orderBy('nama_opd')->get();
        $faqs = Faq::where('is_active', true)->orderBy('urutan')->get();
        $contact = SiteContact::first();

        $trackedReport = null;
        $statusMessage = null;
        if ($request->filled('ticket')) {
            $trackedReport = Report::with(['topic', 'opd', 'histories'])
                ->where('ticket_code', trim($request->ticket))
                ->first();

            if ($trackedReport) {
                $templateKey = $this->resolveTemplateKey($trackedReport->status, $trackedReport->current_stage);
                $template = MessageTemplate::where('status_key', $templateKey)->first();
                $statusMessage = $template?->status_display_message;
            }
        }

        return view('public.index', compact(
            'topics',
            'opds',
            'faqs',
            'contact',
            'trackedReport',
            'statusMessage'
        ));
    }

    public function storeReport(Request $request)
    {
        $validated = $request->validate([
            'agreement' => 'accepted',
            'topic_text' => 'required|string|max:120',
            'incident_date' => 'required|date',
            'location_type' => 'required|in:Tempat Kerja,Loket Layanan Publik,Lainnya',
            'opd_id' => 'required_if:location_type,Tempat Kerja|nullable|exists:opds,id',
            'location_detail' => 'nullable|string|max:200',
            'description' => 'required|string|min:10',
            'amount_rupiah' => 'nullable|numeric|min:0',
            'other_items' => 'nullable|string|max:255',
            'parties' => 'required|array|min:1',
            'parties.*.name' => 'required|string|max:150',
            'parties.*.nip' => 'nullable|string|max:50',
            'parties.*.position' => 'nullable|string|max:150',
            'parties.*.work_unit' => 'required|string|max:150',
            'attachment_names' => 'nullable|array',
            'attachment_names.*' => 'nullable|string|max:150',
            'attachment_files' => 'nullable|array',
            'attachment_files.*' => 'nullable|file|mimes:zip,rar,doc,docx,pdf,xls,xlsx,jpg,jpeg,png|max:10240',
            'pelapor_name' => 'required|string|max:150',
            'pelapor_address' => 'required|string',
            'pelapor_phone' => 'required|string|max:30',
            'pelapor_email' => 'required|email|max:120',
        ]);

        $report = DB::transaction(function () use ($request, $validated) {
            $code = Report::generateTicketCode();

            $topic = ReportTopic::firstOrCreate(
                ['nama_topik' => trim($validated['topic_text'])],
                ['is_active' => true]
            );

            if ($validated['location_type'] === 'Tempat Kerja') {
                $opdId = $validated['opd_id'];
            } else {
                $locName = $validated['location_type'];
                if (!empty($validated['location_detail'])) {
                    $locName .= ' - ' . trim($validated['location_detail']);
                }
                $opd = Opd::firstOrCreate(
                    ['nama_opd' => $locName],
                    ['kode_opd' => 'LOC-' . strtoupper(substr(md5($locName), 0, 6)), 'is_active' => true]
                );
                $opdId = $opd->id;
            }

            $report = Report::create([
                'ticket_code' => $code,
                'topic_id' => $topic->id,
                'opd_id' => $opdId,
                'tanggal_kejadian' => $validated['incident_date'],
                'uraian_kejadian' => $validated['description'],
                'jumlah_rupiah' => $validated['amount_rupiah'] ?? 0,
                'lainnya_barang' => $validated['other_items'] ?? '-',
                'pelapor_nama' => $validated['pelapor_name'],
                'pelapor_alamat' => $validated['pelapor_address'],
                'pelapor_phone' => $validated['pelapor_phone'],
                'pelapor_email' => $validated['pelapor_email'],
                'is_agreed' => 1,
                'status' => 'terkirim',
                'current_stage' => 'admin',
                'ip_address' => $request->ip(),
            ]);

            foreach ($validated['parties'] as $party) {
                ReportParty::create([
                    'report_id' => $report->id,
                    'nama_terlapor' => $party['name'],
                    'nip' => $party['nip'] ?: '-',
                    'jabatan' => $party['position'] ?: '-',
                    'unit_kerja' => $party['work_unit'],
                ]);
            }

            if ($request->hasFile('attachment_files')) {
                foreach ($request->file('attachment_files') as $index => $file) {
                    if (!$file) {
                        continue;
                    }
                    $path = $file->store('wbs/' . $code, 'local');
                    $docName = $request->input("attachment_names.$index") ?: $file->getClientOriginalName();

                    ReportAttachment::create([
                        'report_id' => $report->id,
                        'nama_dokumen' => $docName,
                        'file_path' => $path,
                        'file_extension' => $file->getClientOriginalExtension(),
                        'file_size_kb' => (int) ceil($file->getSize() / 1024),
                    ]);
                }
            }

            ReportHistory::create([
                'report_id' => $report->id,
                'actor_id' => null,
                'actor_role' => 'Pelapor',
                'status' => 'terkirim',
                'stage' => 'admin',
                'catatan' => 'Laporan berhasil dikirim oleh pelapor.',
                'created_at' => now(),
            ]);

            return $report->load('topic');
        });

        WbsMailer::sendStatusEmail($report, 'terkirim', 'Laporan berhasil dikirim oleh pelapor.');

        return response()->json([
            'success' => true,
            'ticket_code' => $report->ticket_code,
            'status' => 'terkirim',
        ]);
    }

    public function trackReport(Request $request)
    {
        $request->validate(['ticket' => 'required|string|max:50']);

        $report = Report::with(['topic', 'opd', 'histories'])
            ->where('ticket_code', trim($request->ticket))
            ->first();

        if (!$report) {
            return response()->json([
                'found' => false,
                'message' => 'Nomor tiket tidak ditemukan. Pastikan kode tiket yang Anda masukkan sudah benar.',
            ], 404);
        }

        $templateKey = $this->resolveTemplateKey($report->status, $report->current_stage);
        $template = MessageTemplate::where('status_key', $templateKey)->first();

        return response()->json([
            'found' => true,
            'report' => [
                'ticket_code' => $report->ticket_code,
                'topic' => $report->topic?->name,
                'opd' => $report->opd?->nama_opd,
                'status' => $report->status,
                'current_stage' => $report->current_stage,
                'latest_note' => $report->latest_note,
                'status_display_message' => $template?->status_display_message,
                'created_at' => $report->created_at?->format('d-m-Y H:i'),
                'histories' => $report->histories->map(fn ($h) => [
                    'status' => $h->status,
                    'stage' => $h->stage,
                    'note' => $h->note,
                    'created_at' => $h->created_at?->format('d-m-Y H:i'),
                ]),
            ],
        ]);
    }

    public function storeContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150',
            'message' => 'required|string|min:5',
        ]);

        ContactMessage::create($validated);

        return back()->with('contact_success', 'Pesan Anda telah terkirim. Terima kasih telah menghubungi Inspektorat Daerah Kota Bandung.');
    }

    private function resolveTemplateKey(string $status, string $stage): string
    {
        return match ($status) {
            'Terkirim' => 'terkirim',
            'Diperiksa' => 'diperiksa',
            'Diterima' => $stage === 'selesai' ? 'diterima_inspektur' : 'diterima_admin',
            'Ditolak' => $stage === 'inspektur' ? 'ditolak_inspektur' : 'ditolak_admin',
            default => 'terkirim',
        };
    }
}
