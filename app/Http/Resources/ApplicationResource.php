<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'request_date' => optional($this->request_date)->toDateString(),
            'service' => $this->service,
            'pic_name' => $this->pic_name,
            'pic_phone' => $this->pic_phone,
            'reason' => $this->reason,
            'update_expiry' => (bool) $this->update_expiry,
            'requested_dns_expires_at' => optional($this->requested_dns_expires_at)->toDateString(),
            'status' => $this->status,
            'admin_note' => $this->admin_note,
            'document_url' => $this->document_path ? route('api.applications.document', $this->id) : null,
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
            'village' => $this->whenLoaded('village', function () {
                return [
                    'id' => $this->village->id,
                    'name' => $this->village->name,
                    'district' => $this->village->district,
                ];
            }),
        ];
    }
}
