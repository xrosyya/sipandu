<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\VillageResource;
use App\Models\Application;
use App\Models\Village;
use App\Services\DnsReminderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    private $districts = [
        'Banjarnegara', 'Banjarmangu', 'Batur', 'Bawang', 'Kalibening',
        'Karangkobar', 'Madukara', 'Mandiraja', 'Pagedongan', 'Pagentan',
        'Pejawaran', 'Punggelan', 'Purwanegara', 'Purwareja Klampok', 'Rakit',
        'Sigaluh', 'Susukan', 'Wanadadi', 'Wanayasa',
    ];

    public function villages(Request $request)
    {
        $query = Village::where('status', 'approved')->latest();
        if ($request->filled('district')) {
            $query->where('district', $request->query('district'));
        }
        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(function ($builder) use ($search) {
                $builder->where('name', 'like', '%'.$search.'%')
                    ->orWhere('dns', 'like', '%'.$search.'%')
                    ->orWhere('district', 'like', '%'.$search.'%');
            });
        }

        return VillageResource::collection($query->paginate(15));
    }

    public function storeVillage(Request $request, DnsReminderService $reminders)
    {
        $data = $this->validateVillage($request);
        $data['status'] = 'approved';
        $village = Village::create($data);
        $reminders->sendForVillage($village);

        return (new VillageResource($village->fresh()))
            ->response()
            ->setStatusCode(201);
    }

    public function updateVillage(Request $request, Village $village, DnsReminderService $reminders)
    {
        $data = $this->validateVillage($request, $village);
        $oldExpiry = optional($village->dns_expires_at)->toDateString();
        $newExpiry = ! empty($data['dns_expires_at'])
            ? \Carbon\Carbon::parse($data['dns_expires_at'])->toDateString()
            : null;

        if ($oldExpiry !== $newExpiry) {
            $data['dns_reminder_sent_at'] = null;
            $data['dns_reminder_for_expires_at'] = null;
        }

        $village->update($data);
        $reminders->sendForVillage($village->fresh());

        return new VillageResource($village->refresh());
    }

    public function deleteVillage(Village $village)
    {
        abort_if(
            $village->users()->exists() || $village->applications()->exists(),
            422,
            'Desa dengan akun atau pengajuan tidak dapat dihapus.'
        );
        $village->delete();

        return response()->json(['message' => 'Data desa berhasil dihapus.']);
    }

    public function updateApplication(Request $request, Application $application)
    {
        if ($application->isLocked()) {
            throw ValidationException::withMessages([
                'status' => 'Pengajuan yang sudah berstatus '.$application->status.' tidak dapat diubah lagi. Silakan buka tiket baru.',
            ]);
        }

        $data = $request->validate([
            'status' => ['required', Rule::in(Application::statusesForService($application->service))],
            'admin_note' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($data['status'] === 'Ditolak') {
            $data['update_expiry'] = false;
            $data['requested_dns_expires_at'] = null;
        }

        $application->update($data);

        if ($data['status'] === 'Selesai' && $application->update_expiry && $application->requested_dns_expires_at) {
            $application->village()->update([
                'dns_expires_at' => $application->requested_dns_expires_at->format('Y-m-d'),
                'dns_status' => $application->requested_dns_expires_at->gte(today()) ? 'Aktif' : 'Expired',
            ]);
        }

        return new \App\Http\Resources\ApplicationResource($application->load('village'));
    }

    private function validateVillage(Request $request, ?Village $village = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'district' => ['required', Rule::in($this->districts)],
            'dns' => [
                'nullable',
                'string',
                'max:100',
                'regex:/^[a-z0-9.-]+$/i',
                Rule::unique('villages', 'dns')->ignore($village ? $village->id : null),
            ],
            'email' => ['nullable', 'email', 'max:150'],
            'dns_status' => ['nullable', Rule::in(Village::DNS_STATUSES)],
            'dns_expires_at' => ['nullable', 'date'],
        ]);
    }
}
