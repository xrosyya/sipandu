<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | SIPANDU</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; place-items: center; padding: 20px; color: #17345f; background: linear-gradient(135deg, #dceaff, #f5f8ff); font-family: system-ui, sans-serif; }
        main { width: min(440px, 100%); padding: 34px; border: 1px solid #fff; border-radius: 20px; background: #fff; box-shadow: 0 18px 55px #234d851c; }
        h1 { margin: 0 0 6px; font-size: 28px; } p { color: #607797; }
        label { display: block; margin: 16px 0 6px; font-weight: 650; }
        input { width: 100%; padding: 12px; border: 1px solid #cbd9ed; border-radius: 9px; font: inherit; }
        .captcha-question { margin: 0 0 8px; color: #38577f; font-weight: 700; }
        button { width: 100%; margin-top: 20px; padding: 13px; border: 0; border-radius: 9px; color: white; background: #2056a4; font: inherit; font-weight: 700; cursor: pointer; }
        a { color: #2056a4; } .notice { padding: 10px 12px; border-radius: 8px; background: #eaf3ff; } .error { color: #a92337; }
    </style>
</head>
<body>
    <main>
        <h1>Masuk ke SIPANDU</h1>
        <p>Masuk menggunakan akun internal Admin Kominfo.</p>
        @if (session('status')) <p class="notice" role="status">{{ session('status') }}</p> @endif
        @if ($errors->any()) <p class="error" role="alert">{{ $errors->first() }}</p> @endif
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            <label for="captcha">CAPTCHA: berapa hasil penjumlahan ini?</label>
            <p class="captcha-question" aria-label="Soal CAPTCHA">{{ $captchaQuestion }} = ?</p>
            <input id="captcha" name="captcha" type="number" inputmode="numeric" autocomplete="off" required>
            <label><input name="remember" type="checkbox" value="1" style="width:auto"> Ingat saya</label>
            <button type="submit">Login</button>
        </form>
    </main>
</body>
</html>
