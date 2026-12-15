@extends('layouts.admin')

@section('title', 'Manajemen Pesan')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <span>Manajemen Pesan</span>
@endsection

@section('content')
    <div class="border-b border-slate-200 pb-3 mb-5">
        <h1 class="text-2xl font-normal text-[#337ab7]">Manajemen Pesan &amp; Pengaturan Email</h1>
        <p class="text-xs text-slate-500 mt-1">Variabel dinamis yang didukung: <code>{nama_pelapor}</code>, <code>{ticket_code}</code>, <code>{topik}</code>, <code>{catatan}</code></p>
    </div>

    <!-- Pengaturan Akun Email (SMTP / Gmail) -->
    <form method="POST" action="{{ route('admin.messages.mail-settings') }}" class="bg-white border border-slate-200 rounded p-5 text-xs space-y-3 mb-6">
        @csrf @method('PUT')
        <div class="flex items-center justify-between border-b border-slate-100 pb-2">
            <div>
                <span class="font-bold text-sm text-[#005596]">Pengaturan Akun Email Pengirim (SMTP / Gmail)</span>
                <p class="text-[11px] text-slate-500">Untuk Gmail, gunakan <b>App Password</b> (16 karakter) dari Pengaturan Keamanan Akun Google.</p>
            </div>
            <button type="submit" class="px-3.5 py-1.5 bg-[#0E8A4B] hover:bg-[#0b6e3c] text-white rounded font-medium">Simpan Akun Email</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">SMTP Host</label>
                <input type="text" name="mail_host" value="{{ $mailSettings['mail_host'] ?? 'smtp.gmail.com' }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">SMTP Port</label>
                <input type="number" name="mail_port" value="{{ $mailSettings['mail_port'] ?? '587' }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Enkripsi</label>
                <select name="mail_encryption" class="w-full px-3 py-1.5 border border-slate-300 rounded bg-white">
                    <option value="tls" {{ ($mailSettings['mail_encryption'] ?? 'tls') === 'tls' ? 'selected' : '' }}>TLS (587)</option>
                    <option value="ssl" {{ ($mailSettings['mail_encryption'] ?? '') === 'ssl' ? 'selected' : '' }}>SSL (465)</option>
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Email Pengirim (Gmail)</label>
                <input type="email" name="mail_username" value="{{ $mailSettings['mail_username'] ?? '' }}" placeholder="contoh@gmail.com" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Password / App Password Gmail</label>
                <input type="password" name="mail_password" value="{{ $mailSettings['mail_password'] ?? '' }}" placeholder="16 karakter App Password" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label class="block font-semibold text-slate-700 mb-1">From Address</label>
                <input type="email" name="mail_from_address" value="{{ $mailSettings['mail_from_address'] ?? '' }}" placeholder="contoh@gmail.com" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">From Name</label>
                <input type="text" name="mail_from_name" value="{{ $mailSettings['mail_from_name'] ?? 'WBS Kota Bandung' }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
            </div>
        </div>
    </form>

    <div class="space-y-4">
        @foreach ($templates as $tpl)
            <form method="POST" action="{{ route('admin.messages.update', $tpl) }}" class="bg-white border border-slate-200 rounded p-5 text-xs space-y-3">
                @csrf @method('PUT')
                <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                    <span class="font-bold text-sm text-[#005596] uppercase">{{ str_replace('_', ' ', $tpl->status_key) }}</span>
                    <button type="submit" class="px-3.5 py-1.5 bg-[#337ab7] hover:bg-[#286090] text-white rounded font-medium">Simpan</button>
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Subjek Email</label>
                    <input type="text" name="email_subject" value="{{ $tpl->email_subject }}" required class="w-full px-3 py-1.5 border border-slate-300 rounded">
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Isi Email</label>
                        <textarea name="email_body" rows="3" required class="w-full px-3 py-1.5 border border-slate-300 rounded">{{ $tpl->email_body }}</textarea>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Teks Penjelasan Status Publik (Lihat Laporan)</label>
                        <textarea name="status_display_message" rows="3" required class="w-full px-3 py-1.5 border border-slate-300 rounded">{{ $tpl->status_display_message }}</textarea>
                    </div>
                </div>
            </form>
        @endforeach
    </div>
@endsection
