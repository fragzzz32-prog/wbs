@extends('layouts.admin')

@section('title', 'Master OPD')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <span>Master OPD</span>
@endsection

@section('content')
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-5">
        <h1 class="text-2xl font-normal text-[#337ab7]">Master OPD</h1>
        <button type="button" onclick="openOpdModal()" class="px-3 py-1.5 bg-[#FDB813] hover:bg-[#e5a50d] text-slate-900 font-medium rounded text-xs">
            + Tambah OPD
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                <tr>
                    <th class="py-2.5 px-3 w-28">Kode OPD</th>
                    <th class="py-2.5 px-3">Nama OPD</th>
                    <th class="py-2.5 px-3 w-28">Singkatan</th>
                    <th class="py-2.5 px-3">Alamat</th>
                    <th class="py-2.5 px-3 w-20 text-center">Status</th>
                    <th class="py-2.5 px-3 w-36 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($opds as $opd)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 font-mono">{{ $opd->kode_opd }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-800">{{ $opd->nama_opd }}</td>
                        <td class="py-2.5 px-3">{{ $opd->singkatan ?: '-' }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ $opd->alamat ?: '-' }}</td>
                        <td class="py-2.5 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[11px] {{ $opd->is_active ? 'bg-[#5cb85c] text-white' : 'bg-slate-400 text-white' }}">
                                {{ $opd->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-center whitespace-nowrap space-x-1">
                            <button type="button" onclick='editOpd(@json($opd))' class="px-2.5 py-1 bg-[#337ab7] text-white rounded text-[11px]">Ubah</button>
                            <form method="POST" action="{{ route('admin.opds.destroy', $opd) }}" class="inline" onsubmit="return confirm('Hapus OPD ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 bg-[#d9534f] text-white rounded text-[11px]">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal OPD -->
    <div id="opdModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-lg w-full max-w-lg overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-200">
                <h3 id="opdModalTitle" class="text-base font-semibold text-slate-800">Tambah OPD</h3>
                <button type="button" onclick="closeOpdModal()" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form id="opdForm" method="POST" action="{{ route('admin.opds.store') }}">
                @csrf
                <input type="hidden" name="_method" id="opdMethod" value="POST">
                <div class="p-5 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Kode OPD *</label>
                            <input type="text" name="kode_opd" id="opdKode" required class="w-full px-3 py-2 border border-slate-300 rounded">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Singkatan</label>
                            <input type="text" name="singkatan" id="opdSingkatan" class="w-full px-3 py-2 border border-slate-300 rounded">
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Nama OPD *</label>
                        <input type="text" name="nama_opd" id="opdNama" required class="w-full px-3 py-2 border border-slate-300 rounded">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Alamat</label>
                        <textarea name="alamat" id="opdAlamat" rows="2" class="w-full px-3 py-2 border border-slate-300 rounded"></textarea>
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="opdActive" value="1" checked class="rounded border-slate-300">
                        <span>Aktif</span>
                    </label>
                </div>
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="submit" class="px-4 py-1.5 bg-[#337ab7] text-white rounded text-xs font-medium">Simpan</button>
                    <button type="button" onclick="closeOpdModal()" class="px-4 py-1.5 bg-slate-400 text-white rounded text-xs font-medium">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openOpdModal() {
            document.getElementById('opdModalTitle').textContent = 'Tambah OPD';
            document.getElementById('opdForm').action = "{{ route('admin.opds.store') }}";
            document.getElementById('opdMethod').value = 'POST';
            document.getElementById('opdKode').value = '';
            document.getElementById('opdSingkatan').value = '';
            document.getElementById('opdNama').value = '';
            document.getElementById('opdAlamat').value = '';
            document.getElementById('opdActive').checked = true;
            document.getElementById('opdModal').classList.remove('hidden');
            document.getElementById('opdModal').classList.add('flex');
        }
        function editOpd(opd) {
            document.getElementById('opdModalTitle').textContent = 'Ubah OPD';
            document.getElementById('opdForm').action = '/admin/opd/' + opd.id;
            document.getElementById('opdMethod').value = 'PUT';
            document.getElementById('opdKode').value = opd.kode_opd;
            document.getElementById('opdSingkatan').value = opd.singkatan || '';
            document.getElementById('opdNama').value = opd.nama_opd;
            document.getElementById('opdAlamat').value = opd.alamat || '';
            document.getElementById('opdActive').checked = !!opd.is_active;
            document.getElementById('opdModal').classList.remove('hidden');
            document.getElementById('opdModal').classList.add('flex');
        }
        function closeOpdModal() {
            document.getElementById('opdModal').classList.add('hidden');
            document.getElementById('opdModal').classList.remove('flex');
        }
    </script>
@endsection
