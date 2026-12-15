@extends('layouts.admin')

@section('title', 'Manajemen Konten - Kontak')

@section('breadcrumb')
    <a href="{{ route('admin.dashboard') }}" class="text-[#005596] hover:underline">Home</a>
    <span class="mx-1">&gt;</span>
    <span>Manajemen Konten (Kontak)</span>
@endsection

@section('content')
    <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-5">
        <div class="flex items-center gap-4">
            <h1 class="text-2xl font-normal text-[#337ab7]">Manajemen Konten</h1>
            <div class="flex gap-2 text-xs">
                <a href="{{ route('admin.content.faqs') }}" class="px-3 py-1 rounded bg-slate-200 text-slate-700 hover:bg-slate-300">FAQ</a>
                <a href="{{ route('admin.content.contact') }}" class="px-3 py-1 rounded bg-[#005596] text-white font-semibold">Kontak OPD</a>
            </div>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.content.contact.update') }}" class="space-y-4 text-xs">
            @csrf @method('PUT')
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nama OPD Pengelola *</label>
                <input type="text" name="opd_name" value="{{ old('opd_name', $contact?->opd_name) }}" required class="w-full px-3 py-2 border border-slate-300 rounded">
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Alamat *</label>
                <textarea name="address" rows="2" required class="w-full px-3 py-2 border border-slate-300 rounded">{{ old('address', $contact?->address) }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $contact?->email) }}" required class="w-full px-3 py-2 border border-slate-300 rounded">
                </div>
                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Nomor Telepon *</label>
                    <input type="text" name="phone" value="{{ old('phone', $contact?->phone) }}" required class="w-full px-3 py-2 border border-slate-300 rounded">
                </div>
            </div>
            <div>
                <label class="block font-semibold text-slate-700 mb-1">Jam Operasional</label>
                <input type="text" name="operational_hours" value="{{ old('operational_hours', $contact?->operational_hours) }}" class="w-full px-3 py-2 border border-slate-300 rounded">
            </div>
            <button type="submit" class="px-5 py-2 bg-[#337ab7] hover:bg-[#286090] text-white rounded font-medium">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
