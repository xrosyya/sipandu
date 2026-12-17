<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Dashboard Desa {{ $villageName }} | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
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
            margin-bottom: 17px;
        }

        .breadcrumb {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #5d79a5;
            font-size: 13px;
            font-weight: 600;
        }

        .breadcrumb svg { width: 17px; height: 17px; color: #163d74; }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 9px;
        }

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

        .icon-button { width: 38px; }
        .icon-button svg { width: 17px; height: 17px; }

        .village-menu {
            gap: 8px;
            padding: 0 13px;
            font-size: 12px;
            font-weight: 700;
        }

        .village-menu svg { width: 14px; height: 14px; }

        .welcome-banner {
            position: relative;
            isolation: isolate;
            min-height: 126px;
            overflow: hidden;
            padding: 23px 24px;
            border: 1px solid rgba(255,255,255,.9);
            border-radius: 17px;
            background:
                radial-gradient(ellipse at 77% 5%, rgba(255,255,255,.65), transparent 40%),
                linear-gradient(110deg, #dceaff, #c8dcff 60%, #bad5ff);
            box-shadow: 0 7px 19px rgba(48, 86, 145, .07);
        }

        .welcome-banner h1 {
            position: relative;
            z-index: 1;
            margin: 0 0 7px;
            color: #132f59;
            font-size: clamp(20px, 2vw, 25px);
            font-weight: 780;
            letter-spacing: -.04em;
        }

        .welcome-banner p {
            position: relative;
            z-index: 1;
            max-width: 470px;
            margin: 0;
            color: #36567f;
            font-size: 13px;
            line-height: 1.45;
        }

        .village-art {
            position: absolute;
            z-index: 0;
            right: 0;
            bottom: 0;
            width: min(58%, 560px);
            height: 100%;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-top: 16px;
        }

        .stat-card {
            display: flex;
            min-height: 92px;
            align-items: center;
            gap: 13px;
            padding: 13px 15px;
            border: 1px solid rgba(255,255,255,.96);
            border-radius: 15px;
            background: rgba(255,255,255,.83);
            box-shadow: 0 5px 16px rgba(47, 86, 148, .06);
        }

        .stat-icon {
            display: grid;
            width: 54px;
            height: 54px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 50%;
        }

        .stat-icon svg { width: 26px; height: 26px; }
        .stat-icon.blue { color: #3478ed; background: #e6efff; }
        .stat-icon.orange { color: #f0a018; background: #fff1d2; }
        .stat-icon.green { color: #2da467; background: #dff4e7; }
        .stat-icon.red { color: #ee5969; background: #ffe4e8; }

        .stat-label {
            display: block;
            margin-bottom: 2px;
            color: #5b6d88;
            font-size: 12px;
            font-weight: 570;
            white-space: nowrap;
        }

        .stat-value {
            display: block;
            color: #132d54;
            font-size: 23px;
            font-weight: 780;
            line-height: 1.1;
        }

        .content-actions { margin: 19px 0 17px; }

        .primary-action {
            display: inline-flex;
            min-height: 46px;
            align-items: center;
            gap: 10px;
            padding: 0 18px;
            border: 1px solid #2862cf;
            border-radius: 11px;
            color: #fff;
            background: linear-gradient(105deg, #205dbf, #286ddd);
            box-shadow: 0 5px 12px rgba(31, 91, 187, .17);
            font-size: 13px;
            font-weight: 700;
            transition: transform .16s ease, box-shadow .16s ease;
        }

        .primary-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 17px rgba(31, 91, 187, .22);
        }

        .primary-action svg { width: 18px; height: 18px; }

        .bottom-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(210px, 270px);
            align-items: stretch;
            gap: 16px;
        }

        .table-card {
            min-width: 0;
            padding: 17px 18px 19px;
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 16px;
            background: rgba(255,255,255,.83);
            box-shadow: 0 6px 18px rgba(47, 86, 148, .07);
        }

        .card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 13px;
        }

        .card-heading h2 {
            margin: 0;
            color: #17345e;
            font-size: 17px;
            font-weight: 750;
            letter-spacing: -.025em;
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

        .see-all svg { width: 15px; height: 15px; }

        .table-scroll {
            overflow-x: auto;
            border: 1px solid #e3eaf5;
            border-radius: 10px;
        }

        table {
            width: 100%;
            min-width: 500px;
            border-collapse: collapse;
            color: #314967;
            font-size: 12px;
            text-align: left;
        }

        th, td {
            padding: 11px 12px;
            border-right: 1px solid #e8edf5;
            border-bottom: 1px solid #e8edf5;
            white-space: nowrap;
        }

        th:last-child, td:last-child { border-right: 0; }
        tr:last-child td { border-bottom: 0; }
        th {
            color: #39506f;
            background: #f6f8fc;
            font-size: 11px;
            font-weight: 700;
        }

        th:last-child { color: #a45b35; }
        td:first-child { width: 42px; }
        .status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
        }

        .status.processing { color: #97610c; background: #ffedc5; }
        .status.complete { color: #237b4d; background: #d8f1e2; }

        .quote-card {
            position: relative;
            min-height: 239px;
            overflow: hidden;
            padding: 21px 19px;
            border: 1px solid rgba(255,255,255,.7);
            border-radius: 16px;
            color: #2059ac;
            background:
                radial-gradient(ellipse at 85% 13%, rgba(255,255,255,.78), transparent 43%),
                linear-gradient(155deg, #d9e8ff, #c2d8ff);
            box-shadow: 0 6px 18px rgba(47, 86, 148, .08);
        }

        .quote-mark {
            position: relative;
            z-index: 1;
            height: 26px;
            font-family: Georgia, serif;
            font-size: 45px;
            font-weight: 700;
            line-height: 1;
        }

        .quote-card blockquote {
            position: relative;
            z-index: 1;
            margin: 8px 0 0;
            color: #20549b;
            font-size: 17px;
            font-style: italic;
            font-weight: 690;
            line-height: 1.5;
        }

        .quote-card blockquote::after {
            display: block;
            width: 94px;
            height: 3px;
            margin-top: 11px;
            border-radius: 99px;
            content: "";
            background: #4383eb;
            transform: rotate(-8deg);
        }

        .skyline-art {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 45%;
            opacity: .63;
        }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .stats-grid { gap: 9px; }
            .stat-card { gap: 9px; padding: 12px 10px; }
            .stat-icon { width: 44px; height: 44px; }
            .stat-icon svg { width: 22px; height: 22px; }
            .stat-label { font-size: 10px; }
            .bottom-grid { grid-template-columns: minmax(0, 1fr) 220px; gap: 12px; }
        }

        @media (max-width: 760px) {
            .workspace { padding: 16px 14px 24px; }
            .topbar { margin-bottom: 13px; }
            .welcome-banner { min-height: 128px; padding: 20px 17px; }
            .welcome-banner p { max-width: 62%; font-size: 12px; }
            .village-art { width: 55%; }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; margin-top: 12px; }
            .stat-card { min-height: 75px; padding: 10px; }
            .stat-icon { width: 43px; height: 43px; }
            .stat-icon svg { width: 21px; height: 21px; }
            .stat-label { font-size: 10px; }
            .stat-value { font-size: 20px; }
            .content-actions { margin: 15px 0; }
            .bottom-grid { grid-template-columns: 1fr; gap: 12px; }
            .table-card { padding: 15px 13px; }
            .quote-card { min-height: 175px; }
            .skyline-art { height: 62%; }
        }

        @media (max-width: 420px) {
            .village-menu { gap: 5px; padding: 0 9px; font-size: 11px; }
            .welcome-banner h1 { font-size: 19px; }
            .welcome-banner p { max-width: 67%; font-size: 11px; }
            .stat-card { gap: 8px; padding: 9px 8px; }
            .stat-icon { width: 38px; height: 38px; }
            .stat-label { font-size: 9px; }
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
    <div class="app-shell" id="dashboard">
        @include('partials.sidebar', ['mode' => 'village', 'active' => 'dashboard'])

        <main class="workspace">
            <header class="topbar">
                <a class="breadcrumb" href="{{ route('dashboard') }}">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                    <span>Dashboard</span>
                </a>
                <div class="top-actions">
                    <a class="icon-button" href="{{ route('dashboard') }}" aria-label="Beranda dashboard">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 3 9 7.5h-2.25V20h-5.1v-5.3h-3.3V20h-5.1v-9.5H3L12 3Z"/></svg>
                    </a>
                    <button class="village-menu" type="button" aria-label="Desa {{ $villageName }}">
                        Desa {{ $villageName }}
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m7 10 5 5 5-5H7Z"/></svg>
                    </button>
                </div>
            </header>

            @if (session('status'))
                <p role="status" style="padding: 11px 14px; border: 1px solid #c8e8d5; border-radius: 9px; color: #246340; background: #ecf8f0;">
                    {{ session('status') }}
                </p>
            @endif

            <section class="welcome-banner" aria-labelledby="welcome-title">
                <h1 id="welcome-title">Halo, Desa {{ $villageName }}!</h1>
                <p>Semoga pelayanan kami dapat membantu kebutuhan desa Anda.</p>
                <svg class="village-art" viewBox="0 0 640 160" preserveAspectRatio="xMidYMax slice" role="img" aria-label="Ilustrasi desa di antara pegunungan">
                    <defs>
                        <linearGradient id="banner-sky" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#c5ddff"/><stop offset="1" stop-color="#e8f2ff"/></linearGradient>
                        <linearGradient id="banner-hill" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#80c58c"/><stop offset="1" stop-color="#36976b"/></linearGradient>
                    </defs>
                    <path d="M0 114 91 61l52 35 103-73 78 65 93-57 63 45 67-47 93 66v65H0Z" fill="#9bb9e7" opacity=".55"/>
                    <path d="m55 112 74-46 37 25 84-74 55 47 64-46 53 53 62-44 62 44 54-37v71H55Z" fill="#76a8da" opacity=".62"/>
                    <path d="m223 74 27-57 39 48-18-8-15 9-14-12-10 11Z" fill="#eaf4ff" opacity=".9"/>
                    <path d="M0 120q130-36 254-11t386-17v68H0Z" fill="url(#banner-hill)"/>
                    <path d="M0 137q170-31 317-9t323-15v47H0Z" fill="#4aab72"/>
                    <g stroke="#74899b" stroke-width="3">
                        <path d="M318 119V87h55v39m13-3V77h66v53"/>
                        <path d="m310 89 35-25 34 25m3-11 32-27 37 27"/>
                    </g>
                    <g fill="#f9faf3" stroke="#8ca1a5" stroke-width="2">
                        <path d="M316 88h59v39h-59zM379 79h70v49h-70z"/>
                    </g>
                    <g fill="#d36552">
                        <path d="m307 89 38-28 39 28-5 6-34-23-33 23Zm64-11 39-33 46 33-5 7-41-29-34 29Z"/>
                    </g>
                    <g fill="#6ba6c1">
                        <path d="M326 99h10v13h-10zm20 0h10v13h-10zm43-6h11v14h-11zm21 0h11v14h-11zm21 0h11v14h-11z"/>
                    </g>
                    <path d="M532 125V55h10v70zm-7-69h24l-12-16Z" fill="#866e58"/>
                    <path d="M521 57h31l-4 6h-23Zm3-8h25l-4 6h-17Zm4-8h17l-3 6h-11Z" fill="#b68e59"/>
                    <path d="M536 27h3v14h-3zm1-12 5 13h-10Z" fill="#8a6c45"/>
                    <g fill="#368454">
                        <circle cx="295" cy="114" r="13"/><circle cx="305" cy="104" r="12"/>
                        <circle cx="467" cy="111" r="13"/><circle cx="478" cy="100" r="14"/>
                        <circle cx="588" cy="112" r="14"/><circle cx="600" cy="100" r="15"/>
                    </g>
                    <g fill="#9ed187">
                        <circle cx="296" cy="111" r="6"/><circle cx="470" cy="108" r="6"/><circle cx="591" cy="109" r="7"/>
                    </g>
                </svg>
            </section>

            <section class="stats-grid" aria-label="Ringkasan pengajuan">
                @foreach ($stats as $stat)
                    <article class="stat-card">
                        <span class="stat-icon {{ $stat['tone'] }}">
                            @if ($stat['icon'] === 'send')
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.7 2.3 2.8 10.1c-1.3.5-1.2 2.4.2 2.8l7.2 2.2 2.2 7.2c.4 1.4 2.3 1.5 2.8.2l7.8-18.9c.4-.9-.4-1.7-1.3-1.3ZM11.3 13 5 11.1l12.1-5L11.3 13Zm2.6 6.1L12 12.8l6.9-5.8-5 12.1Z"/></svg>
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

            <div class="content-actions" id="ajukan-layanan">
                <a class="primary-action" href="{{ route('applications.create') }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                    Ajukan Layanan
                </a>
            </div>

            <section class="bottom-grid">
                <article class="table-card" id="pengajuan-terbaru">
                    <div class="card-heading">
                        <h2>Pengajuan Terbaru</h2>
                        <a class="see-all" href="{{ route('applications.index') }}">
                            Lihat Semua
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                        </a>
                    </div>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Tanggal Pengajuan</th>
                                    <th scope="col">Jenis Layanan</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($recentApplications as $index => $application)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $application['date'] }}</td>
                                        <td>{{ $application['service'] }}</td>
                                        <td>
                                            <span class="status {{ in_array($application['status'], ['Menunggu', 'Diproses'], true) ? 'processing' : ($application['status'] === 'Ditolak' ? 'rejected' : 'complete') }}">
                                                {{ $application['status'] }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </article>

                <aside class="quote-card" aria-label="Pesan pelayanan">
                    <div class="quote-mark" aria-hidden="true">“</div>
                    <blockquote>Pelayanan cepat,<br>untuk desa lebih maju</blockquote>
                    <svg class="skyline-art" viewBox="0 0 300 130" preserveAspectRatio="xMidYMax slice" aria-hidden="true">
                        <g fill="#75a0e3" opacity=".62">
                            <path d="M0 125h300v5H0zM14 125V79h28v46zm5-54h18v10H19zm-1 17h20v7H18zm6 7h5v8h-5zm9 0h5v8h-5zm-9 14h5v8h-5zm9 0h5v8h-5zM61 125V92h47v33zm5-42h37v8H66zm-2-8h41v6H64zm15-16h10v16H79zm-4 42h7v11h-7zm14 0h7v11h-7zM125 125V63h31v62zm5-44h21v7h-21zm2 14h5v8h-5zm10 0h5v8h-5zm-10 13h5v8h-5zm10 0h5v8h-5zM177 125V91h46v34zm5-42h36v8h-36zm-2-8h40v6h-40zm15-16h10v16h-10zm-4 42h7v11h-7zm14 0h7v11h-7zM244 125V57h34v68zm5-50h24v7h-24zm2 14h5v8h-5zm12 0h5v8h-5zm-12 14h5v8h-5zm12 0h5v8h-5z"/>
                        </g>
                        <path d="M230 125V42h5v83zm-5-79h15l-7-12Z" fill="#5276b2" opacity=".7"/>
                    </svg>
                </aside>
            </section>
        </main>
    </div>
</body>
</html>
