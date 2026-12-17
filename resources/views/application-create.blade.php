<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Ajukan Layanan DNS Desa | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
        button, input, select, textarea { font: inherit; }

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
            margin-bottom: 20px;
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

        .page-heading { margin: 0 0 16px; }
        .page-heading h1 {
            margin: 0 0 4px;
            color: #142f59;
            font-size: clamp(20px, 2vw, 25px);
            font-weight: 780;
            letter-spacing: -.04em;
        }

        .page-heading p {
            margin: 0;
            color: #7185a3;
            font-size: 12px;
        }

        .page-content {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(210px, 260px);
            align-items: stretch;
            gap: 16px;
        }

        .form-card {
            min-width: 0;
            padding: 21px clamp(18px, 2vw, 28px) 20px;
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 17px;
            background: rgba(255,255,255,.83);
            box-shadow: 0 7px 20px rgba(47, 86, 148, .07);
        }

        .stepper {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            margin: 0 7px 20px;
            padding: 0;
            list-style: none;
        }

        .step {
            position: relative;
            display: grid;
            justify-items: center;
            gap: 6px;
            color: #7d8da8;
            font-size: 11px;
            font-weight: 600;
            text-align: center;
        }

        .step:not(:last-child)::after {
            position: absolute;
            top: 14px;
            left: calc(50% + 17px);
            width: calc(100% - 34px);
            height: 2px;
            content: "";
            background: #d9e2f0;
        }

        .step-number {
            z-index: 1;
            display: grid;
            width: 29px;
            height: 29px;
            place-items: center;
            border: 2px solid #bdcce2;
            border-radius: 50%;
            color: #6b7f9f;
            background: #f7f9fd;
            font-size: 12px;
            font-weight: 750;
        }

        .step.active { color: #254f8f; }
        .step.active .step-number,
        .step.complete .step-number {
            border-color: #4283ed;
            color: #fff;
            background: #4283ed;
            box-shadow: 0 3px 8px rgba(66, 131, 237, .2);
        }

        .step.complete::after { background: #4283ed; }

        .form-title {
            margin: 0 0 15px;
            color: #17345e;
            font-size: 17px;
            font-weight: 760;
            letter-spacing: -.025em;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 16px;
        }

        .field { min-width: 0; }
        .field.full { grid-column: 1 / -1; }

        .field label {
            display: block;
            margin-bottom: 6px;
            color: #203c63;
            font-size: 11px;
            font-weight: 700;
        }

        .required { color: #e74e60; }

        .control {
            display: block;
            width: 100%;
            min-height: 39px;
            padding: 9px 11px;
            border: 1px solid #d5e0f0;
            border-radius: 9px;
            outline: 0;
            color: #203c63;
            background: rgba(255,255,255,.87);
            box-shadow: inset 0 1px 2px rgba(35, 72, 125, .025);
            font-size: 12px;
            transition: border-color .15s ease, box-shadow .15s ease;
        }

        .control::placeholder { color: #93a2b9; }
        .control:focus {
            border-color: #5890ed;
            box-shadow: 0 0 0 3px rgba(66, 131, 237, .12);
        }

        select.control {
            appearance: none;
            padding-right: 34px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23566f92' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m7 10 5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 15px;
        }

        textarea.control {
            min-height: 78px;
            resize: vertical;
            line-height: 1.45;
        }

        .upload-box {
            position: relative;
            display: grid;
            min-height: 68px;
            place-items: center;
            padding: 12px;
            border: 1px dashed #b9cceb;
            border-radius: 10px;
            color: #687e9f;
            background: #f5f8ff;
            cursor: pointer;
            text-align: center;
            transition: background .15s ease, border-color .15s ease;
        }

        .upload-box:hover { border-color: #6394e6; background: #eff5ff; }
        .upload-box:focus-within { outline: 3px solid rgba(66, 131, 237, .2); outline-offset: 2px; }
        .upload-box input {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            opacity: 0;
        }

        .upload-icon {
            width: 21px;
            height: 21px;
            margin-bottom: 4px;
            color: #4283ed;
        }

        .upload-title { color: #36567f; font-size: 11px; font-weight: 670; }
        .upload-hint { margin-top: 3px; color: #8594a9; font-size: 9px; }
        .upload-file { margin-top: 4px; color: #2867cc; font-size: 10px; font-weight: 650; }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 15px;
        }

        .button {
            display: inline-flex;
            min-height: 40px;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 16px;
            border: 1px solid #d3deef;
            border-radius: 10px;
            color: #31527f;
            background: rgba(255,255,255,.85);
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
        }

        .button:hover { background: #f5f8ff; }
        .button.primary {
            min-width: 125px;
            border-color: #2862cf;
            color: #fff;
            background: linear-gradient(105deg, #205dbf, #286ddd);
            box-shadow: 0 5px 12px rgba(31, 91, 187, .17);
        }

        .button.primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 17px rgba(31, 91, 187, .22);
        }

        .button svg { width: 16px; height: 16px; }
        .step-panel[hidden] { display: none; }
        .summary-list { display: grid; gap: 9px; margin: 0; }
        .summary-row {
            display: grid;
            grid-template-columns: minmax(110px, .7fr) minmax(0, 1.3fr);
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #e8edf5;
            font-size: 12px;
        }

        .summary-row dt { color: #7185a3; }
        .summary-row dd { margin: 0; color: #203c63; font-weight: 650; overflow-wrap: anywhere; }
        .form-notice {
            margin-top: 13px;
            padding: 10px 12px;
            border: 1px solid #f1d59b;
            border-radius: 9px;
            color: #795b20;
            background: #fff8e9;
            font-size: 11px;
            line-height: 1.45;
        }
        .form-notice[hidden] { display: none; }

        .info-panel {
            position: relative;
            display: flex;
            min-height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 25px 20px;
            border: 1px solid rgba(255,255,255,.76);
            border-radius: 17px;
            background:
                radial-gradient(ellipse at 70% 42%, rgba(255,255,255,.78), transparent 40%),
                linear-gradient(155deg, #e1edff, #d0e1ff 72%, #dceaff);
            text-align: center;
        }

        .info-panel::before,
        .info-panel::after {
            position: absolute;
            z-index: 0;
            width: 290px;
            height: 290px;
            border: 1px solid rgba(255,255,255,.65);
            border-radius: 46%;
            content: "";
            transform: rotate(38deg);
        }

        .info-panel::before { top: -190px; right: -170px; }
        .info-panel::after { bottom: -218px; left: -180px; }
        .device-art { position: relative; z-index: 1; width: min(100%, 240px); height: auto; }

        .info-panel p {
            position: relative;
            z-index: 1;
            max-width: 210px;
            margin: 12px 0 0;
            color: #2456a0;
            font-size: 17px;
            font-style: italic;
            font-weight: 720;
            line-height: 1.45;
        }

        .mobile-step-title { display: none; }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .page-content { grid-template-columns: minmax(0, 1fr) 215px; gap: 12px; }
            .form-card { padding-right: 18px; padding-left: 18px; }
            .info-panel { padding-right: 14px; padding-left: 14px; }
        }

        @media (min-width: 761px) and (max-height: 680px) {
            .workspace { padding-top: 10px; padding-bottom: 14px; }
            .topbar { margin-bottom: 8px; }
            .page-heading { margin-bottom: 8px; }
            .form-card { padding-top: 12px; padding-bottom: 12px; }
            .stepper { margin-bottom: 10px; }
            .step-number { width: 26px; height: 26px; }
            .step:not(:last-child)::after { top: 12px; }
            .form-title { margin-bottom: 8px; }
            .field-grid { row-gap: 6px; }
            .field label { margin-bottom: 4px; }
            .control { min-height: 33px; padding-top: 6px; padding-bottom: 6px; }
            textarea.control { min-height: 54px; }
            .upload-box { min-height: 54px; padding-top: 7px; padding-bottom: 7px; }
            .form-actions { margin-top: 8px; }
            .button { min-height: 34px; }
        }

        @media (max-width: 760px) {
            .workspace { padding: 16px 14px 24px; }
            .topbar { margin-bottom: 15px; }
            .page-heading { margin-bottom: 13px; }
            .page-content { grid-template-columns: 1fr; }
            .info-panel { min-height: 205px; flex-direction: row; gap: 10px; padding: 15px 20px; }
            .device-art { width: min(48%, 190px); }
            .info-panel p { margin: 0; font-size: 16px; text-align: left; }
        }

        @media (max-width: 500px) {
            .village-menu { gap: 5px; padding: 0 9px; font-size: 11px; }
            .breadcrumb { gap: 6px; font-size: 11px; }
            .top-actions { gap: 6px; }
            .form-card { padding: 18px 14px; }
            .stepper { margin-right: 0; margin-left: 0; }
            .step { font-size: 10px; }
            .step:not(:last-child)::after { left: calc(50% + 15px); width: calc(100% - 30px); }
            .field-grid { grid-template-columns: 1fr; gap: 11px; }
            .field.full { grid-column: auto; }
            .info-panel { min-height: 175px; }
            .device-art { width: 44%; }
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
        @include('partials.sidebar', ['mode' => 'village', 'active' => 'create'])

        <main class="workspace">
            <header class="topbar">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}" aria-label="Kembali ke dashboard">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                    </a>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <span class="separator" aria-hidden="true">›</span>
                    <span class="current" aria-current="page">Ajukan Layanan</span>
                </nav>
                <div class="top-actions">
                    <a class="icon-button" href="{{ route('dashboard') }}" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 22a2.3 2.3 0 0 0 2.2-1.7H9.8A2.3 2.3 0 0 0 12 22Zm7-5-1.7-2.1V10a5.3 5.3 0 0 0-4.3-5.2V4a1 1 0 0 0-2 0v.8A5.3 5.3 0 0 0 6.7 10v4.9L5 17v1h14v-1Zm-2.2-.8H7.2l1.1-1.3V10a3.7 3.7 0 1 1 7.4 0v4.9l1.1 1.3Z"/></svg>
                        <span class="notification-dot" aria-hidden="true"></span>
                    </a>
                    <button class="village-menu" type="button" aria-label="Desa {{ $villageName }}">
                        Desa {{ $villageName }}
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m7 10 5 5 5-5H7Z"/></svg>
                    </button>
                </div>
            </header>

            <section class="page-heading" aria-labelledby="page-title">
                <h1 id="page-title">Ajukan Layanan DNS Desa</h1>
                <p>Lengkapi data pengajuan layanan desa Anda.</p>
            </section>

            <div class="page-content">
                <section class="form-card" aria-label="Formulir pengajuan layanan">
                    <ol class="stepper" aria-label="Tahapan pengajuan">
                        <li class="step active" data-step-indicator="1" aria-current="step">
                            <span class="step-number">1</span>
                            <span>Data Pengajuan</span>
                        </li>
                        <li class="step" data-step-indicator="2">
                            <span class="step-number">2</span>
                            <span>Konfirmasi</span>
                        </li>
                        <li class="step" data-step-indicator="3">
                            <span class="step-number">3</span>
                            <span>Selesai</span>
                        </li>
                    </ol>

                    <form id="application-form" method="POST" action="{{ route('applications.store') }}" enctype="multipart/form-data" novalidate>
                        @csrf
                        @if ($errors->any()) <p class="form-notice" role="alert">{{ $errors->first() }}</p> @endif
                        <div class="step-panel" data-step-panel="1">
                            <h2 class="form-title">Data Pengajuan</h2>
                            <div class="field-grid">
                                <div class="field">
                                    <label for="village">Nama Desa <span class="required">*</span></label>
                                    <input class="control" id="village" value="{{ $villageName }}" readonly>
                                </div>
                                <div class="field">
                                    <label for="district">Kecamatan <span class="required">*</span></label>
                                    <input class="control" id="district" value="{{ $district }}" readonly>
                                </div>
                                <div class="field full">
                                    <label for="service">Jenis Layanan <span class="required">*</span></label>
                                    <select class="control" id="service" name="service" required>
                                        <option value="">Pilih Jenis Layanan</option>
                                        @foreach ($services as $service)
                                            <option value="{{ $service }}" {{ old('service') === $service ? 'selected' : '' }}>{{ $service }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="field full">
                                    <label for="reason">Alasan Pengajuan <span class="required">*</span></label>
                                    <textarea class="control" id="reason" name="reason" placeholder="Jelaskan alasan pengajuan..." required>{{ old('reason') }}</textarea>
                                </div>
                                <div class="field full">
                                    <label for="document">Upload Dokumen Pendukung (jika ada)</label>
                                    <label class="upload-box" for="document">
                                        <input id="document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png">
                                        <svg class="upload-icon" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.4 10.1A7.5 7.5 0 0 0 4.7 8.5 5 5 0 0 0 5 18h4v-2H5a3 3 0 0 1-.2-6 1 1 0 0 0 .9-.8 5.5 5.5 0 0 1 10.9 1.1 1 1 0 0 0 1 1 2.4 2.4 0 0 1 .4 4.7V18a4.4 4.4 0 0 0 1.4-7.9ZM13 21v-6h3l-4-4-4 4h3v6h2Z"/></svg>
                                        <span class="upload-title">Klik untuk mengunggah file</span>
                                        <span class="upload-hint">PDF, JPG, atau PNG (maks. 2 MB)</span>
                                        <span class="upload-file" id="upload-file-name" aria-live="polite"></span>
                                    </label>
                                    <p class="upload-hint" id="upload-error" role="alert" hidden></p>
                                </div>
                            </div>
                            <div class="form-actions">
                                <a class="button" href="{{ route('dashboard') }}">Batal</a>
                                <button class="button primary" id="continue-button" type="button">
                                    Lanjutkan
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="step-panel" data-step-panel="2" hidden>
                            <h2 class="form-title">Konfirmasi Data</h2>
                            <p class="page-heading">Pastikan data pengajuan Anda sudah benar.</p>
                            <dl class="summary-list">
                                <div class="summary-row"><dt>Nama Desa</dt><dd data-summary="village"></dd></div>
                                <div class="summary-row"><dt>Kecamatan</dt><dd data-summary="district"></dd></div>
                                <div class="summary-row"><dt>Jenis Layanan</dt><dd data-summary="service"></dd></div>
                                <div class="summary-row"><dt>Alasan Pengajuan</dt><dd data-summary="reason"></dd></div>
                                <div class="summary-row"><dt>Dokumen</dt><dd data-summary="document">Tidak ada dokumen</dd></div>
                            </dl>
                            <div class="form-actions">
                                <button class="button" id="back-button" type="button">Kembali</button>
                                <button class="button primary" id="submit-button" type="submit">
                                    Konfirmasi Pengajuan
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                                </button>
                            </div>
                        </div>

                        <div class="step-panel" data-step-panel="3" hidden>
                            <h2 class="form-title">Pratinjau Selesai</h2>
                            <p class="page-heading">Pengajuan berhasil tersimpan.</p>
                            <p class="form-notice" id="submission-notice" role="status">
                                Pengajuan berhasil tersimpan.
                            </p>
                            <div class="form-actions">
                                <a class="button" href="{{ route('dashboard') }}">Kembali ke Dashboard</a>
                                <a class="button primary" href="{{ route('applications.index') }}">Lihat Riwayat Contoh</a>
                            </div>
                        </div>
                    </form>
                </section>

                <aside class="info-panel" aria-label="Informasi layanan">
                    <svg class="device-art" viewBox="0 0 280 250" role="img" aria-label="Ilustrasi laptop dan ponsel dengan koneksi internet">
                        <defs>
                            <linearGradient id="laptop-shell" x1="0" y1="0" x2="0" y2="1"><stop stop-color="#6e8fc6"/><stop offset="1" stop-color="#314f89"/></linearGradient>
                            <linearGradient id="screen-glow" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#f8fcff"/><stop offset="1" stop-color="#c5e0ff"/></linearGradient>
                            <linearGradient id="phone-shell" x1="0" y1="0" x2="1" y2="1"><stop stop-color="#5a79b2"/><stop offset="1" stop-color="#25467f"/></linearGradient>
                        </defs>
                        <path d="M191 34a69 69 0 0 1 61 36l-11 7a56 56 0 0 0-49-29V34Z" fill="#2c70df"/>
                        <path d="M191 57a45 45 0 0 1 39 23l-11 7a32 32 0 0 0-28-16V57Z" fill="#2c70df"/>
                        <path d="M191 79a22 22 0 0 1 17 9l-12 8a7 7 0 0 0-5-2V79Z" fill="#2c70df"/>
                        <circle cx="191" cy="106" r="7" fill="#2c70df"/>
                        <ellipse cx="136" cy="211" rx="120" ry="17" fill="#97b9ec" opacity=".42"/>
                        <path d="M43 91a8 8 0 0 1 8-7h121a8 8 0 0 1 8 8v78H43V91Z" fill="url(#laptop-shell)" stroke="#183e78" stroke-width="3"/>
                        <rect x="53" y="94" width="117" height="65" rx="3" fill="url(#screen-glow)"/>
                        <circle cx="111" cy="126" r="21" fill="none" stroke="#4489e9" stroke-width="3"/>
                        <path d="M90 126h42M111 105c7 7 10 14 10 21s-3 14-10 21m0-42c-7 7-10 14-10 21s3 14 10 21" fill="none" stroke="#4489e9" stroke-width="2"/>
                        <path d="M35 169h153l20 18a5 5 0 0 1-4 8H23a5 5 0 0 1-4-8l16-15Z" fill="url(#laptop-shell)" stroke="#294d85" stroke-width="2"/>
                        <path d="M92 174h40l8 7H83Z" fill="#a9c5ed"/>
                        <path d="M190 117a5 5 0 0 1 5-5h34a5 5 0 0 1 5 5v77h-44v-77Z" fill="url(#phone-shell)" stroke="#203f77" stroke-width="3"/>
                        <rect x="197" y="123" width="30" height="57" rx="3" fill="#bde2fa"/>
                        <circle cx="212" cy="188" r="2" fill="#cfe4ff"/>
                        <path d="M207 141h10m-5-5v10" stroke="#3485dd" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="212" cy="155" r="7" fill="#78b8e4" opacity=".8"/>
                        <path d="M205 168h14" stroke="#5d9bd0" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                    <p>Ajukan layanan<br>dengan mudah<br>dan cepat!</p>
                </aside>
            </div>
        </main>
    </div>
    <script data-page-script>
        (function () {
            var form = document.getElementById('application-form');
            var continueButton = document.getElementById('continue-button');
            var backButton = document.getElementById('back-button');
            var documentInput = document.getElementById('document');
            var uploadName = document.getElementById('upload-file-name');
            var uploadError = document.getElementById('upload-error');
            var currentStep = 1;

            function showStep(step) {
                currentStep = step;
                document.querySelectorAll('[data-step-panel]').forEach(function (panel) {
                    panel.hidden = Number(panel.getAttribute('data-step-panel')) !== step;
                });
                document.querySelectorAll('[data-step-indicator]').forEach(function (indicator) {
                    var indicatorStep = Number(indicator.getAttribute('data-step-indicator'));
                    indicator.classList.toggle('active', indicatorStep === step);
                    indicator.classList.toggle('complete', indicatorStep < step);
                    if (indicatorStep === step) {
                        indicator.setAttribute('aria-current', 'step');
                    } else {
                        indicator.removeAttribute('aria-current');
                    }
                });
            }

            documentInput.addEventListener('change', function () {
                uploadError.hidden = true;
                uploadError.textContent = '';
                uploadName.textContent = '';
                var file = documentInput.files[0];
                if (!file) return;
                if (file.size > 2 * 1024 * 1024) {
                    uploadError.textContent = 'Ukuran file maksimal 2 MB.';
                    uploadError.hidden = false;
                    documentInput.value = '';
                    return;
                }
                uploadName.textContent = file.name;
            });

            continueButton.addEventListener('click', function () {
                if (!form.reportValidity()) return;
                document.querySelector('[data-summary="village"]').textContent = document.getElementById('village').value;
                document.querySelector('[data-summary="district"]').textContent = document.getElementById('district').value;
                document.querySelector('[data-summary="service"]').textContent = document.getElementById('service').value;
                document.querySelector('[data-summary="reason"]').textContent = document.getElementById('reason').value;
                document.querySelector('[data-summary="document"]').textContent =
                    documentInput.files[0] ? documentInput.files[0].name : 'Tidak ada dokumen';
                showStep(2);
            });

            backButton.addEventListener('click', function () {
                showStep(1);
            });

            form.addEventListener('submit', function (event) {
                if (currentStep !== 2) event.preventDefault();
            });
        }());
    </script>
</body>
</html>
