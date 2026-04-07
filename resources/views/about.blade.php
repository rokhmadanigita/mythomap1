<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang - MythoMap</title>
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
        .page-shell { padding: 28px 32px; }
        .page-header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 18px; align-items: flex-start; margin-bottom: 28px; }
        .page-header h1 { margin: 0; font-size: 2.2rem; }
        .button { display: inline-flex; align-items: center; justify-content: center; padding: 12px 18px; border-radius: 999px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.06); color: #eef2f6; transition: transform 0.2s ease, background 0.2s ease; }
        .button:hover { transform: translateY(-1px); background: rgba(255,255,255,0.14); }
        .content-card { background: rgba(14,22,34,0.95); border: 1px solid rgba(255,255,255,0.08); border-radius: 28px; padding: 28px; box-shadow: 0 24px 70px rgba(0,0,0,0.18); max-width: 940px; }
        .content-card p { margin: 0 0 18px; line-height: 1.8; color: #c7d2df; }
        .feature-grid { display: grid; gap: 18px; margin-top: 18px; }
        .feature-item { padding: 20px; border-radius: 22px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); }
        .feature-item h3 { margin: 0 0 10px; color: #fff; }
        .feature-item p { margin: 0; color: #9db0cc; }
        @media (min-width: 720px) { .feature-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="page-header">
            <div>
                <h1>Tentang MythoMap</h1>
                <p style="margin:8px 0 0; color:#90a2bb; max-width: 640px;">MythoMap mengumpulkan legenda, mitos, dan cerita budaya dari berbagai belahan dunia dan menempatkannya pada peta interaktif.</p>
            </div>
            <a href="{{ url('/') }}" class="button">← Kembali ke Peta</a>
        </div>
        <div class="content-card">
            <p>Tujuan MythoMap adalah membantu pengguna menemukan cerita budaya dengan cara yang visual, modern, dan mudah diakses. Setiap legenda dikaitkan dengan lokasi geografis, kategori, dan garis besar cerita untuk pengalaman eksplorasi yang imersif.</p>
            <p>Di sini, kamu bisa menjelajahi kisah mitologi, folklor, dan legenda urban dalam satu peta dunia. Cerita dapat ditambahkan oleh pengguna terdaftar sehingga komunitas dapat ikut memelihara koleksi kisah mitos.</p>
            <div class="feature-grid">
                <div class="feature-item">
                    <h3>Peta Interaktif</h3>
                    <p>Temukan legenda berdasarkan negara dan koordinat, lalu klik marker untuk membaca cerita lengkap.</p>
                </div>
                <div class="feature-item">
                    <h3>Kategori Cerita</h3>
                    <p>Filter cerita berdasarkan mitologi, folklor, atau legenda urban untuk melihat kisah sesuai minat.</p>
                </div>
                <div class="feature-item">
                    <h3>Tambah Cerita</h3>
                    <p>Pengguna terdaftar dapat menambahkan legenda baru lengkap dengan lokasi dan deskripsi singkat.</p>
                </div>
                <div class="feature-item">
                    <h3>Desain Gelap</h3>
                    <p>Tampilan clean dan atmosfer gelap mendukung pengalaman eksplorasi tema mitos dan legenda.</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>