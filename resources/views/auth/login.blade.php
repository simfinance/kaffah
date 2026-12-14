<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - Kaffah Apps</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Jost:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --black: #000000;
            --card: #0d0d0d;
            --gold: #D4AF37;
            --gold-light: #F6E3A1;
            --gold-deep: #A67C00;
            --ivory: #F5EFE0;
            --text: #d9d2bf;
            --muted: #9a9484;
            --faint: #6f6a5d;
            --line: rgba(212, 175, 55, .22);
            --gold-grad: linear-gradient(135deg, #F6E3A1 0%, #D4AF37 48%, #A67C00 100%);
            --serif: 'Cormorant Garamond', Georgia, 'Times New Roman', serif;
            --sans: 'Jost', 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { -webkit-text-size-adjust: 100%; }
        body {
            min-height: 100vh;
            background: var(--black);
            color: var(--ivory);
            font-family: var(--sans);
            font-size: 16px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; color: inherit; }


        /* ---------- Tata letak ---------- */
        .page { min-height: 100vh; display: grid; grid-template-columns: 1fr; }

        /* ---------- Panel merek ---------- */
        .brand-panel {
            display: none;
            position: relative;
            overflow: hidden;
            flex-direction: column;
            justify-content: space-between;
            padding: 56px 72px;
            border-right: 1px solid var(--line);
            background:
                radial-gradient(60% 50% at 0% 0%, rgba(212, 175, 55, .20), transparent 70%),
                radial-gradient(50% 45% at 100% 100%, rgba(166, 124, 0, .22), transparent 70%),
                #000;
        }
        .brand-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            opacity: .13;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='72' height='72' viewBox='0 0 72 72'%3E%3Cg fill='none' stroke='%23D4AF37' stroke-width='1'%3E%3Crect x='20' y='20' width='32' height='32'/%3E%3Crect x='20' y='20' width='32' height='32' transform='rotate(45 36 36)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 72px 72px;
            -webkit-mask-image: radial-gradient(ellipse at 30% 40%, #000 20%, transparent 80%);
            mask-image: radial-gradient(ellipse at 30% 40%, #000 20%, transparent 80%);
        }
        .brand-panel > * { position: relative; z-index: 1; }

        .brand { display: block; line-height: 0; }
        .brand-logo { display: block; width: 300px; max-width: 100%; height: auto; }

        .hero { max-width: 560px; }
        .hero h1 {
            font-family: var(--serif);
            font-weight: 600;
            font-size: clamp(44px, 4.6vw, 66px);
            line-height: 1.08;
            color: var(--ivory);
        }
        .hero-rule { width: 96px; height: 1px; margin: 36px 0 32px; background: var(--gold-grad); }

        .features { list-style: none; display: grid; gap: 22px; }
        .features li { display: flex; align-items: flex-start; gap: 16px; color: #b8b2a2; font-size: 15.5px; line-height: 1.6; }
        .feature-icon {
            flex: none;
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            border: 1px solid rgba(212, 175, 55, .45);
            color: var(--gold);
            background: rgba(212, 175, 55, .06);
        }
        .feature-icon svg { width: 17px; height: 17px; }
        .features span.txt { padding-top: 6px; }

        .copyright { font-size: 13.5px; color: #7d786a; }

        /* ---------- Panel formulir ---------- */
        .form-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px 20px;
            background:
                radial-gradient(70% 45% at 50% 0%, rgba(212, 175, 55, .10), transparent 70%),
                #000;
        }
        .form-wrap { width: 100%; max-width: 448px; animation: rise .7s cubic-bezier(.2, .7, .2, 1) both; }

        .brand-mobile { display: flex; justify-content: center; margin-bottom: 28px; line-height: 0; }
        .brand-mobile .brand-logo { width: 230px; }

        .card {
            border-radius: 20px;
            padding: 40px 28px;
            border: 1px solid transparent;
            background:
                linear-gradient(var(--card), var(--card)) padding-box,
                linear-gradient(145deg, rgba(246, 227, 161, .9), rgba(212, 175, 55, .25) 40%, rgba(166, 124, 0, .75)) border-box;
            box-shadow: 0 30px 80px -30px rgba(212, 175, 55, .35);
        }

        .card-head { margin-bottom: 30px; }
        .card-head .kicker { font-size: 14px; font-weight: 500; color: var(--gold); }
        .card-head h2 {
            margin-top: 8px;
            font-family: var(--serif);
            font-size: 38px;
            font-weight: 600;
            line-height: 1.1;
            color: var(--ivory);
        }
        .card-head p { margin-top: 12px; font-size: 14.5px; line-height: 1.65; color: var(--muted); }

        .alert { margin-bottom: 20px; padding: 13px 16px; border-radius: 12px; font-size: 14px; line-height: 1.5; }
        .alert strong { display: block; font-weight: 600; }
        .alert-status { border: 1px solid rgba(212, 175, 55, .4); background: rgba(212, 175, 55, .10); color: var(--gold-light); }
        .alert-error { border: 1px solid rgba(248, 113, 113, .4); background: rgba(239, 68, 68, .10); color: #fca5a5; }

        .field { margin-bottom: 20px; }
        .field label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 500; color: var(--text); }

        .input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, .14);
            background: rgba(255, 255, 255, .04);
            color: var(--ivory);
            font-size: 15px;
            outline: none;
            transition: border-color .15s ease, box-shadow .15s ease, background-color .15s ease;
        }
        .input::placeholder { color: var(--faint); }
        .input:hover { border-color: rgba(212, 175, 55, .45); }
        .input:focus {
            border-color: var(--gold);
            background: rgba(212, 175, 55, .06);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, .18);
        }
        .input.is-invalid { border-color: #ef6b6b; }
        .input:-webkit-autofill {
            -webkit-text-fill-color: var(--ivory);
            -webkit-box-shadow: 0 0 0 1000px #17150f inset;
            caret-color: var(--ivory);
        }
        .field-error { margin-top: 8px; font-size: 12.5px; color: #fca5a5; }

        .password-wrap { position: relative; }
        .password-wrap .input { padding-right: 52px; }
        .eye {
            position: absolute;
            top: 0;
            right: 0;
            bottom: 0;
            width: 50px;
            display: grid;
            place-items: center;
            border: 0;
            background: transparent;
            border-radius: 0 12px 12px 0;
            color: #8a8472;
            cursor: pointer;
            transition: color .15s ease;
        }
        .eye:hover { color: var(--gold); }
        .eye svg { width: 20px; height: 20px; }
        .eye .off { display: none; }
        .eye.is-visible .on { display: none; }
        .eye.is-visible .off { display: block; }

        .remember { display: inline-flex; align-items: center; gap: 12px; margin: 2px 0 24px; cursor: pointer; font-size: 14px; color: #b8b2a2; }
        .remember input {
            -webkit-appearance: none;
            appearance: none;
            width: 18px;
            height: 18px;
            display: grid;
            place-content: center;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, .3);
            background: transparent;
            cursor: pointer;
            transition: background .15s ease, border-color .15s ease;
        }
        .remember input:checked { background: var(--gold); border-color: var(--gold); }
        .remember input:checked::after {
            content: '';
            width: 5px;
            height: 10px;
            border: solid #000;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg) translate(-1px, -1px);
        }

        .btn {
            width: 100%;
            padding: 15px 20px;
            border: 0;
            border-radius: 12px;
            background: var(--gold-grad);
            color: #000;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: .01em;
            cursor: pointer;
            transition: filter .15s ease, transform .15s ease, box-shadow .15s ease;
        }
        .btn:hover { filter: brightness(1.08); box-shadow: 0 12px 32px -12px rgba(212, 175, 55, .6); }
        .btn:active { transform: translateY(1px); }

        .card-foot { margin-top: 30px; padding-top: 24px; border-top: 1px solid rgba(255, 255, 255, .10); text-align: center; }
        .back-link { font-size: 14px; font-weight: 500; color: var(--muted); border-radius: 4px; transition: color .15s ease; }
        .back-link:hover { color: var(--gold); }

        .copyright-mobile { margin-top: 24px; text-align: center; font-size: 12.5px; color: var(--faint); }

        .input:focus-visible { outline: none; }
        .btn:focus-visible, .back-link:focus-visible, .eye:focus-visible, .remember input:focus-visible {
            outline: 2px solid var(--gold-light);
            outline-offset: 3px;
        }

        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @media (prefers-reduced-motion: reduce) {
            .form-wrap { animation: none; }
            .input, .btn, .eye, .remember input, .back-link { transition: none; }
        }

        /* ---------- Responsif ---------- */
        @media (min-width: 560px) {
            .card { padding: 44px 40px; }
            .form-panel { padding: 48px 32px; }
        }
        @media (min-width: 1024px) {
            .page { grid-template-columns: 1.1fr 1fr; }
            .brand-panel { display: flex; }
            .brand-mobile, .copyright-mobile { display: none; }
        }
        @media (min-width: 1280px) {
            .brand-panel { padding: 64px 88px; }
        }
    </style>
</head>
<body>

<div class="page">

    {{-- Panel merek (desktop) --}}
    <aside class="brand-panel">
        <a href="{{ route('home') }}" class="brand" aria-label="Kaffah Hijab, ke halaman utama">
            <img src="{{ asset('images/kaffah_hijab.png') }}" alt="Kaffah Hijab" class="brand-logo" width="300" height="120">
        </a>

        <div class="hero">
            <h1>Transaksi, invoice, dan katalog produk dalam satu tempat.</h1>
            <div class="hero-rule" aria-hidden="true"></div>

            <ul class="features">
                <li>
                    <span class="feature-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M3 17h12"/></svg>
                    </span>
                    <span class="txt">Catat setiap transaksi penjualan dengan rapi dan terarsip.</span>
                </li>
                <li>
                    <span class="feature-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h6M7 3h7l5 5v13H7z"/></svg>
                    </span>
                    <span class="txt">Terbitkan invoice profesional untuk pelanggan Anda.</span>
                </li>
                <li>
                    <span class="feature-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0v10l-8 4m8-14l-8 4m0 10L4 17V7m8 4v10"/></svg>
                    </span>
                    <span class="txt">Kelola katalog produk, harga, dan stok kapan saja.</span>
                </li>
            </ul>
        </div>

        <p class="copyright">&copy; {{ date('Y') }} Kaffah Store</p>
    </aside>

    {{-- Panel formulir --}}
    <main class="form-panel">
        <div class="form-wrap">

            <div class="brand-mobile">
                <img src="{{ asset('images/kaffah_hijab.png') }}" alt="Kaffah Hijab" class="brand-logo" width="230" height="92">
            </div>

            <div class="card">
                <div class="card-head">
                    <p class="kicker">Area pengelola</p>
                    <h2>Masuk ke akun Anda</h2>
                    <p>Masukkan email dan kata sandi untuk melanjutkan ke dashboard.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-status" role="status">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <strong>Tidak dapat masuk.</strong>
                        Periksa kembali email dan kata sandi Anda.
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="field">
                        <label for="email">Alamat email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            class="input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="nama@email.com"
                            autocomplete="username"
                            required
                            autofocus
                        >
                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <div class="password-wrap">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                class="input @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi"
                                autocomplete="current-password"
                                required
                            >
                            <button type="button" id="togglePassword" class="eye" aria-label="Tampilkan kata sandi" aria-pressed="false">
                                <svg class="on" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12S6 5 12 5s9.5 7 9.5 7-3.5 7-9.5 7S2.5 12 2.5 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="off" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 6.1A9.8 9.8 0 0112 6c6 0 9.5 6 9.5 6a16 16 0 01-3.2 3.9M6.6 6.7C3.9 8.5 2.5 12 2.5 12s3.5 6 9.5 6c1.5 0 2.8-.4 4-.9M9.9 9.9a3 3 0 004.2 4.2"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <label for="remember" class="remember">
                        <input id="remember" name="remember" type="checkbox" value="1">
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="btn">Masuk ke dashboard</button>
                </form>

                <div class="card-foot">
                    <a href="{{ route('home') }}" class="back-link">Kembali ke halaman utama</a>
                </div>
            </div>

            <p class="copyright-mobile">&copy; {{ date('Y') }} Kaffah Store</p>
        </div>
    </main>
</div>

<script>
    (function () {
        var btn = document.getElementById('togglePassword');
        var input = document.getElementById('password');
        if (!btn || !input) return;
        btn.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.classList.toggle('is-visible', show);
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });
    })();
</script>
</body>
</html>