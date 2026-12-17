<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Laporan Pengajuan DNS Desa | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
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
            margin-bottom: 17px;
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

        .icon-button {         position: sticky;
        top: 0;
        align-self: start;
        height: 100vh;
        overflow-y: auto; width: 38px; }
        .icon-button svg { width: 17px; height: 17px; }
        .notification-dot {
            position: absolute;
            top: 8px;
            right: 9px;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #ef5572;
        }

        .village-menu { gap: 8px; padding: 0 13px; font-size: 12px; font-weight: 700; }
        .village-menu svg { width: 14px; height: 14px; }

        .page-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 14px;
            margin: 0 0 17px;
        }

        .page-heading h1 { margin: 0; color: #142c52; font-size: clamp(20px, 2vw, 26px); letter-spacing: -.035em; }
        .page-heading p { margin: 5px 0 0; color: #7185a3; font-size: 12px; }

        .print-button {
            display: inline-flex;
            min-height: 37px;
            align-items: center;
            gap: 8px;
            padding: 0 14px;
            border: 0;
            border-radius: 9px;
            color: #fff;
            background: linear-gradient(105deg, #205dbf, #286ddd);
            box-shadow: 0 5px 12px rgba(31, 91, 187, .17);
            cursor: pointer;
            font-size: 12px;
            font-weight: 700;
        }

        .print-button:hover { background: #1d59b6; }
        .print-button svg { width: 16px; height: 16px; }

        .report-layout {
            display: grid;
            grid-template-columns: minmax(225px, .74fr) minmax(0, 1.26fr);
            align-items: start;
            gap: 16px;
        }

        .side-cards { display: grid; gap: 13px; }

        .info-card {
            min-width: 0;
            overflow: hidden;
            border: 1px solid rgba(255,255,255,.97);
            border-radius: 15px;
            background: rgba(255,255,255,.88);
            box-shadow: 0 6px 18px rgba(47, 86, 148, .08);
        }

        .card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 14px 15px 11px;
            border-bottom: 1px solid #e8eef8;
        }

        .card-heading h2 {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0;
            color: #17345e;
            font-size: 15px;
            letter-spacing: -.025em;
        }

        .card-heading h2 svg { width: 18px; height: 18px; color: #2867cc; }
        .see-all { display: inline-flex; align-items: center; gap: 4px; color: #2867cc; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .see-all svg { width: 13px; height: 13px; }

        .notification-list { list-style: none; margin: 0; padding: 0 14px; }
        .notification-item { display: grid; grid-template-columns: 27px minmax(0,1fr); gap: 9px; padding: 11px 0; }
        .notification-item + .notification-item { border-top: 1px solid #edf1f7; }
        .notice-icon { display: grid; width: 26px; height: 26px; place-items: center; border-radius: 50%; }
        .notice-icon svg { width: 13px; height: 13px; }
        .notice-icon.processing { color: #8d792d; background: #f0f3f5; }
        .notice-icon.approved { color: #2da467; background: #e2f5e9; }
        .notification-item strong { display: block; color: #1d3558; font-size: 11px; line-height: 1.42; }
        .notification-item time { display: block; margin-top: 3px; color: #8393aa; font-size: 10px; }

        .profile-content { display: grid; grid-template-columns: 58px minmax(0,1fr); align-items: center; gap: 11px; padding: 14px; }
        .village-thumb { width: 58px; height: 58px; overflow: hidden; border: 1px solid #e2eaf5; border-radius: 10px; background: #e4f0ff; }
        .village-thumb svg { display: block; width: 100%; height: 100%; }
        .profile-details strong { display: block; color: #1d3558; font-size: 12px; }
        .profile-details span { display: block; margin-top: 4px; color: #617590; font-size: 10px; }
        .profile-actions { display: flex; justify-content: flex-end; padding: 0 14px 14px; }
        .edit-button {
            min-height: 31px;
            padding: 0 12px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            background: #2867cc;
            cursor: pointer;
            font-size: 10px;
            font-weight: 700;
        }

        .document-wrap { min-width: 0; }
        .document-page {
            position: relative;
            isolation: isolate;
            display: flex;
            min-height: 590px;
            flex-direction: column;
            overflow: hidden;
            padding: 25px clamp(18px, 3vw, 34px) 64px;
            border: 1px solid #dfe7f3;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(36, 76, 135, .12);
        }

        .document-content { position: relative; z-index: 1; }
        .document-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e7ecf4;
            text-align: center;
        }

        .county-emblem { width: 42px; height: 50px; flex: 0 0 auto; object-fit: contain; }
        .department-name { color: #16345f; font-size: 10px; font-weight: 800; line-height: 1.45; }
        .document-title { margin: 15px 0 3px; color: #18365f; font-size: 14px; font-weight: 800; text-align: center; }
        .document-period { margin: 0 0 16px; color: #294a75; font-size: 11px; font-weight: 650; text-align: center; }
        .document-table-wrap { overflow-x: auto; }
        .document-table { width: 100%; border-collapse: collapse; color: #2f4565; font-size: 10px; }
        .document-table th, .document-table td { padding: 7px 6px; border: 1px solid #aebbd0; text-align: center; white-space: nowrap; }
        .document-table th { color: #223f67; background: #f5f8fc; font-weight: 750; }
        .document-table td:nth-child(2), .document-table td:nth-child(3) { text-align: left; }
        .document-status { display: inline-block; padding: 3px 7px; border-radius: 10px; color: #28774d; background: #dff3e5; font-size: 9px; font-weight: 700; }
        .document-status.processing { color: #92610d; background: #ffedc5; }
        .signature { width: 190px; margin: 27px 0 0 auto; color: #344a68; font-size: 10px; line-height: 1.65; text-align: center; }
        .signature p { margin: 0; }
        .signature-space { height: 48px; }
        .signature-line { width: 110px; height: 1px; margin: 0 auto; background: #456184; }
        .document-wave { position: absolute; z-index: 0; right: 0; bottom: 0; left: 0; width: 100%; height: 72px; }

        .modal-backdrop {
            position: fixed;
            z-index: 5;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 16px;
            background: rgba(12, 31, 59, .48);
        }

        .modal-backdrop[hidden] { display: none; }
        .profile-modal { width: min(100%, 420px); padding: 22px; border-radius: 15px; background: #fff; box-shadow: 0 18px 50px rgba(11,31,60,.22); }
        .profile-modal h2 { margin: 0 0 6px; color: #17345e; font-size: 18px; }
        .profile-modal p { margin: 0 0 15px; color: #7185a3; font-size: 12px; line-height: 1.5; }
        .profile-modal label { display: block; margin: 12px 0 5px; color: #4b6383; font-size: 11px; font-weight: 700; }
        .profile-modal input { width: 100%; min-height: 39px; padding: 0 11px; border: 1px solid #dce6f4; border-radius: 8px; color: #29486f; font: inherit; font-size: 12px; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; }
        .modal-actions button { min-height: 35px; padding: 0 13px; border: 0; border-radius: 8px; cursor: pointer; font-size: 11px; font-weight: 700; }
        .cancel-button { color: #4b6383; background: #eef3fa; }
        .save-button { color: #fff; background: #2867cc; }
        :focus-visible { outline: 3px solid rgba(45,108,219,.45); outline-offset: 3px; }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .report-layout { grid-template-columns: minmax(200px, .72fr) minmax(0, 1.28fr); gap: 12px; }
            .document-page { min-height: 560px; padding-right: 18px; padding-left: 18px; }
            .document-table { font-size: 9px; }
            .document-table th, .document-table td { padding: 6px 4px; }
        }

        @media (max-width: 760px) {
            .workspace { padding: 15px 14px 22px; }
            .report-layout { grid-template-columns: minmax(0,1fr); }
            .side-cards { grid-template-columns: repeat(2, minmax(0,1fr)); align-items: start; }
            .document-page { width: min(100%, 620px); min-height: 600px; margin: 0 auto; }
        }

        @media (max-width: 520px) {
            .workspace { padding-right: 10px; padding-left: 10px; }
            .topbar { gap: 8px; }
            .page-heading { align-items: start; flex-direction: column; }
            .page-heading h1 { font-size: 21px; }
            .side-cards { grid-template-columns: minmax(0,1fr); }
            .document-page { min-height: 540px; padding: 19px 12px 60px; }
            .county-emblem { width: 35px; height: 43px; }
            .department-name { font-size: 8px; }
            .document-title { font-size: 12px; }
            .document-table { font-size: 8px; }
            .document-table th, .document-table td { padding: 6px 3px; }
            .document-status { padding: 3px 5px; font-size: 8px; }
            .signature { width: 150px; margin-top: 22px; }
        }

        @media print {
            :root, body, .app-shell { background: #fff !important; }
            .app-shell { display: block; min-height: 0; }
            .sidebar, .topbar, .page-heading, .side-cards, .print-button, .modal-backdrop { display: none !important; }
            .workspace { width: 100%; padding: 0; }
            .report-layout { display: block; }
            .document-page { width: 100%; min-height: 270mm; padding: 18mm 20mm 30mm; border: 0; border-radius: 0; box-shadow: none; }
            .document-title { font-size: 16px; }
            .document-period { font-size: 12px; }
            .document-table { font-size: 11px; }
            .document-table th, .document-table td { padding: 9px; }
            .document-status { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
            .document-wave { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        @include('partials.sidebar', ['mode' => 'village', 'active' => 'reports'])

        <main class="workspace">
            <header class="topbar">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}" aria-label="Kembali ke dashboard">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                    </a>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="separator" aria-hidden="true">›</span>
                    <span class="current" aria-current="page">Laporan</span>
                </nav>
                <div class="top-actions">
                    <a class="icon-button" href="{{ route('village.reports.index') }}#notifikasi" aria-label="Lihat notifikasi">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 22a2.3 2.3 0 0 0 2.2-1.7H9.8A2.3 2.3 0 0 0 12 22Zm7-5-1.7-2.1V10a5.3 5.3 0 0 0-4.3-5.2V4a1 1 0 0 0-2 0v.8A5.3 5.3 0 0 0 6.7 10v4.9L5 17v1h14v-1Zm-2.2-.8H7.2l1.1-1.3V10a3.7 3.7 0 1 1 7.4 0v4.9l1.1 1.3Z"/></svg>
                        <span class="notification-dot" aria-hidden="true"></span>
                    </a>
                    <span class="village-menu">
                        Desa {{ $villageName }}
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m7 10 5 5 5-5H7Z"/></svg>
                    </span>
                </div>
            </header>

            <section class="page-heading" aria-labelledby="page-title">
                <div>
                    <h1 id="page-title">Laporan Pengajuan</h1>
                    <p>Dashboard <span class="breadcrumb separator" aria-hidden="true">›</span> Laporan</p>
                    @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                </div>
                <button class="print-button" id="print-report" type="button">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9V3h12v6M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M6 14h12v7H6z"/></svg>
                    Cetak / Simpan PDF
                </button>
            </section>

            <div class="report-layout">
                <aside class="side-cards">
                    <section class="info-card" id="notifikasi" aria-labelledby="notification-title">
                        <div class="card-heading">
                            <h2 id="notification-title">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 22a2.3 2.3 0 0 0 2.2-1.7H9.8A2.3 2.3 0 0 0 12 22Zm7-5-1.7-2.1V10a5.3 5.3 0 0 0-4.3-5.2V4a1 1 0 0 0-2 0v.8A5.3 5.3 0 0 0 6.7 10v4.9L5 17v1h14v-1Z"/></svg>
                                Notifikasi
                            </h2>
                            <a class="see-all" href="{{ route('applications.index') }}">
                                Lihat Semua
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                            </a>
                        </div>
                        <ul class="notification-list">
                            @foreach ($notifications as $notification)
                                <li class="notification-item">
                                    <span class="notice-icon {{ $notification['tone'] }}" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="8"/><path d="M12 8v4m0 4h.01"/></svg>
                                    </span>
                                    <span>
                                        <strong>{{ $notification['message'] }}</strong>
                                        <time>{{ $notification['elapsed'] }}</time>
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <section class="info-card" id="profil-desa" aria-labelledby="profile-title">
                        <div class="card-heading">
                            <h2 id="profile-title">Profil Desa</h2>
                        </div>
                        <div class="profile-content">
                            <div class="village-thumb" role="img" aria-label="Ilustrasi Desa {{ $villageName }}">
                                <svg viewBox="0 0 80 80" aria-hidden="true">
                                    <rect width="80" height="80" fill="#d9edff"/>
                                    <path d="m0 43 23-25 16 21 15-15 26 25v31H0Z" fill="#82b5d8"/>
                                    <path d="m0 58 26-23 16 20 18-17 20 16v26H0Z" fill="#67aa7a"/>
                                    <path d="M9 49h62v31H9z" fill="#f7f4e8"/>
                                    <path d="m5 50 35-22 35 22H5Z" fill="#c76655"/>
                                    <path d="M34 59h12v21H34zM17 57h9v10h-9zm37 0h9v10h-9z" fill="#6ba6c1"/>
                                    <path d="M0 72q22-8 41 0t39-1v9H0Z" fill="#4a9d67"/>
                                </svg>
                            </div>
                            <div class="profile-details">
                                <strong id="profile-village">Desa {{ $villageName }}</strong>
                                <span id="profile-district">Kecamatan {{ $district }}</span>
                            </div>
                        </div>
                        <div class="profile-actions">
                            <button class="edit-button" id="edit-profile" type="button">Edit Profil</button>
                        </div>
                    </section>
                </aside>

                <section class="document-wrap" aria-label="Pratinjau laporan pengajuan">
                    <article class="document-page">
                        <div class="document-content">
                            <header class="document-header">
                                <img class="county-emblem" src="{{ asset('images/logo-banjarnegara.png') }}" alt="Lambang Kabupaten Banjarnegara">
                                <div class="department-name">DINAS KOMUNIKASI DAN INFORMATIKA<br>KABUPATEN BANJARNEGARA</div>
                            </header>
                            <h2 class="document-title">LAPORAN PENGAJUAN LAYANAN DNS DESA</h2>
                            <p class="document-period">Periode: {{ $reportPeriod }}</p>
                            <div class="document-table-wrap">
                                <table class="document-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Desa</th>
                                            <th scope="col">Jenis Layanan</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($reportRows as $index => $row)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>{{ $row['village'] }}</td>
                                                <td>{{ $row['service'] }}</td>
                                                <td><span class="document-status {{ $row['status'] === 'Diproses' ? 'processing' : '' }}">{{ $row['status'] }}</span></td>
                                                <td>{{ $row['date'] }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="signature">
                                <p>Banjarnegara, {{ $signedDate }}</p>
                                <p>Kepala Dinas,</p>
                                <div class="signature-space" aria-hidden="true"></div>
                                <div class="signature-line" aria-hidden="true"></div>
                            </div>
                        </div>
                        <svg class="document-wave" viewBox="0 0 640 100" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0 48c100 0 154 52 255 52H0Z" fill="#1d65c9"/>
                            <path d="M0 61c120 0 174 39 317 39H0Z" fill="#2f7de1"/>
                            <path d="M0 77c72 0 127 23 208 23H0Z" fill="#123d81"/>
                            <path d="M0 34c126 0 178 66 302 66H0Z" fill="#8bbaf3" opacity=".58"/>
                        </svg>
                    </article>
                </section>
            </div>
        </main>
    </div>

    <div class="modal-backdrop" id="profile-modal" data-page-overlay @if (!$errors->any()) hidden @endif>
        <form class="profile-modal" id="profile-form" method="POST" action="{{ route('village.profile.update') }}" aria-labelledby="profile-modal-title">
            @csrf
            <h2 id="profile-modal-title">Edit Profil Desa</h2>
            <p>Perbarui informasi profil Desa Anda.</p>
            <label for="profile-village-input">Nama Desa</label>
            <input id="profile-village-input" name="name" value="{{ old('name', $villageName) }}" required>
            <label for="profile-district-input">Kecamatan</label>
            <input id="profile-district-input" name="district" value="{{ old('district', $district) }}" required>
            @if ($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
            <div class="modal-actions">
                <button class="cancel-button" id="cancel-profile" type="button">Batal</button>
                <button class="save-button" type="submit">Simpan</button>
            </div>
        </form>
    </div>

    <script data-page-script>
        (() => {
            const modal = document.getElementById('profile-modal');
            const villageInput = document.getElementById('profile-village-input');
            const openButton = document.getElementById('edit-profile');
            const closeModal = () => {
                modal.hidden = true;
                openButton.focus();
            };

            document.getElementById('print-report').addEventListener('click', () => window.print());
            openButton.addEventListener('click', () => {
                modal.hidden = false;
                villageInput.focus();
            });
            document.getElementById('cancel-profile').addEventListener('click', closeModal);
            modal.addEventListener('click', (event) => {
                if (event.target === modal) closeModal();
            });
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.hidden) closeModal();
            }, window.__sipanduPageSignal ? { signal: window.__sipanduPageSignal } : undefined);
        })();
    </script>
</body>
</html>
