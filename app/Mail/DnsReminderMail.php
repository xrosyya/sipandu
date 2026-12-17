<?php

namespace App\Mail;

use App\Models\Village;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DnsReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $village;
    public $daysRemaining;

    public function __construct(Village $village)
    {
        $this->village = $village;
        $this->daysRemaining = max(0, (int) ($village->daysUntilExpiry() ?? 0));
    }

    public function build()
    {
        $fromAddress = config('mail.from.address') ?: 'sipandu@banjarnegara.go.id';
        $fromName = config('mail.from.name') ?: 'SIPANDU Kominfo Banjarnegara';
        $badge = $this->daysRemaining === 0 ? 'Jatuh Tempo Hari Ini' : 'H-'.$this->daysRemaining;

        return $this->from($fromAddress, $fromName)
            ->subject('[SIPANDU] Pengingat Masa Berlaku DNS Desa '.$this->village->name.' ('.$badge.')')
            ->view('emails.dns-reminder');
    }
}
