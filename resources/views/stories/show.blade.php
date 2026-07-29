@php
    $images = [];
    if (!empty($story->image)) {
        $decoded = json_decode($story->image, true);
        if (is_array($decoded)) {
            $images = array_values(array_filter($decoded));
        } else {
            $images = [$story->image];
        }
    }

    $rawDesc = $story->description;

    foreach($images as $i => $imgPath) {
        $rawDesc = str_replace("[IMG_$i]", "##IMG_BLOCK_$i##", $rawDesc);
    }

    $paragraphs = preg_split('/\n\s*\n/', $rawDesc);
    $processedHtml = "";

    foreach($paragraphs as $para) {
        if (trim($para) !== "") {
            $content = e(trim($para));
            $content = str_replace(["\r\n", "\r", "\n"], ' ', $content);
            $processedHtml .= "<p class='story-para'>" . $content . "</p>";
        }
    }

    foreach($images as $i => $imgPath) {
        $imgHtml = '</p><div class="inline-image-wrap"><img src="'.asset('storage/' . $imgPath).'" onclick="openLightbox('.$i.')" style="cursor:pointer;"></div><p class="story-para">';
        $processedHtml = str_replace("##IMG_BLOCK_$i##", $imgHtml, $processedHtml);
    }

    $processedHtml = str_replace("<p class='story-para'></p>", "", $processedHtml);

    $usedImageIndexes = [];
    foreach($images as $i => $imgPath) {
        if (str_contains($story->description, "[IMG_$i]")) {
            $usedImageIndexes[] = $i;
        }
    }

    $remainingImages = [];
    foreach($images as $i => $imgPath) {
        if (!in_array($i, $usedImageIndexes)) {
            $remainingImages[$i] = $imgPath;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $story->title }} - MythoMap</title>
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
            --border:      rgba(200,146,42,0.32);
            --border-glow: rgba(200,146,42,0.6);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Crimson Text', Georgia, serif;
            background: #080503;
            color: var(--ink);
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            pointer-events: none; z-index: 9000;
            opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        .frame {
            position: fixed; inset: 5px;
            pointer-events: none; z-index: 8000;
            border: 1.5px solid;
            border-image: linear-gradient(135deg, var(--gold-dim) 0%, var(--gold-light) 25%, var(--gold) 50%, var(--gold-light) 75%, var(--gold-dim) 100%) 1;
        }

        .topbar {
            position: sticky; top: 0; z-index: 1000; height: 72px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 36px;
            background: linear-gradient(180deg, rgba(6,3,1,0.99) 0%, rgba(10,6,2,0.96) 100%);
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(12px);
        }

        .brand-row { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .brand-logo {
            width: 42px; height: 42px; border-radius: 50%;
            background-image: url("{{ asset('logo.jpeg') }}");
            background-size: cover; background-position: center;
            border: 2px solid var(--gold); box-shadow: 0 0 14px rgba(200,146,42,0.45);
        }
        .brand-text strong { display: block; font-family: 'Cinzel', serif; font-size: 1.1rem; color: var(--gold-light); letter-spacing: 0.1em; }
        .brand-text span { display: block; font-style: italic; font-size: 0.72rem; color: var(--ink-faint); }

        /* BACK TO MAP - TETAP BESAR */
        .btn-back {
            display: inline-flex; align-items: center; gap: 10px;
            font-family: 'Cinzel', serif; font-size: 0.95rem; color: var(--gold-light);
            text-decoration: none; padding: 12px 28px;
            border: 1px solid var(--gold-dim); border-radius: 5px; transition: 0.3s;
            background: rgba(200,146,42,0.05);
            letter-spacing: 1.5px;
            text-transform: uppercase;
        }
        .btn-back:hover { color: #fff; border-color: var(--gold-light); background: rgba(200,146,42,0.15); transform: translateY(-1px); }

        .container { max-width: 960px; margin: 0 auto; padding: 52px 24px 80px; position: relative; z-index: 10; }

        .story-header { text-align: center; margin-bottom: 44px; }
        .story-header h1 {
            font-family: 'Cinzel', serif; font-size: clamp(2.2rem, 6vw, 3.8rem);
            color: var(--gold-light); text-shadow: 0 0 30px rgba(200,146,42,0.35);
            margin-bottom: 24px; letter-spacing: 0.06em; line-height: 1.2;
        }

        .story-meta { display: flex; justify-content: center; gap: 12px; flex-wrap: wrap; align-items: center; }
        .meta-badge {
            font-family: 'Cinzel', serif; font-size: 0.8rem; padding: 6px 16px;
            border: 1px solid var(--border); color: var(--ink-dim);
            text-transform: uppercase; letter-spacing: 1.5px;
            background: rgba(200,146,42,0.05);
            border-radius: 4px;
        }
        .meta-badge.country { color: var(--gold-light); border-color: rgba(200,146,42,0.3); }

        .admin-actions { display: flex; justify-content: center; gap: 15px; margin-top: 25px; }
        .btn-edit {
            font-family: 'Cinzel', serif; font-size: 0.8rem; color: var(--gold-light);
            text-decoration: none; padding: 8px 20px; border: 1px solid rgba(200,146,42,0.3);
            border-radius: 4px; transition: 0.3s; background: rgba(200,146,42,0.05);
            letter-spacing: 1px;
        }
        .btn-edit:hover { background: rgba(200,146,42,0.15); border-color: var(--gold-light); color: #fff; }

        .btn-delete {
            font-family: 'Cinzel', serif; font-size: 0.8rem; color: #ff6b6b;
            background: rgba(220,80,80,0.05); border: 1px solid rgba(220,80,80,0.3);
            padding: 8px 20px; border-radius: 4px; cursor: pointer; transition: 0.3s;
            letter-spacing: 1px;
        }
        .btn-delete:hover { background: rgba(220,80,80,0.15); border-color: #ff6b6b; color: #fff; }

        .story-card {
            background: linear-gradient(160deg, rgba(10,6,2,0.95) 0%, rgba(16,10,4,0.92) 100%);
            border: 1px solid var(--border); border-radius: 10px; overflow: hidden;
            box-shadow: 0 24px 70px rgba(0,0,0,0.65);
        }

        .images-section { padding: 28px 28px 0; }
        .single-image-wrap { width: 100%; border: 1px solid var(--border); border-radius: 6px; overflow: hidden; margin-bottom: 28px; background: rgba(0,0,0,0.3); }
        .single-image-wrap img { width: 100%; height: auto; display: block; cursor: pointer; }

        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 14px; margin-bottom: 28px; }
        .gallery-cell { border: 1px solid var(--border); border-radius: 6px; overflow: hidden; cursor: pointer; transition: 0.2s; background: rgba(0,0,0,0.3); }
        .gallery-cell img { width: 100%; height: auto; display: block; }

        .audio-section { padding: 0 32px 20px; text-align: center; }
        .audio-player { width: 100%; max-width: 500px; filter: sepia(0.5) contrast(1.2); opacity: 0.8; }

        .description-section { padding: 20px 40px 40px; }
        .description-label { font-family: 'Cinzel', serif; font-size: 0.7rem; letter-spacing: 0.2em; color: var(--gold-dim); margin-bottom: 24px; text-transform: uppercase; text-align: center; }
        .description { font-size: 1.3rem; line-height: 1.9; color: var(--ink-dim); text-align: center; max-width: 850px; margin: 0 auto; }
        .story-para { margin-bottom: 1.8rem; }

        .inline-image-wrap { margin: 35px 0; text-align: center; }
        .inline-image-wrap img { max-width: 100%; border: 1px solid var(--border); border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }

        .lightbox { display: none; position: fixed; inset: 0; z-index: 9500; background: rgba(4,2,1,0.95); align-items: center; justify-content: center; backdrop-filter: blur(8px); }
        .lightbox.open { display: flex; }
        .lightbox img { max-width: 90vw; max-height: 90vh; border: 1px solid var(--border-glow); border-radius: 6px; box-shadow: 0 20px 60px rgba(0,0,0,0.9); }
        .lightbox-close { position: absolute; top: 20px; right: 24px; color: var(--ink-dim); cursor: pointer; font-size: 1.5rem; background: none; border: none; }

        footer { text-align: center; margin-top: 56px; padding-bottom: 40px; color: var(--ink-faint); font-style: italic; }
    </style>
</head>
<body>
    <div class="frame"></div>
    <header class="topbar">
        <a class="brand-row" href="{{ url('/') }}">
            <div class="brand-logo"></div>
            <div class="brand-text"><strong>MythoMap</strong><span>Explore Legends</span></div>
        </a>
        <a href="{{ url('/') }}" class="btn-back">← Back to Map</a>
    </header>

    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" id="lbClose">&times;</button>
        <img src="" id="lbImg">
    </div>

    <div class="container">
        <div class="story-header">
            <h1>{{ $story->title }}</h1>
            <div class="story-meta">
                <span class="meta-badge country">{{ $story->country }}</span>
                <span class="meta-badge">{{ ucfirst($story->category) }}</span>
            </div>
            @auth @if(auth()->id() == $story->user_id)
                <div class="admin-actions">
                    <a href="{{ route('stories.edit', $story) }}" class="btn-edit">✦ EDIT</a>
                    <form action="{{ route('stories.destroy', $story) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete" onclick="return confirm('Erase history?')">✦ DELETE</button>
                    </form>
                </div>
            @endif @endauth
        </div>

        <div class="story-card">
            @if(!empty($remainingImages))
                <div class="images-section">
                    @if(count($remainingImages) === 1)
                        @php $idx = array_key_first($remainingImages); @endphp
                        <div class="single-image-wrap">
                            <img src="{{ asset('storage/' . $remainingImages[$idx]) }}" onclick="openLightbox({{ $idx }})">
                        </div>
                    @else
                        <div class="gallery-grid">
                            @foreach($remainingImages as $i => $imgPath)
                                <div class="gallery-cell" onclick="openLightbox({{ $i }})">
                                    <img src="{{ asset('storage/' . $imgPath) }}">
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if($story->audio)
                <div class="audio-section">
                    <audio controls class="audio-player">
                        <source src="{{ asset('storage/' . $story->audio) }}" type="audio/mpeg">
                    </audio>
                </div>
            @endif

            <div class="description-section">
                <div class="description-label">The Legend</div>
                <div class="description">
                    {!! $processedHtml !!}
                </div>
            </div>
        </div>

        <footer>&copy; {{ date('Y') }} MythoMap</footer>
    </div>

    <script>
        const images = {!! json_encode(array_map(function($path) { return asset('storage/' . $path); }, $images)) !!};
        function openLightbox(index) {
            document.getElementById('lbImg').src = images[index];
            document.getElementById('lightbox').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        document.getElementById('lbClose').onclick = () => {
            document.getElementById('lightbox').classList.remove('open');
            document.body.style.overflow = '';
        };
    </script>
</body>
</html>
