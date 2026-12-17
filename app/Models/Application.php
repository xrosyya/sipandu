<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    public const SERVICES = [
        'Transfer domain',
        'Pembuatan Domain',
        'Perpanjangan Domain',
        'Update NS',
        'Permohonan SIDEKA-NG',
        'Permohonan SID',
    ];

    public const PAYMENT_SERVICES = [
        'Transfer domain',
        'Pembuatan Domain',
        'Perpanjangan Domain',
        'Update NS',
    ];

    public const PAYMENT_STATUS = 'Menunggu pembayaran';

    public const STATUSES = [
        'Menunggu kelengkapan dokumen dari Desa',
        'Menunggu persetujuan dari Komdigi/Pandi',
        'Pemrosesan verifikasi Dokumen',
        self::PAYMENT_STATUS,
        'Selesai',
        'Ditolak',
    ];

    public const FINAL_STATUSES = [
        'Selesai',
        'Ditolak',
    ];

    protected $fillable = [
        'village_id',
        'user_id',
        'reference',
        'request_date',
        'service',
        'pic_name',
        'pic_phone',
        'contact_description',
        'reason',
        'document_path',
        'update_expiry',
        'requested_dns_expires_at',
        'status',
        'admin_note',
    ];

    protected $casts = [
        'request_date' => 'date',
        'update_expiry' => 'boolean',
        'requested_dns_expires_at' => 'date',
    ];

    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function supportsPaymentStatus(?string $service): bool
    {
        return in_array($service, self::PAYMENT_SERVICES, true);
    }

    public static function statusesForService(?string $service = null): array
    {
        if ($service !== null && $service !== '' && ! self::supportsPaymentStatus($service)) {
            return array_values(array_filter(self::STATUSES, static function (string $status): bool {
                return $status !== self::PAYMENT_STATUS;
            }));
        }

        return self::STATUSES;
    }

    public function isLocked(): bool
    {
        return in_array($this->status, self::FINAL_STATUSES, true);
    }
}
