<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Village;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function village(Request $request)
    {
        $village = $request->user()->village;
        abort_unless($village, 403);
        $counts = $village->applications()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard', [
            'villageName' => $village->name,
            'stats' => [
                ['label' => 'Total Pengajuan', 'count' => $village->applications()->count(), 'icon' => 'send', 'tone' => 'blue'],
                ['label' => 'Diproses', 'count' => $counts->get('Menunggu', 0) + $counts->get('Diproses', 0), 'icon' => 'clock', 'tone' => 'orange'],
                ['label' => 'Disetujui', 'count' => $counts->get('Disetujui', 0), 'icon' => 'check', 'tone' => 'green'],
                ['label' => 'Ditolak', 'count' => $counts->get('Ditolak', 0), 'icon' => 'close', 'tone' => 'red'],
            ],
            'recentApplications' => $village->applications()->latest()->take(5)->get()->map(function ($application) {
                return [
                    'date' => $application->created_at->format('d M Y'),
                    'service' => $application->service,
                    'status' => $application->status,
                ];
            }),
        ]);
    }

    public function villageReport(Request $request)
    {
        $village = $request->user()->village;
        abort_unless($village, 403);
        $applications = $village->applications()->latest()->get();

        return view('village-report', [
            'villageName' => $village->name,
            'district' => $village->district,
            'reportPeriod' => now()->translatedFormat('F Y'),
            'signedDate' => now()->translatedFormat('d F Y'),
            'notifications' => $applications->take(5)->map(function ($application) {
                return [
                    'message' => 'Pengajuan #'.$application->reference.' berstatus '.$application->status,
                    'elapsed' => $application->created_at->diffForHumans(),
                    'tone' => $application->status === 'Ditolak' ? 'rejected' : ($application->status === 'Disetujui' ? 'approved' : 'processing'),
                ];
            }),
            'reportRows' => $applications->map(function ($application) use ($village) {
                return [
                    'village' => $village->name,
                    'service' => $application->service,
                    'status' => $application->status,
                    'date' => $application->created_at->format('d/m/Y'),
                ];
            }),
        ]);
    }

    public function updateVillageProfile(Request $request)
    {
        $districts = [
            'Banjarnegara', 'Banjarmangu', 'Batur', 'Bawang', 'Kalibening',
            'Karangkobar', 'Madukara', 'Mandiraja', 'Pagedongan', 'Pagentan',
            'Pejawaran', 'Punggelan', 'Purwanegara', 'Purwareja Klampok', 'Rakit',
            'Sigaluh', 'Susukan', 'Wanadadi', 'Wanayasa',
        ];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'district' => ['required', Rule::in($districts)],
        ]);

        $request->user()->village->update($data);

        return redirect()->to(route('village.reports.index').'#profil-desa')->with('status', 'Profil Desa berhasil diperbarui.');
    }

    public function adminReport(Request $request)
    {
        $report = $this->buildAdminReportData($request->query('period', '1m'));

        return view('admin.reports', $report);
    }

    public function exportAdminExcel(Request $request)
    {
        $periodKey = $request->query('period', '1m');
        $report = $this->buildAdminReportData($periodKey);
        $currentPeriod = $report['currentPeriod'];
        $rekapRows = $currentPeriod['rekap'];
        $dnsVillages = $report['dnsVillages'];

        $rekapXmlRows = [
            $this->xmlRow(['SIPANDU - Rekap Layanan & DNS Desa Kabupaten Banjarnegara'], 'Title'),
            $this->xmlRow(['Periode: '.$currentPeriod['label'].' | Dicetak: '.now()->format('d/m/Y H:i')], 'Subtitle'),
            '<Row/>',
            $this->xmlRow([
                'No',
                'Tanggal',
                'Desa',
                'Kecamatan',
                'DNS',
                'Status DNS',
                'Tanggal Expired',
                'Jenis Layanan',
                'Status Layanan',
                'Nama PIC',
                'No. HP PIC',
                'Deskripsi',
                'Update Tanggal Expired',
            ], 'Header'),
        ];

        foreach ($rekapRows as $index => $row) {
            $rekapXmlRows[] = $this->xmlRow([
                $index + 1,
                $row['date'],
                $row['village'],
                $row['district'],
                $row['dns'],
                $row['dns_status'],
                $row['dns_expires_at'],
                $row['service'],
                $row['status'],
                $row['pic_name'],
                $row['pic_phone'],
                $row['contact_description'],
                $row['update_expiry'],
            ], 'Cell');
        }

        if (empty($rekapRows)) {
            $rekapXmlRows[] = $this->xmlRow(['Tidak ada pengajuan layanan pada periode ini.'], 'Cell');
        }

        $villageXmlRows = [
            $this->xmlRow(['SIPANDU - Master Data Desa & Status DNS'], 'Title'),
            $this->xmlRow(['Dicetak: '.now()->format('d/m/Y H:i')], 'Subtitle'),
            '<Row/>',
            $this->xmlRow(['No', 'DNS', 'Kecamatan', 'Desa', 'Status DNS', 'Tanggal Expired'], 'Header'),
        ];

        foreach ($dnsVillages as $index => $village) {
            $villageXmlRows[] = $this->xmlRow([
                $index + 1,
                $village['dns'],
                $village['district'],
                $village['village'],
                $village['status'],
                $village['expires'],
            ], 'Cell');
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<?mso-application progid="Excel.Sheet"?>'."\n"
            .'<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            .' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            .'<Styles>'
            .'<Style ss:ID="Title"><Font ss:Bold="1" ss:Size="13" ss:Color="#142C52"/></Style>'
            .'<Style ss:ID="Subtitle"><Font ss:Size="10" ss:Color="#5D79A5"/></Style>'
            .'<Style ss:ID="Header"><Font ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#163D74" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D5E0F0"/></Borders></Style>'
            .'<Style ss:ID="Cell"><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E6EDF7"/></Borders></Style>'
            .'</Styles>'
            .'<Worksheet ss:Name="Rekap Layanan">'
            .'<Table>'
            .'<Column ss:Width="36"/><Column ss:Width="88"/><Column ss:Width="120"/><Column ss:Width="110"/>'
            .'<Column ss:Width="190"/><Column ss:Width="165"/><Column ss:Width="96"/><Column ss:Width="145"/>'
            .'<Column ss:Width="210"/><Column ss:Width="130"/><Column ss:Width="110"/><Column ss:Width="200"/><Column ss:Width="115"/>'
            .implode('', $rekapXmlRows)
            .'</Table>'
            .'</Worksheet>'
            .'<Worksheet ss:Name="Master Data Desa">'
            .'<Table>'
            .'<Column ss:Width="36"/><Column ss:Width="200"/><Column ss:Width="125"/>'
            .'<Column ss:Width="135"/><Column ss:Width="180"/><Column ss:Width="110"/>'
            .implode('', $villageXmlRows)
            .'</Table>'
            .'</Worksheet>'
            .'</Workbook>';

        $safePeriod = in_array($periodKey, ['1m', '6m', '12m'], true) ? $periodKey : '1m';
        $filename = 'rekap-sipandu-'.$safePeriod.'-'.now()->format('Ymd').'.xls';

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function exportAllAdminExcel(Request $request)
    {
        $periodKey = $request->query('period', '1m');
        $report = $this->buildAdminReportData($periodKey);
        $currentPeriod = $report['currentPeriod'];

        $worksheet = function (string $name, string $title, array $headers, array $rows) use ($currentPeriod): string {
            $xmlRows = [
                $this->xmlRow([$title], 'Title'),
                $this->xmlRow(['Periode: '.$currentPeriod['label'].' ('.$currentPeriod['rangeLabel'].') | Dicetak: '.now()->format('d/m/Y H:i')], 'Subtitle'),
                '<Row/>',
                $this->xmlRow($headers, 'Header'),
            ];
            foreach ($rows as $row) {
                $xmlRows[] = $this->xmlRow($row, 'Cell');
            }
            if (empty($rows)) {
                $xmlRows[] = $this->xmlRow(['Tidak ada data pada periode ini.'], 'Cell');
            }

            return '<Worksheet ss:Name="'.$name.'"><Table>'.implode('', $xmlRows).'</Table></Worksheet>';
        };

        $applicationRows = [];
        foreach ($currentPeriod['rekap'] as $index => $row) {
            $applicationRows[] = [
                $index + 1,
                $row['date'],
                $row['village'],
                $row['district'],
                $row['dns'],
                $row['dns_status'],
                $row['dns_expires_at'],
                $row['service'],
                $row['status'],
            ];
        }

        $statusNames = ['Selesai', 'Dalam Proses', 'Ditolak'];
        $statusRows = [];
        foreach ($statusNames as $index => $statusName) {
            $statusRows[] = [
                $statusName,
                $currentPeriod['statusCounts'][$index],
                $currentPeriod['status'][$index],
            ];
        }

        $serviceRows = [];
        foreach ($report['serviceSummary'] as $service) {
            $serviceRows[] = [$service['label'], $service['count'], $service['percent']];
        }

        $dnsRows = [];
        foreach ($report['dnsVillages'] as $index => $village) {
            $dnsRows[] = [
                $index + 1,
                $village['village'],
                $village['district'],
                $village['dns'],
                $village['expires'],
                $village['status'],
            ];
        }

        $villageRows = [];
        foreach ($report['villageHistory'] as $village) {
            $villageRows[] = [
                $village['village'],
                $village['district'],
                $village['applications'],
                $village['approved'],
                $village['status'],
            ];
        }

        $sheets = [
            $worksheet('Rekap Layanan', 'SIPANDU - Rekap Layanan', [
                'No', 'Tanggal', 'Desa', 'Kecamatan', 'DNS', 'Status DNS', 'Tanggal Expired', 'Jenis Layanan', 'Status Layanan',
            ], $applicationRows),
            $worksheet('Rekap Pengajuan', 'SIPANDU - Ringkasan Status Pengajuan', [
                'Status Pengajuan', 'Jumlah', 'Persentase',
            ], $statusRows),
            $worksheet('Jenis Layanan', 'SIPANDU - Pengajuan berdasarkan Jenis Layanan', [
                'Jenis Layanan', 'Jumlah', 'Persentase',
            ], $serviceRows),
            $worksheet('Status DNS', 'SIPANDU - Status DNS Desa', [
                'No', 'Desa', 'Kecamatan', 'DNS', 'Tanggal Expired', 'Status DNS',
            ], $dnsRows),
            $worksheet('Riwayat Desa', 'SIPANDU - Riwayat Layanan per Desa', [
                'Desa', 'Kecamatan', 'Jumlah Pengajuan', 'Selesai', 'Status DNS Terakhir',
            ], $villageRows),
        ];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<?mso-application progid="Excel.Sheet"?>'."\n"
            .'<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            .' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">'
            .'<Styles>'
            .'<Style ss:ID="Title"><Font ss:Bold="1" ss:Size="13" ss:Color="#142C52"/></Style>'
            .'<Style ss:ID="Subtitle"><Font ss:Size="10" ss:Color="#5D79A5"/></Style>'
            .'<Style ss:ID="Header"><Font ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#163D74" ss:Pattern="Solid"/></Style>'
            .'<Style ss:ID="Cell"><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E6EDF7"/></Borders></Style>'
            .'</Styles>'.implode('', $sheets).'</Workbook>';

        $safePeriod = in_array($periodKey, ['1m', '6m', '12m'], true) ? $periodKey : '1m';
        $filename = 'laporan-lengkap-sipandu-'.$safePeriod.'-'.now()->format('Ymd').'.xls';

        return response($xml, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    private function buildAdminReportData(string $requestedPeriod = '1m'): array
    {
        $applications = Application::with('village')->orderByDesc('request_date')->latest()->get();
        $villages = Village::with('applications')->orderBy('name')->get();
        $serviceTypes = [
            'Transfer domain',
            'Pembuatan Domain',
            'Perpanjangan Domain',
            'Update NS',
            'Permohonan SIDEKA-NG',
            'Permohonan SID',
        ];

        $normalizeService = static function (string $service): string {
            if ($service === 'Permintaan SIDEKA-NG') {
                return 'Permohonan SIDEKA-NG';
            }
            if ($service === 'Permintaan SID') {
                return 'Permohonan SID';
            }

            return $service;
        };

        $periods = [
            '1m' => ['label' => '1 Bulanan', 'months' => 1],
            '6m' => ['label' => '6 Bulanan', 'months' => 6],
            '12m' => ['label' => '12 Bulan', 'months' => 12],
        ];
        $selectedPeriod = array_key_exists($requestedPeriod, $periods) ? $requestedPeriod : '1m';

        $dnsSummary = [
            $villages->filter(function ($village) {
                return $village->dns && $village->dnsStatus() === 'Aktif';
            })->count(),
            $villages->filter(function ($village) {
                return strpos($village->dnsStatus(), 'Expired') === 0;
            })->count(),
            $villages->filter(function ($village) {
                return strpos($village->dnsStatus(), 'Suspend') === 0;
            })->count(),
            $villages->filter(function ($village) {
                return $village->dnsExpiryNeedsAttention();
            })->count(),
        ];

        $summarizeApplications = static function ($collection) use ($serviceTypes, $normalizeService, $dnsSummary): array {
            $counts = $collection->groupBy('status');
            $total = $collection->count();
            $services = collect($serviceTypes)->map(function ($service) use ($collection, $normalizeService) {
                return $collection->filter(function ($application) use ($service, $normalizeService) {
                    return $normalizeService($application->service) === $service;
                })->count();
            })->values();

            $approvedCount = $counts->get('Selesai', collect())->count();
            $processingCount = $counts->get('Menunggu kelengkapan dokumen dari Desa', collect())->count()
                + $counts->get('Menunggu persetujuan dari Komdigi/Pandi', collect())->count()
                + $counts->get('Pemrosesan verifikasi Dokumen', collect())->count()
                + $counts->get(Application::PAYMENT_STATUS, collect())->count();
            $rejectedCount = $counts->get('Ditolak', collect())->count();

            $rekapRows = $collection->map(function ($application) {
                $village = $application->village;
                $dnsStatus = $village ? $village->dnsStatus() : 'Belum terdata';
                $needsAttention = $village ? $village->dnsExpiryNeedsAttention() : false;
                $expiresAt = $village ? $village->dns_expires_at : null;
                $statusClass = $application->status === 'Ditolak'
                    ? 'rejected'
                    : ($application->status === 'Selesai' ? 'approved' : 'processing');

                return [
                    'id' => $application->id,
                    'date' => optional($application->request_date ?: $application->created_at)->format('d M Y'),
                    'village' => $village ? 'Desa '.$village->name : '-',
                    'district' => $village ? $village->district : '-',
                    'dns' => $village && $village->dns ? $village->dns : '-',
                    'dns_status' => $dnsStatus,
                    'dns_needs_attention' => $needsAttention,
                    'dns_expires_at' => $expiresAt ? $expiresAt->format('d M Y') : '-',
                    'service' => $application->service,
                    'status' => $application->status,
                    'status_class' => $statusClass,
                    'pic_name' => $application->pic_name ?: '-',
                    'pic_phone' => $application->pic_phone ?: '-',
                    'contact_description' => $application->contact_description ?: '-',
                    'update_expiry' => $application->update_expiry ? 'Ya' : 'Tidak',
                ];
            })->values();

            return [
                'status' => $total === 0 ? [0, 0, 0] : [
                    (int) round($approvedCount * 100 / $total),
                    (int) round($processingCount * 100 / $total),
                    (int) round($rejectedCount * 100 / $total),
                ],
                'statusCounts' => [$approvedCount, $processingCount, $rejectedCount],
                'services' => $services,
                'total' => $total,
                'dns' => $dnsSummary,
                'rekap' => $rekapRows,
            ];
        };

        $periodData = collect($periods)->map(function ($config, $key) use ($applications, $summarizeApplications) {
            $start = now()->startOfMonth()->subMonths($config['months'] - 1);
            $end = now()->endOfMonth();

            $rangeApplications = $applications->filter(function ($application) use ($start, $end) {
                $date = $application->request_date ?: $application->created_at;

                return $date->betweenIncluded($start, $end);
            })->values();

            return array_merge([
                'key' => $key,
                'label' => $config['label'],
                'rangeLabel' => $start->format('d M Y').' - '.$end->format('d M Y'),
            ], $summarizeApplications($rangeApplications));
        });

        $currentPeriod = $periodData->get($selectedPeriod);
        $serviceSummary = collect($serviceTypes)->map(function ($service, $index) use ($currentPeriod) {
            $count = $currentPeriod['services'][$index];

            return [
                'label' => $service,
                'count' => $count,
                'percent' => $currentPeriod['total'] === 0 ? 0 : (int) round($count * 100 / $currentPeriod['total']),
            ];
        });

        $allTimeBase = $summarizeApplications($applications);
        $earliestDate = $applications->map(function ($application) {
            return $application->request_date ?: $application->created_at;
        })->min();
        $allTimeServiceSummary = collect($serviceTypes)->map(function ($service, $index) use ($allTimeBase) {
            $count = $allTimeBase['services'][$index];

            return [
                'label' => $service,
                'count' => $count,
                'percent' => $allTimeBase['total'] === 0 ? 0 : (int) round($count * 100 / $allTimeBase['total']),
            ];
        });
        $allTimeSummary = array_merge($allTimeBase, [
            'rangeLabel' => $earliestDate ? $earliestDate->format('d M Y').' - '.now()->format('d M Y') : 'Belum ada data',
            'serviceSummary' => $allTimeServiceSummary,
            'totalVillages' => $villages->count(),
        ]);

        return [
            'serviceSummary' => $serviceSummary,
            'periodData' => $periodData,
            'selectedPeriod' => $selectedPeriod,
            'currentPeriod' => $currentPeriod,
            'reportPeriod' => $currentPeriod['label'],
            'allTimeSummary' => $allTimeSummary,
            'dnsVillages' => $villages->map(function ($village) {
                $status = $village->dnsStatus();
                $expired = strpos($status, 'Expired') === 0 || strpos($status, 'Suspend') === 0;
                $soon = $village->dnsExpiryNeedsAttention();

                return [
                    'village' => 'Desa '.$village->name,
                    'district' => $village->district,
                    'dns' => $village->dns ?: '-',
                    'expires' => $village->dns_expires_at ? $village->dns_expires_at->format('d M Y') : '-',
                    'status' => $soon ? 'Aktif (Segera Expired H-30)' : $status,
                    'statusClass' => $expired ? 'expired' : (($soon || $status === 'Pending') ? 'soon' : ($status === 'Aktif' ? '' : 'unknown')),
                ];
            })->values(),
            'villageHistory' => $villages->map(function ($village) {
                $status = $village->dnsStatus();

                return [
                    'village' => 'Desa '.$village->name,
                    'district' => $village->district,
                    'applications' => $village->applications->count(),
                    'approved' => $village->applications->where('status', 'Selesai')->count(),
                    'status' => $status,
                    'statusClass' => ($village->dnsExpiryNeedsAttention() || $status === 'Pending') ? 'soon' : (strpos($status, 'Expired') === 0 || strpos($status, 'Suspend') === 0 ? 'expired' : ($status === 'Aktif' ? '' : 'unknown')),
                ];
            })->values(),
        ];
    }

    private function xmlRow(array $cells, string $styleId = ''): string
    {
        $attr = $styleId !== '' ? ' ss:StyleID="'.$styleId.'"' : '';
        $out = '<Row>';

        foreach ($cells as $cell) {
            $type = is_int($cell) || is_float($cell) ? 'Number' : 'String';
            $escaped = htmlspecialchars((string) $cell, ENT_XML1 | ENT_QUOTES, 'UTF-8');
            $out .= '<Cell'.$attr.'><Data ss:Type="'.$type.'">'.$escaped.'</Data></Cell>';
        }

        return $out.'</Row>';
    }
}
