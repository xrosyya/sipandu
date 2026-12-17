<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Village;
use App\Services\DnsReminderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard(DnsReminderService $reminders)
    {
        $reminders->sendPending();

        $counts = Application::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');
        $applications = Application::query()->get(['request_date', 'created_at', 'status']);
        $expiringVillages = Village::whereNotNull('dns')
            ->where(function ($query) {
                $query->whereNull('dns_status')->orWhereNotIn('dns_status', ['Pending', 'Nonaktif', 'Expired']);
            })
            ->whereNotNull('dns_expires_at')
            ->whereBetween('dns_expires_at', [today(), today()->addDays(30)])
            ->orderBy('dns_expires_at')
            ->get();
        $overdueVillages = Village::whereNotNull('dns')
            ->where(function ($query) {
                $query->whereNull('dns_status')->orWhereNotIn('dns_status', ['Pending', 'Nonaktif']);
            })
            ->whereNotNull('dns_expires_at')
            ->whereDate('dns_expires_at', '<', today())
            ->orderBy('dns_expires_at')
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                ['label' => 'Total Pengajuan', 'count' => Application::count(), 'icon' => 'document', 'tone' => 'blue'],
                ['label' => 'Diproses', 'count' => $counts->get('Menunggu kelengkapan dokumen dari Desa', 0) + $counts->get('Menunggu persetujuan dari Komdigi/Pandi', 0) + $counts->get('Pemrosesan verifikasi Dokumen', 0) + $counts->get(Application::PAYMENT_STATUS, 0), 'icon' => 'clock', 'tone' => 'orange'],
                ['label' => 'Selesai', 'count' => $counts->get('Selesai', 0), 'icon' => 'check', 'tone' => 'green'],
                ['label' => 'Ditolak', 'count' => $counts->get('Ditolak', 0), 'icon' => 'close', 'tone' => 'red'],
            ],
            'recentApplications' => Application::with('village')->orderByDesc('request_date')->latest()->take(5)->get()->map(function ($application) {
                return [
                    'id' => $application->id,
                    'village' => 'Desa '.$application->village->name,
                    'service' => $application->service,
                    'date' => optional($application->request_date)->format('d M Y') ?: $application->created_at->format('d M Y'),
                    'status' => $application->status,
                ];
            }),
            'expiringVillages' => $expiringVillages,
            'overdueVillages' => $overdueVillages,
            'chartMonths' => collect(range(5, 0))->map(function ($offset) use ($applications) {
                $month = now()->startOfMonth()->subMonths($offset);
                $monthApplications = $applications->filter(function ($application) use ($month) {
                    $date = $application->request_date ?: $application->created_at;

                    return $date->format('Y-m') === $month->format('Y-m');
                });

                return [
                    'label' => $month->format('M'),
                    'received' => $monthApplications->count(),
                    'rejected' => $monthApplications->where('status', 'Ditolak')->count(),
                ];
            }),
        ]);
    }

    public function createApplication(Request $request)
    {
        $prefillService = $request->query('service');
        if (! in_array($prefillService, Application::SERVICES, true)) {
            $prefillService = '';
        }

        return view('admin.applications.create', [
            'villages' => Village::orderBy('name')->get(),
            'services' => Application::SERVICES,
            'statuses' => Application::STATUSES,
            'paymentServices' => Application::PAYMENT_SERVICES,
            'prefillVillageId' => $request->query('village_id', ''),
            'prefillService' => $prefillService,
        ]);
    }

    public function storeApplication(Request $request)
    {
        $acceptedServices = array_merge(Application::SERVICES, [
            'Permintaan SIDEKA-NG',
            'Permintaan SID',
        ]);

        $data = $request->validate([
            'village_id' => ['required', 'exists:villages,id'],
            'request_date' => ['required', 'date'],
            'service' => ['required', Rule::in($acceptedServices)],
            'pic_name' => ['nullable', 'string', 'max:150'],
            'pic_phone' => ['nullable', 'string', 'max:20'],
            'contact_description' => ['nullable', 'string', 'max:1000'],
            'reason' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(Application::statusesForService($request->input('service')))],
            'update_expiry' => ['nullable', 'boolean'],
            'requested_dns_expires_at' => $request->input('status') === 'Ditolak'
                ? ['nullable', 'date']
                : ['required_if:update_expiry,1', 'nullable', 'date'],
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx', 'max:10240'],
        ]);

        $documentPath = $this->storeSupportDocument($request);
        $isRejected = $data['status'] === 'Ditolak';
        $isCompleted = $data['status'] === 'Selesai';
        $updateExpiry = ! $isRejected && $request->boolean('update_expiry');
        $picContact = trim(implode(' · ', array_filter([
            $data['pic_name'] ?? null,
            $data['pic_phone'] ?? null,
        ])));
        $contactDescription = $data['contact_description'] ?? ($picContact !== '' ? $picContact : null);

        $application = DB::transaction(function () use ($data, $request, $documentPath, $updateExpiry, $isCompleted, $contactDescription) {
            $application = Application::create([
                'village_id' => $data['village_id'],
                'user_id' => $request->user()->id,
                'reference' => 'PL-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'request_date' => $data['request_date'],
                'service' => $data['service'],
                'pic_name' => $data['pic_name'] ?? null,
                'pic_phone' => $data['pic_phone'] ?? null,
                'contact_description' => $contactDescription,
                'reason' => ! empty($data['reason']) ? $data['reason'] : ($contactDescription ?: 'Permintaan Desa dicatat oleh Admin Kominfo.'),
                'document_path' => $documentPath,
                'update_expiry' => $updateExpiry,
                'requested_dns_expires_at' => $updateExpiry ? ($data['requested_dns_expires_at'] ?? null) : null,
                'status' => $data['status'],
            ]);

            if ($updateExpiry && $isCompleted && ! empty($data['requested_dns_expires_at'])) {
                $newExpiry = \Carbon\Carbon::parse($data['requested_dns_expires_at']);
                Village::whereKey($data['village_id'])->update([
                    'dns_expires_at' => $data['requested_dns_expires_at'],
                    'dns_status' => $newExpiry->gte(today()) ? 'Aktif' : 'Expired',
                    'dns_reminder_sent_at' => null,
                    'dns_reminder_for_expires_at' => null,
                ]);
            }

            return $application;
        });

        if ($application->village) {
            app(DnsReminderService::class)->sendForVillage($application->village->fresh());
        }

        return redirect()->route('applications.show', $application)->with('status', 'Permintaan layanan berhasil direkap.');
    }

    public function villages(Request $request)
    {
        $query = Village::latest();

        if ($request->filled('district')) {
            $query->where('district', $request->query('district'));
        }
        if ($request->filled('period')) {
            $period = $request->query('period');
            if ($period === 'bulanan') {
                $query->whereNotNull('dns_expires_at')->whereBetween('dns_expires_at', [today(), today()->addMonth()]);
            } elseif ($period === '6_bulanan') {
                $query->whereNotNull('dns_expires_at')->whereBetween('dns_expires_at', [today(), today()->addMonths(6)]);
            } elseif ($period === 'tahunan') {
                $query->whereNotNull('dns_expires_at')->whereBetween('dns_expires_at', [today(), today()->addYear()]);
            }
        }
        if ($request->filled('dns_status')) {
            $dnsStatusFilter = $request->query('dns_status');
            if ($dnsStatusFilter === 'aktif') {
                $query->whereNotNull('dns')
                    ->where(function ($q) {
                        $q->whereNull('dns_status')->orWhere('dns_status', 'Aktif');
                    })
                    ->whereDate('dns_expires_at', '>=', today());
            } elseif ($dnsStatusFilter === 'pending') {
                $query->where('dns_status', 'Pending');
            } elseif ($dnsStatusFilter === 'nonaktif') {
                $query->where('dns_status', 'Nonaktif');
            } elseif ($dnsStatusFilter === 'segera_expired') {
                $query->whereNotNull('dns')
                    ->where(function ($q) {
                        $q->whereNull('dns_status')->orWhere('dns_status', 'Aktif');
                    })
                    ->whereBetween('dns_expires_at', [today(), today()->addDays(30)]);
            } elseif ($dnsStatusFilter === 'expired') {
                $query->where(function ($q) {
                    $q->where('dns_status', 'Expired')
                        ->orWhere(function ($inner) {
                            $inner->whereNotNull('dns')
                                ->where(function ($statusQ) {
                                    $statusQ->whereNull('dns_status')->orWhereNotIn('dns_status', ['Pending', 'Nonaktif']);
                                })
                                ->whereBetween('dns_expires_at', [today()->subDays(34), today()->subDay()]);
                        });
                });
            } elseif ($dnsStatusFilter === 'suspend') {
                $query->whereNotNull('dns')
                    ->where(function ($statusQ) {
                        $statusQ->whereNull('dns_status')->orWhereNotIn('dns_status', ['Pending', 'Nonaktif']);
                    })
                    ->whereDate('dns_expires_at', '<', today()->subDays(34));
            }
        }
        if ($request->filled('search')) {
            $term = $request->query('search');
            $query->where(function ($builder) use ($term) {
                $builder->where('name', 'like', '%'.$term.'%')
                    ->orWhere('dns', 'like', '%'.$term.'%')
                    ->orWhere('district', 'like', '%'.$term.'%');
            });
        }

        return view('admin.villages', [
            'districts' => $this->districts(),
            'dnsStatuses' => Village::DNS_STATUSES,
            'villages' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function storeVillage(Request $request, DnsReminderService $reminders)
    {
        $data = $this->validateVillage($request);
        $data['status'] = 'approved';
        $village = Village::create($data);
        $reminders->sendForVillage($village);

        return redirect()->route('admin.villages.index')->with('status', 'Data desa berhasil ditambahkan.');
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

        return redirect()->route('admin.villages.index')->with('status', 'Data desa berhasil diperbarui.');
    }

    public function deleteVillage(Village $village)
    {
        abort_if($village->users()->exists() || $village->applications()->exists(), 422, 'Desa dengan akun atau pengajuan tidak dapat dihapus.');
        $village->delete();

        return redirect()->route('admin.villages.index')->with('status', 'Data desa berhasil dihapus.');
    }

    public function updateApplication(Request $request, Application $application)
    {
        if ($application->isLocked()) {
            throw ValidationException::withMessages([
                'status' => 'Pengajuan yang sudah berstatus '.$application->status.' tidak dapat diubah lagi. Silakan buka tiket baru melalui menu Catat Permintaan.',
            ]);
        }

        $isRejected = $request->input('status') === 'Ditolak';

        $data = $request->validate([
            'status' => ['required', Rule::in(Application::statusesForService($application->service))],
            'admin_note' => ['nullable', 'string', 'max:5000'],
            'update_expiry' => ['nullable', 'boolean'],
            'requested_dns_expires_at' => $isRejected
                ? ['nullable', 'date']
                : ['required_if:update_expiry,1', 'nullable', 'date'],
        ]);

        $updateExpiry = ! $isRejected && $request->boolean('update_expiry');

        DB::transaction(function () use ($application, $data, $updateExpiry, $isRejected) {
            $payload = [
                'status' => $data['status'],
                'admin_note' => $data['admin_note'] ?? null,
            ];

            if ($isRejected) {
                $payload['update_expiry'] = false;
                $payload['requested_dns_expires_at'] = null;
            } else {
                $expiryDate = ! empty($data['requested_dns_expires_at'])
                    ? $data['requested_dns_expires_at']
                    : optional($application->requested_dns_expires_at)->format('Y-m-d');

                if ($updateExpiry && $expiryDate) {
                    $payload['update_expiry'] = true;
                    $payload['requested_dns_expires_at'] = $expiryDate;

                    if ($data['status'] === 'Selesai') {
                        $newExpiry = \Carbon\Carbon::parse($expiryDate);
                        $application->village()->update([
                            'dns_expires_at' => $expiryDate,
                            'dns_status' => $newExpiry->gte(today()) ? 'Aktif' : 'Expired',
                            'dns_reminder_sent_at' => null,
                            'dns_reminder_for_expires_at' => null,
                        ]);
                    }
                } elseif (! $updateExpiry && $application->update_expiry) {
                    $payload['update_expiry'] = false;
                    $payload['requested_dns_expires_at'] = null;
                }
            }

            $application->update($payload);
        });

        if ($application->village) {
            app(DnsReminderService::class)->sendForVillage($application->village->fresh());
        }

        return redirect()->route('applications.show', ['application' => $application, 'from' => 'admin'])->with('status', 'Status pengajuan diperbarui.');
    }

    private function validateVillage(Request $request, ?Village $village = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'district' => ['required', 'in:'.implode(',', $this->districts())],
            'dns' => ['nullable', 'string', 'max:100', 'regex:/^[a-z0-9.-]+$/i', 'unique:villages,dns'.($village ? ','.$village->id : '')],
            'email' => ['nullable', 'email', 'max:150'],
            'dns_status' => ['nullable', 'in:'.implode(',', Village::DNS_STATUSES)],
            'dns_expires_at' => ['nullable', 'date'],
        ]);
    }

    private function storeSupportDocument(Request $request): ?string
    {
        if (! $request->file('document')) {
            return null;
        }

        $path = $request->file('document')->store('application-documents');
        abort_unless($path, 500, 'Dokumen pendukung gagal disimpan.');

        return $path;
    }

    private function districts(): array
    {
        return [
            'Banjarnegara', 'Banjarmangu', 'Batur', 'Bawang', 'Kalibening',
            'Karangkobar', 'Madukara', 'Mandiraja', 'Pagedongan', 'Pagentan',
            'Pejawaran', 'Punggelan', 'Purwanegara', 'Purwareja Klampok', 'Rakit',
            'Sigaluh', 'Susukan', 'Wanadadi', 'Wanayasa',
        ];
    }
}
