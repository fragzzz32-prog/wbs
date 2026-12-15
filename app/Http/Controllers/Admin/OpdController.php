<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opd;
use Illuminate\Http\Request;

class OpdController extends Controller
{
    public function index()
    {
        $opds = Opd::orderBy('nama_opd')->get();
        return view('admin.opds.index', compact('opds'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_opd' => 'required|string|max:50|unique:opds,kode_opd',
            'nama_opd' => 'required|string|max:200',
            'singkatan' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        Opd::create($validated);
        return back()->with('success', 'Master OPD berhasil ditambahkan.');
    }

    public function update(Request $request, Opd $opd)
    {
        $validated = $request->validate([
            'kode_opd' => 'required|string|max:50|unique:opds,kode_opd,' . $opd->id,
            'nama_opd' => 'required|string|max:200',
            'singkatan' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $opd->update($validated);
        return back()->with('success', 'Master OPD berhasil diperbarui.');
    }

    public function destroy(Opd $opd)
    {
        if ($opd->reports()->exists() || $opd->users()->exists()) {
            return back()->withErrors(['opd' => 'OPD tidak dapat dihapus karena masih digunakan oleh data laporan atau pengguna.']);
        }
        $opd->delete();
        return back()->with('success', 'Master OPD berhasil dihapus.');
    }
}
