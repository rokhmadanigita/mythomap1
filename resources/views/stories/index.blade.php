<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MythoMap - Cerita</title>
    <style>
        :root {
            color-scheme: dark;
            font-family: 'Inter', Arial, sans-serif;
            background: #08101a;
            color: #eef2f6;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(238,242,246,0.08), transparent 20%),
                        #08101a;
        }
        a { color: inherit; text-decoration: none; }
        .page-shell { padding: 28px 32px; }
        .page-header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 16px; align-items: center; margin-bottom: 24px; }
        .page-header h1 { margin: 0; font-size: 2rem; }
        .button, .link-button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 18px; border-radius: 999px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.06); color: #eef2f6; transition: transform 0.2s ease, background 0.2s ease; }
        .button:hover, .link-button:hover { transform: translateY(-1px); background: rgba(255,255,255,0.14); }
        .button.primary { background: linear-gradient(135deg, #e77f1b, #f4b92d); color: #08101a; border-color: transparent; }
        .story-list { display: grid; gap: 18px; max-width: 980px; }
        .story-card { padding: 22px; border-radius: 24px; background: rgba(14,22,34,0.94); border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 18px 45px rgba(0,0,0,0.18); }
        .story-card h3 { margin: 0 0 10px; font-size: 1.2rem; color: #fff; }
        .story-card p { margin: 0 0 10px; color: #a8b4c8; line-height: 1.65; }
        .story-card .meta { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
        .story-card .meta span { font-size: 0.9rem; color: #c9d4e4; }
        .story-actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; }
        .story-actions a, .story-actions button { border: none; background: transparent; color: #f9bf63; cursor: pointer; }
        .story-actions button:hover, .story-actions a:hover { text-decoration: underline; }
        .message { padding: 16px; border-radius: 18px; background: rgba(40, 55, 72, 0.9); border: 1px solid rgba(255,255,255,0.08); color: #c3d3eb; }
        form { display: inline; }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="page-header">
            <div>
                <h1>Cerita MythoMap</h1>
                <p style="margin:8px 0 0; color:#90a2bb;">Kumpulan legenda dan kisah budaya dari berbagai penjuru dunia.</p>
            </div>
            <div class="page-actions">
                <a href="{{ url('/') }}" class="link-button">← Kembali ke Peta</a>
                <a href="{{ route('stories.create') }}" class="button primary">Tambah Cerita Baru</a>
            </div>
        </div>

        @if(session('success'))
            <div class="message">{{ session('success') }}</div>
        @endif

        <div class="story-list">
            @foreach($stories as $story)
                <div class="story-card">
                    <div class="meta">
                        <span><strong>Negara:</strong> {{ $story->country }}</span>
                        <span><strong>Kategori:</strong> {{ ucfirst($story->category) }}</span>
                    </div>
                    <h3>{{ $story->title }}</h3>
                    <p>{{ Str::limit($story->description, 140) }}</p>
                    <div class="story-actions">
                        <a href="{{ route('stories.show', $story) }}">Baca selengkapnya</a>
                        <a href="{{ route('stories.edit', $story) }}">Ubah</a>
                        <form action="{{ route('stories.destroy', $story) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</body>
</html>