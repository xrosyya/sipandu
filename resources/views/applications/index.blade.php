<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>{{ $adminMode ? 'Daftar Pengajuan Layanan' : 'Riwayat Pengajuan' }} | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
        button, input, select { font: inherit; }

        .workspace {
            width: min(100%, 1500px);
            margin: 0 auto;
            padding: 22px clamp(20px, 3vw, 42px) 28px;
        }

        .topbar {
            display: flex;
            min-height: 38px;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 15px;
        }

        .breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #5d79a5;
            font-size: 12px;
            font-weight: 600;
        }

        .breadcrumb svg { width: 17px; height: 17px; color: #163d74; }
        .breadcrumb .current { color: #2b5b9c; }
        .breadcrumb .separator { color: #91a6c4; }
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
            right: 9px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #ee5969;
        }

        .village-menu {
            gap: 8px;
            padding: 0 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .village-menu svg { width: 14px; height: 14px; }

        .page-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 14px; margin: 0 0 18px; }
        .page-heading h1 {
            margin: 0 0 4px;
            color: #142f59;
            font-size: clamp(20px, 2vw, 25px);
            font-weight: 780;
            letter-spacing: -.04em;
        }

        .page-heading p { margin: 0; color: #7185a3; font-size: 12px; }
        .new-application {
            display: inline-flex;
            min-height: 36px;
            align-items: center;
            padding: 0 13px;
            border: 1px solid #2862cf;
            border-radius: 9px;
            color: #fff;
            background: linear-gradient(105deg, #205dbf, #286ddd);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .history-card {
            padding: 18px 19px 16px;
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 16px;
            background: rgba(255,255,255,.82);
            box-shadow: 0 7px 20px rgba(47, 86, 148, .07);
        }

        .filter-row {
            display: grid;
            grid-template-columns: minmax(180px, .52fr) minmax(220px, 1fr) auto;
            align-items: center;
            gap: 12px;
            margin-bottom: 13px;
        }

        .search-submit {
            min-height: 39px;
            padding: 0 16px;
        }

        .filter-control {
            display: block;
            width: 100%;
            height: 39px;
            padding: 0 12px;
            border: 1px solid #d6e0ef;
            border-radius: 9px;
            outline: 0;
            color: #314967;
            background: rgba(255,255,255,.9);
            font-size: 12px;
        }

        .filter-control:focus {
            border-color: #5890ed;
            box-shadow: 0 0 0 3px rgba(66, 131, 237, .12);
        }

        select.filter-control {
            appearance: none;
            padding-right: 34px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23566f92' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m7 10 5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 15px;
        }

        .search-wrap { position: relative; }
        .search-wrap svg {
            position: absolute;
            top: 50%;
            left: 12px;
            width: 15px;
            height: 15px;
            color: #7185a3;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .search-wrap .filter-control { padding-left: 35px; }

        .table-scroll {
            overflow-x: auto;
            border: 1px solid #e1e9f4;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 720px;
            border-collapse: collapse;
            color: #314967;
            font-size: 12px;
            text-align: left;
        }

        th, td {
            padding: 10px 12px;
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

        td:first-child { width: 110px; }
        td:last-child { width: 86px; text-align: center; }

        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.processing { color: #97610c; background: #ffedc5; }
        .status.complete { color: #237b4d; background: #d8f1e2; }
        .status.rejected { color: #b63748; background: #ffe0e5; }
        .status.unknown { color: #627895; background: #edf2f8; }

        .detail-button {
            display: inline-flex;
            min-width: 57px;
            min-height: 28px;
            align-items: center;
            justify-content: center;
            padding: 0 11px;
            border: 0;
            border-radius: 20px;
            color: #2862bb;
            background: #e5eeff;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s ease;
        }

        .detail-button:hover { background: #d2e2ff; }
        .empty-row { padding: 25px; color: #7185a3; text-align: center; }

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
        }

        .page-button {
            display: grid;
            width: 29px;
            height: 29px;
            place-items: center;
            border: 1px solid #d8e2f0;
            border-radius: 7px;
            color: #6680a5;
            background: #fff;
            font-size: 12px;
        }

        .page-button svg { width: 14px; height: 14px; }
        .page-button.current {
            border-color: #2868d4;
            color: #fff;
            background: #2868d4;
        }

        .page-button:disabled { opacity: .48; }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .history-card { padding-right: 15px; padding-left: 15px; }
            .filter-row { gap: 10px; }
        }

        @media (max-width: 760px) {
            .workspace { min-width: 0; padding: 16px 14px 24px; }
            .topbar { margin-bottom: 13px; }
            .page-heading { margin-bottom: 13px; }
            .page-heading { flex-wrap: wrap; align-items: flex-start; }
            .history-card { min-width: 0; padding: 15px 13px; }
            .filter-row { min-width: 0; grid-template-columns: minmax(0, 1fr); gap: 9px; }
            .table-scroll { width: 100%; min-width: 0; margin: 0 -1px; }
        }

        @media (max-width: 420px) {
            .village-menu { gap: 5px; padding: 0 9px; font-size: 11px; }
            .breadcrumb { gap: 6px; font-size: 11px; }
            .top-actions { gap: 6px; }
            .detail-item { grid-template-columns: 100px minmax(0, 1fr); }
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
    <div class="app-shell">
        @include('partials.sidebar', ['mode' => $adminMode ? 'admin' : 'village', 'active' => 'applications'])

        <main class="workspace">
            <header class="topbar">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ $adminMode ? route('admin.dashboard') : route('dashboard') }}" aria-label="Kembali ke dashboard">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                    </a>
                    <a href="{{ $adminMode ? route('admin.dashboard') : route('dashboard') }}">{{ $adminMode ? 'Admin Dashboard' : 'Dashboard' }}</a>
                    <span class="separator" aria-hidden="true">›</span>
                    <span class="current" aria-current="page">{{ $adminMode ? 'Pengajuan Layanan' : 'Riwayat Pengajuan' }}</span>
                </nav>
                <div class="top-actions">
                    <a class="icon-button" href="{{ $adminMode ? route('admin.dashboard') : route('village.reports.index') . '#notifikasi' }}" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 22a2.3 2.3 0 0 0 2.2-1.7H9.8A2.3 2.3 0 0 0 12 22Zm7-5-1.7-2.1V10a5.3 5.3 0 0 0-4.3-5.2V4a1 1 0 0 0-2 0v.8A5.3 5.3 0 0 0 6.7 10v4.9L5 17v1h14v-1Zm-2.2-.8H7.2l1.1-1.3V10a3.7 3.7 0 1 1 7.4 0v4.9l1.1 1.3Z"/></svg>
                        @if (!empty($dnsAttentionCount))<span class="notification-dot" aria-hidden="true"></span>@endif
                    </a>
                    <span class="village-menu">
                        {{ $adminMode ? 'Admin Kominfo' : 'Desa ' . $villageName }}
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m7 10 5 5 5-5H7Z"/></svg>
                    </span>
                </div>
            </header>

            <section class="page-heading" aria-labelledby="page-title">
                <div>
                    <h1 id="page-title">{{ $adminMode ? 'Rekap Layanan Desa' : 'Riwayat Pengajuan' }}</h1>
                    <p>{{ $adminMode ? 'Daftar riwayat dan rekapitulasi permohonan layanan DNS desa.' : 'Dashboard' }}</p>
                </div>
                @if ($adminMode)
                    <a class="new-application" href="{{ route('admin.applications.create') }}">+ Catat Permintaan</a>
                @endif
            </section>

            <section class="history-card" aria-label="Daftar riwayat pengajuan">
                <form class="filter-row" method="GET" action="{{ route('applications.index') }}">
                    <select class="filter-control" id="status-filter" name="status" aria-label="Filter berdasarkan status">
                        <option value="">Semua Status</option>
                        <option value="Menunggu kelengkapan dokumen dari Desa" {{ request('status') === 'Menunggu kelengkapan dokumen dari Desa' ? 'selected' : '' }}>Menunggu dokumen Desa</option>
                        <option value="Menunggu persetujuan dari Komdigi/Pandi" {{ request('status') === 'Menunggu persetujuan dari Komdigi/Pandi' ? 'selected' : '' }}>Menunggu Komdigi/Pandi</option>
                        <option value="Pemrosesan verifikasi Dokumen" {{ request('status') === 'Pemrosesan verifikasi Dokumen' ? 'selected' : '' }}>Verifikasi dokumen</option>
                        <option value="Menunggu pembayaran" {{ request('status') === 'Menunggu pembayaran' ? 'selected' : '' }}>Menunggu pembayaran</option>
                        <option value="Selesai" {{ request('status') === 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="Ditolak" {{ request('status') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <label class="search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                        <input class="filter-control" id="search-input" name="search" value="{{ request('search') }}" type="search" placeholder="Cari pengajuan..." aria-label="Cari pengajuan">
                    </label>
                    <button class="detail-button search-submit" type="submit">Cari</button>
                </form>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Tanggal</th>
                                <th scope="col">DNS</th>
                                <th scope="col">Status DNS</th>
                                <th scope="col">Tanggal Expired</th>
                                <th scope="col">Jenis Layanan</th>
                                <th scope="col">Status Layanan</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="application-rows">
                            @foreach ($applications as $application)
                                @php
                                    $statusClass = [
                                        'Menunggu kelengkapan dokumen dari Desa' => 'processing',
                                        'Menunggu persetujuan dari Komdigi/Pandi' => 'processing',
                                        'Pemrosesan verifikasi Dokumen' => 'processing',
                                        'Menunggu pembayaran' => 'processing',
                                        'Selesai' => 'complete',
                                        'Ditolak' => 'rejected',
                                    ][$application['status']] ?? 'processing';

                                    $dnsStatus = $application['dns_status'];
                                    $dnsExpired = strpos($dnsStatus, 'Expired') === 0 || strpos($dnsStatus, 'Suspend') === 0;
                                    $dnsClass = $dnsExpired
                                        ? 'rejected'
                                        : ($dnsStatus === 'Pending' ? 'processing' : ($dnsStatus === 'Aktif' ? 'complete' : 'unknown'));

                                    $searchTokens = mb_strtolower(implode(' ', [
                                        $application['reference'],
                                        $application['village'],
                                        $application['dns'],
                                        $application['dns_status'],
                                        $application['service'],
                                        $application['status'],
                                        $application['pic_name'],
                                        $application['pic_phone'],
                                    ]), 'UTF-8');
                                @endphp
                                <tr data-status="{{ $application['status'] }}" data-search="{{ $searchTokens }}">
                                    <td>{{ $application['date'] }}</td>
                                    <td>{{ $application['dns'] }}</td>
                                    <td><span class="status {{ $dnsClass }}">{{ $dnsStatus }}</span></td>
                                    <td>{{ $application['dns_expires_at'] }}</td>
                                    <td>{{ $application['service'] }}</td>
                                    <td><span class="status {{ $statusClass }}">{{ $application['status'] }}</span></td>
                                    <td>
                                        <a class="detail-button" href="{{ route('applications.show', $application['number']) }}">Detail</a>
                                    </td>
                                </tr>
                            @endforeach
                            @if ($applications->isEmpty())
                                <tr><td class="empty-row" colspan="7">Belum ada data pengajuan layanan.</td></tr>
                            @endif
                            <tr class="empty-row" id="empty-state" hidden>
                                <td colspan="7">Tidak ada pengajuan yang cocok dengan pencarian.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{ $applications->links() }}
            </section>
        </main>
    </div>

    <script data-page-script>
        (function () {
            var statusFilter = document.getElementById('status-filter');
            var searchInput = document.getElementById('search-input');
            var rows = Array.prototype.slice.call(document.querySelectorAll('#application-rows tr[data-status]'));
            var emptyState = document.getElementById('empty-state');

            function filterRows() {
                var status = statusFilter.value;
                var query = searchInput.value.trim().toLocaleLowerCase('id');
                var visibleCount = 0;

                rows.forEach(function (row) {
                    var statusMatches = !status || row.getAttribute('data-status') === status;
                    var searchPool = (row.getAttribute('data-search') || row.textContent).toLocaleLowerCase('id');
                    var searchMatches = !query || searchPool.indexOf(query) !== -1;
                    var visible = statusMatches && searchMatches;
                    row.hidden = !visible;
                    if (visible) visibleCount += 1;
                });

                emptyState.hidden = visibleCount > 0;
            }

            statusFilter.addEventListener('change', filterRows);
            searchInput.addEventListener('input', filterRows);
        }());
    </script>
</body>
</html>
