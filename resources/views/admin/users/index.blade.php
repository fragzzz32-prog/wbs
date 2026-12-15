@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <span>Manajemen Pengguna</span>
@endsection

@section('content')
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-5">
        <h1 class="text-2xl font-normal text-[#337ab7]">Manajemen Pengguna &amp; Role</h1>
        <button type="button" onclick="openUserModal()" class="px-3 py-1.5 bg-[#FDB813] hover:bg-[#e5a50d] text-slate-900 font-medium rounded text-xs">
            + Tambah Pengguna
        </button>
    </div>

    <!-- Tabel User -->
    <div class="bg-white border border-slate-200 rounded overflow-x-auto mb-8">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                <tr>
                    <th class="py-2.5 px-3">NIP</th>
                    <th class="py-2.5 px-3">Nama</th>
                    <th class="py-2.5 px-3">Email</th>
                    <th class="py-2.5 px-3">No. HP</th>
                    <th class="py-2.5 px-3">OPD</th>
                    <th class="py-2.5 px-3">Role</th>
                    <th class="py-2.5 px-3 text-center">Status</th>
                    <th class="py-2.5 px-3 text-center w-36">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($users as $u)
                    <tr class="hover:bg-slate-50">
                        <td class="py-2.5 px-3 font-mono">{{ $u->nip ?: '-' }}</td>
                        <td class="py-2.5 px-3 font-medium text-slate-800">{{ $u->name }}</td>
                        <td class="py-2.5 px-3">{{ $u->email }}</td>
                        <td class="py-2.5 px-3">{{ $u->phone ?: '-' }}</td>
                        <td class="py-2.5 px-3">{{ $u->opd?->nama_opd ?: '-' }}</td>
                        <td class="py-2.5 px-3"><span class="px-2 py-0.5 bg-blue-50 text-[#005596] rounded font-medium">{{ $u->role?->name }}</span></td>
                        <td class="py-2.5 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[11px] {{ $u->is_active ? 'bg-[#5cb85c] text-white' : 'bg-slate-400 text-white' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-2.5 px-3 text-center whitespace-nowrap space-x-1">
                            <button type="button" onclick='editUser(@json($u))' class="px-2.5 py-1 bg-[#337ab7] text-white rounded text-[11px]">Ubah</button>
                            @if ($u->id !== auth()->id())
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-2.5 py-1 bg-[#d9534f] text-white rounded text-[11px]">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Tabel Role (Kontrol Superadmin) -->
    <h2 class="text-lg font-normal text-slate-800 mb-3">Daftar Role</h2>
    <div class="bg-white border border-slate-200 rounded overflow-x-auto max-w-2xl">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-100 text-slate-700 border-b border-slate-200">
                <tr>
                    <th class="py-2.5 px-3">Role</th>
                    <th class="py-2.5 px-3">Slug</th>
                    <th class="py-2.5 px-3 text-center">Status</th>
                    @if (auth()->user()->isSuperadmin())
                        <th class="py-2.5 px-3 text-center">Aksi Superadmin</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200">
                @foreach ($roles as $role)
                    <tr>
                        <td class="py-2.5 px-3 font-medium">{{ $role->name }}</td>
                        <td class="py-2.5 px-3 font-mono text-slate-500">{{ $role->slug }}</td>
                        <td class="py-2.5 px-3 text-center">
                            <span class="px-2 py-0.5 rounded text-[11px] {{ $role->is_active ? 'bg-[#5cb85c] text-white' : 'bg-[#d9534f] text-white' }}">
                                {{ $role->is_active ? 'Aktif' : 'Dinonaktifkan' }}
                            </span>
                        </td>
                        @if (auth()->user()->isSuperadmin())
                            <td class="py-2.5 px-3 text-center">
                                @if ($role->slug !== 'superadmin')
                                    <form method="POST" action="{{ route('admin.roles.toggle', $role) }}">
                                        @csrf
                                        <button type="submit" class="px-2.5 py-1 rounded text-[11px] text-white {{ $role->is_active ? 'bg-[#d9534f] hover:bg-[#c9302c]' : 'bg-[#5cb85c] hover:bg-[#4cae4c]' }}">
                                            {{ $role->is_active ? 'Nonaktifkan Role' : 'Aktifkan Role' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal User -->
    <div id="userModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded shadow-lg w-full max-w-lg overflow-hidden">
            <div class="flex items-center justify-between px-5 py-3 border-b border-slate-200">
                <h3 id="userModalTitle" class="text-base font-semibold text-slate-800">Tambah Pengguna</h3>
                <button type="button" onclick="closeUserModal()" class="text-slate-400 hover:text-slate-600 text-xl">&times;</button>
            </div>
            <form id="userForm" method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <input type="hidden" name="_method" id="userMethod" value="POST">
                <div class="p-5 space-y-3 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">NIP</label>
                            <input type="text" name="nip" id="userNip" class="w-full px-3 py-2 border border-slate-300 rounded">
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">No. HP</label>
                            <input type="text" name="phone" id="userPhone" class="w-full px-3 py-2 border border-slate-300 rounded">
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Nama *</label>
                        <input type="text" name="name" id="userName" required class="w-full px-3 py-2 border border-slate-300 rounded">
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Email *</label>
                        <input type="email" name="email" id="userEmail" required class="w-full px-3 py-2 border border-slate-300 rounded">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">OPD</label>
                            <select name="opd_id" id="userOpd" class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                                <option value="">-- Pilih OPD --</option>
                                @foreach ($opds as $opd)
                                    <option value="{{ $opd->id }}">{{ $opd->nama_opd }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block font-medium text-slate-700 mb-1">Role *</label>
                            <select name="role_id" id="userRole" required class="w-full px-3 py-2 border border-slate-300 rounded bg-white">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-medium text-slate-700 mb-1">Password <span id="passHint" class="text-slate-400 font-normal">(min. 6 karakter)</span></label>
                        <input type="password" name="password" id="userPassword" class="w-full px-3 py-2 border border-slate-300 rounded">
                    </div>
                    <label class="inline-flex items-center gap-2">
                        <input type="checkbox" name="is_active" id="userActive" value="1" checked class="rounded border-slate-300">
                        <span>Akun Aktif</span>
                    </label>
                </div>
                <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex justify-end gap-2">
                    <button type="submit" class="px-4 py-1.5 bg-[#337ab7] text-white rounded text-xs font-medium">Simpan</button>
                    <button type="button" onclick="closeUserModal()" class="px-4 py-1.5 bg-slate-400 text-white rounded text-xs font-medium">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openUserModal() {
            document.getElementById('userModalTitle').textContent = 'Tambah Pengguna';
            document.getElementById('userForm').action = "{{ route('admin.users.store') }}";
            document.getElementById('userMethod').value = 'POST';
            document.getElementById('userNip').value = '';
            document.getElementById('userPhone').value = '';
            document.getElementById('userName').value = '';
            document.getElementById('userEmail').value = '';
            document.getElementById('userOpd').value = '';
            document.getElementById('userRole').value = '2';
            document.getElementById('userPassword').value = '';
            document.getElementById('userPassword').required = true;
            document.getElementById('passHint').textContent = '(wajib, min. 6 karakter)';
            document.getElementById('userActive').checked = true;
            document.getElementById('userModal').classList.remove('hidden');
            document.getElementById('userModal').classList.add('flex');
        }
        function editUser(u) {
            document.getElementById('userModalTitle').textContent = 'Ubah Pengguna';
            document.getElementById('userForm').action = '/admin/pengguna/' + u.id;
            document.getElementById('userMethod').value = 'PUT';
            document.getElementById('userNip').value = u.nip || '';
            document.getElementById('userPhone').value = u.phone || '';
            document.getElementById('userName').value = u.name;
            document.getElementById('userEmail').value = u.email;
            document.getElementById('userOpd').value = u.opd_id || '';
            document.getElementById('userRole').value = u.role_id;
            document.getElementById('userPassword').value = '';
            document.getElementById('userPassword').required = false;
            document.getElementById('passHint').textContent = '(kosongkan jika tidak diubah)';
            document.getElementById('userActive').checked = !!u.is_active;
            document.getElementById('userModal').classList.remove('hidden');
            document.getElementById('userModal').classList.add('flex');
        }
        function closeUserModal() {
            document.getElementById('userModal').classList.add('hidden');
            document.getElementById('userModal').classList.remove('flex');
        }
    </script>
@endsection
