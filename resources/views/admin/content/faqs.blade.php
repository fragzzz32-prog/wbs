@extends('layouts.admin')

@section('title', 'Manajemen Konten - FAQ')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <span>Manajemen Konten (FAQ)</span>
@endsection

@section('content')
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-5">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-normal text-[#337ab7]">Manajemen Konten</h1>
            <div class="flex gap-2 text-xs">
                <a href="{{ route('admin.content.faqs') }}" class="px-3 py-1 rounded bg-[#005596] text-white font-semibold">FAQ</a>
                <a href="{{ route('admin.content.contact') }}" class="px-3 py-1 rounded bg-slate-200 text-slate-700 hover:bg-slate-300">Kontak OPD</a>
            </div>
        </div>
        <button type="button" onclick="openFaqModal()" class="px-3 py-1.5 bg-[#FDB813] hover:bg-[#e5a50d] text-slate-900 font-medium rounded text-xs">
            + Tambah FAQ
        </button>
    </div>

    <div class="bg-white border border-slate-200 rounded overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                <tr>
                    <th class="py-2.5 px-3 w-14">Urutan</th>
                    <th class="py-2.5 px-3">Pertanyaan</th>
                    <th class="py-2.5 px-3">Jawaban</th>
                    <th class="py-2.5 px-3 w-24 text-center">Status</th>
                    <th class="py-2.5 px-3 w-36 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @forelse ($faqs as $faq)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3">{{ $faq->urutan }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-800">{{ $faq->pertanyaan }}</td>
                        <td class="py-2.5 px-3 text-slate-600">{{ Str::limit($faq->jawaban, 100) }}</td>
                        <td class="py-2.5 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[11px] {{ $faq->is_active ? 'bg-[#5cb85c] text-white' : 'bg-slate-400 text-white' }}">
                                {{ $faq->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-center whitespace-nowrap space-x-1">
                            <button type="button"
                                onclick='editFaq(@json($faq))'
                                class="px-2.5 py-1 bg-[#337ab7] hover:bg-[#286090] text-white rounded text-[11px]">Ubah</button>
                            <form method="POST" action="{{ route('admin.content.faqs.destroy', $faq) }}" class="inline" onsubmit="return confirm('Hapus FAQ ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2.5 py-1 bg-[#d9534f] hover:bg-[#c9302c] text-white rounded text-[11px]">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-slate-400">Belum ada data FAQ.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal FAQ -->
    <div id="faqModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-lg w-full max-w-lg overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-200">
                <h3 id="faqModalTitle" class="text-base font-semibold text-slate-800">Tambah FAQ</h3>
                <button type="button" onclick="closeFaqModal()" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form id="faqForm" method="POST" action="{{ route('admin.content.faqs.store') }}">
                @csrf
                <input type="hidden" name="_method" id="faqMethod" value="POST">
                <div class="p-5 space-y-3 text-xs">
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Pertanyaan *</label>
                        <input type="text" name="pertanyaan" id="faqPertanyaan" required class="w-full px-3 py-2 border border-slate-300 rounded">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Jawaban *</label>
                        <textarea name="jawaban" id="faqJawaban" rows="4" required class="w-full px-3 py-2 border border-slate-300 rounded"></textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3 items-center">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Urutan *</label>
                            <input type="number" name="urutan" id="faqUrutan" value="1" min="1" required class="w-full px-3 py-2 border border-slate-300 rounded">
                        </div>
                        <label class="inline-flex items-center gap-2 pt-5">
                            <input type="checkbox" name="is_active" id="faqActive" value="1" checked class="rounded border-slate-300">
                            <span>Aktif</span>
                        </label>
                    </div>
                </div>
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="submit" class="px-4 py-1.5 bg-[#337ab7] text-white rounded text-xs font-medium">Simpan</button>
                    <button type="button" onclick="closeFaqModal()" class="px-4 py-1.5 bg-slate-400 text-white rounded text-xs font-medium">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openFaqModal() {
            document.getElementById('faqModalTitle').textContent = 'Tambah FAQ';
            document.getElementById('faqForm').action = "{{ route('admin.content.faqs.store') }}";
            document.getElementById('faqMethod').value = 'POST';
            document.getElementById('faqPertanyaan').value = '';
            document.getElementById('faqJawaban').value = '';
            document.getElementById('faqUrutan').value = 1;
            document.getElementById('faqActive').checked = true;
            document.getElementById('faqModal').classList.remove('hidden');
            document.getElementById('faqModal').classList.add('flex');
        }
        function editFaq(faq) {
            document.getElementById('faqModalTitle').textContent = 'Ubah FAQ';
            document.getElementById('faqForm').action = '/admin/konten/faq/' + faq.id;
            document.getElementById('faqMethod').value = 'PUT';
            document.getElementById('faqPertanyaan').value = faq.pertanyaan;
            document.getElementById('faqJawaban').value = faq.jawaban;
            document.getElementById('faqUrutan').value = faq.urutan;
            document.getElementById('faqActive').checked = !!faq.is_active;
            document.getElementById('faqModal').classList.remove('hidden');
            document.getElementById('faqModal').classList.add('flex');
        }
        function closeFaqModal() {
            document.getElementById('faqModal').classList.add('hidden');
            document.getElementById('faqModal').classList.remove('flex');
        }
    </script>
@endsection
