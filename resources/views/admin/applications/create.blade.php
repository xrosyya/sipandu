<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Catat Permintaan Desa | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
        button, input, select, textarea { font: inherit; }
        .workspace { width: min(100%, 1250px); min-width: 0; margin: 0 auto; padding: 22px clamp(18px, 3vw, 42px) 32px; }
        .topbar { display: flex; min-height: 38px; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 17px; }
        .breadcrumb { color: #5d79a5; font-size: 12px; font-weight: 600; }
        .breadcrumb span { padding: 0 6px; color: #91a6c4; }
        .account { padding: 10px 14px; border: 1px solid white; border-radius: 24px; background: #ffffffc7; font-size: 12px; font-weight: 700; }
        .heading { margin-bottom: 16px; }
        h1 { margin: 0 0 5px; color: #142f59; font-size: clamp(22px, 2vw, 28px); letter-spacing: -.04em; }
        .heading p { margin: 0; color: #7185a3; font-size: 13px; }
        .card { padding: clamp(18px, 2.4vw, 28px); border: 1px solid white; border-radius: 17px; background: #ffffffd9; box-shadow: 0 7px 20px #2f569412; }
        .intro { margin: 0 0 20px; padding: 13px 15px; border: 1px solid #dce8fa; border-radius: 10px; color: #49658b; background: #f5f8ff; font-size: 12px; line-height: 1.6; }
        .field-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px 18px; }
        .field { min-width: 0; }
        .field.full { grid-column: 1 / -1; }
        label { display: block; margin-bottom: 6px; color: #203c63; font-size: 12px; font-weight: 700; }
        .required { color: #df485d; }
        .control { display: block; width: 100%; min-height: 41px; padding: 9px 11px; border: 1px solid #d5e0f0; border-radius: 9px; outline: 0; color: #203c63; background: #ffffffed; font-size: 12px; }
        textarea.control { min-height: 84px; resize: vertical; line-height: 1.45; }
        .control:focus { border-color: #5890ed; box-shadow: 0 0 0 3px #4283ed1f; }
        .hint { margin: 5px 0 0; color: #8192aa; font-size: 10px; }
        .check-row { display: flex; align-items: flex-start; gap: 9px; color: #49658b; font-size: 12px; line-height: 1.45; }
        .check-row input { margin-top: 2px; accent-color: #2867cc; }
        .error-list { margin: 0 0 16px; padding: 11px 14px; border: 1px solid #ffd1d8; border-radius: 9px; color: #ae3445; background: #fff3f5; font-size: 12px; }
        .actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
        .button { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; padding: 0 16px; border: 1px solid #d3deef; border-radius: 9px; color: #31527f; background: white; font-size: 12px; font-weight: 700; }
        .button.primary { border-color: #2862cf; color: white; background: linear-gradient(105deg, #205dbf, #286ddd); cursor: pointer; }
        @media (max-width: 760px) {
            .workspace { padding: 15px 14px 24px; }
            .field-grid { grid-template-columns: 1fr; gap: 13px; }
            .field.full { grid-column: auto; }
        }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; animation-duration: .01ms !important; } }
    </style>
</head>
<body>
    <div class="app-shell">
        @include('partials.sidebar', ['mode' => 'admin', 'active' => 'create'])
        <main class="workspace">
            <header class="topbar">
                <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span><span>Catat Permintaan Desa</span></nav>
                <span class="account">{{ auth()->user()->name }}</span>
            </header>
            <section class="heading">
                <h1>Catat Permintaan Desa</h1>
                <p>Formulir pencatatan permohonan layanan DNS dan sistem informasi desa.</p>
            </section>
            <section class="card">
                <p class="intro"><strong>Alur layanan:</strong> Menunggu kelengkapan dokumen dari Desa → Menunggu persetujuan dari Komdigi/Pandi → Pemrosesan verifikasi Dokumen → Menunggu pembayaran (khusus layanan domain) → Selesai.</p>
                @if ($errors->any())
                    <ul class="error-list" role="alert">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                @endif
                <form method="POST" action="{{ route('admin.applications.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="field-grid">
                        <div class="field">
                            <label for="village_id">Desa <span class="required">*</span></label>
                            <select class="control" id="village_id" name="village_id" required>
                                <option value="">Pilih Desa</option>
                                @foreach ($villages as $village)
                                    <option value="{{ $village->id }}" data-dns-expires="{{ optional($village->dns_expires_at)->format('Y-m-d') }}" {{ (string) old('village_id', $prefillVillageId ?? '') === (string) $village->id ? 'selected' : '' }}>{{ $village->name }} — {{ $village->district }}</option>
                                @endforeach
                            </select>
                            @if ($villages->isEmpty())<p class="hint">Tambahkan Desa melalui menu Data Desa &amp; DNS terlebih dahulu.</p>@endif
                        </div>
                        <div class="field">
                            <label for="request_date">Tanggal Pengajuan <span class="required">*</span></label>
                            <input class="control" id="request_date" name="request_date" type="date" value="{{ old('request_date', today()->format('Y-m-d')) }}" required>
                        </div>
                        <div class="field">
                            <label for="service">Jenis Layanan <span class="required">*</span></label>
                            <select class="control" id="service" name="service" required>
                                <option value="">Pilih Jenis Layanan</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service }}" {{ old('service', $prefillService ?? '') === $service ? 'selected' : '' }}>{{ $service }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="status">Status Layanan <span class="required">*</span></label>
                            <select class="control" id="status" name="status" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}"
                                        @if ($status === \App\Models\Application::PAYMENT_STATUS) data-payment-only="1" @endif
                                        {{ old('status', $statuses[0]) === $status ? 'selected' : '' }}>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="pic_name">Nama PIC</label>
                            <input class="control" id="pic_name" name="pic_name" type="text" maxlength="150" value="{{ old('pic_name') }}" placeholder="Nama penanggung jawab / PIC desa">
                        </div>
                        <div class="field">
                            <label for="pic_phone">No. HP PIC</label>
                            <input class="control" id="pic_phone" name="pic_phone" type="text" maxlength="20" value="{{ old('pic_phone') }}" placeholder="Contoh: 081234567890">
                        </div>
                        <div class="field full">
                            <label for="reason">Deskripsi Permohonan</label>
                            <textarea class="control" id="reason" name="reason" maxlength="5000" placeholder="Uraikan detail permohonan layanan desa...">{{ old('reason') }}</textarea>
                        </div>
                        <div class="field full">
                            <label for="document">Dokumen Pendukung</label>
                            <input class="control" id="document" name="document" type="file" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx">
                            <p class="hint">Format yang didukung: PDF, JPG/PNG, Word, atau Excel (maksimal 10 MB).</p>
                        </div>
                        <div class="field full">
                            <label class="check-row" for="update_expiry">
                                <input id="update_expiry" name="update_expiry" type="checkbox" value="1" {{ old('update_expiry') ? 'checked' : '' }}>
                                <span>Apakah ada update tanggal expired?</span>
                            </label>
                        </div>
                        <div class="field">
                            <label for="requested_dns_expires_at">Tanggal Expired DNS Baru</label>
                            <input class="control" id="requested_dns_expires_at" name="requested_dns_expires_at" type="date" value="{{ old('requested_dns_expires_at') }}">
                            <p class="hint">Terisi otomatis +1 tahun saat opsi pembaruan tanggal expired dicentang dan dapat disesuaikan secara manual.</p>
                        </div>
                    </div>
                    <div class="actions">
                        <a class="button" href="{{ route('applications.index') }}">Batal</a>
                        <button class="button primary" type="submit">Simpan Data Pengajuan</button>
                    </div>
                </form>
            </section>
        </main>
    </div>
    <script data-page-script>
        (function () {
            var villageSelect = document.getElementById('village_id');
            var requestDateInput = document.getElementById('request_date');
            var serviceSelect = document.getElementById('service');
            var statusSelect = document.getElementById('status');
            var paymentServices = @json($paymentServices);
            var updateCheckbox = document.getElementById('update_expiry');
            var expiryInput = document.getElementById('requested_dns_expires_at');
            var manualEdited = Boolean(expiryInput.value);

            function syncStatusOptions() {
                var allowsPayment = paymentServices.indexOf(serviceSelect.value) !== -1;
                var paymentOptions = statusSelect.querySelectorAll('option[data-payment-only="1"]');
                paymentOptions.forEach(function (option) {
                    option.hidden = !allowsPayment;
                    option.disabled = !allowsPayment;
                });
                if (!allowsPayment && statusSelect.options[statusSelect.selectedIndex] && statusSelect.options[statusSelect.selectedIndex].dataset.paymentOnly === '1') {
                    statusSelect.selectedIndex = 0;
                }
            }

            function computeAutoExpiry() {
                var selectedOption = villageSelect.options[villageSelect.selectedIndex];
                var baseDateStr = (selectedOption && selectedOption.dataset.dnsExpires) || requestDateInput.value;
                if (!baseDateStr) {
                    return '';
                }
                var parts = baseDateStr.split('-');
                if (parts.length !== 3) return '';
                var date = new Date(Number(parts[0]) + 1, Number(parts[1]) - 1, Number(parts[2]));
                var yyyy = date.getFullYear();
                var mm = String(date.getMonth() + 1).padStart(2, '0');
                var dd = String(date.getDate()).padStart(2, '0');
                return yyyy + '-' + mm + '-' + dd;
            }

            function updateRequiredState() {
                var isRejected = statusSelect.value === 'Ditolak';
                if (isRejected) {
                    updateCheckbox.checked = false;
                    manualEdited = false;
                }
                updateCheckbox.disabled = isRejected;
                expiryInput.disabled = isRejected;
                expiryInput.required = !isRejected && updateCheckbox.checked;
                if (!isRejected && updateCheckbox.checked && !manualEdited) {
                    expiryInput.value = computeAutoExpiry();
                } else if (isRejected || (!updateCheckbox.checked && !manualEdited)) {
                    expiryInput.value = '';
                }
            }

            expiryInput.addEventListener('input', function () {
                manualEdited = Boolean(expiryInput.value);
            });
            villageSelect.addEventListener('change', function () {
                if (updateCheckbox.checked && !manualEdited) {
                    expiryInput.value = computeAutoExpiry();
                }
            });
            requestDateInput.addEventListener('change', function () {
                if (updateCheckbox.checked && !manualEdited) {
                    expiryInput.value = computeAutoExpiry();
                }
            });
            updateCheckbox.addEventListener('change', function () {
                if (updateCheckbox.checked && !expiryInput.value) {
                    manualEdited = false;
                }
                updateRequiredState();
            });
            serviceSelect.addEventListener('change', syncStatusOptions);
            statusSelect.addEventListener('change', updateRequiredState);
            syncStatusOptions();
            updateRequiredState();
        })();
    </script>
</body>
</html>
