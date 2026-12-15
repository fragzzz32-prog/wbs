@extends('layouts.admin')

@section('title', 'Dashboard')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <span>Dashboard</span>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-normal text-[#005596]">Dashboard</h1>
        <p class="text-sm text-slate-500">Ringkasan statistik laporan pengaduan WBS Kota Bandung</p>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
        <div class="bg-white p-4 rounded border border-slate-200">
            <div class="text-xs text-slate-500 uppercase font-semibold">Total Laporan</div>
            <div class="text-2xl font-bold text-slate-800 mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-4 rounded border border-slate-200">
            <div class="text-xs text-emerald-600 uppercase font-semibold">Terkirim</div>
            <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['terkirim'] }}</div>
        </div>
        <div class="bg-white p-4 rounded border border-slate-200">
            <div class="text-xs text-amber-600 uppercase font-semibold">Diperiksa</div>
            <div class="text-2xl font-bold text-amber-600 mt-1">{{ $stats['diperiksa'] }}</div>
        </div>
        <div class="bg-white p-4 rounded border border-slate-200">
            <div class="text-xs text-[#005596] uppercase font-semibold">Diterima</div>
            <div class="text-2xl font-bold text-[#005596] mt-1">{{ $stats['diterima'] }}</div>
        </div>
        <div class="bg-white p-4 rounded border border-slate-200">
            <div class="text-xs text-red-600 uppercase font-semibold">Ditolak</div>
            <div class="text-2xl font-bold text-red-600 mt-1">{{ $stats['ditolak'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded border border-slate-200 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-slate-800">Laporan Terbaru</h2>
            <a href="{{ route('admin.reports.index') }}" class="text-xs text-[#005596] hover:underline">Lihat Semua &rarr;</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-600 border-b border-slate-200">
                    <tr>
                        <th class="py-2.5 px-3">Kode Tiket</th>
                        <th class="py-2.5 px-3">Topik</th>
                        <th class="py-2.5 px-3">Tempat Kejadian</th>
                        <th class="py-2.5 px-3">Status</th>
                        <th class="py-2.5 px-3">Tanggal</th>
                        <th class="py-2.5 px-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentReports as $report)
                        <tr class="hover:bg-slate-50">
                            <td class="py-2.5 px-3 font-mono text-xs">{{ $report->ticket_code }}</td>
                            <td class="py-2.5 px-3">{{ $report->topic?->name }}</td>
                            <td class="py-2.5 px-3">{{ $report->opd?->nama_opd }}</td>
                            <td class="py-2.5 px-3">
                                @php
                                    $badge = match($report->status) {
                                        'Terkirim' => 'bg-[#5cb85c] text-white',
                                        'Diperiksa' => 'bg-[#f0ad4e] text-white',
                                        'Diterima' => 'bg-[#337ab7] text-white',
                                        'Ditolak' => 'bg-[#d9534f] text-white',
                                        default => 'bg-slate-500 text-white',
                                    };
                                @endphp
                                <span class="px-2 py-0.5 rounded text-xs font-medium {{ $badge }}">{{ $report->status }}</span>
                            </td>
                            <td class="py-2.5 px-3 text-xs text-slate-500">{{ $report->created_at?->format('d-m-Y H:i') }}</td>
                            <td class="py-2.5 px-3 text-right">
                                <a href="{{ route('admin.reports.show', $report) }}" class="px-2.5 py-1 bg-[#337ab7] hover:bg-[#286090] text-white rounded text-xs">Tinjau</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-6 text-center text-slate-400">Belum ada laporan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
