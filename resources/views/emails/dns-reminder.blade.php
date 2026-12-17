<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pengingat Masa Berlaku DNS</title>
</head>
<body style="margin:0;padding:24px;background:#f2f6ff;font-family:Arial,Helvetica,sans-serif;color:#142c52;">
    <div style="max-width:600px;margin:0 auto;background:#ffffff;border:1px solid #d8e2f0;border-radius:12px;overflow:hidden;">
        <div style="background:#163d74;color:#ffffff;padding:18px 22px;">
            <h1 style="margin:0;font-size:17px;">SIPANDU — Pengingat Masa Berlaku DNS</h1>
            <p style="margin:4px 0 0;font-size:12px;color:#cfe0ff;">Dinas Komunikasi dan Informatika Kabupaten Banjarnegara</p>
        </div>
        <div style="padding:20px 22px;font-size:13px;line-height:1.6;">
            <p style="margin-top:0;">Yth. Pengguna / Pengelola Layanan DNS,</p>
            <p>
                Sistem SIPANDU mendeteksi bahwa domain desa berikut sedang memasuki masa pengingat <strong>H-30</strong> sebelum tanggal kedaluwarsa:
            </p>
            <table style="width:100%;border-collapse:collapse;margin:14px 0;font-size:13px;">
                <tr>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;background:#f8faff;width:170px;font-weight:bold;">Desa / Kecamatan</td>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;">Desa {{ $village->name }} — Kec. {{ $village->district }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;background:#f8faff;font-weight:bold;">Alamat DNS</td>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;">{{ $village->dns }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;background:#f8faff;font-weight:bold;">Status DNS</td>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;">{{ $village->dnsStatus() }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;background:#f8faff;font-weight:bold;">Tanggal Expired</td>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;">{{ optional($village->dns_expires_at)->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;background:#f8faff;font-weight:bold;">Sisa Waktu</td>
                    <td style="padding:8px 10px;border:1px solid #e4ecf7;color:#97610c;font-weight:bold;">
                        {{ $daysRemaining === 0 ? 'Jatuh tempo hari ini' : $daysRemaining.' hari lagi (H-'.$daysRemaining.')' }}
                    </td>
                </tr>
            </table>
            <p>
                Mohon segera menyiapkan dokumen dan memproses layanan <strong>Perpanjangan Domain</strong> melalui sistem SIPANDU agar DNS tidak memasuki status <em>Expired H+1 sampai dengan H+34</em> maupun <em>Suspend lebih dari H+34</em>.
            </p>
            <p style="margin-bottom:0;color:#667d9e;font-size:12px;">
                Email ini dikirim secara otomatis oleh sistem SIPANDU Kabupaten Banjarnegara.
            </p>
        </div>
    </div>
</body>
</html>
