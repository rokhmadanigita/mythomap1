<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About - MythoMap</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mythomap.css') }}">
    <style>
        .container { max-width: 900px; margin: 0 auto; padding: 80px 24px; position: relative; z-index: 10; }
        .about-card { background: rgba(15, 10, 5, 0.7); border: 1px solid var(--border); padding: 50px; border-radius: 4px; box-shadow: 0 30px 100px rgba(0,0,0,0.5); }
        .about-card h1 { color: var(--gold-light); font-size: 3rem; margin-bottom: 20px; text-align: center; }
        .about-card p { font-size: 1.25rem; line-height: 1.8; color: var(--ink-dim); margin-bottom: 24px; text-align: justify; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; margin-top: 50px; }
        .feature-item { border: 1px solid rgba(200,146,42,0.2); padding: 25px; background: rgba(200,146,42,0.03); border-radius: 2px; }
        .feature-item h3 { font-family: 'Cinzel', serif; color: var(--gold); margin-bottom: 12px; font-size: 1.1rem; }
        .feature-item p { font-size: 1rem; color: var(--ink-faint); margin: 0; text-align: left; }
        .btn-home { display: inline-block; margin-top: 40px; font-family: 'Cinzel', serif; color: var(--gold-light); text-decoration: none; border-bottom: 1px solid var(--gold-dim); padding-bottom: 4px; transition: all 0.3s; }
        .btn-home:hover { color: var(--ink); border-color: var(--gold-light); letter-spacing: 1px; }
    </style>
</head>
<body class="global-grain">
    <div class="global-frame"></div>
    <div class="container">
        <div class="about-card">
            <h1 class="cinzel">MythoMap</h1>
            <div class="ornament">✦ ✧ ✦</div>
            <p>MythoMap adalah arsip digital yang didedikasikan untuk melestarikan legenda kuno, cerita rakyat, dan kisah mitos dari setiap sudut dunia. Misi kami adalah menghubungkan penjelajah modern dengan kebijaksanaan masa lalu yang tak lekang oleh waktu melalui pengalaman visual yang interaktif.</p>
            <p>Setiap budaya memiliki ceritanya sendiri yang menjelaskan hal-hal yang tidak dapat dijelaskan. Baik itu epik heroik dari Mediterania atau legenda urban misterius dari Asia modern, MythoMap menempatkan narasi-narasi ini pada tempatnya: di peta sejarah manusia.</p>

            <div class="feature-grid">
                <div class="feature-item">
                    <h3>Peta Interaktif</h3>
                    <p>Menjelajah melalui geografi dan waktu. Temukan legenda dengan mengklik penanda di berbagai benua.</p>
                </div>
                <div class="feature-item">
                    <h3>Kategori Terkurasi</h3>
                    <p>Saring berdasarkan Mitologi, Cerita Rakyat, atau Legenda Urban untuk menemukan jenis misteri yang Anda cari.</p>
                </div>
                <div class="feature-item">
                    <h3>Digerakkan Komunitas</h3>
                    <p>Pencerita yang terdaftar dapat menyumbangkan legenda baru, memastikan arsip ini terus berkembang.</p>
                </div>
                <div class="feature-item">
                    <h3>Estetika Mitologis</h3>
                    <p>Dirancang untuk membangkitkan nuansa perkamen tua dan artefak emas, menghormati semangat dari setiap cerita.</p>
                </div>
            </div>

            <div style="text-align: center;">
                <a href="{{ url('/') }}" class="btn-home">← Back to Map</a>
            </div>
        </div>
    </div>
</body>
</html>
