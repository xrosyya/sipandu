<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Dashboard Admin Kominfo | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
        .workspace {
            width: min(100%, 1500px);
            min-width: 0;
            margin: 0 auto;
            padding: 26px clamp(22px, 3vw, 44px) 36px;
        }

        .topbar {
            display: flex;
            min-height: 38px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #7890b4;
            font-size: 12px;
            font-weight: 600;
        }

        .breadcrumb svg { width: 17px; height: 17px; color: #163d74; }
        .top-actions { display: flex; align-items: center; gap: 9px; }

        .admin-avatar,
        .admin-menu {
            display: inline-flex;
            height: 38px;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255,255,255,.92);
            border-radius: 22px;
            color: #183966;
            background: rgba(255,255,255,.76);
            box-shadow: 0 3px 10px rgba(39, 78, 136, .06);
        }

        .admin-avatar {
            width: 38px;
            color: #fff;
            background: #4a2b9b;
            font-size: 14px;
            font-weight: 750;
        }

        .admin-menu {
            gap: 8px;
            padding: 0 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .admin-menu svg { width: 14px; height: 14px; }

        .page-heading { margin: 0 0 20px; }
        .page-heading h1 {
            margin: 0 0 4px;
            color: #142f59;
            font-size: clamp(23px, 2vw, 28px);
            font-weight: 780;
            letter-spacing: -.04em;
        }

        .page-heading p { margin: 0; color: #5d79a5; font-size: 13px; line-height: 1.5; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .stat-card {
            display: flex;
            min-height: 88px;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            border: 1px solid rgba(255,255,255,.96);
            border-radius: 14px;
            background: rgba(255,255,255,.84);
            box-shadow: 0 5px 16px rgba(47, 86, 148, .06);
        }

        .stat-icon {
            display: grid;
            width: 48px;
            height: 48px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 50%;
        }

        .stat-icon svg { width: 23px; height: 23px; }
        .stat-icon.blue { color: #3478ed; background: #e6efff; }
        .stat-icon.orange { color: #f0a018; background: #fff1d2; }
        .stat-icon.green { color: #2da467; background: #dff4e7; }
        .stat-icon.red { color: #ee5969; background: #ffe4e8; }
        .stat-label { display: block; margin-bottom: 3px; color: #5b6d88; font-size: 12px; font-weight: 570; white-space: nowrap; }
        .stat-value { display: block; color: #132d54; font-size: 23px; font-weight: 780; line-height: 1.1; }

        .dashboard-grid {
            display: grid;
            align-items: stretch;
            grid-template-columns: minmax(0, 1.5fr) minmax(280px, .85fr);
            gap: 16px;
        }

        .panel {
            min-width: 0;
            padding: 19px 18px;
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 15px;
            background: rgba(255,255,255,.83);
            box-shadow: 0 6px 18px rgba(47, 86, 148, .07);
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .panel-heading h2 {
            margin: 0;
            color: #17345e;
            font-size: 16px;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .see-all {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            color: #2867cc;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .see-all svg { width: 14px; height: 14px; }

        .panel + .dashboard-grid { margin-top: 16px; }

        .table-scroll {
            overflow-x: auto;
            border: 1px solid #e3eaf5;
            border-radius: 9px;
        }

        table {
            width: 100%;
            min-width: 530px;
            border-collapse: collapse;
            color: #314967;
            font-size: 12px;
            text-align: left;
        }

        th, td {
            padding: 10px 11px;
            border-right: 1px solid #e8edf5;
            border-bottom: 1px solid #e8edf5;
            white-space: nowrap;
        }

        th:last-child, td:last-child { border-right: 0; }
        tbody tr:last-child td { border-bottom: 0; }

        th {
            color: #39506f;
            background: #f6f8fc;
            font-size: 11px;
            font-weight: 700;
        }

        td:first-child { width: 28px; }
        .status {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.processing { color: #97610c; background: #ffedc5; }
        .status.waiting { color: #97610c; background: #ffedc5; }
        .status.approved { color: #237b4d; background: #d8f1e2; }
        .status.rejected { color: #b63748; background: #ffe0e5; }
        .expiry-empty { margin: 0; color: #7185a3; font-size: 11px; }

        .review-link {
            color: #2867cc;
            font-weight: 700;
            text-decoration: none;
        }

        .review-link:hover { text-decoration: underline; }

        .chart-panel { padding-right: 18px; padding-left: 18px; }
        .range-label {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 5px 7px;
            border: 1px solid #e0e8f4;
            border-radius: 7px;
            color: #587092;
            background: #fff;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .range-label svg { width: 11px; height: 11px; }
        .chart-wrap { width: 100%; }
        .chart-svg { display: block; width: 100%; height: auto; overflow: visible; }
        .chart-grid { stroke: #e7edf6; stroke-width: 1; }
        .chart-axis { fill: #7185a3; font-size: 9px; font-family: inherit; }
        .chart-month { fill: #536982; font-size: 9px; font-family: inherit; }
        .bar-received { fill: #4e8df0; }
        .bar-rejected { fill: #f27b9b; }

        .chart-legend {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 3px;
            color: #536982;
            font-size: 11px;
        }

        .legend-item { display: inline-flex; align-items: center; gap: 5px; }
        .legend-dot { width: 9px; height: 9px; border-radius: 50%; }
        .legend-dot.received { background: #4e8df0; }
        .legend-dot.rejected { background: #f27b9b; }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .stats-grid { gap: 10px; }
            .stat-card { gap: 9px; padding-right: 10px; padding-left: 10px; }
            .stat-icon { width: 42px; height: 42px; }
            .stat-icon svg { width: 20px; height: 20px; }
            .stat-label { font-size: 10px; }
            .dashboard-grid { grid-template-columns: minmax(0, 1.35fr) minmax(250px, .9fr); gap: 12px; }
            .panel { padding: 16px 12px; }
        }

        @media (max-width: 760px) {
            .workspace { padding: 20px 16px 28px; }
            .topbar { margin-bottom: 13px; }
            .page-heading { margin-bottom: 16px; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-bottom: 14px; }
            .stat-card { min-height: 72px; gap: 9px; padding: 9px; }
            .stat-icon { width: 40px; height: 40px; }
            .stat-icon svg { width: 20px; height: 20px; }
            .stat-label { font-size: 10px; }
            .stat-value { font-size: 19px; }
            .dashboard-grid { grid-template-columns: 1fr; gap: 14px; }
            .panel { padding: 17px 15px; }
        }

        @media (max-width: 420px) {
            .admin-menu { gap: 5px; padding: 0 9px; font-size: 11px; }
            .top-actions { gap: 6px; }
            .stat-card { gap: 7px; padding: 8px; }
            .stat-icon { width: 35px; height: 35px; }
            .stat-label { font-size: 9px; }
            .panel-heading h2 { font-size: 14px; }
            th, td { padding-right: 8px; padding-left: 8px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="app-shell" id="admin-dashboard">
        @include('partials.sidebar', ['mode' => 'admin', 'active' => 'dashboard'])

        <main class="workspace">
            <header class="topbar">
                <a class="breadcrumb" href="{{ route('admin.dashboard') }}">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                    Dashboard
                </a>
                <div class="top-actions">
                    <span class="admin-avatar" aria-label="Admin Kominfo">A</span>
                    <span class="admin-menu">
                        Admin Kominfo
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m7 10 5 5 5-5H7Z"/></svg>
                    </span>
                </div>
            </header>

            <section class="page-heading" aria-labelledby="page-title">
                <h1 id="page-title">Dashboard</h1>
                <p>Pengelolaan permohonan layanan, pemantauan status pengajuan, dan masa berlaku DNS desa.</p>
            </section>

            <section class="stats-grid" aria-label="Ringkasan pengajuan">
                @foreach ($stats as $stat)
                    <article class="stat-card">
                        <span class="stat-icon {{ $stat['tone'] }}">
                            @if ($stat['icon'] === 'document')
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3Zm8 2v4h4l-4-4ZM8 12v2h8v-2H8Zm0 4v2h5v-2H8Zm-1-8-1 5 3.5-2.3L13 13l-1-5-2.5 1L7 8Z"/></svg>
                            @elseif ($stat['icon'] === 'clock')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                            @elseif ($stat['icon'] === 'check')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path d="m7 12 3.2 3.2L17.5 8" stroke="#fff"/></svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor" stroke="none"/><path d="m9 9 6 6m0-6-6 6" stroke="#fff"/></svg>
                            @endif
                        </span>
                        <span>
                            <span class="stat-label">{{ $stat['label'] }}</span>
                            <strong class="stat-value">{{ $stat['count'] }}</strong>
                        </span>
                    </article>
                @endforeach
            </section>

            <section class="panel" aria-labelledby="expiry-title">
                <div class="panel-heading">
                    <h2 id="expiry-title">Pengingat DNS — H-30 &amp; Lewat Masa Berlaku</h2>
                    <a class="see-all" href="{{ route('admin.villages.index', ['dns_status' => 'segera_expired']) }}">Kelola DNS</a>
                </div>
                @if ($expiringVillages->isEmpty() && $overdueVillages->isEmpty())
                    <p class="expiry-empty">Seluruh domain desa berstatus aktif dan belum mendekati tanggal kedaluwarsa.</p>
                @else
                    <div class="table-scroll">
                        <table>
                            <thead><tr><th scope="col">Desa</th><th scope="col">DNS</th><th scope="col">Status DNS</th><th scope="col">Tanggal Expired</th><th scope="col">Keterangan</th></tr></thead>
                            <tbody>
                                @foreach ($expiringVillages as $village)
                                    <tr>
                                        <td>{{ $village->name }}</td>
                                        <td>{{ $village->dns }}</td>
                                        <td><span class="status waiting">{{ $village->dnsStatus() }}</span></td>
                                        <td>{{ $village->dns_expires_at->format('d M Y') }}</td>
                                        <td>
                                            H-{{ now()->startOfDay()->diffInDays($village->dns_expires_at, false) }} hari lagi
                                            @if ($village->dns_reminder_sent_at)
                                                · Email pengingat terkirim ({{ $village->dns_reminder_sent_at->format('d M Y H:i') }})
                                            @else
                                                · Pengingat H-30 aktif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                @foreach ($overdueVillages as $village)
                                    @php $status = $village->dnsStatus(); @endphp
                                    <tr>
                                        <td>{{ $village->name }}</td>
                                        <td>{{ $village->dns }}</td>
                                        <td><span class="status rejected">{{ $status }}</span></td>
                                        <td>{{ $village->dns_expires_at->format('d M Y') }}</td>
                                        <td>Melewati masa berlaku {{ abs(now()->startOfDay()->diffInDays($village->dns_expires_at, false)) }} hari (H+{{ abs(now()->startOfDay()->diffInDays($village->dns_expires_at, false)) }})</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <div class="dashboard-grid">
                <section class="panel" id="pengajuan-terbaru" aria-labelledby="latest-title">
                    <div class="panel-heading">
                        <h2 id="latest-title">Pengajuan Terbaru</h2>
                        <a class="see-all" href="{{ route('admin.applications.index') }}">
                            Lihat Semua
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                    </div>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Desa</th>
                                    <th scope="col">Jenis Layanan</th>
                                    <th scope="col">Tanggal</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentApplications as $index => $application)
                                    @php
                                        $statusClass = [
                                            'Menunggu kelengkapan dokumen dari Desa' => 'waiting',
                                            'Menunggu persetujuan dari Komdigi/Pandi' => 'waiting',
                                            'Pemrosesan verifikasi Dokumen' => 'processing',
                                            'Menunggu pembayaran' => 'waiting',
                                            'Selesai' => 'approved',
                                            'Ditolak' => 'rejected',
                                        ][$application['status']] ?? 'processing';
                                    @endphp
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $application['village'] }}</td>
                                        <td>{{ $application['service'] }}</td>
                                        <td>{{ $application['date'] }}</td>
                                        <td><span class="status {{ $statusClass }}">{{ $application['status'] }}</span></td>
                                        <td>
                                            <a class="review-link" href="{{ route('applications.show', $application['id']) }}">Tinjau</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <section class="panel chart-panel" id="grafik-pengajuan" aria-labelledby="chart-title">
                    <div class="panel-heading">
                        <h2 id="chart-title">Grafik Pengajuan</h2>
                        <span class="range-label">
                            6 Bulan Terakhir
                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m7 10 5 5 5-5H7Z"/></svg>
                        </span>
                    </div>
                    <div class="chart-wrap">
                        <svg class="chart-svg" viewBox="0 0 340 205" role="img" aria-labelledby="chart-svg-title chart-svg-description">
                            <title id="chart-svg-title">Grafik pengajuan layanan enam bulan terakhir</title>
                            <desc id="chart-svg-description">Perbandingan jumlah pengajuan diterima dan ditolak dari Mei sampai Oktober.</desc>
                            <g class="chart-grid">
                                <path d="M42 25H330M42 58H330M42 91H330M42 124H330M42 157H330"/>
                            </g>
                            <g class="chart-axis" text-anchor="end">
                                <text x="35" y="160">0</text>
                                <text x="35" y="127">10</text>
                                <text x="35" y="94">20</text>
                                <text x="35" y="61">30</text>
                                <text x="35" y="28">40</text>
                            </g>
                            @foreach ($chartMonths as $index => $month)
                                @php $x = 54 + ($index * 45); @endphp
                                <rect class="bar-received" x="{{ $x }}" y="{{ 157 - ($month['received'] * 3.3) }}" width="12" height="{{ $month['received'] * 3.3 }}" rx="2"/>
                                <rect class="bar-rejected" x="{{ $x + 14 }}" y="{{ 157 - ($month['rejected'] * 3.3) }}" width="12" height="{{ $month['rejected'] * 3.3 }}" rx="2"/>
                                <text class="chart-month" x="{{ $x + 13 }}" y="176" text-anchor="middle">{{ $month['label'] }}</text>
                            @endforeach
                        </svg>
                    </div>
                    <div class="chart-legend" aria-label="Legenda grafik">
                        <span class="legend-item"><span class="legend-dot received"></span>Diterima</span>
                        <span class="legend-item"><span class="legend-dot rejected"></span>Ditolak</span>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
