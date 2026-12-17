<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Village extends Model
{
    public const DNS_STATUSES = [
        'Aktif',
        'Pending',
        'Nonaktif',
        'Expired',
    ];

    protected $fillable = [
        'name',
        'district',
        'dns',
        'email',
        'dns_status',
        'dns_expires_at',
        'dns_reminder_sent_at',
        'dns_reminder_for_expires_at',
        'status',
    ];

    protected $casts = [
        'dns_expires_at' => 'date',
        'dns_reminder_sent_at' => 'datetime',
        'dns_reminder_for_expires_at' => 'date',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function dnsStatus(): string
    {
        if (in_array($this->dns_status, ['Pending', 'Nonaktif'], true)) {
            return $this->dns_status;
        }

        if ($this->dns_status === 'Expired' && ! $this->dns_expires_at) {
            return 'Expired';
        }

        if (! $this->dns) {
            return 'Belum terdata';
        }

        if (! $this->dns_expires_at) {
            return $this->dns_status ?: 'Tanggal expired belum diisi';
        }

        $daysUntilExpiry = Carbon::today()->diffInDays($this->dns_expires_at, false);

        if ($daysUntilExpiry >= 0) {
            return $this->dns_status === 'Expired' ? 'Expired' : 'Aktif';
        }

        $daysExpired = abs($daysUntilExpiry);

        return $daysExpired <= 34
            ? 'Expired H+1 sampai dengan H+34'
            : 'Suspend lebih dari H+34';
    }

    public function dnsExpiryNeedsAttention(): bool
    {
        return $this->dns
            && ! in_array($this->dns_status, ['Pending', 'Nonaktif', 'Expired'], true)
            && $this->dns_expires_at
            && $this->dns_expires_at->gte(Carbon::today())
            && $this->dns_expires_at->lte(Carbon::today()->addDays(30));
    }

    public function daysUntilExpiry(): ?int
    {
        return $this->dns_expires_at
            ? Carbon::today()->diffInDays($this->dns_expires_at, false)
            : null;
    }

    public function needsReminder(): bool
    {
        if (! $this->dnsExpiryNeedsAttention()) {
            return false;
        }

        return ! $this->dns_reminder_for_expires_at
            || ! $this->dns_reminder_for_expires_at->isSameDay($this->dns_expires_at);
    }
}
