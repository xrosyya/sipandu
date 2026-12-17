<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Master Data Desa | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
        button, input, select { font: inherit; }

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
        .page-heading { margin: 0 0 15px; }

        .page-heading h1 {
            margin: 0 0 4px;
            color: #142f59;
            font-size: clamp(20px, 2vw, 25px);
            font-weight: 780;
            letter-spacing: -.04em;
        }

        .page-heading p { margin: 0; color: #7185a3; font-size: 12px; }
        .page-heading .separator { padding: 0 4px; color: #91a6c4; }

        .data-card {
            min-width: 0;
            padding: 16px 17px 14px;
            border: 1px solid rgba(255,255,255,.98);
            border-radius: 16px;
            background: rgba(255,255,255,.83);
            box-shadow: 0 7px 20px rgba(47, 86, 148, .07);
        }

        .toolbar {
            display: grid;
            grid-template-columns: minmax(120px, .55fr) minmax(135px, .65fr) minmax(120px, .55fr) minmax(150px, 1fr) auto auto;
            gap: 9px;
            margin-bottom: 13px;
        }

        .filter-form { display: contents; }
        .control {
            display: block;
            width: 100%;
            height: 38px;
            padding: 0 11px;
            border: 1px solid #d6e0ef;
            border-radius: 9px;
            outline: 0;
            color: #314967;
            background: rgba(255,255,255,.9);
            font-size: 11px;
        }

        .control:focus {
            border-color: #5890ed;
            box-shadow: 0 0 0 3px rgba(66, 131, 237, .12);
        }

        select.control {
            appearance: none;
            padding-right: 32px;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23566f92' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m7 10 5 5 5-5'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 9px center;
            background-size: 14px;
        }

        .search-wrap { position: relative; }
        .search-wrap svg {
            position: absolute;
            top: 50%;
            left: 11px;
            width: 15px;
            height: 15px;
            color: #7185a3;
            transform: translateY(-50%);
            pointer-events: none;
        }

        .search-wrap .control { padding-left: 33px; }

        .add-button {
            display: inline-flex;
            min-height: 38px;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0 13px;
            border: 1px solid #2862cf;
            border-radius: 9px;
            color: #fff;
            background: linear-gradient(105deg, #205dbf, #286ddd);
            box-shadow: 0 4px 10px rgba(31, 91, 187, .15);
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .add-button:hover { transform: translateY(-1px); box-shadow: 0 7px 15px rgba(31, 91, 187, .2); }
        .add-button svg { width: 15px; height: 15px; }

        .table-scroll {
            min-width: 0;
            overflow-x: auto;
            border: 1px solid #e1e9f4;
            border-radius: 9px;
        }

        table {
            width: 100%;
            min-width: 680px;
            border-collapse: collapse;
            color: #314967;
            font-size: 10px;
            text-align: left;
        }

        th, td {
            padding: 9px 9px;
            border-right: 1px solid #e8edf5;
            border-bottom: 1px solid #e8edf5;
            white-space: nowrap;
        }

        th:last-child, td:last-child { border-right: 0; }
        tbody tr:last-child td { border-bottom: 0; }
        th {
            color: #39506f;
            background: #f6f8fc;
            font-size: 9px;
            font-weight: 700;
        }

        td:first-child { width: 34px; }
        td:nth-child(2) { min-width: 145px; }
        td:nth-child(3) { min-width: 112px; }
        td:nth-child(4) { min-width: 130px; }
        td:nth-child(5) { width: 92px; }
        td:nth-child(6) { min-width: 105px; }
        td:last-child { width: 68px; }

        .dns-name { color: #2c4e7a; font-weight: 600; }
        .status {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: 700;
        }

        .status.active { color: #237b4d; background: #d8f1e2; }
        .status.expired { color: #b63748; background: #ffe0e5; }
        .status.soon { color: #97610c; background: #ffedc5; }
        .status.unknown { color: #627895; background: #edf2f8; }

        .actions { display: flex; align-items: center; gap: 6px; }
        .action-button {
            display: grid;
            width: 24px;
            height: 24px;
            place-items: center;
            border: 0;
            border-radius: 6px;
            background: #eaf1ff;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }

        .action-button.edit { color: #2867cc; }
        .action-button.delete { color: #ec5362; background: #fff0f2; }
        .action-button:hover { filter: brightness(.96); }

        .empty-cell { padding: 24px; color: #7185a3; text-align: center; }
        .pagination { display: flex; align-items: center; gap: 6px; margin-top: 11px; }

        .page-button {
            display: grid;
            min-width: 27px;
            height: 27px;
            place-items: center;
            padding: 0 6px;
            border: 1px solid #d8e2f0;
            border-radius: 6px;
            color: #6680a5;
            background: #fff;
            font-size: 11px;
            cursor: pointer;
        }

        .page-button svg { width: 13px; height: 13px; }
        .page-button.current { border-color: #2868d4; color: #fff; background: #2868d4; }
        .page-button:disabled { opacity: .48; cursor: default; }

        .modal-backdrop {
            position: fixed;
            z-index: 10;
            inset: 0;
            display: grid;
            place-items: center;
            padding: 18px;
            background: rgba(15, 35, 67, .42);
            backdrop-filter: blur(3px);
        }

        .modal-backdrop[hidden] { display: none; }
        .modal-card {
            width: min(100%, 470px);
            padding: 22px;
            border: 1px solid rgba(255,255,255,.95);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 18px 55px rgba(22, 47, 86, .24);
        }

        .modal-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 17px;
        }

        .modal-heading h2 { margin: 0; color: #17345e; font-size: 18px; }
        .modal-close {
            display: grid;
            width: 31px;
            height: 31px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            color: #4b6282;
            background: #f0f4fb;
            font-size: 20px;
            cursor: pointer;
        }

        .modal-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .modal-field label { display: block; margin-bottom: 5px; color: #39506f; font-size: 11px; font-weight: 700; }
        .modal-field.full { grid-column: 1 / -1; }
        .demo-note { margin: 13px 0 0; color: #8493a8; font-size: 10px; }
        .modal-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 18px; }

        .modal-button {
            min-height: 36px;
            padding: 0 13px;
            border: 1px solid #d5dfed;
            border-radius: 8px;
            color: #456080;
            background: #fff;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
        }

        .modal-button.primary { border-color: #2862cf; color: #fff; background: #2868d4; }

        @media (max-width: 1080px) and (min-width: 761px) {
            .workspace { padding-right: 20px; padding-left: 20px; }
            .data-card { padding-right: 13px; padding-left: 13px; }
            .toolbar { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
        }

        @media (min-width: 761px) and (max-height: 680px) {
            .workspace { padding-top: 13px; padding-bottom: 16px; }
            .topbar { margin-bottom: 7px; }
            .page-heading { margin-bottom: 10px; }
            .data-card { padding-top: 12px; padding-bottom: 10px; }
            .toolbar { margin-bottom: 9px; }
            th, td { padding-top: 7px; padding-bottom: 7px; }
        }

        @media (max-width: 760px) {
            .workspace { padding: 16px 14px 24px; }
            .topbar { margin-bottom: 13px; }
            .page-heading { margin-bottom: 13px; }
            .data-card { min-width: 0; padding: 14px 12px; }
            .toolbar { grid-template-columns: minmax(0, 1fr) auto; gap: 8px; }
            #district-filter { grid-column: 1 / -1; }
            .table-scroll { width: 100%; }
        }

        @media (max-width: 420px) {
            .village-menu { gap: 5px; padding: 0 9px; font-size: 11px; }
            .breadcrumb { gap: 6px; font-size: 11px; }
            .top-actions { gap: 6px; }
            .modal-card { padding: 17px; }
            .modal-grid { grid-template-columns: 1fr; }
            .modal-field.full { grid-column: auto; }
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
        @include('partials.sidebar', ['mode' => 'admin', 'active' => 'villages'])

        <main class="workspace">
            <header class="topbar">
                <nav class="breadcrumb" aria-label="Breadcrumb">
                    <a href="{{ route('admin.dashboard') }}" aria-label="Kembali ke dashboard">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m10.8 5.2-6.8 6.8 6.8 6.8 1.4-1.4-4.4-4.4H21v-2H7.8l4.4-4.4-1.4-1.4Z"/></svg>
                    </a>
                    <a href="{{ route('admin.dashboard') }}">Master Data</a>
                    <span class="separator" aria-hidden="true">›</span>
                    <span class="current" aria-current="page">Master Desa</span>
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
                <h1 id="page-title">Master Data Desa</h1>
                <p>Master Data <span class="separator" aria-hidden="true">›</span> Master Desa</p>
            </section>

            <section class="data-card" aria-label="Daftar master data desa">
                @if (session('status')) <p role="status">{{ session('status') }}</p> @endif
                <div class="toolbar">
                    <form class="filter-form" method="GET" action="{{ route('admin.villages.index') }}">
                    <select class="control" id="district-filter" name="district" aria-label="Filter kecamatan">
                        <option value="">Semua Kecamatan</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district }}" {{ request('district') === $district ? 'selected' : '' }}>{{ $district }}</option>
                        @endforeach
                    </select>
                    <select class="control" id="dns-status-filter" name="dns_status" aria-label="Filter status DNS">
                        <option value="">Semua Status DNS</option>
                        <option value="aktif" {{ request('dns_status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="pending" {{ request('dns_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="nonaktif" {{ request('dns_status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        <option value="segera_expired" {{ request('dns_status') === 'segera_expired' ? 'selected' : '' }}>Aktif — Segera Expired (H-30)</option>
                        <option value="expired" {{ request('dns_status') === 'expired' ? 'selected' : '' }}>Expired H+1 s.d. H+34</option>
                        <option value="suspend" {{ request('dns_status') === 'suspend' ? 'selected' : '' }}>Suspend lebih dari H+34</option>
                    </select>
                    <select class="control" id="period-filter" name="period" aria-label="Filter periode expired">
                        <option value="">Semua Periode</option>
                        <option value="bulanan" {{ request('period') === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        <option value="6_bulanan" {{ request('period') === '6_bulanan' ? 'selected' : '' }}>6 Bulanan</option>
                        <option value="tahunan" {{ request('period') === 'tahunan' ? 'selected' : '' }}>Tahunan</option>
                    </select>
                    <label class="search-wrap">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 5 5"/></svg>
                        <input class="control" id="search-input" name="search" value="{{ request('search') }}" type="search" placeholder="Cari desa..." aria-label="Cari desa">
                    </label>
                    <button class="add-button" type="submit">Cari</button>
                    </form>
                    <button class="add-button" id="add-button" type="button">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        Tambah Data
                    </button>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">DNS</th>
                                <th scope="col">Kecamatan</th>
                                <th scope="col">Desa</th>
                                <th scope="col">Status DNS</th>
                                <th scope="col">Tanggal Expired</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="village-rows">
                            @forelse ($villages as $village)
                                @php
                                    $dnsStatus = $village->dnsStatus();
                                    $needsAttention = $village->dnsExpiryNeedsAttention();
                                    $isExpired = in_array($dnsStatus, ['Expired']) || strpos($dnsStatus, 'Expired') === 0 || strpos($dnsStatus, 'Suspend') === 0;
                                    $dnsStatusClass = ($needsAttention || $dnsStatus === 'Pending') ? 'soon' : ($isExpired ? 'expired' : ($dnsStatus === 'Aktif' ? 'active' : 'unknown'));
                                @endphp
                                <tr>
                                    <td>{{ $villages->firstItem() + $loop->index }}</td>
                                    <td class="dns-name">{{ $village->dns ?: '-' }}</td>
                                    <td>{{ $village->district }}</td>
                                    <td>{{ $village->name }}</td>
                                    <td><span class="status {{ $dnsStatusClass }}">{{ $needsAttention ? 'Aktif (Pengingat H-30)' : $dnsStatus }}</span></td>
                                    <td>{{ $village->dns_expires_at ? $village->dns_expires_at->format('d M Y') : '-' }}</td>
                                    <td>
                                        <div class="actions">
                                            <button class="action-button edit" type="button" aria-label="Edit {{ $village->name }}"
                                                data-id="{{ $village->id }}" data-name="{{ $village->name }}"
                                                data-district="{{ $village->district }}" data-dns="{{ $village->dns }}"
                                                data-email="{{ $village->email }}"
                                                data-dns-status="{{ $village->dns_status }}"
                                                data-expires="{{ $village->dns_expires_at ? $village->dns_expires_at->format('Y-m-d') : '' }}">✎</button>
                                            <form method="POST" action="{{ route('admin.villages.destroy', $village) }}" onsubmit="return confirm('Hapus data {{ $village->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="action-button delete" type="submit" aria-label="Hapus {{ $village->name }}">×</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="empty-cell" colspan="7">Data desa tidak ditemukan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $villages->links() }}
            </section>
        </main>
    </div>

    <div class="modal-backdrop" id="village-modal" data-page-overlay role="dialog" aria-modal="true" aria-labelledby="modal-title" @if (!$errors->any()) hidden @endif>
        <form class="modal-card" id="village-form" method="POST" action="{{ route('admin.villages.store') }}">
            @csrf
            <input id="form-method" type="hidden" name="_method" value="POST">
            <div class="modal-heading">
                <h2 id="modal-title">Tambah Data Desa</h2>
                <button class="modal-close" id="close-modal" type="button" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-grid">
                <div class="modal-field full">
                    <label for="dns-input">DNS</label>
                    <input class="control" id="dns-input" name="dns" maxlength="100" value="{{ old('dns') }}" placeholder="contoh: namadesa.desa.id">
                </div>
                <div class="modal-field full">
                    <label for="email-input">Email Pengontak / Desa (opsional)</label>
                    <input class="control" id="email-input" name="email" type="email" maxlength="150" value="{{ old('email') }}" placeholder="contoh: pemdes@namadesa.desa.id">
                </div>
                <div class="modal-field">
                    <label for="district-input">Kecamatan</label>
                    <select class="control" id="district-input" name="district" required>
                        <option value="">Pilih Kecamatan</option>
                        @foreach ($districts as $district)
                            <option value="{{ $district }}" {{ old('district') === $district ? 'selected' : '' }}>{{ $district }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-field">
                    <label for="name-input">Nama Desa</label>
                    <input class="control" id="name-input" name="name" maxlength="100" value="{{ old('name') }}" placeholder="Nama desa" required>
                </div>
                <div class="modal-field">
                    <label for="dns-status-input">Status DNS</label>
                    <select class="control" id="dns-status-input" name="dns_status">
                        <option value="">Otomatis (berdasarkan Tanggal Expired)</option>
                        @foreach ($dnsStatuses as $dnsStatusOption)
                            <option value="{{ $dnsStatusOption }}" {{ old('dns_status') === $dnsStatusOption ? 'selected' : '' }}>{{ $dnsStatusOption }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-field">
                    <label for="expires-input">Tanggal Expired</label>
                    <input class="control" id="expires-input" name="dns_expires_at" value="{{ old('dns_expires_at') }}" type="date">
                </div>
            </div>
            @if ($errors->any()) <p class="demo-note" role="alert">{{ $errors->first() }}</p> @endif
            <div class="modal-actions">
                <button class="modal-button" id="cancel-modal" type="button">Batal</button>
                <button class="modal-button primary" type="submit">Simpan Data</button>
            </div>
        </form>
    </div>

    <script data-page-script>
        (function () {
            var modal = document.getElementById('village-modal');
            var form = document.getElementById('village-form');
            var modalTitle = document.getElementById('modal-title');
            var methodInput = document.getElementById('form-method');
            var dnsInput = document.getElementById('dns-input');
            var emailInput = document.getElementById('email-input');
            var districtInput = document.getElementById('district-input');
            var nameInput = document.getElementById('name-input');
            var dnsStatusInput = document.getElementById('dns-status-input');
            var expiresInput = document.getElementById('expires-input');

            function openModal(village) {
                form.reset();
                modalTitle.textContent = village ? 'Edit Data Desa' : 'Tambah Data Desa';
                form.action = village
                    ? '{{ url('/admin/master-desa') }}/' + village.dataset.id
                    : '{{ route('admin.villages.store') }}';
                methodInput.value = village ? 'PUT' : 'POST';
                if (village) {
                    dnsInput.value = village.dataset.dns;
                    if (emailInput) emailInput.value = village.dataset.email || '';
                    districtInput.value = village.dataset.district;
                    nameInput.value = village.dataset.name;
                    if (dnsStatusInput) dnsStatusInput.value = village.dataset.dnsStatus || '';
                    expiresInput.value = village.dataset.expires;
                }
                modal.hidden = false;
                dnsInput.focus();
            }

            function closeModal() {
                modal.hidden = true;
                document.getElementById('add-button').focus();
            }

            document.getElementById('add-button').addEventListener('click', function () {
                openModal(null);
            });
            document.querySelectorAll('.action-button.edit').forEach(function (button) {
                button.addEventListener('click', function () {
                    openModal(button);
                });
            });
            document.getElementById('close-modal').addEventListener('click', closeModal);
            document.getElementById('cancel-modal').addEventListener('click', closeModal);
            modal.addEventListener('click', function (event) {
                if (event.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.hidden) closeModal();
            }, window.__sipanduPageSignal ? { signal: window.__sipanduPageSignal } : false);
        }());
    </script>
</body>
</html>
