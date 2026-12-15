<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\SiteContact;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function faqs()
    {
        $faqs = Faq::orderBy('urutan')->get();
        return view('admin.content.faqs', compact('faqs'));
    }

    public function storeFaq(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'urutan' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        Faq::create($validated);
        return back()->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function updateFaq(Request $request, Faq $faq)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'urutan' => 'required|integer|min:1',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $faq->update($validated);
        return back()->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroyFaq(Faq $faq)
    {
        $faq->delete();
        return back()->with('success', 'FAQ berhasil dihapus.');
    }

    public function contact()
    {
        $contact = SiteContact::first();
        return view('admin.content.contact', compact('contact'));
    }

    public function updateContact(Request $request)
    {
        $validated = $request->validate([
            'opd_name' => 'required|string|max:200',
            'address' => 'required|string',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:50',
            'operational_hours' => 'nullable|string|max:150',
        ]);

        $contact = SiteContact::first();
        if ($contact) {
            $contact->update($validated);
        } else {
            SiteContact::create($validated);
        }

        return back()->with('success', 'Informasi kontak berhasil diperbarui.');
    }
}
