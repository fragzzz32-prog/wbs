<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Report::query();

        if ($user->isInspektur()) {
            $query->where('current_stage', 'inspektur');
        }

        $stats = [
            'total' => (clone $query)->count(),
            'terkirim' => (clone $query)->where('status', 'Terkirim')->count(),
            'diperiksa' => (clone $query)->where('status', 'Diperiksa')->count(),
            'diterima' => (clone $query)->where('status', 'Diterima')->count(),
            'ditolak' => (clone $query)->where('status', 'Ditolak')->count(),
        ];

        $monthlyReports = (clone $query)
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('COUNT(*) as total'))
            ->groupBy('month')
            ->orderBy('month')
            ->limit(12)
            ->get();

        $recentReports = (clone $query)
            ->with(['topic', 'opd'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'monthlyReports', 'recentReports'));
    }
}
