<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#eaf1ff">
    <title>Template Dokumen | SIPANDU</title>
    @include('partials.sidebar-styles')
    <style data-page-style>
        button, input, select { font: inherit; }
        .workspace { width: min(100%, 1400px); min-width: 0; margin: 0 auto; padding: 22px clamp(18px, 3vw, 42px) 32px; }
        .topbar { display: flex; min-height: 38px; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 17px; }
        .breadcrumb { color: #5d79a5; font-size: 12px; font-weight: 600; }
        .breadcrumb span { padding: 0 6px; color: #91a6c4; }
        .account { padding: 10px 14px; border: 1px solid white; border-radius: 24px; background: #ffffffc7; font-size: 12px; font-weight: 700; }
        .heading { margin-bottom: 16px; }
        h1 { margin: 0 0 5px; color: #142f59; font-size: clamp(22px, 2vw, 28px); letter-spacing: -.04em; }
        .heading p { margin: 0; color: #7185a3; font-size: 13px; }
        .panel { margin-bottom: 16px; padding: clamp(16px, 2vw, 23px); border: 1px solid white; border-radius: 16px; background: #ffffffd9; box-shadow: 0 7px 20px #2f569412; }
        .panel h2 { margin: 0 0 6px; color: #17345e; font-size: 15px; }
        .panel-intro { margin: 0 0 16px; color: #7185a3; font-size: 11px; line-height: 1.5; }
        .upload-grid { display: grid; grid-template-columns: minmax(160px, 1fr) minmax(180px, 1fr) minmax(200px, 1.3fr) auto; align-items: end; gap: 12px; }
        label { display: block; margin-bottom: 6px; color: #203c63; font-size: 11px; font-weight: 700; }
        .control { display: block; width: 100%; min-height: 39px; padding: 9px 10px; border: 1px solid #d5e0f0; border-radius: 9px; color: #203c63; background: white; font-size: 11px; }
        .button { display: inline-flex; min-height: 39px; align-items: center; justify-content: center; padding: 0 14px; border: 1px solid #2862cf; border-radius: 9px; color: white; background: linear-gradient(105deg, #205dbf, #286ddd); font-size: 11px; font-weight: 700; cursor: pointer; }
        .flash { margin-bottom: 13px; padding: 10px 13px; border: 1px solid #bfe7ce; border-radius: 9px; color: #237b4d; background: #edfbf2; font-size: 12px; }
        .errors { margin-bottom: 13px; padding: 10px 13px; border: 1px solid #ffd1d8; border-radius: 9px; color: #ae3445; background: #fff3f5; font-size: 12px; }
        .table-wrap { overflow-x: auto; border: 1px solid #e3eaf5; border-radius: 10px; }
        table { width: 100%; min-width: 620px; border-collapse: collapse; color: #314967; font-size: 11px; text-align: left; }
        th, td { padding: 11px 12px; border-bottom: 1px solid #e8edf5; }
        th { color: #39506f; background: #f6f8fc; font-size: 10px; }
        tbody tr:last-child td { border-bottom: 0; }
        .file-name { color: #2867cc; font-weight: 650; }
        .actions { display: flex; align-items: center; gap: 7px; }
        .download { padding: 7px 10px; border: 1px solid #d6e3f6; border-radius: 7px; color: #2867cc; background: #f5f8ff; font-weight: 700; }
        .delete { min-height: 31px; padding: 0 10px; border: 1px solid #ffd5db; border-radius: 7px; color: #b63748; background: #fff5f6; cursor: pointer; }
        .empty { padding: 26px; color: #8091a9; text-align: center; }
        .pagination { margin-top: 13px; }
        @media (max-width: 900px) { .upload-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 760px) {
            .workspace { padding: 15px 14px 24px; }
            .upload-grid { grid-template-columns: 1fr; }
            .upload-grid .button { width: 100%; }
        }
    </style>
</head>
<body>
    <div class="app-shell">
        @include('partials.sidebar', ['mode' => 'admin', 'active' => 'templates'])
        <main class="workspace">
            <header class="topbar">
                <nav class="breadcrumb"><a href="{{ route('admin.dashboard') }}">Dashboard</a><span>›</span><span>Template Dokumen</span></nav>
                <span class="account">{{ auth()->user()->name }}</span>
            </header>
            <section class="heading">
                <h1>Penyimpanan Template Dokumen</h1>
                <p>Pengelolaan arsip dan distribusi template dokumen resmi layanan desa.</p>
            </section>
            @if (session('status'))<p class="flash" role="status">{{ session('status') }}</p>@endif
            @if ($errors->any())
                <ul class="errors" role="alert">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            @endif
            <section class="panel" aria-labelledby="upload-title">
                <h2 id="upload-title">Tambah Template</h2>
                <p class="panel-intro">Format yang didukung: PDF, DOC/DOCX, XLS/XLSX. Ukuran maksimal 10 MB.</p>
                <form class="upload-grid" method="POST" action="{{ route('admin.templates.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div><label for="name">Nama Template</label><input class="control" id="name" name="name" value="{{ old('name') }}" maxlength="150" required></div>
                    <div>
                        <label for="service">Jenis Layanan</label>
                        <select class="control" id="service" name="service" required>
                            @foreach ($services as $service)<option value="{{ $service }}" {{ old('service', 'Umum') === $service ? 'selected' : '' }}>{{ $service }}</option>@endforeach
                        </select>
                    </div>
                    <div><label for="document">Pilih File</label><input class="control" id="document" name="document" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" required></div>
                    <button class="button" type="submit">Simpan Template</button>
                </form>
            </section>
            <section class="panel" aria-labelledby="list-title">
                <h2 id="list-title">Daftar Template</h2>
                <p class="panel-intro">Daftar dokumen persyaratan resmi untuk mendukung permohonan layanan desa.</p>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Nama</th><th>Jenis Layanan</th><th>Nama File</th><th>Diunggah</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($templates as $template)
                                <tr>
                                    <td>{{ $template->name }}</td>
                                    <td>{{ $template->service }}</td>
                                    <td class="file-name">{{ $template->original_name }}</td>
                                    <td>{{ $template->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="actions">
                                            <a class="download" href="{{ route('admin.templates.download', $template) }}">Unduh</a>
                                            <form method="POST" action="{{ route('admin.templates.destroy', $template) }}" onsubmit="return confirm('Hapus template ini?')">
                                                @csrf @method('DELETE')
                                                <button class="delete" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="empty" colspan="5">Belum ada template dokumen.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="pagination">{{ $templates->links() }}</div>
            </section>
        </main>
    </div>
</body>
</html>
