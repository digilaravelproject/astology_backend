<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactThankYouMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function build(): self
    {
        $name = e($this->data['name']);
        $messageBody = nl2br(e($this->data['message']));
        $appName = e(config('app.name', 'Suryapath Kundli'));

        $html = <<<HTML
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;">
            <h2 style="color: #1a1a1a;">Thank You for Contacting {$appName}</h2>
            <p>Hi {$name},</p>
            <p>Thank you for reaching out to us. We have received your query and our team will get back to you shortly.</p>
            <div style="background-color: #f9f9f9; padding: 15px; border-left: 4px solid #ccc; margin: 20px 0;">
                <strong>Your Message:</strong><br>
                {$messageBody}
            </div>
            <p>Best regards,<br><strong>{$appName} Team</strong></p>
        </div>
        HTML;

        return $this->subject("Thank you for contacting {$appName}")
            ->html($html);
    }
}
