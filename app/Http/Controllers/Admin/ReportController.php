<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\ReportHistory;
use App\Models\ReportTopic;
use App\Services\WbsMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Report::with(['topic', 'opd'])->latest();

        if ($user->isInspektur()) {
            $query->where('current_stage', 'inspektur');
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('topic')) {
            $query->whereHas('topic', fn ($q) => $q->where('nama_topik', 'like', '%' . $request->topic . '%'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('ticket_code', 'like', "%$s%")
                  ->orWhere('pelapor_name', 'like', "%$s%")
                  ->orWhereHas('topic', fn ($tq) => $tq->where('nama_topik', 'like', "%$s%"))
                  ->orWhereHas('opd', fn ($oq) => $oq->where('nama_opd', 'like', "%$s%"));
            });
        }

        $reports = $query->paginate(25)->withQueryString();
        $topics = ReportTopic::where('is_active', true)->orderBy('nama_topik')->get();

        return view('admin.reports.index', compact('reports', 'topics'));
    }

    public function show(Report $report)
    {
        $user = Auth::user();
        if ($user->isInspektur() && $report->current_stage !== 'inspektur') {
            abort(403, 'Anda tidak memiliki akses ke laporan ini.');
        }

        $report->load(['topic', 'opd', 'parties', 'attachments', 'histories.user']);

        return view('admin.reports.show', compact('report'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $user = Auth::user();

        $allowedStatuses = $user->isInspektur()
            ? ['Diterima', 'Ditolak']
            : ['Terkirim', 'Diperiksa', 'Diterima', 'Ditolak'];

        $validated = $request->validate([
            'status' => 'required|in:' . implode(',', $allowedStatuses),
            'note' => 'nullable|string|max:1000',
        ]);

        $newStatus = strtolower($validated['status']);
        $newStage = $report->current_stage;

        if ($user->isInspektur()) {
            $newStage = 'selesai';
            $report->inspektur_decision_by = $user->id;
            $report->inspektur_decision_at = now();
            $report->inspektur_note = $validated['note'];
        } else {
            if ($newStatus === 'diterima') {
                $newStage = 'inspektur';
            } elseif ($newStatus === 'ditolak') {
                $newStage = 'selesai';
            } else {
                $newStage = 'admin';
            }
            $report->admin_decision_by = $user->id;
            $report->admin_decision_at = now();
            $report->admin_note = $validated['note'];
        }

        $report->status = $newStatus;
        $report->current_stage = $newStage;
        $report->save();

        ReportHistory::create([
            'report_id' => $report->id,
            'actor_id' => $user->id,
            'actor_role' => $user->role?->name ?? 'Admin',
            'status' => $newStatus,
            'stage' => $newStage,
            'catatan' => $validated['note'] ?: 'Status diperbarui menjadi ' . $newStatus,
            'created_at' => now(),
        ]);

        $templateKey = match ($newStatus) {
            'terkirim' => 'terkirim',
            'diperiksa' => 'diperiksa',
            'diterima' => $newStage === 'selesai' ? 'diterima_inspektur' : 'diterima_admin',
            'ditolak' => $user->isInspektur() ? 'ditolak_inspektur' : 'ditolak_admin',
            default => 'terkirim',
        };
        WbsMailer::sendStatusEmail($report->load('topic'), $templateKey, $validated['note'] ?? '');

        return back()->with('success', 'Status laporan berhasil diperbarui menjadi ' . $newStatus . '.');
    }

    public function destroy(Report $report)
    {
        if (Auth::user()->isInspektur()) {
            abort(403);
        }

        foreach ($report->attachments as $att) {
            if (Storage::disk('local')->exists($att->file_path)) {
                Storage::disk('local')->delete($att->file_path);
            }
        }

        $report->delete();

        return redirect()->route('admin.reports.index')->with('success', 'Laporan berhasil dihapus.');
    }

    public function downloadAttachment(ReportAttachment $attachment)
    {
        if (!Storage::disk('local')->exists($attachment->file_path)) {
            abort(404, 'Berkas tidak ditemukan.');
        }

        return Storage::disk('local')->download($attachment->file_path, $attachment->original_name);
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $query = Report::with(['topic', 'opd'])->latest();

        if ($user->isInspektur()) {
            $query->where('current_stage', 'inspektur');
        }
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->filled('topic')) {
            $query->whereHas('topic', fn ($q) => $q->where('nama_topik', 'like', '%' . $request->topic . '%'));
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $reports = $query->get();

        $filename = 'daftar-laporan-wbs-' . date('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($reports) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, ['No', 'Kode Laporan', 'Topik', 'Tempat Kejadian', 'Status', 'Tahap', 'Tanggal Pelaporan', 'Pihak Pelapor']);

            foreach ($reports as $i => $r) {
                fputcsv($file, [
                    $i + 1,
                    $r->ticket_code,
                    $r->topic?->name,
                    $r->opd?->nama_opd,
                    $r->status,
                    $r->current_stage,
                    $r->created_at?->format('d-m-Y H:i'),
                    $r->pelapor_name,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
