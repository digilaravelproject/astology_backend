<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactAdminMail extends Mailable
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
        $email = e($this->data['email']);
        $phone = e($this->data['phone']);
        $messageBody = nl2br(e($this->data['message']));
        $appName = e(config('app.name', 'Suryapath Kundli'));

        $html = <<<HTML
        <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #333;">
            <h2 style="color: #1a1a1a; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px;">
                New Contact Us Query - {$appName}
            </h2>
            <p>You have received a new inquiry from the Contact Us form:</p>
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
                <tr>
                    <td style="padding: 8px; border: 1px solid #e5e5e5; font-weight: bold; width: 120px;">Name</td>
                    <td style="padding: 8px; border: 1px solid #e5e5e5;">{$name}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border: 1px solid #e5e5e5; font-weight: bold;">Email</td>
                    <td style="padding: 8px; border: 1px solid #e5e5e5;">{$email}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border: 1px solid #e5e5e5; font-weight: bold;">Phone</td>
                    <td style="padding: 8px; border: 1px solid #e5e5e5;">{$phone}</td>
                </tr>
                <tr>
                    <td style="padding: 8px; border: 1px solid #e5e5e5; font-weight: bold; vertical-align: top;">Message</td>
                    <td style="padding: 8px; border: 1px solid #e5e5e5;">{$messageBody}</td>
                </tr>
            </table>
        </div>
        HTML;

        return $this->subject("New Contact Us Query from {$this->data['name']}")
            ->replyTo($this->data['email'], $this->data['name'])
            ->html($html);
    }
}
