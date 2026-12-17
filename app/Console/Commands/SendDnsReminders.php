<?php

namespace App\Console\Commands;

use App\Services\DnsReminderService;
use Illuminate\Console\Command;

class SendDnsReminders extends Command
{
    protected $signature = 'dns:remind';

    protected $description = 'Kirim notifikasi email pengingat DNS desa yang memasuki H-30 sebelum expired';

    public function handle(DnsReminderService $reminders): int
    {
        $result = $reminders->sendPending();

        $this->info(sprintf(
            'Pengingat DNS selesai: %d terkirim, %d dilewati, %d gagal.',
            $result['sent'],
            $result['skipped'],
            $result['failed']
        ));

        return self::SUCCESS;
    }
}
