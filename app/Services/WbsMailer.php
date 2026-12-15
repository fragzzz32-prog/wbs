<?php

namespace App\Services;

use App\Models\MessageTemplate;
use App\Models\Report;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class WbsMailer
{
    public static function getSettings(): array
    {
        $path = storage_path('app/mail_settings.json');
        if (file_exists($path)) {
            $data = json_decode(file_get_contents($path), true);
            if (is_array($data)) {
                return $data;
            }
        }

        return [
            'mail_host' => env('MAIL_HOST', 'smtp.gmail.com'),
            'mail_port' => env('MAIL_PORT', '587'),
            'mail_username' => env('MAIL_USERNAME', ''),
            'mail_password' => env('MAIL_PASSWORD', ''),
            'mail_encryption' => env('MAIL_ENCRYPTION', 'tls'),
            'mail_from_address' => env('MAIL_FROM_ADDRESS', ''),
            'mail_from_name' => env('MAIL_FROM_NAME', 'WBS Kota Bandung'),
        ];
    }

    public static function saveSettings(array $settings): void
    {
        file_put_contents(
            storage_path('app/mail_settings.json'),
            json_encode($settings, JSON_PRETTY_PRINT)
        );
    }

    private static function applySmtpConfig(array $settings): void
    {
        Config::set('mail.default', 'smtp');
        Config::set('mail.mailers.smtp.url', null);
        Config::set('mail.mailers.smtp.host', $settings['mail_host'] ?: 'smtp.gmail.com');
        Config::set('mail.mailers.smtp.port', (int) ($settings['mail_port'] ?: 587));
        Config::set('mail.mailers.smtp.encryption', $settings['mail_encryption'] ?: 'tls');
        Config::set('mail.mailers.smtp.username', $settings['mail_username']);
        Config::set('mail.mailers.smtp.password', $settings['mail_password']);
        Config::set('mail.from.address', $settings['mail_from_address'] ?: $settings['mail_username']);
        Config::set('mail.from.name', $settings['mail_from_name'] ?: 'WBS Kota Bandung');
        Mail::purge('smtp');
    }

    public static function sendStatusEmail(Report $report, string $templateKey, string $note = ''): void
    {
        if (empty($report->pelapor_email)) {
            return;
        }

        $settings = self::getSettings();
        if (empty($settings['mail_username']) || empty($settings['mail_password'])) {
            return;
        }

        $template = MessageTemplate::where('status_key', $templateKey)->first();
        if (!$template) {
            return;
        }

        self::applySmtpConfig($settings);

        $replacements = [
            '{nama_pelapor}' => $report->pelapor_nama ?? '',
            '{ticket_code}' => $report->ticket_code ?? '',
            '{topik}' => $report->topic?->nama_topik ?? '',
            '{catatan}' => $note ?: '-',
        ];

        $subject = strtr($template->email_subject, $replacements);
        $body = strtr($template->email_body, $replacements);

        try {
            Mail::raw($body, function ($message) use ($report, $subject) {
                $message->to($report->pelapor_email, $report->pelapor_nama)
                    ->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email WBS: ' . $e->getMessage());
        }
    }

    public static function sendOtpEmail(string $email, string $name, string $otp): bool
    {
        $settings = self::getSettings();
        if (empty($settings['mail_username']) || empty($settings['mail_password'])) {
            return false;
        }

        self::applySmtpConfig($settings);

        $body = "Halo {$name},\n\nKode verifikasi 2FA login Panel Internal WBS Kota Bandung Anda adalah:\n\n{$otp}\n\nKode ini berlaku selama 5 menit. Jangan bagikan kode ini kepada siapa pun.";

        try {
            Mail::raw($body, function ($message) use ($email, $name) {
                $message->to($email, $name)
                    ->subject('Kode Verifikasi 2FA - WBS Kota Bandung');
            });
            return true;
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim OTP 2FA WBS: ' . $e->getMessage());
            return false;
        }
    }
}
