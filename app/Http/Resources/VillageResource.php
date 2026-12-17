<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class VillageResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'district' => $this->district,
            'dns' => $this->dns,
            'email' => $this->email,
            'dns_status' => $this->dnsStatus(),
            'dns_expires_at' => optional($this->dns_expires_at)->toDateString(),
            'dns_reminder_sent_at' => optional($this->dns_reminder_sent_at)->toIso8601String(),
            'status' => $this->status,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }
}
