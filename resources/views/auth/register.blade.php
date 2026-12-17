<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Desa | SIPANDU</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 20px; color: #17345f; background: linear-gradient(135deg, #dceaff, #f5f8ff); font-family: system-ui, sans-serif; }
        main { width: min(520px, 100%); padding: 32px; border: 1px solid #fff; border-radius: 20px; background: #fff; box-shadow: 0 18px 55px #234d851c; }
        h1 { margin: 0 0 6px; font-size: 27px; } p { color: #607797; }
        label { display: block; margin: 12px 0 5px; font-weight: 650; }
        input, select { width: 100%; padding: 11px; border: 1px solid #cbd9ed; border-radius: 9px; font: inherit; }
        button { width: 100%; margin-top: 20px; padding: 13px; border: 0; border-radius: 9px; color: white; background: #2056a4; font: inherit; font-weight: 700; cursor: pointer; }
        a { color: #2056a4; } .notice { padding: 10px 12px; border-radius: 8px; background: #fff7df; } .error { color: #a92337; }
    </style>
</head>
<body>
    <main>
        <h1>Daftar Akun Desa</h1>
        <p class="notice">Akun Desa langsung aktif setelah pendaftaran berhasil.</p>
        @if ($errors->any()) <p class="error" role="alert">{{ $errors->first() }}</p> @endif
        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <label for="village_name">Nama Desa</label>
            <input id="village_name" name="village_name" value="{{ old('village_name') }}" required maxlength="150">
            <label for="district">Kecamatan</label>
            <select id="district" name="district" required>
                <option value="">Pilih Kecamatan</option>
                @foreach ($districts as $district)
                    <option value="{{ $district }}" {{ old('district') === $district ? 'selected' : '' }}>{{ $district }}</option>
                @endforeach
            </select>
            <label for="name">Nama pemohon</label>
            <input id="name" name="name" value="{{ old('name') }}" required maxlength="255">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="username">
            <label for="password">Kata sandi (minimal 8 karakter)</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password">
            <button type="submit">Kirim Pendaftaran</button>
        </form>
        <p>Sudah memiliki akun? <a href="{{ route('login') }}">Login</a></p>
    </main>
</body>
</html>
