<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explore - MythoMap</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/mythomap.css') }}">
    <style>
        html, body {
            overflow-x: visible !important;
            overflow-y: visible !important;
            height: auto !important;
        }

        .container {
            max-width: 1050px;
            margin: 0 auto;
            padding: 0 24px 60px;
            position: relative;
            z-index: 10;
            overflow: visible !important;
        }

        .header-nav-row {
            position: -webkit-sticky;
            position: sticky;
            top: 5px;
            z-index: 9000;
            background: rgba(8, 5, 3, 0.98);
            backdrop-filter: blur(15px);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
            border-bottom: 1px solid var(--border);
            padding: 15px 24px;
            margin-left: -24px;
            margin-right: -24px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.8);
        }

        .nav-heading-link {
            text-decoration: none;
        }

        .nav-heading-link h2 {
            font-family: 'Cinzel', serif;
            color: var(--gold-light);
            margin: 0;
            font-size: 1.1rem;
            letter-spacing: 1px;
            transition: all 0.3s;
            text-shadow: 0 0 10px rgba(200,146,42,0.4);
        }

        .nav-heading-link h2:hover {
            color: #fff;
            transform: scale(1.02);
            text-shadow: 0 0 20px rgba(200,146,42,0.7);
        }

        .search-heading-group {
            flex-grow: 1;
            max-width: 700px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .search-heading-group h2 {
            font-family: 'Cinzel', serif;
            color: var(--gold-light);
            margin: 0;
            font-size: 1.1rem;
            letter-spacing: 1px;
            white-space: nowrap;
            text-shadow: 0 0 10px rgba(200,146,42,0.4);
        }

        #archiveSearch {
            flex: 1;
            padding: 8px 14px;
            background: rgba(200,146,42,0.08);
            border: 1px solid var(--border);
            color: var(--ink);
            border-radius: 4px;
            font-family: 'Crimson Text', serif;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
        }

        #archiveSearch:focus {
            border-color: var(--gold);
            background: rgba(200,146,42,0.15);
            box-shadow: 0 0 20px rgba(200,146,42,0.3);
        }

        .header-section { text-align: center; margin-bottom: 50px; margin-top: 60px; }
        .header-section h1 { font-family: 'Cinzel', serif; font-size: 3.8rem; color: var(--gold-light); margin-bottom: 10px; text-shadow: 0 0 25px rgba(200,146,42,0.5); }

        .btn-create { display: inline-block; background: var(--gold); color: #000; font-family: 'Cinzel', serif; padding: 10px 24px; text-decoration: none; font-weight: bold; border-radius: 4px; transition: all 0.3s; margin-top: 25px; border: 1px solid var(--gold-light); font-size: 0.9rem; }
        .btn-create:hover { background: var(--gold-light); transform: translateY(-3px); box-shadow: 0 8px 25px rgba(200,146,42,0.5); }

        .story-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-top: 40px;
        }

        @media (max-width: 900px) {
            .story-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .story-grid { grid-template-columns: 1fr; }
        }

        .story-card { background: rgba(15, 10, 5, 0.85); border: 1px solid var(--border); border-radius: 6px; overflow: hidden; transition: all 0.3s; display: flex; flex-direction: column; }
        .story-card:hover { border-color: var(--gold); transform: translateY(-8px); box-shadow: 0 15px 40px rgba(0,0,0,0.6); }

        .card-img { width: 100%; height: 160px; overflow: hidden; background: #111; display: flex; align-items: center; justify-content: center; font-size: 3rem; border-bottom: 1px solid var(--border); }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }

        .card-content { padding: 18px;flex-grow: 1; position: relative; }
        .card-content h3 { font-family: 'Cinzel', serif; color: var(--gold-light); margin-bottom: 8px; font-size: 1.1rem; letter-spacing: 1px; }
        .card-content .meta { color: var(--gold-dim); font-size: 0.8rem; font-style: italic; margin-bottom: 12px; display: block; font-family: 'Cinzel', serif; }
        .card-content p { color: var(--ink-dim); font-size: 0.95rem; line-height: 1.6; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

        .audio-badge {
            position: absolute; top: 18px; right: 18px;
            font-size: 1rem; color: var(--gold-light);
            text-shadow: 0 0 10px rgba(200,146,42,0.6);
        }

        .card-actions { padding: 15px 18px; background: rgba(200,146,42,0.06); border-top: 1px solid rgba(200,146,42,0.15); display: flex; justify-content: space-between; align-items: center; }
        .card-actions a { color: var(--gold-light); text-decoration: none; font-family: 'Cinzel', serif; font-size: 0.8rem; letter-spacing: 1.5px; font-weight: 600; }
        .card-actions a:hover { color: #fff; text-shadow: 0 0 10px var(--gold); }
        .btn-delete { background: none; border: none; color: #ff6b6b; cursor: pointer; font-family: 'Cinzel', serif; font-size: 0.8rem; letter-spacing: 1px; }
    </style>
</head>
<body class="global-grain">
    <div class="global-frame"></div>
    <div class="container">
        <div class="header-nav-row">
            <a href="{{ url('/') }}" class="nav-heading-link">
                <h2 class="cinzel">← Back to World Map</h2>
            </a>

            <div class="search-heading-group">
                <h2 class="cinzel">Search Archive</h2>
                <input type="text" id="archiveSearch" placeholder="Find legends...">
            </div>
        </div>

        <div class="header-section">
            <h1 class="cinzel">The Archives</h1>
            <div class="ornament">✦ ✧ ✦</div>
            <p style="color:var(--ink-dim); font-style:italic; font-size: 1.2rem; margin-top: 10px;">Collection of all recorded legends and myths.</p>
            @auth
                <a href="{{ route('stories.create') }}" class="btn-create">+ Record New Story</a>
            @endauth
        </div>

        <div class="story-grid" id="storyGrid">
            @foreach($stories as $story)
                <div class="story-card">
                    <div class="card-img">
                        @php
                            $images = json_decode($story->image, true);
                            $firstImg = is_array($images) && count($images) > 0 ? $images[0] : null;
                        @endphp
                        @if($firstImg)
                            <img src="{{ asset('storage/' . $firstImg) }}" alt="{{ $story->title }}">
                        @else
                            🌍
                        @endif
                    </div>
                    <div class="card-content">
                        @if($story->audio)
                            <span class="audio-badge" title="Audio Available">🎙️</span>
                        @endif
                        <span class="meta">{{ $story->country }} ◆ {{ ucfirst($story->category) }}</span>
                        <h3>{{ $story->title }}</h3>
                        <p>{{ $story->description }}</p>
                    </div>
                    <div class="card-actions">
                        <a href="{{ route('stories.show', $story) }}">Read More</a>
                        @auth
                            @if(auth()->id() == $story->user_id)
                                <div style="display:flex; gap:15px;">
                                    <a href="{{ route('stories.edit', $story) }}" style="color:var(--ink-dim);">Edit</a>
                                    <form action="{{ route('stories.destroy', $story) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Erase this record from history?')">Delete</button>
                                    </form>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <script>
        document.getElementById('archiveSearch').addEventListener('input', function() {
            const q = this.value.toLowerCase();
            const cards = document.querySelectorAll('.story-card');

            cards.forEach(card => {
                const title = card.querySelector('h3').innerText.toLowerCase();
                const desc = card.querySelector('p').innerText.toLowerCase();
                const meta = card.querySelector('.meta').innerText.toLowerCase();

                if (title.includes(q) || desc.includes(q) || meta.includes(q)) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
