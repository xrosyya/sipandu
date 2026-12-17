<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#dceaff">
    <title>SIPANDU | Sistem Pelayanan Administrasi Domain Desa</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #102b56;
            background: #e9f2ff;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
        }

        * { box-sizing: border-box; }

        body {
            min-width: 320px;
            min-height: 100vh;
            margin: 0;
            padding: 10px;
            display: grid;
            place-items: center;
            background:
                radial-gradient(ellipse at 9% 12%, rgba(255,255,255,.92), transparent 34%),
                linear-gradient(135deg, #dceaff, #f1f6ff 55%, #d7e8ff);
        }

        .login-shell {
            position: relative;
            isolation: isolate;
            display: grid;
            grid-template-columns: 58% 42%;
            width: min(1440px, 100%);
            min-height: min(760px, calc(100vh - 20px));
            overflow: hidden;
            border: 1px solid rgba(99, 151, 231, .36);
            border-radius: 22px;
            background: #dceaff;
            box-shadow: 0 24px 70px rgba(48, 92, 157, .17);
        }

        .intro-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            min-height: 650px;
            padding: clamp(30px, 5vw, 72px);
            overflow: hidden;
            background:
                radial-gradient(ellipse at 82% 18%, rgba(255,255,255,.64), transparent 30%),
                linear-gradient(145deg, #b9d8ff 0%, #82b8fa 55%, #5797ec 100%);
        }

        .intro-panel::before,
        .intro-panel::after {
            position: absolute;
            z-index: -1;
            content: "";
            border-radius: 50%;
            background: rgba(255,255,255,.18);
        }

        .intro-panel::before {
            top: -190px;
            right: -120px;
            width: 490px;
            height: 490px;
        }

        .intro-panel::after {
            top: 60px;
            right: -230px;
            width: 480px;
            height: 480px;
            border: 1px solid rgba(255,255,255,.27);
            background: transparent;
        }

        .brand {
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 16px;
            color: #102b56;
        }

        .crest { object-fit: contain;
            flex: 0 0 auto;
            width: 58px;
            height: 68px;
            filter: drop-shadow(0 3px 2px rgba(16, 43, 86, .16));
        }

        .brand-name {
            max-width: 230px;
            font-size: 15px;
            font-weight: 750;
            line-height: 1.38;
            letter-spacing: -.025em;
        }

        .intro-copy {
            z-index: 1;
            max-width: 480px;
            margin-top: clamp(30px, 5vh, 58px);
        }

        .intro-copy h1 {
            margin: 0 0 10px;
            color: #123766;
            font-size: clamp(42px, 5.2vw, 68px);
            font-weight: 850;
            line-height: .98;
            letter-spacing: -.055em;
        }

        .intro-copy h2 {
            max-width: 430px;
            margin: 0;
            color: #102b56;
            font-size: clamp(18px, 2vw, 25px);
            font-weight: 720;
            line-height: 1.3;
            letter-spacing: -.025em;
        }

        .intro-copy p {
            max-width: 350px;
            margin: 17px 0 0;
            color: #193e70;
            font-size: 15px;
            line-height: 1.55;
        }

        .village-art {
            position: absolute;
            right: 0;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 52%;
            min-height: 290px;
        }

        .login-panel {
            position: relative;
            display: grid;
            place-items: center;
            min-height: 650px;
            padding: clamp(22px, 4vw, 56px);
            overflow: hidden;
            background:
                radial-gradient(ellipse at 80% 6%, rgba(255,255,255,.96), transparent 39%),
                linear-gradient(155deg, #eaf3ff 0%, #d5e6ff 100%);
        }

        .login-panel::before,
        .login-panel::after {
            position: absolute;
            z-index: 0;
            content: "";
            pointer-events: none;
        }

        .login-panel::before {
            top: -98px;
            right: -90px;
            width: 360px;
            height: 300px;
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 48% 0 55% 52%;
            transform: rotate(-24deg);
            box-shadow: 0 0 0 22px rgba(255,255,255,.13), 0 0 0 48px rgba(255,255,255,.1);
        }

        .login-panel::after {
            right: -5%;
            bottom: -3px;
            left: -5%;
            height: 36%;
            opacity: .48;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 700 230'%3E%3Cg fill='%23fff' opacity='.85'%3E%3Cpath d='M0 220h700v10H0zM30 220V145h46v75zm8-91h30v16H38zm-2 17h34v10H36zm6 7h8v9h-8zm15 0h8v9h-8zm-15 17h8v9h-8zm15 0h8v9h-8zm-15 17h8v9h-8zm15 0h8v9h-8zM106 220V164h82v56zm10-71h62v12h-62zm-3-10h68v9h-68zm27-25h14v25h-14zm-5 80h9v16h-9zm19 0h9v16h-9zM218 220V130h48v90zm8-74h32v9h-32zm3 18h8v10h-8zm16 0h8v10h-8zm-16 18h8v10h-8zm16 0h8v10h-8zm-16 18h8v10h-8zm16 0h8v10h-8zM302 220V160h76v60zm8-73h60v11h-60zm-4-13h68v11h-68zm25-26h16v26h-16zm-8 71h10v18h-10zm21 0h10v18h-10zM400 220V138h44v82zm6-67h32v9h-32zm2 18h8v10h-8zm16 0h8v10h-8zm-16 18h8v10h-8zm16 0h8v10h-8zm-16 18h8v10h-8zm16 0h8v10h-8zM485 220V164h76v56zm8-73h60v11h-60zm-4-13h68v11h-68zm25-26h16v26h-16zm-8 71h10v18h-10zm21 0h10v18h-10zM590 220V130h48v90zm8-74h32v9h-32zm3 18h8v10h-8zm16 0h8v10h-8zm-16 18h8v10h-8zm16 0h8v10h-8zm-16 18h8v10h-8zm16 0h8v10h-8z'/%3E%3C/g%3E%3C/svg%3E") bottom / 100% auto no-repeat;
        }

        .login-card {
            position: relative;
            z-index: 1;
            width: min(100%, 430px);
            padding: clamp(28px, 4vw, 48px) clamp(24px, 4vw, 42px) 36px;
            border: 1px solid rgba(255,255,255,.94);
            border-radius: 24px;
            background: rgba(255,255,255,.92);
            box-shadow: 0 16px 42px rgba(61, 105, 173, .12);
            text-align: center;
            backdrop-filter: blur(12px);
        }

        .login-card h2 {
            margin: 0;
            color: #102b56;
            font-size: 27px;
            font-weight: 780;
            letter-spacing: -.04em;
        }

        .login-card .subtitle {
            margin: 7px 0 26px;
            color: #38577f;
            font-size: 14px;
        }

        .login-actions {
            display: grid;
            gap: 13px;
        }

        .login-link {
            display: flex;
            min-height: 58px;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 12px 16px;
            border: 1.5px solid #2862d7;
            border-radius: 13px;
            color: #fff;
            background: linear-gradient(110deg, #173b72, #214f99);
            box-shadow: 0 5px 12px rgba(23, 59, 114, .13);
            font-size: 14px;
            font-weight: 700;
            line-height: 1.35;
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
        }

        .login-link.secondary {
            border-color: #3c72e8;
            color: #183664;
            background: rgba(255,255,255,.78);
            box-shadow: none;
        }

        .login-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 9px 18px rgba(23, 59, 114, .2);
        }

        .login-link.secondary:hover { background: #f3f7ff; }

        .login-link:focus-visible {
            outline: 3px solid rgba(54, 112, 228, .42);
            outline-offset: 3px;
        }

        .login-link svg {
            flex: 0 0 auto;
            width: 20px;
            height: 20px;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 13px;
            margin: 26px 0 0;
            color: #6682aa;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            height: 1px;
            flex: 1;
            content: "";
            background: #d4e0f1;
        }

        @media (max-width: 760px) {
            body { padding: 12px; }

            .login-shell {
                grid-template-columns: 1fr;
                width: min(530px, 100%);
                min-height: calc(100vh - 24px);
                border-radius: 19px;
            }

            .intro-panel {
                min-height: 390px;
                padding: 30px clamp(24px, 7vw, 40px);
            }

            .crest { object-fit: contain; width: 46px; height: 54px; }
            .brand-name { font-size: 13px; }
            .intro-copy { margin-top: 29px; }
            .intro-copy h1 { font-size: clamp(40px, 11vw, 56px); }
            .intro-copy h2 { max-width: 360px; font-size: 18px; }
            .intro-copy p { max-width: 290px; margin-top: 10px; font-size: 13px; }
            .village-art { height: 39%; min-height: 170px; }

            .login-panel {
                min-height: 405px;
                padding: 30px 20px 46px;
            }

            .login-card {
                width: min(100%, 390px);
                padding: 27px 24px 29px;
            }

            .login-card h2 { font-size: 24px; }
            .login-card .subtitle { margin-bottom: 20px; }
            .login-link { min-height: 54px; }
            .divider { margin-top: 21px; }
        }

        @media (min-width: 761px) and (max-height: 680px) {
            .login-shell { min-height: calc(100vh - 20px); }
            .intro-panel,
            .login-panel { min-height: 0; }
            .intro-panel { padding: clamp(24px, 4vw, 48px); }
            .intro-copy { margin-top: 24px; }
            .village-art { height: 48%; min-height: 180px; }
            .login-card { padding: 26px 28px; }
        }

        @media (max-width: 380px) {
            .intro-panel { min-height: 360px; }
            .brand { gap: 11px; }
            .crest { object-fit: contain; width: 40px; }
            .login-panel { padding-right: 14px; padding-left: 14px; }
            .login-card { padding-right: 19px; padding-left: 19px; }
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
    <main class="login-shell">
        <section class="intro-panel" aria-labelledby="sipandu-title">
            <div class="brand">
                <img class="crest" src="{{ asset('images/logo-banjarnegara.png') }}" alt="Lambang Kabupaten Banjarnegara">
                <div class="brand-name">Dinas Komunikasi<br>dan Informatika<br>Kabupaten Banjarnegara</div>
            </div>

            <div class="intro-copy">
                <h1 id="sipandu-title">SIPANDU</h1>
                <h2>Sistem Pelayanan Administrasi Domain Desa</h2>
                <p>Layanan DNS desa lebih mudah,<br>cepat dan transparan.</p>
            </div>

            <svg class="village-art" viewBox="0 0 900 440" preserveAspectRatio="xMidYMax slice" role="img" aria-label="Ilustrasi desa dengan rumah, jalan, dan konektivitas digital">
                <defs>
                    <linearGradient id="village-sky" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#b9dcff"/>
                        <stop offset="1" stop-color="#eff8ff"/>
                    </linearGradient>
                    <linearGradient id="village-hill" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#9bcf83"/>
                        <stop offset="1" stop-color="#4c9a69"/>
                    </linearGradient>
                    <linearGradient id="village-roof" x1="0" y1="0" x2="1" y2="1">
                        <stop offset="0" stop-color="#638aa6"/>
                        <stop offset="1" stop-color="#365e7d"/>
                    </linearGradient>
                </defs>
                <rect width="900" height="440" fill="url(#village-sky)" opacity=".76"/>
                <g fill="#fff" opacity=".7">
                    <path d="M88 94c5-20 35-25 47-8 22-12 48 2 47 20H84c-7-5-5-9 4-12Zm564-39c7-19 35-22 47-5 23-10 45 4 42 19h-96c-7-5-5-10 7-14Z"/>
                </g>
                <path d="M0 279 119 206l117 66 123-102 117 96 114-111 121 105 93-57v167H0Z" fill="#8db1c5" opacity=".52"/>
                <path d="M0 320 150 250l115 53 130-83 128 78 132-92 111 75 134-70v112H0Z" fill="#789b91" opacity=".4"/>
                <path d="M0 310c131-33 211-4 317-22 119-20 188-28 293 2 104 30 196-5 290-19v169H0Z" fill="url(#village-hill)"/>
                <path d="M0 363c127-55 240-25 339-42 119-20 204-39 322-12 93 21 161-3 239-23v154H0Z" fill="#5aa46e"/>
                <path d="M0 408c144-47 247-31 359-46 128-17 215 4 320 20 85 13 158-15 221-39v87H0Z" fill="#438d60"/>
                <path d="M480 440c53-47 128-59 127-93-1-26-76-29-85-57-7-22 27-39 66-59" fill="none" stroke="#fff" stroke-width="66" opacity=".92"/>
                <path d="M480 440c53-47 128-59 127-93-1-26-76-29-85-57-7-22 27-39 66-59" fill="none" stroke="#dbeaf0" stroke-width="3" opacity=".9"/>
                <path d="m116 278 71-52 72 52v75H116Z" fill="#f8f6e9" stroke="#8a9e99" stroke-width="3"/>
                <path d="m105 280 82-66 84 66-13 8-71-52-70 52Z" fill="#bd7350"/>
                <path d="M137 300h22v25h-22zm43 0h22v25h-22zM167 330h24v23h-24z" fill="#76a8bd"/>
                <path d="m335 252 56-42 58 42v62H335Z" fill="#fff8e9" stroke="#8a9e99" stroke-width="3"/>
                <path d="m326 254 65-53 67 53-11 7-56-43-54 43Z" fill="#a85a4e"/>
                <path d="M352 272h17v20h-17zm34 0h17v20h-17zM372 296h22v18h-22z" fill="#79aabd"/>
                <path d="m563 280 84-63 87 63v83H563Z" fill="#fff8e9" stroke="#7e9994" stroke-width="3"/>
                <path d="m550 282 97-77 100 77-15 9-85-65-82 65Z" fill="url(#village-roof)"/>
                <path d="M585 305h25v28h-25zm48 0h25v28h-25zm-14 38h30v10h-30z" fill="#75a9bc"/>
                <path d="M675 280v73" stroke="#d6e5d9" stroke-width="3"/>
                <g fill="#32764f">
                    <path d="M64 296h8v76h-8zm-20 18q24-52 48 0-24 23-48 0Zm54-19h8v77h-8zm-19 17q23-49 46 0-23 23-46 0Z"/>
                    <path d="M780 271h9v88h-9zm-23 21q27-56 53 0-26 27-53 0Zm65-5h8v72h-8zm-19 17q23-48 46 0-23 23-46 0Z"/>
                </g>
                <g fill="#c9e6a8">
                    <circle cx="68" cy="313" r="15"/><circle cx="92" cy="296" r="16"/><circle cx="783" cy="291" r="17"/><circle cx="813" cy="278" r="15"/>
                </g>
                <g fill="none" stroke="#fff" stroke-linecap="round" opacity=".75">
                    <path d="M275 193c26-25 64-25 90 0M290 207c17-16 42-16 59 0" stroke-width="4"/>
                    <path d="M534 179c26-25 64-25 90 0M549 193c17-16 42-16 59 0" stroke-width="4"/>
                </g>
                <g fill="#fff" stroke="#3b75b8" stroke-width="3">
                    <circle cx="320" cy="216" r="7"/><circle cx="579" cy="202" r="7"/>
                </g>
            </svg>
        </section>

        <section class="login-panel" aria-labelledby="welcome-title">
            <div class="login-card">
                <h2 id="welcome-title">Selamat Datang!</h2>
                <p class="subtitle">Portal internal pengelolaan layanan DNS Desa oleh Admin Kominfo.</p>

                    <nav class="login-actions" aria-label="Akses Admin Kominfo">
                    <a class="login-link" href="{{ route('login') }}">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="m12 3 9 7.5h-2.25V20h-5.1v-5.3h-3.3V20h-5.1v-9.5H3L12 3Zm0 3.2-4.5 3.75v7.8h1.65v-5.3h6.3v5.3h1.65v-7.8L12 6.2Z"/>
                        </svg>
                        <span>Masuk sebagai Admin Kominfo</span>
                    </a>
                </nav>

                <div class="divider" aria-hidden="true">Fitur SIPANDU</div>
                <p>Rekap permintaan Desa, pantau status DNS dan masa berlaku, serta simpan template dokumen layanan.</p>
            </div>
        </section>
    </main>
</body>
</html>
