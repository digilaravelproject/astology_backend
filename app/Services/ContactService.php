<?php

namespace App\Services;

use App\Mail\ContactAdminMail;
use App\Mail\ContactThankYouMail;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

class ContactService
{
    /**
     * Send contact query email to admin SMTP address and thank-you email to the user.
     */
    public function sendContactEmails(array $data): void
    {
        $this->applyDynamicSmtpConfig();

        $adminEmail = config('mail.from.address') ?: config('mail.mailers.smtp.username');

        if (empty($adminEmail) || $adminEmail === 'hello@example.com') {
            $adminEmail = config('mail.mailers.smtp.username');
        }

        if (empty($adminEmail)) {
            throw new \RuntimeException('Admin SMTP email address is not configured. Please configure SMTP settings in Admin Panel.');
        }

        Mail::to($adminEmail)->send(new ContactAdminMail($data));
        Mail::to($data['email'])->send(new ContactThankYouMail($data));
    }

    /**
     * Apply SMTP configuration from Admin Settings (DB) if configured.
     */
    protected function applyDynamicSmtpConfig(): void
    {
        $host = Setting::get('smtp_host');
        if (empty($host)) {
            return;
        }

        $port = (int) (Setting::get('smtp_port') ?: 587);
        $username = Setting::get('smtp_username');
        $password = Setting::get('smtp_password');
        $encryption = Setting::get('smtp_encryption', 'tls');
        $fromAddress = Setting::get('smtp_from_address') ?: $username;
        $fromName = Setting::get('smtp_from_name') ?: config('app.name', 'Suryapath Kundli');

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => $port,
            'mail.mailers.smtp.username' => $username,
            'mail.mailers.smtp.password' => $password,
            'mail.mailers.smtp.scheme' => $encryption === 'none' ? null : $encryption,
            'mail.from.address' => $fromAddress,
            'mail.from.name' => $fromName,
        ]);

        Mail::purge('smtp');
    }
}
