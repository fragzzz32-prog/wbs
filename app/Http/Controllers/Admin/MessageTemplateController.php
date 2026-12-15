<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageTemplate;
use App\Services\WbsMailer;
use Illuminate\Http\Request;

class MessageTemplateController extends Controller
{
    public function index()
    {
        $templates = MessageTemplate::orderBy('id')->get();
        $mailSettings = WbsMailer::getSettings();
        return view('admin.messages.index', compact('templates', 'mailSettings'));
    }

    public function updateMailSettings(Request $request)
    {
        $validated = $request->validate([
            'mail_host' => 'required|string|max:150',
            'mail_port' => 'required|integer',
            'mail_encryption' => 'required|in:tls,ssl',
            'mail_username' => 'required|email|max:150',
            'mail_password' => 'required|string|max:255',
            'mail_from_address' => 'required|email|max:150',
            'mail_from_name' => 'required|string|max:150',
        ]);

        WbsMailer::saveSettings($validated);
        return back()->with('success', 'Pengaturan akun email (SMTP / Gmail) berhasil disimpan.');
    }

    public function update(Request $request, MessageTemplate $template)
    {
        $validated = $request->validate([
            'email_subject' => 'required|string|max:255',
            'email_body' => 'required|string',
            'status_display_message' => 'required|string',
        ]);

        $template->update($validated);
        return back()->with('success', 'Template pesan "' . $template->status_key . '" berhasil diperbarui.');
    }
}
