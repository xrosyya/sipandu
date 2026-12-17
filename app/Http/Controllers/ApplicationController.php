<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with('village')->orderByDesc('request_date')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('search')) {
            $term = $request->query('search');
            $query->where(function ($builder) use ($term) {
                $builder->where('reference', 'like', '%'.$term.'%')
                    ->orWhere('service', 'like', '%'.$term.'%')
                    ->orWhere('pic_name', 'like', '%'.$term.'%')
                    ->orWhere('pic_phone', 'like', '%'.$term.'%')
                    ->orWhere('contact_description', 'like', '%'.$term.'%')
                    ->orWhere('reason', 'like', '%'.$term.'%')
                    ->orWhereHas('village', function ($villageQuery) use ($term) {
                        $villageQuery->where('name', 'like', '%'.$term.'%')
                            ->orWhere('dns', 'like', '%'.$term.'%');
                    });
            });
        }

        $applications = $query->paginate(10);
        $applications->getCollection()->transform(function (Application $application) {
            $picInfo = trim(implode(' · ', array_filter([$application->pic_name, $application->pic_phone])));

            return [
                'number' => $application->id,
                'reference' => $application->reference,
                'date' => optional($application->request_date)->format('d M Y') ?: $application->created_at->format('d M Y'),
                'service' => $application->service,
                'status' => $application->status,
                'village' => $application->village->name,
                'dns' => $application->village->dns ?: '-',
                'dns_status' => $application->village->dnsStatus(),
                'dns_expires_at' => optional($application->village->dns_expires_at)->format('d M Y') ?: '-',
                'pic_name' => $application->pic_name ?: '-',
                'pic_phone' => $application->pic_phone ?: '-',
                'contact_description' => $application->contact_description ?: ($picInfo !== '' ? $picInfo : '-'),
                'reason' => $application->reason,
                'update_expiry' => $application->update_expiry,
                'has_document' => (bool) $application->document_path,
            ];
        });
        $applications->withQueryString();

        return view('applications.index', [
            'villageName' => 'Kominfo',
            'adminMode' => true,
            'applications' => $applications,
        ]);
    }

    public function show(Request $request, Application $application)
    {
        $application->load('village');
        $isRejected = $application->status === 'Ditolak';
        $isLocked = $application->isLocked();

        return view('applications.show', [
            'reference' => $application->reference,
            'village' => 'Desa '.$application->village->name,
            'villageName' => $application->village->name,
            'district' => $application->village->district,
            'dns' => $application->village->dns ?: '-',
            'dnsStatus' => $application->village->dnsStatus(),
            'dnsExpiresAt' => optional($application->village->dns_expires_at)->format('d F Y') ?: '-',
            'service' => $application->service,
            'date' => optional($application->request_date)->format('d F Y') ?: $application->created_at->format('d F Y'),
            'picName' => $application->pic_name,
            'picPhone' => $application->pic_phone,
            'contactDescription' => $application->contact_description,
            'updateExpiry' => $application->update_expiry,
            'reason' => $application->reason,
            'documentPath' => $application->document_path,
            'status' => $application->status,
            'isLocked' => $isLocked,
            'adminNote' => $application->admin_note ?: 'Belum ada catatan dari Admin.',
            'adminMode' => $request->user()->role === 'admin',
            'application' => $application,
            'timeline' => [
                ['label' => 'Pengajuan Masuk', 'date' => $application->created_at->format('d M Y, H:i'), 'state' => 'done'],
                ['label' => $application->status, 'date' => $isLocked ? $application->updated_at->format('d M Y, H:i') : 'Dalam proses', 'state' => $isRejected ? 'rejected' : ($isLocked ? 'done' : 'pending')],
            ],
        ]);
    }

    public function downloadDocument(Request $request, Application $application)
    {
        abort_unless($application->document_path && Storage::exists($application->document_path), 404);

        return Storage::download($application->document_path);
    }
}
