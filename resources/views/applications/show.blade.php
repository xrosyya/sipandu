<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Detail Pengajuan Layanan | SIPANDU</title>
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

        .page-heading { margin: 0 0 17px; }
        .page-heading h1 {
            margin: 0 0 4px;
            color: #142f59;
            font-size: clamp(20px, 2vw, 25px);
            font-weight: 780;
            letter-spacing: -.04em;
        }

        .page-heading p { margin: 0; color: #7185a3; font-size: 12px; }
        .page-heading .separator { padding: 0 4px; color: #91a6c4; }

        .detail-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.18fr) minmax(280px, .82fr);
            align-items: start;
            gap: 15px;
        }

        .card {
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 16px;
            background: rgba(255,255,255,.84);
            box-shadow: 0 7px 20px rgba(47, 86, 148, .07);
        }

        .information-card { padding: 16px 19px 19px; }
        .back-link {
            display: inline-flex;
            min-height: 30px;
            align-items: center;
            gap: 6px;
            margin-bottom: 13px;
            padding: 0 10px;
            border: 1px solid #dfe8f4;
            border-radius: 8px;
            color: #577394;
            background: #fff;
            font-size: 11px;
            font-weight: 650;
        }

        .back-link:hover { background: #f5f8ff; }
        .back-link svg { width: 14px; height: 14px; }

        .card-title {
            margin: 0 0 12px;
            color: #17345e;
            font-size: 16px;
            font-weight: 760;
            letter-spacing: -.025em;
        }

        .information-list {
            display: grid;
            gap: 0;
            margin: 0;
        }

        .information-row {
            display: grid;
            grid-template-columns: minmax(120px, .78fr) minmax(0, 1.55fr);
            gap: 8px;
            padding: 8px 0;
            border-bottom: 1px solid #edf1f7;
            font-size: 12px;
            line-height: 1.4;
        }

        .information-row:last-child { border-bottom: 0; }
        .information-row dt { display: flex; justify-content: space-between; gap: 6px; color: #536b8e; font-weight: 600; }
        .information-row dt::after { color: #9aabc1; content: ":"; }
        .information-row dd { min-width: 0; margin: 0; color: #203c63; font-weight: 650; overflow-wrap: anywhere; }
        .reference-id { color: #245caa; font-weight: 750; }

        .document-unavailable {
            color: #7b8da8;
            font-size: 11px;
            font-weight: 500;
        }

        .right-column { display: grid; gap: 13px; }
        .status-card { padding: 17px 18px 14px; }
        .timeline { margin: 0; padding: 0; list-style: none; }

        .timeline-item {
            position: relative;
            display: grid;
            grid-template-columns: 28px minmax(0, 1fr);
            gap: 11px;
            min-height: 51px;
        }

        .timeline-item:not(:last-child)::after {
            position: absolute;
            top: 26px;
            bottom: -1px;
            left: 12px;
            width: 2px;
            content: "";
            background: #dce5f2;
        }

        .timeline-item.done:not(:last-child)::after { background: #9ec5ff; }

        .timeline-icon {
            z-index: 1;
            display: grid;
            width: 25px;
            height: 25px;
            place-items: center;
            border: 2px solid #d7e2f1;
            border-radius: 50%;
            color: #8093ad;
            background: #f4f7fc;
            font-size: 12px;
            font-weight: 800;
        }

        .timeline-item:first-child .timeline-icon { border-color: #3d82ed; color: #fff; background: #3d82ed; }
        .timeline-item:nth-child(2) .timeline-icon { border-color: #ffbf50; color: #fff; background: #ffbf50; }
        .timeline-item:last-child.done .timeline-icon { border-color: #45ac77; color: #fff; background: #45ac77; }
        .timeline-item:last-child.rejected .timeline-icon { border-color: #ed6474; color: #fff; background: #ed6474; }

        .timeline-copy { padding: 1px 0 12px; }
        .timeline-copy strong {
            display: block;
            margin-bottom: 2px;
            color: #203c63;
            font-size: 12px;
            font-weight: 740;
        }

        .timeline-copy time { display: block; color: #7185a3; font-size: 10px; }
        .timeline-item.pending .timeline-copy strong { color: #97610c; }
        .timeline-item.pending .timeline-copy time { color: #a77925; }
        .timeline-item:last-child.done .timeline-copy strong { color: #237b4d; }
        .timeline-item:last-child.rejected .timeline-copy strong { color: #b63748; }

        .admin-note { padding: 14px 16px; }
        .admin-note h2 {
            margin: 0 0 9px;
            color: #17345e;
            font-size: 13px;
            font-weight: 750;
        }

        .admin-note p {
            margin: 0;
            padding: 10px 11px;
            border: 1px solid #e6edf7;
            border-radius: 8px;
            color: #536b8e;
            background: rgba(255,255,255,.68);
            font-size: 11px;
            line-height: 1.45;
        }

        .admin-form {
            display: grid;
            gap: 12px;
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid #e8edf5;
        }

        .admin-field { display: grid; gap: 6px; }

        .admin-field label {
            color: #203c63;
            font-size: 11px;
            font-weight: 700;
        }

        .admin-control {
            display: block;
            width: 100%;
            min-height: 39px;
            padding: 9px 11px;
            border: 1px solid #d5e0f0;
            border-radius: 9px;
            outline: 0;
            color: #203c63;
            background: rgba(255,255,255,.92);
            box-shadow: inset 0 1px 2px rgba(35, 72, 125, .025);
            font: inherit;
            font-size: 12px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .admin-control:focus {
            border-color: #5890ed;
            box-shadow: 0 0 0 3px rgba(66, 131, 237, .12);
        }

        select.admin-control {
            appearance: none;
            padding-right: 34px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23566f92' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m7 10 5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 15px;
            cursor: pointer;
        }

        textarea.admin-control {
            min-height: 82px;
            resize: vertical;
            line-height: 1.45;
        }

        .admin-form .form-error {
            margin: 0;
            padding: 9px 10px;
            border-color: #ffd5db;
            color: #b63748;
            background: #fff3f5;
        }

        .admin-submit {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border: 1px solid #2862cf;
            border-radius: 9px;
            color: #fff;
            background: linear-gradient(105deg, #205dbf, #286ddd);
            box-shadow: 0 5px 12px rgba(31, 91, 187, .17);
            font: inherit;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .admin-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 7px 15px rgba(31, 91, 187, .22);
        }

        .admin-submit:focus-visible {
            outline: 3px solid rgba(66, 131, 237, .24);
            outline-offset: 2px;
        }

        .locked-notice {
            display: grid;
            gap: 10px;
            margin-top: 12px;
            padding: 12px 13px;
            border: 1px solid #dce6f4;
            border-radius: 10px;
            background: #f5f8fe;
            color: #39506f;
            font-size: 12px;
            line-height: 1.5;
        }

        .locked-notice p {
            margin: 0;
            padding: 0;
            border: 0;
            background: none;
            color: inherit;
            font-size: 12px;
        }

        .reopen-link {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            padding: 0 14px;
            border: 1px solid #2862cf;
            border-radius: 9px;
            color: #fff;
            background: linear-gradient(105deg, #205dbf, #286ddd);
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
        }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .detail-grid { grid-template-columns: minmax(0, 1.1fr) minmax(260px, .9fr); gap: 12px; }
            .information-card { padding-right: 15px; padding-left: 15px; }
            .information-row { grid-template-columns: minmax(105px, .78fr) minmax(0, 1.55fr); gap: 6px; font-size: 11px; }
        }

        @media (min-width: 761px) and (max-height: 680px) {
            .workspace { padding-top: 13px; padding-bottom: 16px; }
            .topbar { margin-bottom: 7px; }
            .page-heading { margin-bottom: 10px; }
            .information-card { padding-top: 12px; padding-bottom: 13px; }
            .back-link { min-height: 27px; margin-bottom: 9px; }
            .card-title { margin-bottom: 8px; }
            .information-row { padding-top: 6px; padding-bottom: 6px; }
            .status-card { padding-top: 13px; padding-bottom: 10px; }
            .timeline-item { min-height: 45px; }
            .timeline-copy { padding-bottom: 8px; }
            .admin-note { padding-top: 11px; padding-bottom: 11px; }
        }

        @media (max-width: 760px) {
            .workspace { padding: 16px 14px 24px; }
            .topbar { margin-bottom: 13px; }
            .page-heading { margin-bottom: 13px; }
            .detail-grid { grid-template-columns: minmax(0, 1fr); gap: 12px; }
            .right-column { grid-template-columns: minmax(0, 1fr); }
        }

        @media (max-width: 420px) {
            .village-menu { gap: 5px; padding: 0 9px; font-size: 11px; }
            .breadcrumb { gap: 6px; font-size: 11px; }
            .top-actions { gap: 6px; }
            .information-card { padding-right: 14px; padding-left: 14px; }
            .information-row { grid-template-columns: minmax(105px, .8fr) minmax(0, 1.4fr); gap: 5px; font-size: 10px; }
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
                    <a href="{{ $adminMode ? route('admin.applications.index') : route('applications.index') }}">{{ $adminMode ? 'Pengajuan Layanan' : 'Riwayat Pengajuan' }}</a>
                    <span class="separator" aria-hidden="true">›</span>
                    <span class="current" aria-current="page">Detail</span>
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
                <h1 id="page-title">Detail Pengajuan Layanan</h1>
                <p>Pengajuan Layanan <span class="separator" aria-hidden="true">›</span> Detail</p>
            </section>

            <div class="detail-grid">
                <section class="card information-card" aria-labelledby="information-title">
                    <a class="back-link" href="{{ $adminMode ? route('admin.applications.index') : route('applications.index') }}">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                        Kembali
                    </a>
                    <h2 class="card-title" id="information-title">Informasi Pengajuan</h2>
                    <dl class="information-list">
                        <div class="information-row">
                            <dt>ID Pengajuan</dt>
                            <dd class="reference-id">{{ $reference }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Nama Desa</dt>
                            <dd>{{ $village }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>DNS</dt>
                            <dd>{{ $dns }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Status DNS</dt>
                            <dd>{{ $dnsStatus }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Tanggal Expired</dt>
                            <dd>{{ $dnsExpiresAt }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Kecamatan</dt>
                            <dd>{{ $district }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Jenis Layanan</dt>
                            <dd>{{ $service }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Tanggal Pengajuan</dt>
                            <dd>{{ $date }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Nama PIC</dt>
                            <dd>{{ $picName ?: '-' }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>No. HP PIC</dt>
                            <dd>{{ $picPhone ?: '-' }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Deskripsi Permohonan</dt>
                            <dd>{{ $reason ?: ($contactDescription ?: '-') }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Update Tanggal Expired</dt>
                            <dd>{{ $updateExpiry ? 'Ya' : 'Tidak' }}</dd>
                        </div>
                        <div class="information-row">
                            <dt>Dokumen</dt>
                            <dd>
                                @if ($documentPath)
                                    <a href="{{ route('applications.document', $application) }}">Unduh dokumen</a>
                                @else
                                    <span class="document-unavailable">Tidak ada dokumen pendukung.</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </section>

                <div class="right-column">
                    <section class="card status-card" aria-labelledby="status-title">
                        <h2 class="card-title" id="status-title">Status Pengajuan</h2>
                        @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                        <ol class="timeline">
                            @foreach ($timeline as $step)
                                <li class="timeline-item {{ $step['state'] }}">
                                    <span class="timeline-icon" aria-hidden="true">
                                        @if ($step['state'] === 'rejected')
                                            &times;
                                        @elseif ($step['state'] === 'pending')
                                            &bull;
                                        @else
                                            ✓
                                        @endif
                                    </span>
                                    <span class="timeline-copy">
                                        <strong>{{ $step['label'] }}</strong>
                                        <time>{{ $step['date'] }}</time>
                                    </span>
                                </li>
                            @endforeach
                        </ol>
                    </section>

                    <section class="card admin-note" aria-labelledby="note-title">
                        <h2 id="note-title">{{ $adminMode ? 'Keputusan Admin' : 'Catatan Admin' }}</h2>
                        <p>{{ $adminNote }}</p>
                        @if ($adminMode)
                            @if ($isLocked)
                                <div class="locked-notice" role="status">
                                    <p>Pengajuan yang berstatus <strong>{{ $status }}</strong> bersifat final dan tidak dapat diubah kembali. Silakan buka tiket baru apabila ingin mengajukan permohonan ulang.</p>
                                    <a class="reopen-link" href="{{ route('admin.applications.create', ['village_id' => $application->village_id, 'service' => $application->service]) }}">+ Buka Tiket Baru</a>
                                </div>
                                @if ($errors->any()) <p class="form-error" role="alert" style="margin-top: 10px;">{{ $errors->first() }}</p> @endif
                            @else
                                <form class="admin-form" method="POST" action="{{ route('admin.applications.update', $application) }}">
                                    @csrf
                                    @method('PATCH')
                                    <div class="admin-field">
                                        <label for="status">Keputusan Pengajuan</label>
                                        <select class="admin-control" id="status" name="status" required>
                                            @foreach (\App\Models\Application::statusesForService($service) as $applicationStatus)
                                                <option value="{{ $applicationStatus }}" {{ $status === $applicationStatus ? 'selected' : '' }}>{{ $applicationStatus }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="admin-field">
                                        <label for="admin_note">Catatan Admin <span>(opsional)</span></label>
                                        <textarea class="admin-control" id="admin_note" name="admin_note" rows="3" maxlength="5000" placeholder="Tuliskan catatan atau keterangan tindak lanjut layanan...">{{ $application->admin_note }}</textarea>
                                    </div>
                                    <div class="admin-field">
                                        <label style="display: flex; align-items: center; gap: 7px; font-weight: 600;">
                                            <input id="detail_update_expiry" name="update_expiry" type="checkbox" value="1" {{ old('update_expiry', $application->update_expiry) ? 'checked' : '' }}>
                                            <span>Apakah ada update tanggal expired?</span>
                                        </label>
                                        <input class="admin-control" id="detail_dns_expires_at" name="requested_dns_expires_at" type="date" value="{{ old('requested_dns_expires_at', optional($application->requested_dns_expires_at ?: $application->village->dns_expires_at)->format('Y-m-d')) }}">
                                        <p id="detail-expiry-rejected-note" style="display: none; margin: 4px 0 0; padding: 0; border: 0; background: none; color: #b63748; font-size: 10px;">Pembaruan tanggal expired tidak diterapkan karena pengajuan berstatus Ditolak.</p>
                                    </div>
                                    @if ($errors->any()) <p class="form-error" role="alert">{{ $errors->first() }}</p> @endif
                                    <button class="admin-submit" type="submit">Simpan Perubahan</button>
                                </form>
                            @endif
                        @endif
                    </section>
                </div>
            </div>
        </main>
    </div>
    @if ($adminMode)
        <script data-page-script>
            (function () {
                var statusSelect = document.getElementById('status');
                var updateCheckbox = document.getElementById('detail_update_expiry');
                var expiryInput = document.getElementById('detail_dns_expires_at');
                var rejectedNote = document.getElementById('detail-expiry-rejected-note');
                if (!statusSelect || !updateCheckbox || !expiryInput) return;

                function syncExpiryControls() {
                    var isRejected = statusSelect.value === 'Ditolak';
                    updateCheckbox.disabled = isRejected;
                    expiryInput.disabled = isRejected || !updateCheckbox.checked;
                    expiryInput.required = !isRejected && updateCheckbox.checked;
                    if (isRejected) {
                        updateCheckbox.checked = false;
                    }
                    if (rejectedNote) {
                        rejectedNote.style.display = isRejected ? 'block' : 'none';
                    }
                }

                statusSelect.addEventListener('change', syncExpiryControls);
                updateCheckbox.addEventListener('change', syncExpiryControls);
                syncExpiryControls();
            })();
        </script>
    @endif
</body>
</html>
