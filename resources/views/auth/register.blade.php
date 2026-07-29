<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - MythoMap</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --gold:        #c8922a;
            --gold-light:  #f0c060;
            --gold-dim:    #8a6020;
            --ink:         #f5ead8;
            --ink-dim:     #b8a080;
            --ink-faint:   #7a6040;
            --border:      rgba(200,146,42,0.35);
            --border-glow: rgba(200,146,42,0.6);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            min-height: 100vh;
            font-family: 'Crimson Text', Georgia, serif;
            color: var(--ink);
            background: #080503;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            pointer-events: none; z-index: 9000;
            opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        body::after {
            content: '';
            position: fixed; inset: 5px;
            pointer-events: none; z-index: 8000;
            border: 1.5px solid;
            border-image: linear-gradient(135deg,
                var(--gold-dim) 0%, var(--gold-light) 25%,
                var(--gold) 50%, var(--gold-light) 75%,
                var(--gold-dim) 100%
            ) 1;
        }

        .bg-glow {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background:
                radial-gradient(ellipse 60% 50% at 50% 50%, rgba(200,146,42,0.06), transparent 70%),
                radial-gradient(ellipse at top left, rgba(120,80,10,0.14), transparent 40%),
                radial-gradient(ellipse at bottom right, rgba(80,40,5,0.14), transparent 40%),
                #080503;
        }

        .page-shell {
            position: relative; z-index: 10;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            min-height: 100vh; padding: 32px 24px;
            gap: 28px;
        }

        .brand-row {
            display: flex; align-items: center; gap: 13px;
            text-decoration: none;
        }

        .brand-logo {
            width: 52px; height: 52px; border-radius: 50%;
            background-image: url("{{ asset('logo.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-color: #fff;
            border: 2px solid var(--gold);
            box-shadow: 0 0 18px rgba(200,146,42,0.5);
            position: relative; overflow: hidden; flex-shrink: 0;
        }

        .brand-text strong {
            display: block;
            font-family: 'Cinzel', serif; font-size: 1.2rem; font-weight: 700;
            letter-spacing: 0.1em; color: var(--gold-light);
            text-shadow: 0 0 18px rgba(200,146,42,0.4);
        }

        .brand-text span {
            display: block; font-style: italic; font-size: 0.72rem;
            color: var(--ink-faint); letter-spacing: 0.05em;
        }

        .auth-card {
            width: 100%; max-width: 500px;
            background: linear-gradient(160deg, rgba(10,6,2,0.97) 0%, rgba(16,10,4,0.96) 100%);
            border: 1px solid var(--border-glow);
            border-radius: 12px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.8), 0 0 40px rgba(200,146,42,0.08), inset 0 1px 0 rgba(255,255,255,0.06);
            overflow: hidden; position: relative;
        }

        .auth-card::before {
            content: '';
            position: absolute; top: 0; left: 10%; right: 10%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold-light), transparent);
            opacity: 0.7;
        }

        .card-header {
            padding: 26px 32px 20px;
            border-bottom: 1px solid rgba(200,146,42,0.2);
            position: relative;
        }

        .card-header::after {
            content: '';
            position: absolute; bottom: 0; left: 24px; right: 24px; height: 1px;
            background: linear-gradient(90deg, transparent, rgba(200,146,42,0.5), transparent);
        }

        .ornament {
            font-size: 0.85rem; letter-spacing: 0.5em;
            color: var(--gold-dim); opacity: 0.65; margin-bottom: 12px;
        }

        .card-header h1 {
            font-family: 'Cinzel', serif; font-size: 1.6rem; font-weight: 700;
            letter-spacing: 0.08em; color: var(--gold-light);
            text-shadow: 0 0 20px rgba(200,146,42,0.35); margin-bottom: 6px;
        }

        .card-header p {
            font-style: italic; font-size: 0.9rem;
            color: var(--ink-faint); line-height: 1.6;
        }

        .card-body { padding: 24px 32px 26px; }

        .error-list {
            margin-bottom: 20px; padding: 14px 16px;
            border-radius: 7px;
            background: rgba(184,28,24,0.14);
            border: 1px solid rgba(255,100,100,0.25);
            color: #ffcccc; font-size: 0.85rem; line-height: 1.7;
        }
        .error-list strong { font-family: 'Cinzel', serif; font-size: 0.78rem; letter-spacing: 0.06em; }
        .error-list ul { margin: 6px 0 0 16px; }

        .form-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 16px;
        }

        @media (max-width: 480px) { .form-row { grid-template-columns: 1fr; } }

        .form-group { margin-bottom: 16px; }

        .form-group label {
            display: block; margin-bottom: 7px;
            font-family: 'Cinzel', serif; font-size: 0.74rem;
            letter-spacing: 0.1em; color: var(--ink-dim); text-transform: uppercase;
        }

        .form-group input {
            width: 100%; padding: 12px 16px;
            background: rgba(200,146,42,0.04);
            border: 1px solid rgba(200,146,42,0.22);
            border-radius: 6px; color: var(--ink);
            font-family: 'Crimson Text', serif; font-size: 1rem;
            outline: none; transition: border-color 0.2s, background 0.2s;
        }

        .form-group input:focus {
            border-color: rgba(200,146,42,0.55);
            background: rgba(200,146,42,0.08);
        }

        .form-group input::placeholder { color: var(--ink-faint); font-style: italic; }

        .password-hint {
            font-size: 0.74rem; color: var(--ink-faint);
            font-style: italic; margin-top: 5px; padding-left: 2px;
        }

        .show-password {
            display: flex; align-items: center; gap: 9px;
            margin-bottom: 22px; cursor: pointer;
        }

        .show-password input[type="checkbox"] {
            width: 16px; height: 16px; padding: 0;
            accent-color: var(--gold); cursor: pointer;
        }

        .show-password span {
            font-size: 0.82rem; color: var(--ink-faint); font-style: italic; cursor: pointer;
        }

        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #b07018, #d09828, #c08020);
            border: 1px solid var(--gold-light);
            border-radius: 6px; cursor: pointer;
            font-family: 'Cinzel', serif; font-size: 0.82rem;
            font-weight: 700; letter-spacing: 0.12em; color: #120900;
            box-shadow: 0 3px 14px rgba(180,100,0,0.4);
            transition: all 0.2s; text-transform: uppercase;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #c88828, #e8b840);
            box-shadow: 0 5px 22px rgba(200,146,42,0.55);
            transform: translateY(-1px);
        }

        .card-footer {
            padding: 16px 32px 22px;
            text-align: center; font-style: italic; font-size: 0.88rem;
            color: var(--ink-faint);
            border-top: 1px solid rgba(200,146,42,0.15);
        }

        .card-footer a {
            color: var(--gold-light); font-style: normal;
            font-family: 'Cinzel', serif; font-size: 0.78rem;
            font-weight: 700; letter-spacing: 0.07em;
            text-decoration: none; transition: color 0.2s;
        }
        .card-footer a:hover { color: #fff; text-shadow: 0 0 10px var(--gold); }

        .bottom-ornament {
            font-family: 'Cinzel', serif; font-size: 0.72rem;
            letter-spacing: 0.2em; color: var(--ink-faint);
            opacity: 0.55; text-align: center;
        }
    </style>
</head>
<body>
    <div class="bg-glow"></div>

    <div class="page-shell">

        <a class="brand-row" href="{{ url('/') }}">
            <div class="brand-logo"></div>
            <div class="brand-text">
                <strong>MythoMap</strong>
                <span>Explore Stories Across the Globe</span>
            </div>
        </a>

        <article class="auth-card">
            <div class="card-header">
                <div class="ornament">· ✦ ·</div>
                <h1>Daftar</h1>
                <p>Buat akun baru untuk mulai menambahkan legenda ke MythoMap.</p>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="error-list">
                        <strong>Terjadi Kesalahan</strong>
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama</label>
                            <input type="text" id="name" name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Nama lengkap"
                                   required autofocus>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email"
                                   value="{{ old('email') }}"
                                   placeholder="nama@email.com"
                                   required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password">Kata Sandi</label>
                        <input type="password" id="password" name="password"
                               placeholder="Minimal 8 karakter"
                               required>
                        <div class="password-hint">Gunakan kombinasi huruf, angka, dan simbol.</div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               placeholder="Ulangi kata sandi"
                               required>
                    </div>

                    <label class="show-password">
                        <input type="checkbox" id="show_pass">
                        <span>Tampilkan kata sandi</span>
                    </label>

                    <button type="submit" class="btn-submit">Buat Akun</button>
                </form>

            </div>

            <div class="card-footer">
                Sudah punya akun? &nbsp;
                <a href="{{ route('login') }}">Masuk Sekarang</a>
            </div>
        </article>

        <div class="bottom-ornament">MythoMap &nbsp;·&nbsp; Explore Stories Across the Globe</div>

    </div>

    <script>
        document.getElementById('show_pass').addEventListener('change', function () {
            const type = this.checked ? 'text' : 'password';
            document.getElementById('password').type = type;
            document.getElementById('password_confirmation').type = type;
        });
    </script>
</body>
</html>
