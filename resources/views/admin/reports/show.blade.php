@extends('layouts.admin')

@section('title', 'Detil Laporan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <a href="{{ route('admin.reports.index') }}" class="text-[#005596] hover:underline">Daftar Laporan</a>
    <span class="mx-1">&gt;</span>
    <span>Detil Laporan</span>
@endsection

@section('content')
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-5">
        <h1 class="text-2xl font-normal text-[#337ab7]">{{ $report->topic?->name ?? 'Detil Laporan' }}</h1>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.reports.index') }}"
                class="px-3 py-1.5 bg-[#FDB813] hover:bg-[#e5a50d] text-slate-900 font-medium rounded text-xs">
                &larr; Kembali
            </a>
            @if (!auth()->user()->isInspektur())
                <form method="POST" action="{{ route('admin.reports.destroy', $report) }}"
                    onsubmit="return confirm('Yakin ingin menghapus laporan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-3 py-1.5 bg-[#d9534f] hover:bg-[#c9302c] text-white font-medium rounded text-xs">
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    @php
        $badge = match($report->status) {
            'Terkirim' => 'bg-[#5cb85c] text-white',
            'Diperiksa' => 'bg-[#f0ad4e] text-white',
            'Diterima' => 'bg-[#337ab7] text-white',
            'Ditolak' => 'bg-[#d9534f] text-white',
            default => 'bg-slate-500 text-white',
        };
    @endphp

    <!-- Informasi Laporan & Informasi Pelapor -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2">
            <h2 class="text-base font-normal text-slate-700 mb-2">Informasi Laporan</h2>
            <div class="bg-slate-50 border border-slate-200 rounded p-4 text-xs space-y-2.5">
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Topik</span>
                    <span class="col-span-2 text-slate-800">{{ $report->topic?->name }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Tanggal Kejadian</span>
                    <span class="col-span-2 text-slate-800">{{ $report->tanggal_kejadian ? \Carbon\Carbon::parse($report->tanggal_kejadian)->format('d-m-Y') : '-' }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Tempat Kejadian</span>
                    <span class="col-span-2 text-slate-800">{{ $report->opd?->nama_opd }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Uraian Kejadian</span>
                    <span class="col-span-2 text-slate-800 whitespace-pre-line">{{ $report->uraian_kejadian }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Jumlah Rupiah</span>
                    <span class="col-span-2 text-slate-800">
                        {{ $report->jumlah_rupiah !== null ? 'Rp. ' . number_format((float) $report->jumlah_rupiah, 2, ',', '.') : '-' }}
                    </span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Benda lainnya</span>
                    <span class="col-span-2 text-slate-800">{{ $report->lainnya_barang ?: '-' }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Kode Laporan</span>
                    <span class="col-span-2 font-mono text-slate-800">{{ $report->ticket_code }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Tanggal Pelaporan</span>
                    <span class="col-span-2 text-slate-800">{{ $report->created_at?->format('d-m-Y H:i') }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2 items-center">
                    <span class="text-[#337ab7]">Status</span>
                    <div class="col-span-2">
                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-medium {{ $badge }}">
                            {{ $report->status }}
                        </span>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Catatan</span>
                    <span class="col-span-2 text-slate-800">{{ $report->inspektur_note ?: ($report->admin_note ?: '-') }}</span>
                </div>
            </div>
        </div>

        <div>
            <h2 class="text-base font-normal text-slate-700 mb-2">Informasi Pelapor</h2>
            <div class="bg-slate-50 border border-slate-200 rounded p-4 text-xs space-y-2.5">
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Nama</span>
                    <span class="col-span-2 text-slate-800">{{ $report->pelapor_nama }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Alamat</span>
                    <span class="col-span-2 text-slate-800">{{ $report->pelapor_alamat }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Kontak</span>
                    <span class="col-span-2 text-slate-800">{{ $report->pelapor_phone }}</span>
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <span class="text-[#337ab7]">Email</span>
                    <span class="col-span-2 text-slate-800">{{ $report->pelapor_email ?: '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Terlapor -->
    <div class="mb-6">
        <h2 class="text-base font-normal text-slate-700 mb-2">Daftar Terlapor</h2>
        <div class="bg-white border border-slate-200 rounded overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                    <tr>
                        <th class="py-2 px-3 w-12">No</th>
                        <th class="py-2 px-3">Nama</th>
                        <th class="py-2 px-3">NIP</th>
                        <th class="py-2 px-3">Jabatan</th>
                        <th class="py-2 px-3">Unit Kerja</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($report->parties as $i => $party)
                        <tr>
                            <td class="py-2 px-3">{{ $i + 1 }}</td>
                            <td class="py-2 px-3">{{ $party->nama_terlapor }}</td>
                            <td class="py-2 px-3">{{ $party->nip ?: '-' }}</td>
                            <td class="py-2 px-3">{{ $party->jabatan ?: '-' }}</td>
                            <td class="py-2 px-3">{{ $party->unit_kerja }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-3 text-slate-500">Tidak terdapat entri terlapor.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Daftar Lampiran -->
    <div class="mb-6">
        <h2 class="text-base font-normal text-slate-700 mb-2">Daftar Lampiran</h2>
        <div class="bg-slate-50 border border-slate-200 rounded p-4 text-xs">
            @if ($report->attachments->isEmpty())
                <p class="text-slate-600">Tidak terdapat entri lampiran</p>
            @else
                <ul class="space-y-2">
                    @foreach ($report->attachments as $att)
                        <li class="flex items-center justify-between bg-white px-3 py-2 rounded border border-slate-200">
                            <div>
                                <span class="font-medium text-slate-800">{{ $att->nama_dokumen }}</span>
                                <span class="text-slate-400 ml-2">(.{{ $att->file_extension }}, {{ $att->file_size_kb }} KB)</span>
                            </div>
                            <a href="{{ route('admin.attachments.download', $att) }}"
                                class="px-2.5 py-1 bg-[#337ab7] hover:bg-[#286090] text-white rounded text-[11px]">
                                Unduh
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- Riwayat Perubahan Status -->
    <div class="mb-6">
        <h2 class="text-base font-normal text-slate-700 mb-2">Riwayat Perubahan Status</h2>
        <div class="bg-white border border-slate-200 rounded overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                    <tr>
                        <th class="py-2 px-3">Waktu</th>
                        <th class="py-2 px-3">Diubah Oleh</th>
                        <th class="py-2 px-3">Role</th>
                        <th class="py-2 px-3">Status</th>
                        <th class="py-2 px-3">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($report->histories as $h)
                        <tr>
                            <td class="py-2 px-3">{{ $h->created_at?->format('d-m-Y H:i') }}</td>
                            <td class="py-2 px-3 font-medium">{{ $h->user?->name ?? 'Pelapor' }}</td>
                            <td class="py-2 px-3">{{ $h->actor_role }}</td>
                            <td class="py-2 px-3 uppercase font-semibold">{{ $h->status }}</td>
                            <td class="py-2 px-3">{{ $h->catatan ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-4 px-3 text-slate-500">Belum ada riwayat perubahan status.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tombol Ubah Status -->
    <div>
        <button type="button"
            onclick="document.getElementById('detailStatusModal').classList.remove('hidden'); document.getElementById('detailStatusModal').classList.add('flex');"
            class="px-3.5 py-1.5 bg-[#5cb85c] hover:bg-[#4cae4c] text-white rounded text-xs font-medium">
            Ubah Status
        </button>
    </div>

    <!-- Modal Ubah Status -->
    <div id="detailStatusModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-lg w-full max-w-lg overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-200">
                <h3 class="text-lg font-normal text-slate-800">Ubah Status</h3>
                <button type="button" onclick="document.getElementById('detailStatusModal').classList.add('hidden');" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.reports.status', $report) }}">
                @csrf
                <div class="p-5 space-y-4 text-sm">
                    <div class="grid grid-cols-3 items-center gap-3">
                        <label class="text-slate-700">Status Laporan :</label>
                        <div class="col-span-2">
                            <select name="status" required class="px-3 py-1.5 border border-slate-300 rounded text-sm bg-white">
                                @foreach (['diperiksa' => 'Diperiksa', 'diterima' => 'Diterima', 'ditolak' => 'Ditolak'] as $val => $label)
                                    <option value="{{ $val }}" {{ strtolower($report->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 items-start gap-3">
                        <label class="text-slate-700 pt-1">Catatan * :</label>
                        <div class="col-span-2">
                            <textarea name="note" rows="4" required placeholder="Wajib diisi..." class="w-full px-3 py-2 border border-slate-300 rounded text-sm focus:outline-none focus:ring-1 focus:ring-[#005596]">{{ $report->inspektur_note ?: $report->admin_note }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="submit" class="px-4 py-1.5 bg-[#337ab7] hover:bg-[#286090] text-white rounded text-xs font-medium">Simpan</button>
                    <button type="button" onclick="document.getElementById('detailStatusModal').classList.add('hidden');" class="px-4 py-1.5 bg-[#d9534f] hover:bg-[#c9302c] text-white rounded text-xs font-medium">Batal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
