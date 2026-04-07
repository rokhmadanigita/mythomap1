<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - MythoMap</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: 'Inter', Arial, sans-serif;
            background: #08101a;
            color: #eef2f6;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; background: radial-gradient(circle at top left, rgba(238,242,246,0.08), transparent 20%), #08101a; }
        a { color: inherit; text-decoration: none; }
        .page-shell { display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 24px; }
        .auth-card { width: 100%; max-width: 480px; background: rgba(14,22,34,0.96); border: 1px solid rgba(255,255,255,0.08); border-radius: 32px; box-shadow: 0 30px 80px rgba(0,0,0,0.24); padding: 34px; }
        .auth-card h1 { margin: 0 0 10px; font-size: 2rem; }
        .auth-card p { margin: 0 0 24px; color: #90a2bb; line-height: 1.7; }
        .form-group { display: grid; gap: 10px; margin-bottom: 18px; }
        label { color: #c8d5e3; font-size: 0.95rem; }
        input { width: 100%; border-radius: 16px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.05); color: #eef2f6; padding: 14px 16px; outline: none; }
        input:focus { border-color: rgba(247,187,83,0.55); background: rgba(255,255,255,0.08); }
        .button { width: 100%; display: inline-flex; align-items: center; justify-content: center; padding: 14px 18px; border-radius: 999px; border: none; background: linear-gradient(135deg, #e77f1b, #f4b92d); color: #08101a; font-weight: 700; cursor: pointer; }
        .button:hover { opacity: 0.96; }
        .link-button { color: #7db7ff; font-weight: 700; }
        .link-button:hover { text-decoration: underline; }
        .help-text { color: #90a2bb; font-size: 0.95rem; }
        .show-password { display: flex; align-items: center; gap: 10px; margin-top: 10px; color: #c8d5e3; font-size: 0.95rem; }
        .show-password input { width: auto; }
        .error-list { margin: 16px 0 0; padding: 16px; border-radius: 18px; background: rgba(184, 28, 24, 0.15); color: #ffd5d5; border: 1px solid rgba(255,120,120,0.22); }
        .footer { margin-top: 18px; color: #9aa5b8; }
    </style>
</head>
<body>
    <div class="page-shell">
        <article class="auth-card">
            <h1>Masuk</h1>
            <p>Masuk untuk menambahkan legenda dan mengelola cerita di MythoMap.</p>

            @if($errors->any())
                <div class="error-list">
                    <strong>Terjadi kesalahan:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Kata Sandi</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="show-password">
                    <label for="show_password_login">
                        <input type="checkbox" id="show_password_login"> Tampilkan kata sandi
                    </label>
                </div>
                <button type="submit" class="button">Masuk</button>
            </form>

            <div class="footer">
                Belum punya akun? <a href="{{ route('register') }}" class="link-button">Daftar sekarang</a>.
            </div>
        </article>
    </div>

    <script>
        document.getElementById('show_password_login').addEventListener('change', function () {
            const password = document.getElementById('password');
            password.type = this.checked ? 'text' : 'password';
        });
    </script>
</body>
</html>
