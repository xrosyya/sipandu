<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Laporan &amp; Rekapitulasi | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
        button, select { font: inherit; }

        .workspace {
            width: min(100%, 1500px);
            min-width: 0;
            margin: 0 auto;
            padding: 22px clamp(20px, 3vw, 42px) 28px;
        }

        .topbar {
            display: flex;
            min-height: 38px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 12px;
        }

        .breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #7185a3;
            font-size: 12px;
            font-weight: 600;
        }

        .breadcrumb svg { width: 17px; height: 17px; color: #163d74; }
        .breadcrumb .separator { color: #91a6c4; }
        .breadcrumb .current { color: #2b5b9c; }
        .top-actions { display: flex; align-items: center; gap: 9px; }

        .icon-button,
        .village-menu {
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

        .icon-button { position: relative; width: 38px; }
        .icon-button svg { width: 17px; height: 17px; }
        .notification-dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 6px;
            height: 6px;
            border: 1px solid #fff;
            border-radius: 50%;
            background: #ef5572;
        }

        .village-menu { gap: 8px; padding: 0 13px; font-size: 12px; font-weight: 700; }
        .village-menu svg { width: 14px; height: 14px; }

        .page-heading { margin: 12px 0 19px; }
        .page-heading h1 { margin: 0; color: #142c52; font-size: clamp(22px, 2.2vw, 29px); letter-spacing: -.04em; }
        .page-heading p { margin: 5px 0 0; color: #7185a3; font-size: 12px; }

        .report-card {
            overflow: hidden;
            border: 1px solid rgba(216, 228, 246, .9);
            border-radius: 15px;
            background: rgba(255,255,255,.88);
            box-shadow: 0 10px 28px rgba(36, 76, 135, .07);
        }

        .report-tabs {
            display: flex;
            gap: 4px;
            overflow-x: auto;
            padding: 10px 14px 0;
            border-bottom: 1px solid #e8eef8;
            scrollbar-width: thin;
        }

        .report-tab {
            position: relative;
            flex: 0 0 auto;
            min-height: 39px;
            padding: 0 13px;
            border: 0;
            border-radius: 9px 9px 0 0;
            color: #536982;
            background: transparent;
            cursor: pointer;
            font-size: 12px;
            font-weight: 650;
        }

        .report-tab:hover { color: #1d5ca0; background: #f5f8fe; }
        .report-tab[aria-selected="true"] { color: #1d5ca0; background: #f2f6ff; }
        .report-tab[aria-selected="true"]::after {
            position: absolute;
            right: 12px;
            bottom: -1px;
            left: 12px;
            height: 3px;
            border-radius: 4px 4px 0 0;
            background: #2d6cdb;
            content: "";
        }

        .report-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 18px 4px;
        }

        .period-control { display: flex; align-items: center; gap: 9px; color: #536982; font-size: 12px; font-weight: 650; }
        .period-control select {
            min-height: 36px;
            min-width: 140px;
            padding: 0 30px 0 11px;
            border: 1px solid #dce6f4;
            border-radius: 9px;
            color: #29486f;
            background: #fff;
        }

        .export-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }

        .export-button {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            gap: 8px;
            padding: 0 14px;
            border: 0;
            border-radius: 9px;
            color: #fff;
            background: #2867cc;
            box-shadow: 0 4px 10px rgba(40,103,204,.18);
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .export-button:hover { background: #1d59b6; }
        .export-button.excel { background: #1f8a5b; box-shadow: 0 4px 10px rgba(31,138,91,.18); }
        .export-button.excel:hover { background: #186f49; }
        .export-button.complete { background: #526b8b; box-shadow: 0 4px 10px rgba(82,107,139,.18); }
        .export-button.complete:hover { background: #405979; }
        .export-button svg { width: 15px; height: 15px; }
        .print-header { display: none; }
        .period-badge { color: #5d79a5; font-size: 11px; font-weight: 600; }
        .report-content { padding: 14px 18px 20px; }
        .report-panel[hidden] { display: none; }

        .overview-grid { display: grid; grid-template-columns: minmax(0, .9fr) minmax(0, 1.1fr); gap: 14px; }
        .chart-card,
        .content-card {
            min-width: 0;
            padding: 17px 17px 15px;
            border: 1px solid #e7edf7;
            border-radius: 12px;
            background: linear-gradient(145deg, rgba(255,255,255,.96), rgba(247,250,255,.91));
        }

        .chart-card h2,
        .content-card h2 { margin: 0; color: #1b355b; font-size: 14px; letter-spacing: -.015em; }
        .chart-subtitle { margin: 4px 0 0; color: #8a9ab2; font-size: 11px; }
        .status-layout { display: flex; min-height: 220px; align-items: center; justify-content: center; gap: clamp(18px, 3vw, 34px); }
        .donut {
            display: grid;
            width: clamp(138px, 15vw, 166px);
            aspect-ratio: 1;
            flex: 0 0 auto;
            place-items: center;
        }

        .donut-svg {
            grid-area: 1 / 1;
            display: block;
            width: 100%;
            height: 100%;
        }

        .donut-center {
            grid-area: 1 / 1;
            display: grid;
            place-items: center;
            color: #142c52;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.04em;
            pointer-events: none;
        }

        .status-legend { display: grid; gap: 15px; min-width: 115px; }
        .legend-item { display: grid; grid-template-columns: 11px minmax(0,1fr) auto; align-items: center; gap: 7px; color: #536982; font-size: 11px; }
        .legend-dot { display: block; width: 10px; height: 10px; }
        .legend-item strong { color: #1b355b; font-size: 11px; }

        .service-list { display: grid; gap: 19px; margin-top: 23px; }
        .service-row { display: grid; grid-template-columns: minmax(130px, .7fr) minmax(100px, 1.5fr) 48px; align-items: center; gap: 14px; color: #536982; font-size: 12px; }
        .service-track { height: 11px; overflow: hidden; border-radius: 10px; background: #edf2fa; }
        .service-bar-svg { display: block; width: 100%; height: 100%; }
        .service-row strong { color: #1b355b; text-align: right; }
        .service-note { margin: 20px 0 0; color: #7c8da7; font-size: 11px; }

        .print-cumulative-section { display: none; }
        .cumulative-divider { margin: 18px 0 12px; padding-top: 12px; border-top: 2px solid #163d74; }
        .cumulative-divider h2 { margin: 0 0 3px; color: #142c52; font-size: 15px; }
        .cumulative-divider p { margin: 0; color: #4f6685; font-size: 10.5px; }
        .cumulative-kpis { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; margin-bottom: 12px; }
        .cumulative-kpi { padding: 10px 12px; border: 1px solid #dce6f4; border-radius: 9px; background: #fff; }
        .cumulative-kpi span { display: block; color: #536982; font-size: 10px; font-weight: 600; }
        .cumulative-kpi strong { display: block; margin-top: 4px; color: #142c52; font-size: 17px; font-weight: 800; }
        .cumulative-kpi.approved strong { color: #237b4d; }
        .cumulative-kpi.processing strong { color: #97610c; }
        .cumulative-kpi.rejected strong { color: #b63748; }

        .dns-stats { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 12px; margin-bottom: 15px; }
        .dns-stat { padding: 15px; border: 1px solid #e6edf7; border-radius: 11px; background: #fff; }
        .dns-stat span { display: block; color: #7185a3; font-size: 11px; }
        .dns-stat strong { display: block; margin-top: 7px; color: #1b355b; font-size: 23px; }
        .dns-stat.active strong { color: #269560; }
        .dns-stat.expired strong { color: #df6682; }
        .dns-stat.suspend strong { color: #b63748; }
        .dns-stat.soon strong { color: #97610c; }
        .table-scroll { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 11px; border-bottom: 1px solid #edf1f7; white-space: nowrap; }
        th { color: #7185a3; font-size: 10px; font-weight: 700; letter-spacing: .045em; text-transform: uppercase; }
        td { color: #365171; font-size: 12px; }
        tbody tr:last-child td { border-bottom: 0; }
        .status-pill { display: inline-flex; align-items: center; gap: 6px; padding: 5px 9px; border-radius: 20px; color: #218557; background: #e9f8ef; font-size: 10px; font-weight: 700; }
        .status-pill::before { width: 6px; height: 6px; border-radius: 50%; background: currentColor; content: ""; }
        .status-pill.approved { color: #237b4d; background: #d8f1e2; }
        .status-pill.expired, .status-pill.rejected { color: #b63748; background: #ffe0e5; }
        .status-pill.soon, .status-pill.processing { color: #97610c; background: #ffedc5; }
        .status-pill.unknown { color: #627895; background: #edf2f8; }
        .empty-note { margin: 12px 0 0; color: #8091aa; font-size: 11px; }

        :focus-visible { outline: 3px solid rgba(45,108,219,.45); outline-offset: 3px; }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .status-layout { gap: 14px; }
            .donut { width: 132px; }
        }

        @media (max-width: 760px) {
            .workspace { padding: 15px 14px 22px; }
            .overview-grid { grid-template-columns: minmax(0,1fr); }
            .dns-stats { grid-template-columns: repeat(2, minmax(0,1fr)); }
            .status-layout { min-height: 190px; }
        }

        @media (max-width: 480px) {
            .workspace { padding-right: 10px; padding-left: 10px; }
            .topbar { gap: 8px; }
            .breadcrumb { font-size: 11px; }
            .village-menu { height: 34px; gap: 4px; padding: 0 9px; font-size: 10px; }
            .icon-button { width: 34px; height: 34px; }
            .report-tabs { padding-right: 8px; padding-left: 8px; }
            .report-tab { padding: 0 10px; font-size: 11px; }
            .report-toolbar { flex-wrap: wrap; padding-right: 12px; padding-left: 12px; }
            .report-content { padding: 12px; }
            .chart-card, .content-card { padding: 14px 12px; }
            .status-layout { justify-content: space-around; gap: 12px; }
            .donut { width: 128px; }
            .status-legend { min-width: 102px; gap: 12px; }
            .dns-stats { grid-template-columns: 1fr; gap: 8px; }
            .dns-stat { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; }
            .dns-stat strong { margin-top: 0; }
            .service-row { grid-template-columns: minmax(95px, .8fr) minmax(55px, 1fr) 38px; gap: 8px; font-size: 11px; }
            th, td { padding: 10px 8px; }
        }

        @page { size: A4 portrait; margin: 12mm; }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            :root, html, body, .app-shell { background: #fff !important; height: auto !important; min-height: 0 !important; }
            .app-shell { display: block; min-height: auto; }
            .sidebar, .topbar, .page-heading, .report-tabs, .report-toolbar { display: none !important; }
            .workspace { width: 100%; max-width: none; padding: 0; margin: 0; }
            .report-card { overflow: visible !important; border: 0; border-radius: 0; box-shadow: none; background: #fff; }
            .report-content { padding: 0; }
            .print-header { display: block; margin-bottom: 12px; padding-bottom: 8px; border-bottom: 2px solid #163d74; break-after: avoid; page-break-after: avoid; }
            .print-header h2 { margin: 0 0 3px; color: #142c52; font-size: 15px; }
            .print-header p { margin: 0; color: #4f6685; font-size: 10.5px; }
            .report-panel[hidden] { display: none !important; }
            .report-content.print-all .report-panel[hidden] { display: block !important; margin-top: 12px; }
            .print-cumulative-section { display: block !important; }
            .chart-card,
            .content-card {
                border: 1px solid #d8e2f0;
                border-radius: 8px;
                padding: 12px 14px;
                box-shadow: none;
                background: #fff;
                margin-bottom: 10px;
            }
            .chart-card,
            .overview-grid,
            .dns-stats,
            .cumulative-divider,
            .cumulative-kpis,
            .service-row,
            tr {
                break-inside: avoid;
                page-break-inside: avoid;
            }
            h2, .chart-subtitle { break-after: avoid; page-break-after: avoid; }
            .overview-grid { grid-template-columns: 1fr 1fr; gap: 10px; align-items: start; }
            .status-layout { min-height: 150px; gap: 12px; }
            .donut { width: 114px; }
            .donut-center { font-size: 18px; }
            .status-legend { gap: 9px; min-width: 105px; }
            .service-list { gap: 10px; margin-top: 12px; }
            .service-row { grid-template-columns: 126px 1fr 28px; gap: 8px; font-size: 10px; }
            .service-note { margin-top: 10px; font-size: 10px; }
            .dns-stats { gap: 8px; margin-bottom: 10px; }
            .dns-stat { padding: 10px 12px; }
            .dns-stat strong { font-size: 18px; margin-top: 4px; }
            .table-scroll { overflow: visible !important; }
            thead { display: table-header-group; }
            th, td { padding: 6px 6px; font-size: 9.5px; white-space: normal; word-break: break-word; }
            th { background: #f3f6fc !important; border-bottom: 1px solid #d4e0ef; }
            .status-pill { padding: 3px 7px; font-size: 9px; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        @include('partials.sidebar', ['mode' => 'admin', 'active' => 'reports'])

        <main class="workspace">
            <header class="topbar">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('admin.dashboard') }}" aria-label="Kembali ke dashboard">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                    </a>
                    <a href="{{ route('admin.dashboard') }}">Laporan</a>
                    <span class="separator" aria-hidden="true">›</span>
                    <span class="current" aria-current="page">Rekapitulasi</span>
                </nav>
                <div class="top-actions">
                    <a class="icon-button" href="{{ route('admin.dashboard') }}" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 22a2.3 2.3 0 0 0 2.2-1.7H9.8A2.3 2.3 0 0 0 12 22Zm7-5-1.7-2.1V10a5.3 5.3 0 0 0-4.3-5.2V4a1 1 0 0 0-2 0v.8A5.3 5.3 0 0 0 6.7 10v4.9L5 17v1h14v-1Zm-2.2-.8H7.2l1.1-1.3V10a3.7 3.7 0 1 1 7.4 0v4.9l1.1 1.3Z"/></svg>
                        @if (!empty($dnsAttentionCount))<span class="notification-dot" aria-hidden="true"></span>@endif
                    </a>
                    <span class="village-menu">
                        Admin Kominfo
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m7 10 5 5 5-5H7Z"/></svg>
                    </span>
                </div>
            </header>

            <section class="page-heading" aria-labelledby="page-title">
                <h1 id="page-title">Laporan &amp; Rekapitulasi</h1>
                <p>Laporan <span class="separator" aria-hidden="true">›</span> Rekapitulasi</p>
            </section>

            <section class="report-card" aria-label="Laporan dan rekapitulasi">
                <div class="report-tabs" role="tablist" aria-label="Jenis laporan">
                    <button class="report-tab" id="tab-rekap" type="button" role="tab" aria-selected="true" aria-controls="panel-rekap">Isi Rekap Layanan</button>
                    <button class="report-tab" id="tab-overview" type="button" role="tab" aria-selected="false" aria-controls="panel-overview" tabindex="-1">Rekap Pengajuan</button>
                    <button class="report-tab" id="tab-dns" type="button" role="tab" aria-selected="false" aria-controls="panel-dns" tabindex="-1">DNS Aktif &amp; Expired</button>
                    <button class="report-tab" id="tab-villages" type="button" role="tab" aria-selected="false" aria-controls="panel-villages" tabindex="-1">Riwayat Desa</button>
                </div>

                <div class="report-toolbar">
                    <label class="period-control" for="report-period">
                        <span>Periode:</span>
                        <select id="report-period">
                            @foreach ($periodData as $period => $data)
                                <option value="{{ $period }}" {{ $selectedPeriod === $period ? 'selected' : '' }}>{{ $data['label'] }}</option>
                            @endforeach
                        </select>
                        <span class="period-badge" id="period-range-label">({{ $currentPeriod['rangeLabel'] }})</span>
                    </label>
                    <div class="export-actions">
                        <button class="export-button" id="export-report" type="button">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5"/><path d="M5 16v4h14v-4"/></svg>
                            Export PDF
                        </button>
                        <a class="export-button excel" id="export-excel" href="{{ route('admin.reports.export.excel', ['period' => $selectedPeriod]) }}">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M9 13l6 6M15 13l-6 6"/></svg>
                            Export Excel
                        </a>
                        <button class="export-button complete" id="export-all-report" type="button" title="Cetak semua bagian Laporan &amp; Rekapitulasi">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5"/><path d="M5 16v4h14v-4"/></svg>
                            Semua PDF
                        </button>
                        <a class="export-button excel complete" id="export-all-excel" href="{{ route('admin.reports.export.all.excel', ['period' => $selectedPeriod]) }}" title="Unduh semua bagian Laporan &amp; Rekapitulasi dalam Excel">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M9 13l6 6M15 13l-6 6"/></svg>
                            Semua Excel
                        </a>
                    </div>
                </div>

                <div class="report-content" id="report-content">
                    <div class="print-header">
                        <h2>SIPANDU — Rekap Layanan &amp; DNS Desa Kabupaten Banjarnegara</h2>
                        <p>Periode: <span id="print-period-label">{{ $currentPeriod['label'] }} ({{ $currentPeriod['rangeLabel'] }})</span> | Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
                    </div>

                    <section class="report-panel" id="panel-rekap" role="tabpanel" aria-labelledby="tab-rekap">
                        <article class="content-card">
                            <h2>Rekap Layanan &amp; Status DNS</h2>
                            <p class="chart-subtitle">Daftar pengajuan layanan dan status DNS desa pada periode <strong id="rekap-period-label">{{ $currentPeriod['label'] }}</strong></p>
                            <div class="table-scroll" style="margin-top: 12px;">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Desa</th>
                                            <th scope="col">DNS</th>
                                            <th scope="col">Status DNS</th>
                                            <th scope="col">Tanggal Expired</th>
                                            <th scope="col">Jenis Layanan</th>
                                            <th scope="col">Status Layanan</th>
                                        </tr>
                                    </thead>
                                    <tbody id="rekap-table-body">
                                        @forelse ($currentPeriod['rekap'] as $row)
                                            @php
                                                $dnsExpired = strpos($row['dns_status'], 'Expired') === 0 || strpos($row['dns_status'], 'Suspend') === 0;
                                                $dnsPillClass = $row['dns_needs_attention'] || $row['dns_status'] === 'Pending'
                                                    ? 'soon'
                                                    : ($dnsExpired ? 'expired' : ($row['dns_status'] === 'Aktif' ? '' : 'unknown'));
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $row['date'] }}</td>
                                                <td>{{ $row['village'] }}</td>
                                                <td>{{ $row['dns'] }}</td>
                                                <td><span class="status-pill {{ $dnsPillClass }}">{{ $row['dns_status'] }}</span></td>
                                                <td>{{ $row['dns_expires_at'] }}</td>
                                                <td>{{ $row['service'] }}</td>
                                                <td><span class="status-pill {{ $row['status_class'] }}">{{ $row['status'] }}</span></td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="empty-note">Belum ada pengajuan layanan pada periode ini.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </section>

                    <section class="report-panel" id="panel-overview" role="tabpanel" aria-labelledby="tab-overview" hidden>
                        <div class="overview-grid">
                            <article class="chart-card">
                                <h2>Status Pengajuan</h2>
                                <p class="chart-subtitle">Persentase status dari seluruh pengajuan</p>
                                @php
                                    $approvedPercent = $currentPeriod['status'][0];
                                    $processingPercent = $currentPeriod['status'][1];
                                    $rejectedPercent = $currentPeriod['status'][2];
                                    $donutCirc = 376.99;
                                    $approvedLen = round($approvedPercent * $donutCirc / 100, 2);
                                    $processingLen = round($processingPercent * $donutCirc / 100, 2);
                                    $rejectedLen = round($rejectedPercent * $donutCirc / 100, 2);
                                @endphp
                                <div class="status-layout">
                                    <div class="donut" id="status-donut" role="img" aria-label="{{ $approvedPercent }} persen pengajuan disetujui">
                                        <svg class="donut-svg" viewBox="0 0 160 160" aria-hidden="true">
                                            <circle cx="80" cy="80" r="60" fill="none" stroke="#edf2fa" stroke-width="24"/>
                                            <circle id="donut-seg-approved" cx="80" cy="80" r="60" fill="none" stroke="#4abb7c" stroke-width="24"
                                                stroke-dasharray="{{ $approvedLen }} {{ $donutCirc }}" stroke-dashoffset="0" transform="rotate(-90 80 80)"/>
                                            <circle id="donut-seg-processing" cx="80" cy="80" r="60" fill="none" stroke="#f6c95d" stroke-width="24"
                                                stroke-dasharray="{{ $processingLen }} {{ $donutCirc }}" stroke-dashoffset="{{ -$approvedLen }}" transform="rotate(-90 80 80)"/>
                                            <circle id="donut-seg-rejected" cx="80" cy="80" r="60" fill="none" stroke="#ed6474" stroke-width="24"
                                                stroke-dasharray="{{ $rejectedLen }} {{ $donutCirc }}" stroke-dashoffset="{{ -($approvedLen + $processingLen) }}" transform="rotate(-90 80 80)"/>
                                        </svg>
                                        <span class="donut-center" id="approved-total">{{ $approvedPercent }}%</span>
                                    </div>
                                    <div class="status-legend" aria-label="Rincian status pengajuan">
                                        <div class="legend-item">
                                            <svg class="legend-dot" viewBox="0 0 10 10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="#4abb7c"/></svg>
                                            <span>Selesai</span><strong id="approved-percent">{{ $approvedPercent }}%</strong>
                                        </div>
                                        <div class="legend-item">
                                            <svg class="legend-dot" viewBox="0 0 10 10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="#f6c95d"/></svg>
                                            <span>Dalam Proses</span><strong id="processing-percent">{{ $processingPercent }}%</strong>
                                        </div>
                                        <div class="legend-item">
                                            <svg class="legend-dot" viewBox="0 0 10 10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="#ed6474"/></svg>
                                            <span>Ditolak</span><strong id="rejected-percent">{{ $rejectedPercent }}%</strong>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <article class="chart-card">
                                <h2>Pengajuan berdasarkan Jenis Layanan</h2>
                                <p class="chart-subtitle">Perbandingan jumlah permohonan pada periode terpilih</p>
                                <div class="service-list">
                                    @foreach ($serviceSummary as $service)
                                        <div class="service-row">
                                            <span>{{ $service['label'] }}</span>
                                            <div class="service-track" id="overview-service-track-{{ $loop->index }}" role="img" aria-label="{{ $service['label'] }} {{ $service['percent'] }} persen">
                                                <svg class="service-bar-svg" viewBox="0 0 200 10" preserveAspectRatio="none" aria-hidden="true">
                                                    <rect x="0" y="0" width="200" height="10" rx="5" fill="#edf2fa"/>
                                                    <rect id="overview-service-fill-{{ $loop->index }}" x="0" y="0" width="{{ $service['percent'] * 2 }}" height="10" rx="5" fill="#3d7ee8"/>
                                                </svg>
                                            </div>
                                            <strong id="overview-service-count-{{ $loop->index }}">{{ $service['count'] }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="service-note">Total pengajuan pada <span id="overview-service-period-label">{{ $reportPeriod }}</span>: <span id="overview-service-period-total">{{ $serviceSummary->sum('count') }}</span> permohonan.</p>
                            </article>
                        </div>
                        <p class="empty-note">Rekapitulasi disusun berdasarkan arsip pengajuan layanan dan data induk desa yang tercatat dalam sistem.</p>
                    </section>

                    <section class="report-panel" id="panel-dns" role="tabpanel" aria-labelledby="tab-dns" hidden>
                        <article class="content-card">
                            <h2>Ringkasan Status DNS Desa</h2>
                            <p class="chart-subtitle">Status layanan domain desa pada periode terpilih</p>
                            <div class="dns-stats">
                                <div class="dns-stat active"><span>DNS Aktif</span><strong id="dns-active-total">{{ $currentPeriod['dns'][0] }}</strong></div>
                                <div class="dns-stat expired"><span>DNS Expired</span><strong id="dns-expired-total">{{ $currentPeriod['dns'][1] }}</strong></div>
                                <div class="dns-stat suspend"><span>DNS Suspend</span><strong id="dns-suspend-total">{{ $currentPeriod['dns'][2] }}</strong></div>
                                <div class="dns-stat soon"><span>Segera Expired</span><strong id="dns-expiring-total">{{ $currentPeriod['dns'][3] }}</strong></div>
                            </div>
                            <div class="table-scroll">
                                <table>
                                    <thead>
                                        <tr><th scope="col">Desa</th><th scope="col">DNS</th><th scope="col">Tanggal Expired</th><th scope="col">Status</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($dnsVillages as $village)
                                            <tr>
                                                <td>{{ $village['village'] }}</td>
                                                <td>{{ $village['dns'] }}</td>
                                                <td>{{ $village['expires'] }}</td>
                                                <td><span class="status-pill {{ $village['statusClass'] }}">{{ $village['status'] }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </section>

                    <section class="report-panel" id="panel-villages" role="tabpanel" aria-labelledby="tab-villages" hidden>
                        <article class="content-card">
                            <h2>Riwayat Layanan per Desa</h2>
                            <p class="chart-subtitle">Rekap aktivitas pengajuan desa pada periode terpilih</p>
                            <div class="table-scroll">
                                <table>
                                    <thead>
                                        <tr><th scope="col">Desa</th><th scope="col">Kecamatan</th><th scope="col">Pengajuan</th><th scope="col">Selesai</th><th scope="col">Status Terakhir</th></tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($villageHistory as $village)
                                            <tr>
                                                <td>{{ $village['village'] }}</td>
                                                <td>{{ $village['district'] }}</td>
                                                <td>{{ $village['applications'] }}</td>
                                                <td>{{ $village['approved'] }}</td>
                                                <td><span class="status-pill {{ $village['statusClass'] }}">{{ $village['status'] }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </section>

                    <section class="print-cumulative-section" aria-label="Rekapitulasi total keseluruhan sejak awal data sampai sekarang">
                        <div class="cumulative-divider">
                            <h2>Rekapitulasi Total Keseluruhan (Awal Data s.d. Sekarang)</h2>
                            <p>Akumulasi seluruh data pengajuan &amp; layanan desa sejak awal pencatatan ({{ $allTimeSummary['rangeLabel'] }}) | Total Desa Terdata: {{ $allTimeSummary['totalVillages'] }} desa</p>
                        </div>
                        <div class="cumulative-kpis">
                            <div class="cumulative-kpi">
                                <span>Total Semua Pengajuan</span>
                                <strong>{{ $allTimeSummary['total'] }}</strong>
                            </div>
                            <div class="cumulative-kpi approved">
                                <span>Selesai</span>
                                <strong>{{ $allTimeSummary['statusCounts'][0] }} ({{ $allTimeSummary['status'][0] }}%)</strong>
                            </div>
                            <div class="cumulative-kpi processing">
                                <span>Dalam Proses / Menunggu</span>
                                <strong>{{ $allTimeSummary['statusCounts'][1] }} ({{ $allTimeSummary['status'][1] }}%)</strong>
                            </div>
                            <div class="cumulative-kpi rejected">
                                <span>Ditolak</span>
                                <strong>{{ $allTimeSummary['statusCounts'][2] }} ({{ $allTimeSummary['status'][2] }}%)</strong>
                            </div>
                        </div>
                        @php
                            $allApprovedPercent = $allTimeSummary['status'][0];
                            $allProcessingPercent = $allTimeSummary['status'][1];
                            $allRejectedPercent = $allTimeSummary['status'][2];
                            $allDonutCirc = 376.99;
                            $allApprovedLen = round($allApprovedPercent * $allDonutCirc / 100, 2);
                            $allProcessingLen = round($allProcessingPercent * $allDonutCirc / 100, 2);
                            $allRejectedLen = round($allRejectedPercent * $allDonutCirc / 100, 2);
                        @endphp
                        <div class="overview-grid">
                            <article class="chart-card">
                                <h2>Status Pengajuan (Keseluruhan)</h2>
                                <p class="chart-subtitle">Akumulasi persentase dari awal data s.d. sekarang</p>
                                <div class="status-layout">
                                    <div class="donut" role="img" aria-label="{{ $allApprovedPercent }} persen keseluruhan pengajuan selesai">
                                        <svg class="donut-svg" viewBox="0 0 160 160" aria-hidden="true">
                                            <circle cx="80" cy="80" r="60" fill="none" stroke="#edf2fa" stroke-width="24"/>
                                            <circle cx="80" cy="80" r="60" fill="none" stroke="#4abb7c" stroke-width="24"
                                                stroke-dasharray="{{ $allApprovedLen }} {{ $allDonutCirc }}" stroke-dashoffset="0" transform="rotate(-90 80 80)"/>
                                            <circle cx="80" cy="80" r="60" fill="none" stroke="#f6c95d" stroke-width="24"
                                                stroke-dasharray="{{ $allProcessingLen }} {{ $allDonutCirc }}" stroke-dashoffset="{{ -$allApprovedLen }}" transform="rotate(-90 80 80)"/>
                                            <circle cx="80" cy="80" r="60" fill="none" stroke="#ed6474" stroke-width="24"
                                                stroke-dasharray="{{ $allRejectedLen }} {{ $allDonutCirc }}" stroke-dashoffset="{{ -($allApprovedLen + $allProcessingLen) }}" transform="rotate(-90 80 80)"/>
                                        </svg>
                                        <span class="donut-center">{{ $allApprovedPercent }}%</span>
                                    </div>
                                    <div class="status-legend">
                                        <div class="legend-item">
                                            <svg class="legend-dot" viewBox="0 0 10 10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="#4abb7c"/></svg>
                                            <span>Selesai</span><strong>{{ $allApprovedPercent }}%</strong>
                                        </div>
                                        <div class="legend-item">
                                            <svg class="legend-dot" viewBox="0 0 10 10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="#f6c95d"/></svg>
                                            <span>Dalam Proses</span><strong>{{ $allProcessingPercent }}%</strong>
                                        </div>
                                        <div class="legend-item">
                                            <svg class="legend-dot" viewBox="0 0 10 10" aria-hidden="true"><circle cx="5" cy="5" r="5" fill="#ed6474"/></svg>
                                            <span>Ditolak</span><strong>{{ $allRejectedPercent }}%</strong>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <article class="chart-card">
                                <h2>Jenis Layanan (Keseluruhan)</h2>
                                <p class="chart-subtitle">Akumulasi seluruh permohonan dari awal data s.d. sekarang</p>
                                <div class="service-list">
                                    @foreach ($allTimeSummary['serviceSummary'] as $service)
                                        <div class="service-row">
                                            <span>{{ $service['label'] }}</span>
                                            <div class="service-track">
                                                <svg class="service-bar-svg" viewBox="0 0 200 10" preserveAspectRatio="none" aria-hidden="true">
                                                    <rect x="0" y="0" width="200" height="10" rx="5" fill="#edf2fa"/>
                                                    <rect x="0" y="0" width="{{ $service['percent'] * 2 }}" height="10" rx="5" fill="#3d7ee8"/>
                                                </svg>
                                            </div>
                                            <strong>{{ $service['count'] }}</strong>
                                        </div>
                                    @endforeach
                                </div>
                                <p class="service-note">Total keseluruhan: {{ $allTimeSummary['total'] }} permohonan.</p>
                            </article>
                        </div>
                        <article class="content-card">
                            <h2>Daftar Seluruh Pengajuan Layanan (Awal Data s.d. Sekarang)</h2>
                            <p class="chart-subtitle">Rekapitulasi seluruh riwayat pengajuan layanan DNS desa sejak awal pencatatan hingga saat ini ({{ $allTimeSummary['total'] }} permohonan).</p>
                            <div class="table-scroll" style="margin-top: 10px;">
                                <table>
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Tanggal</th>
                                            <th scope="col">Desa</th>
                                            <th scope="col">DNS</th>
                                            <th scope="col">Status DNS</th>
                                            <th scope="col">Tanggal Expired</th>
                                            <th scope="col">Jenis Layanan</th>
                                            <th scope="col">Status Layanan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($allTimeSummary['rekap'] as $row)
                                            @php
                                                $allDnsExpired = strpos($row['dns_status'], 'Expired') === 0 || strpos($row['dns_status'], 'Suspend') === 0;
                                                $allDnsPillClass = $row['dns_needs_attention'] || $row['dns_status'] === 'Pending'
                                                    ? 'soon'
                                                    : ($allDnsExpired ? 'expired' : ($row['dns_status'] === 'Aktif' ? '' : 'unknown'));
                                            @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $row['date'] }}</td>
                                                <td>{{ $row['village'] }}</td>
                                                <td>{{ $row['dns'] }}</td>
                                                <td><span class="status-pill {{ $allDnsPillClass }}">{{ $row['dns_status'] }}</span></td>
                                                <td>{{ $row['dns_expires_at'] }}</td>
                                                <td>{{ $row['service'] }}</td>
                                                <td><span class="status-pill {{ $row['status_class'] }}">{{ $row['status'] }}</span></td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="8" class="empty-note">Belum ada pengajuan layanan yang tersimpan.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </section>
                </div>
            </section>
        </main>
    </div>

    <script data-page-script>
        (() => {
            const tabs = Array.from(document.querySelectorAll('[role="tab"]'));
            const panels = Array.from(document.querySelectorAll('[role="tabpanel"]'));
            const periodControl = document.getElementById('report-period');
            const donut = document.getElementById('status-donut');
            const periodData = @json($periodData);

            const selectTab = (tab, moveFocus) => {
                tabs.forEach((item) => {
                    const selected = item === tab;
                    item.setAttribute('aria-selected', String(selected));
                    item.tabIndex = selected ? 0 : -1;
                });
                panels.forEach((panel) => {
                    panel.hidden = panel.id !== tab.getAttribute('aria-controls');
                });
                if (moveFocus) tab.focus();
            };

            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => selectTab(tab, false));
                tab.addEventListener('keydown', (event) => {
                    let nextIndex = index;
                    if (event.key === 'ArrowRight') nextIndex = (index + 1) % tabs.length;
                    else if (event.key === 'ArrowLeft') nextIndex = (index - 1 + tabs.length) % tabs.length;
                    else if (event.key === 'Home') nextIndex = 0;
                    else if (event.key === 'End') nextIndex = tabs.length - 1;
                    else return;
                    event.preventDefault();
                    selectTab(tabs[nextIndex], true);
                });
            });

            const updatePeriod = () => {
                const selectedKey = periodControl.value;
                const data = periodData[selectedKey];
                const [approved, processing, rejected] = data.status;
                const donutCirc = 2 * Math.PI * 60;
                const approvedLen = +(approved * donutCirc / 100).toFixed(2);
                const processingLen = +(processing * donutCirc / 100).toFixed(2);
                const rejectedLen = +(rejected * donutCirc / 100).toFixed(2);
                const segApproved = document.getElementById('donut-seg-approved');
                const segProcessing = document.getElementById('donut-seg-processing');
                const segRejected = document.getElementById('donut-seg-rejected');
                if (segApproved && segProcessing && segRejected) {
                    segApproved.setAttribute('stroke-dasharray', `${approvedLen} ${donutCirc}`);
                    segApproved.setAttribute('stroke-dashoffset', '0');
                    segProcessing.setAttribute('stroke-dasharray', `${processingLen} ${donutCirc}`);
                    segProcessing.setAttribute('stroke-dashoffset', String(-approvedLen));
                    segRejected.setAttribute('stroke-dasharray', `${rejectedLen} ${donutCirc}`);
                    segRejected.setAttribute('stroke-dashoffset', String(-(approvedLen + processingLen)));
                }
                donut.setAttribute('aria-label', `${approved} persen pengajuan disetujui`);
                document.getElementById('approved-total').textContent = `${approved}%`;
                document.getElementById('approved-percent').textContent = `${approved}%`;
                document.getElementById('processing-percent').textContent = `${processing}%`;
                document.getElementById('rejected-percent').textContent = `${rejected}%`;
                document.getElementById('overview-service-period-label').textContent = data.label;
                document.getElementById('overview-service-period-total').textContent = data.total;
                document.getElementById('period-range-label').textContent = `(${data.rangeLabel})`;
                document.getElementById('rekap-period-label').textContent = data.label;
                document.getElementById('print-period-label').textContent = `${data.label} (${data.rangeLabel})`;
                const exportExcel = document.getElementById('export-excel');
                if (exportExcel) {
                    exportExcel.href = `{{ route('admin.reports.export.excel') }}?period=${encodeURIComponent(selectedKey)}`;
                }
                const exportAllExcel = document.getElementById('export-all-excel');
                if (exportAllExcel) {
                    exportAllExcel.href = `{{ route('admin.reports.export.all.excel') }}?period=${encodeURIComponent(selectedKey)}`;
                }
                const serviceNames = ['Transfer domain', 'Pembuatan Domain', 'Perpanjangan Domain', 'Update NS', 'Permohonan SIDEKA-NG', 'Permohonan SID'];
                data.services.forEach((serviceCount, index) => {
                    const percent = data.total === 0 ? 0 : Math.round(serviceCount / data.total * 100);
                    document.getElementById(`overview-service-count-${index}`).textContent = serviceCount;
                    document.getElementById(`overview-service-fill-${index}`).setAttribute('width', String(percent * 2));
                    document.getElementById(`overview-service-track-${index}`).setAttribute(
                        'aria-label',
                        `${serviceNames[index]} ${percent} persen`
                    );
                });
                document.getElementById('dns-active-total').textContent = data.dns[0];
                document.getElementById('dns-expired-total').textContent = data.dns[1];
                document.getElementById('dns-suspend-total').textContent = data.dns[2];
                document.getElementById('dns-expiring-total').textContent = data.dns[3];

                const rekapBody = document.getElementById('rekap-table-body');
                if (rekapBody) {
                    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                    }[char]));
                    if (!data.rekap || data.rekap.length === 0) {
                        rekapBody.innerHTML = '<tr><td colspan="8" class="empty-note">Belum ada pengajuan layanan pada periode ini.</td></tr>';
                    } else {
                        rekapBody.innerHTML = data.rekap.map((row, index) => {
                            const expired = row.dns_status.indexOf('Expired') === 0 || row.dns_status.indexOf('Suspend') === 0;
                            const pillClass = (row.dns_needs_attention || row.dns_status === 'Pending')
                                ? 'soon'
                                : (expired ? 'expired' : (row.dns_status === 'Aktif' ? '' : 'unknown'));
                            return `<tr>
                                <td>${index + 1}</td>
                                <td>${escapeHtml(row.date)}</td>
                                <td>${escapeHtml(row.village)}</td>
                                <td>${escapeHtml(row.dns)}</td>
                                <td><span class="status-pill ${pillClass}">${escapeHtml(row.dns_status)}</span></td>
                                <td>${escapeHtml(row.dns_expires_at)}</td>
                                <td>${escapeHtml(row.service)}</td>
                                <td><span class="status-pill ${escapeHtml(row.status_class || 'processing')}">${escapeHtml(row.status)}</span></td>
                            </tr>`;
                        }).join('');
                    }
                }
            };

            periodControl.addEventListener('change', updatePeriod);
            updatePeriod();
            document.getElementById('export-report').addEventListener('click', () => window.print());
            document.getElementById('export-all-report').addEventListener('click', () => {
                const reportContent = document.getElementById('report-content');
                reportContent.classList.add('print-all');
                window.addEventListener('afterprint', () => reportContent.classList.remove('print-all'), { once: true });
                window.print();
            });
        })();
    </script>
</body>
</html>
