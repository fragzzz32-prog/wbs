@extends('layouts.admin')

@section('title', 'Daftar Laporan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <span>Daftar Laporan</span>
@endsection

@section('content')
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-5">
        <h1 class="text-2xl font-normal text-[#337ab7]">Daftar Laporan</h1>
        <a href="{{ route('public.home') }}#laporkan-dugaan" target="_blank"
            class="px-3 py-1.5 bg-[#FDB813] hover:bg-[#e5a50d] text-slate-900 font-medium rounded text-xs inline-flex items-center gap-1">
            <span>+ Tambah Laporan</span>
        </a>
    </div>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('admin.reports.index') }}" class="mb-6 max-w-3xl space-y-3 text-sm">
        <div class="grid grid-cols-1 sm:grid-cols-4 items-center gap-2">
            <label class="text-slate-700 font-medium">Tanggal Pelaporan</label>
            <div class="sm:col-span-3 flex items-center gap-2">
                <input type="date" name="start_date" value="{{ request('start_date') }}"
                    class="w-full px-3 py-1.5 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#005596]">
                <span class="px-2.5 py-1.5 bg-slate-200 text-slate-600 text-xs rounded">Sampai</span>
                <input type="date" name="end_date" value="{{ request('end_date') }}"
                    class="w-full px-3 py-1.5 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#005596]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 items-center gap-2">
            <label class="text-slate-700 font-medium">Topik</label>
            <div class="sm:col-span-3">
                <input type="text" name="topic" value="{{ request('topic') }}" placeholder="Cari topik laporan..."
                    class="w-full px-3 py-1.5 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#005596]">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 items-center gap-2">
            <label class="text-slate-700 font-medium">Status</label>
            <div class="sm:col-span-3">
                <select name="status" class="w-full px-3 py-1.5 border border-slate-300 rounded text-sm bg-white focus:outline-none focus:ring-1 focus:ring-[#005596]">
                    <option value="">-- Semua Status --</option>
                    @foreach (['Terkirim', 'Diperiksa', 'Diterima', 'Ditolak'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-4 items-center gap-2 pt-1">
            <div></div>
            <div class="sm:col-span-3 flex flex-wrap items-center gap-2">
                <button type="submit" class="px-3 py-1.5 bg-[#337ab7] hover:bg-[#286090] text-white rounded text-xs font-medium">
                    Saring
                </button>
                <a href="{{ route('admin.reports.index') }}" class="px-3 py-1.5 bg-slate-400 hover:bg-slate-500 text-white rounded text-xs font-medium">
                    Clear
                </a>
                <a href="{{ route('admin.reports.export', request()->query()) }}" class="px-3 py-1.5 bg-[#5cb85c] hover:bg-[#4cae4c] text-white rounded text-xs font-medium">
                    Download Excel
                </a>
            </div>
        </div>
    </form>

    <div class="text-right text-xs text-slate-600 mb-2">
        Menampilkan {{ $reports->count() }} dari {{ $reports->total() }}
    </div>

    <!-- Table -->
    <div class="bg-white border border-slate-200 rounded overflow-x-auto">
        <table class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-100 text-slate-700 border-b border-slate-200 text-xs">
                <tr>
                    <th class="py-2.5 px-3 border-r border-slate-200 w-12">No</th>
                    <th class="py-2.5 px-3 border-r border-slate-200">Topik</th>
                    <th class="py-2.5 px-3 border-r border-slate-200">Tempat Kejadian</th>
                    <th class="py-2.5 px-3 border-r border-slate-200 text-center w-28">Status</th>
                    <th class="py-2.5 px-3 border-r border-slate-200 w-36">Tanggal Pelaporan</th>
                    <th class="py-2.5 px-3 border-r border-slate-200">Pihak Pelapor</th>
                    <th class="py-2.5 px-3 text-center w-52"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-xs">
                @forelse ($reports as $index => $report)
                    @php
                        $badge = match($report->status) {
                            'Terkirim' => 'bg-[#5cb85c] text-white',
                            'Diperiksa' => 'bg-[#f0ad4e] text-white',
                            'Diterima' => 'bg-[#337ab7] text-white',
                            'Ditolak' => 'bg-[#d9534f] text-white',
                            default => 'bg-slate-500 text-white',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 border-r border-slate-200">{{ $reports->firstItem() + $index }}</td>
                        <td class="py-2.5 px-3 border-r border-slate-200">{{ $report->topic?->name }}</td>
                        <td class="py-2.5 px-3 border-r border-slate-200">{{ $report->opd?->nama_opd }}</td>
                        <td class="py-2.5 px-3 border-r border-slate-200 text-center">
                            <span class="inline-block px-2.5 py-1 rounded text-[11px] font-medium {{ $badge }}">
                                {{ $report->status }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 border-r border-slate-200">{{ $report->created_at?->format('d-m-Y H:i') }}</td>
                        <td class="py-2.5 px-3 border-r border-slate-200">{{ $report->pelapor_name }}</td>
                        <td class="py-2.5 px-3 text-center whitespace-nowrap space-x-1">
                            <a href="{{ route('admin.reports.show', $report) }}"
                                class="inline-block px-2.5 py-1 bg-[#337ab7] hover:bg-[#286090] text-white rounded text-[11px]">
                                Tinjau
                            </a>
                            @if (!auth()->user()->isInspektur())
                                <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 bg-[#d9534f] hover:bg-[#c9302c] text-white rounded text-[11px]">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                            <button type="button"
                                onclick="openStatusModal({{ $report->id }}, '{{ addslashes($report->topic?->name ?? '') }}', '{{ $report->status }}', '{{ addslashes($report->latest_note ?? '') }}')"
                                class="px-2.5 py-1 bg-[#5cb85c] hover:bg-[#4cae4c] text-white rounded text-[11px]">
                                Ubah Status
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400">Tidak ada data laporan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $reports->links() }}
    </div>

    <!-- Modal Ubah Status -->
    <div id="statusModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-lg w-full max-w-lg overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-200">
                <h3 class="text-lg font-normal text-slate-800">Ubah Status</h3>
                <button type="button" onclick="closeStatusModal()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form id="statusForm" method="POST" action="">
                @csrf
                <div class="p-5 space-y-4 text-sm">
                    <div class="grid grid-cols-3 items-center gap-3">
                        <label class="text-slate-700">Status Laporan :</label>
                        <div class="col-span-2">
                            <select name="status" id="modalStatusSelect" class="px-3 py-1.5 border border-slate-300 rounded text-sm bg-white">
                                @if (auth()->user()->isInspektur())
                                    <option value="Diterima">Diterima</option>
                                    <option value="Ditolak">Ditolak</option>
                                @else
                                    <option value="Terkirim">Terkirim</option>
                                    <option value="Diperiksa">Diperiksa</option>
                                    <option value="Diterima">Diterima</option>
                                    <option value="Ditolak">Ditolak</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-start gap-3">
                        <label class="text-slate-700 pt-1">Catatan :</label>
                        <div class="col-span-2">
                            <textarea name="note" id="modalNoteInput" rows="4"
                                class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#005596]"></textarea>
                        </div>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="submit" class="px-4 py-1.5 bg-[#337ab7] hover:bg-[#286090] text-white rounded text-xs font-medium">
                        Simpan
                    </button>
                    <button type="button" onclick="closeStatusModal()" class="px-4 py-1.5 bg-[#d9534f] hover:bg-[#c9302c] text-white rounded text-xs font-medium">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openStatusModal(reportId, topicName, currentStatus, latestNote) {
            document.getElementById('statusForm').action = '/admin/laporan/' + reportId + '/status';
            document.getElementById('modalTopicName').textContent = topicName || 'Topik Laporan';
            document.getElementById('modalStatusSelect').value = currentStatus;
            document.getElementById('modalNoteInput').value = latestNote || '';
            const modal = document.getElementById('statusModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeStatusModal() {
            const modal = document.getElementById('statusModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
