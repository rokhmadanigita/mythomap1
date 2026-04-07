<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $story->title }} - MythoMap</title>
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
        .page-header { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 16px; align-items: center; margin-bottom: 24px; }
        .page-header h1 { margin: 0; font-size: 2rem; }
        .button { display: inline-flex; align-items: center; justify-content: center; padding: 12px 18px; border-radius: 999px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.06); color: #eef2f6; transition: transform 0.2s ease, background 0.2s ease; }
        .button:hover { transform: translateY(-1px); background: rgba(255,255,255,0.14); }
        .story-shell { max-width: 840px; background: rgba(14,22,34,0.95); border: 1px solid rgba(255,255,255,0.08); border-radius: 28px; padding: 28px; box-shadow: 0 24px 70px rgba(0,0,0,0.18); }
        .story-meta { display: flex; flex-wrap: wrap; gap: 12px; margin: 16px 0; color: #a8b4c8; }
        .story-meta span { display: inline-flex; gap: 8px; align-items: center; padding: 10px 14px; border-radius: 999px; background: rgba(255,255,255,0.05); }
        .story-image { width: 100%; border-radius: 24px; margin: 24px 0; object-fit: cover; }
        .story-gallery { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin: 24px 0; }
        .story-gallery-item { position: relative; overflow: hidden; border-radius: 16px; aspect-ratio: 4/3; }
        .story-gallery-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
        .story-gallery-item:hover img { transform: scale(1.05); }
        .story-description { line-height: 1.8; color: #d4dce8; }
        .story-footer { margin-top: 24px; color: #8a9bb4; }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="page-header">
            <div>
                <h1>{{ $story->title }}</h1>
                <p style="margin:8px 0 0; color:#90a2bb;">Detail legenda dan lokasi pada peta MythoMap.</p>
            </div>
            <a href="{{ route('stories.index') }}" class="button">← Kembali</a>
        </div>

        <div class="story-shell">
            <div class="story-meta">
                <span><strong>Negara</strong> {{ $story->country }}</span>
                <span><strong>Kategori</strong> {{ ucfirst($story->category) }}</span>
                <span><strong>Koordinat</strong> {{ $story->latitude }}, {{ $story->longitude }}</span>
            </div>

            @if($story->image)
                @php
                    // Check if image field contains JSON array
                    $images = json_decode($story->image, true);
                    if ($images === null) {
                        // Single image (legacy format)
                        $images = [$story->image];
                    }
                @endphp
                
                @if(count($images) > 1)
                    <div class="story-gallery">
                        @foreach($images as $imagePath)
                            <div class="story-gallery-item">
                                <img src="{{ asset('storage/' . $imagePath) }}" alt="{{ $story->title }}">
                            </div>
                        @endforeach
                    </div>
                @else
                    <img src="{{ asset('storage/' . $images[0]) }}" alt="{{ $story->title }}" class="story-image">
                @endif
            @endif

            <div class="story-description">
                <p>{{ $story->description }}</p>
            </div>

            @if($story->user)
                <div class="story-footer">Ditambahkan oleh {{ $story->user->name }}</div>
            @endif
        </div>
    </div>
</body>
</html>