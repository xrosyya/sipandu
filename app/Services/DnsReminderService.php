<?php

namespace App\Services;

use App\Mail\DnsReminderMail;
use App\Models\User;
use App\Models\Village;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class DnsReminderService
{
    public function sendPending(): array
    {
        $sent = 0;
        $skipped = 0;
        $failed = 0;

        $villages = Village::query()
            ->whereNotNull('dns')
            ->whereNotNull('dns_expires_at')
            ->whereBetween('dns_expires_at', [today(), today()->addDays(30)])
            ->get();

        foreach ($villages as $village) {
            if (! $village->needsReminder()) {
                $skipped++;
                continue;
            }

            if ($this->sendForVillage($village)) {
                $sent++;
            } else {
                $failed++;
            }
        }

        return compact('sent', 'skipped', 'failed');
    }

    public function sendForVillage(Village $village): bool
    {
        if (! $village->needsReminder()) {
            return false;
        }

        $recipients = $this->recipientsFor($village);
        if (empty($recipients)) {
            return false;
        }

        try {
            Mail::to($recipients)->send(new DnsReminderMail($village));

            $village->forceFill([
                'dns_reminder_sent_at' => now(),
                'dns_reminder_for_expires_at' => $village->dns_expires_at,
            ])->save();

            return true;
        } catch (\Throwable $e) {
            Log::warning("Gagal mengirim email pengingat DNS ({$village->name}): {$e->getMessage()}");

            return false;
        }
    }

    private function recipientsFor(Village $village): array
    {
        $villageUsers = $village->users()
            ->where('status', 'approved')
            ->pluck('email')
            ->all();

        $admins = User::query()
            ->where('role', 'admin')
            ->where('status', 'approved')
            ->pluck('email')
            ->all();

        $candidates = array_merge([$village->email], $villageUsers, $admins);

        return array_values(array_unique(array_filter($candidates, static function ($email): bool {
            return is_string($email) && filter_var(trim($email), FILTER_VALIDATE_EMAIL) !== false;
        })));
    }
}
