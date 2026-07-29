<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MythoMap - Jelajahi Legenda Dunia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        :root {
            --gold:        #c8922a;
            --gold-light:  #f0c060;
            --gold-dim:    #8a6020;
            --ink:         #f5ead8;
            --ink-dim:     #b8a080;
            --ink-faint:   #7a6040;
            --border:      rgba(200,146,42,0.35);
            --border-glow: rgba(200,146,42,0.65);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100vh;
            overflow: hidden;
            font-family: 'Crimson Text', Georgia, serif;
            background: #080503;
            color: var(--ink);
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            pointer-events: none; z-index: 9000;
            opacity: 0.04;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        .global-frame {
            position: fixed; inset: 5px;
            pointer-events: none; z-index: 8000;
            border: 1.5px solid;
            border-image: linear-gradient(135deg,
                var(--gold-dim) 0%,
                var(--gold-light) 25%,
                var(--gold) 50%, var(--gold-light) 75%,
                var(--gold-dim) 100%
            ) 1;
            box-shadow: inset 0 0 60px rgba(0,0,0,0.3), 0 0 30px rgba(0,0,0,0.6);
        }

        .topbar {
            position: relative; z-index: 1000;
            height: 70px;
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 36px;
            background: linear-gradient(180deg, #060402 0%, #0d0806 100%);
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .topbar::after {
            content: '';
            position: absolute; bottom: 0; left: 8%; right: 8%;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(200,146,42,0.7), transparent);
        }

        .brand { display: flex; align-items: center; gap: 14px; }

        .brand-logo {
            width: 52px; height: 52px;
            border-radius: 50%;
            position: relative; flex-shrink: 0;
            background-image: url("{{ asset('logo.jpeg') }}");
            background-size: cover;
            background-position: center;
            background-color: #fff;
            border: 2px solid var(--gold);
            box-shadow: 0 0 20px rgba(200,146,42,0.5);
            overflow: hidden;
        }

        .brand-text { line-height: 1.15; }

        .brand-text strong {
            display: block;
            font-family: 'Cinzel', serif;
            font-size: 1.3rem; font-weight: 700;
            letter-spacing: 0.1em;
            color: var(--gold-light);
            text-shadow: 0 0 20px rgba(200,146,42,0.45);
        }

        .brand-text span {
            display: block;
            font-family: 'Crimson Text', serif;
            font-size: 0.74rem; font-style: italic;
            color: var(--ink-faint);
            letter-spacing: 0.05em;
        }

        .nav-links { display: flex; align-items: center; gap: 4px; }

        .nav-links a {
            font-family: 'Cinzel', serif;
            font-size: 0.78rem; letter-spacing: 0.1em;
            color: var(--ink-dim); text-decoration: none;
            padding: 6px 14px; border-radius: 4px;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--gold-light); }
        .nav-sep { color: rgba(200,146,42,0.4); font-size: 0.4rem; margin: 0 2px; }

        .nav-actions { display: flex; gap: 10px; align-items: center; }

        .btn {
            font-family: 'Cinzel', serif;
            font-size: 0.76rem; letter-spacing: 0.09em;
            padding: 8px 20px; border-radius: 5px;
            cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center;
            transition: all 0.2s; border: none;
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid rgba(200,146,42,0.3);
            color: var(--ink-dim);
        }
        .btn-ghost:hover { border-color: var(--gold); color: var(--gold-light); background: rgba(200,146,42,0.08); }

        .btn-gold {
            background: linear-gradient(135deg, #b87820, #d4a030, #c88828);
            border: 1px solid var(--gold-light);
            color: #120900; font-weight: 700;
            box-shadow: 0 2px 14px rgba(200,146,42,0.35);
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #c88828, #e8b840);
            box-shadow: 0 4px 22px rgba(200,146,42,0.55);
            transform: translateY(-1px);
        }

        .app-shell {
            display: grid;
            grid-template-columns: 295px 1fr;
            height: calc(100vh - 70px);
            overflow: hidden;
        }

        .legend-panel {
            background: linear-gradient(160deg, #0a0603 0%, #100804 100%);
            border-right: 1px solid var(--border);
            display: flex; flex-direction: column;
            overflow: hidden; position: relative;
        }

        .legend-panel::after {
            content: '';
            position: absolute; top: 0; right: -1px;
            width: 1px; height: 100%;
            background: linear-gradient(180deg, transparent 5%, var(--gold) 30%, var(--gold-light) 50%, var(--gold) 70%, transparent 95%);
            opacity: 0.35;
        }

        .panel-header {
            padding: 18px 20px 14px;
            border-bottom: 1px solid rgba(200,146,42,0.2);
            flex-shrink: 0; position: relative;
        }

        .panel-header::after {
            content: '';
            position: absolute; bottom: 0; left: 16px; right: 16px; height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            opacity: 0.5;
        }

        .panel-header-row { display: flex; align-items: center; gap: 9px; margin-bottom: 3px; }

        .panel-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--gold); box-shadow: 0 0 7px var(--gold);
            flex-shrink: 0;
        }

        .panel-header h2 {
            font-family: 'Cinzel', serif;
            font-size: 0.94rem; font-weight: 700;
            letter-spacing: 0.12em; color: var(--gold-light);
            text-shadow: 0 0 12px rgba(200,146,42,0.4);
        }

        .panel-header p {
            font-style: italic; font-size: 0.8rem;
            color: var(--ink-faint); padding-left: 17px;
        }

        .ornament {
            text-align: center; color: var(--gold-dim);
            font-size: 0.9rem; letter-spacing: 0.5em;
            padding: 8px 0; opacity: 0.65; flex-shrink: 0;
        }

        .legend-list {
            flex: 1; overflow-y: auto; /* Allow scroll to see ALL legends */
            padding: 4px 12px 12px;
            display: flex; flex-direction: column; gap: 9px;
            scrollbar-width: thin;
            scrollbar-color: var(--gold-dim) transparent;
        }

        .legend-list::-webkit-scrollbar { width: 4px; }
        .legend-list::-webkit-scrollbar-thumb { background: var(--gold-dim); border-radius: 10px; }

        .legend-card {
            display: flex; gap: 11px; align-items: flex-start;
            padding: 11px 13px;
            background: rgba(200,146,42,0.03);
            border: 1px solid rgba(200,146,42,0.18);
            border-radius: 5px; cursor: pointer;
            transition: all 0.22s;
        }

        .legend-card:hover {
            border-color: rgba(200,146,42,0.5);
            background: rgba(200,146,42,0.08);
            transform: translateX(4px);
            box-shadow: -3px 0 0 var(--gold), 0 4px 18px rgba(0,0,0,0.4);
        }

        .legend-card-img {
            width: 52px; height: 52px; border-radius: 4px;
            border: 1px solid rgba(200,146,42,0.35);
            background: linear-gradient(135deg, rgba(200,146,42,0.12), rgba(10,6,2,0.6));
            flex-shrink: 0; overflow: hidden;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.55rem;
        }

        .legend-card-img img { width: 100%; height: 100%; object-fit: cover; }

        .legend-card-body { flex: 1; min-width: 0; }

        .legend-card-body h3 {
            font-family: 'Cinzel', serif; font-size: 0.87rem;
            color: var(--ink); letter-spacing: 0.04em;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .legend-card-body .country {
            font-size: 0.78rem; color: var(--ink-dim);
            margin: 2px 0 5px; font-style: italic;
        }

        .legend-card-body .desc {
            font-size: 0.74rem; color: var(--ink-faint);
            line-height: 1.45;
            display: -webkit-box; -webkit-line-clamp: 2;
            -webkit-box-orient: vertical; overflow: hidden;
        }

        .audio-badge {
            display: inline-flex; align-items: center; gap: 4px;
            font-size: 0.65rem; color: var(--gold-light);
            background: rgba(200,146,42,0.15);
            padding: 2px 6px; border-radius: 3px;
            margin-top: 4px; font-family: 'Cinzel', serif;
        }

        .map-area {
            position: relative; overflow: hidden; background: #080503;
        }

        #map {
            position: absolute; inset: 0;
            width: 100%; height: 100%;
            filter: sepia(0.25) saturate(0.75) brightness(0.85) hue-rotate(-5deg);
        }

        .map-area::before {
            content: '';
            position: absolute; inset: 0; pointer-events: none; z-index: 10;
            background:
                radial-gradient(ellipse at 5% 5%,   rgba(160,100,10,0.22) 0%, transparent 35%),
                radial-gradient(ellipse at 95% 95%,  rgba(100,50,5,0.22)  0%, transparent 35%),
                radial-gradient(ellipse at 50% 50%,  transparent 50%, rgba(0,0,0,0.38) 100%);
        }

        .story-popup {
            position: absolute; top: 50%; left: 60%;
            transform: translate(-50%, -50%);
            width: 285px; z-index: 50;
            background: linear-gradient(160deg, #0c0703 0%, #160c04 100%);
            border: 1px solid var(--border-glow);
            border-radius: 8px; overflow: hidden; display: none;
            box-shadow: 0 20px 60px rgba(0,0,0,0.85), 0 0 40px rgba(200,146,42,0.12);
            backdrop-filter: blur(18px);
        }

        .story-popup.visible { display: block; animation: fadeUp 0.24s cubic-bezier(0.175,0.885,0.32,1.275); }

        @keyframes fadeUp {
            from { opacity: 0; transform: translate(-50%, -47%) scale(0.93); }
            to   { opacity: 1; transform: translate(-50%, -50%) scale(1); }
        }

        .popup-img-wrap {
            width: 100%; height: 135px;
            background: linear-gradient(135deg, #180e04, #2a1a06);
            display: flex; align-items: center; justify-content: center;
            font-size: 3.8rem; position: relative; overflow: hidden;
        }

        .popup-img-wrap img {
            position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;
        }

        .popup-img-wrap::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(0deg, rgba(22,12,4,0.65), transparent 55%);
        }

        .popup-body { padding: 16px 18px 18px; }

        .popup-title {
            font-family: 'Cinzel', serif; font-size: 1.1rem;
            color: var(--gold-light); margin-bottom: 2px;
        }

        .popup-country {
            font-family: 'Cinzel', serif; font-size: 0.68rem;
            letter-spacing: 0.1em; color: var(--gold);
            font-weight: 700; margin-bottom: 9px;
        }

        .popup-desc {
            font-size: 0.84rem; color: var(--ink-dim);
            line-height: 1.6; margin-bottom: 14px;
        }

        .btn-discover {
            display: block; width: 100%; text-align: center;
            padding: 10px;
            background: linear-gradient(135deg, #b07018, #d09828);
            border: 1px solid rgba(200,146,42,0.4);
            border-radius: 5px; color: #120900;
            font-family: 'Cinzel', serif; font-size: 0.76rem;
            font-weight: 700; letter-spacing: 0.1em;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(180,100,0,0.35);
            transition: all 0.2s;
        }
        .btn-discover:hover { background: linear-gradient(135deg, #c88828, #e8b840); box-shadow: 0 4px 18px rgba(200,146,42,0.5); }

        .popup-close {
            position: absolute; top: 9px; right: 11px;
            width: 26px; height: 26px; border-radius: 50%;
            background: rgba(0,0,0,0.6);
            border: 1px solid rgba(200,146,42,0.3);
            color: var(--ink-dim); font-size: 0.95rem;
            cursor: pointer; display: grid; place-items: center;
            transition: all 0.2s; z-index: 2;
        }
        .popup-close:hover { background: rgba(200,146,42,0.2); color: var(--gold-light); }

        .search-bar {
            position: absolute; bottom: 0; left: 0; right: 0; z-index: 40;
            padding: 12px 18px;
            background: linear-gradient(0deg, rgba(6,3,1,0.97) 0%, rgba(10,6,2,0.85) 100%);
            border-top: 1px solid var(--border);
            display: flex; gap: 12px; align-items: center;
        }

        .search-bar::before {
            content: '';
            position: absolute; top: 0; left: 10%; right: 10%; height: 1px;
            background: linear-gradient(90deg, transparent, var(--gold-light), transparent);
            opacity: 0.45;
        }

        .search-wrap { flex: 1; position: relative; min-width: 0; display: flex; align-items: center; gap: 10px; }

        .search-icon { color: var(--ink-faint); font-size: 0.9rem; flex-shrink: 0; }

        .search-input {
            flex: 1; background: transparent;
            border: none; outline: none;
            color: var(--ink); font-family: 'Crimson Text', serif;
            font-size: 0.98rem; font-style: italic;
        }
        .search-input::placeholder { color: var(--ink-faint); }

        .chip-group { display: flex; gap: 7px; flex-wrap: wrap; }

        .chip {
            display: flex; align-items: center; gap: 5px;
            padding: 7px 14px; border-radius: 5px;
            border: 1px solid rgba(200,146,42,0.22);
            background: rgba(200,146,42,0.04);
            color: var(--ink-dim); cursor: pointer;
            font-family: 'Cinzel', serif; font-size: 0.7rem;
            letter-spacing: 0.07em; transition: all 0.2s; white-space: nowrap;
        }
        .chip:hover, .chip.active {
            background: rgba(200,146,42,0.16);
            border-color: var(--gold); color: var(--gold-light);
            box-shadow: 0 2px 10px rgba(200,146,42,0.18);
        }

        .leaflet-control-zoom {
            border: 1px solid var(--border) !important;
            border-radius: 5px !important; overflow: hidden;
            background: rgba(8,5,2,0.92) !important;
            box-shadow: 0 4px 18px rgba(0,0,0,0.6) !important;
        }
        .leaflet-control-zoom a {
            color: var(--ink-dim) !important; background: transparent !important;
            width: 34px !important; height: 34px !important; line-height: 34px !important;
            font-size: 1.05rem !important; border-color: var(--border) !important;
            transition: all 0.2s !important;
        }
        .leaflet-control-zoom a:hover { color: var(--gold-light) !important; background: rgba(200,146,42,0.1) !important; }
        .leaflet-control-attribution { display: none !important; }
        .leaflet-control-scale-line {
            border-color: var(--gold-dim) !important; color: var(--ink-dim) !important;
            background: rgba(8,5,2,0.8) !important;
            font-family: 'Cinzel', serif !important; font-size: 0.6rem !important;
        }

        .custom-marker { width: 30px; height: 30px; }

        .marker-ring {
            width: 30px; height: 30px; border-radius: 50%;
            background: radial-gradient(circle, rgba(200,146,42,0.18), transparent 70%);
            border: 2px solid var(--gold);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 12px rgba(200,146,42,0.45);
            animation: markerPulse 2.8s ease-in-out infinite;
        }

        .marker-core {
            width: 9px; height: 9px; border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, var(--gold-light), var(--gold));
            box-shadow: 0 0 8px var(--gold);
        }

        @keyframes markerPulse {
            0%, 100% { box-shadow: 0 0 12px rgba(200,146,42,0.45); }
            50%       { box-shadow: 0 0 22px rgba(200,146,42,0.75); }
        }

        .leaflet-popup-content-wrapper {
            background: rgba(8,5,2,0.97) !important;
            border: 1px solid var(--border-glow) !important;
            border-radius: 7px !important; color: var(--ink) !important;
            box-shadow: 0 8px 32px rgba(0,0,0,0.7) !important;
        }
        .leaflet-popup-tip { background: rgba(8,5,2,0.97) !important; }
        .leaflet-popup-content h3 { font-family: 'Cinzel', serif; color: var(--gold-light); font-size: 0.9rem; margin-bottom: 5px; }
        .leaflet-popup-content p { color: var(--ink-dim); font-size: 0.82rem; margin: 2px 0; }
        .leaflet-popup-content a {
            display: inline-block; margin-top: 8px; padding: 6px 14px;
            border-radius: 4px; background: linear-gradient(135deg, #b07018, #d09828);
            color: #120900; font-family: 'Cinzel', serif;
            font-size: 0.7rem; font-weight: 700; letter-spacing: 0.06em; text-decoration: none;
        }

        .session-alert {
            position: fixed; top: 78px; left: 50%; transform: translateX(-50%);
            padding: 10px 22px; background: rgba(8,5,2,0.97);
            border: 1px solid rgba(34,197,94,0.4); border-radius: 5px;
            color: #a8e8a0; font-family: 'Cinzel', serif; font-size: 0.76rem;
            z-index: 3000; box-shadow: 0 4px 20px rgba(0,0,0,0.5);
            transition: opacity 0.5s ease;
        }
    </style>
</head>
<body>

    <div class="global-frame"></div>

    @if(session('success'))
        <div id="sessionAlert" class="session-alert">{{ session('success') }}</div>
    @endif

    <!-- ── TOPBAR ── -->
    <header class="topbar">
        <div class="brand">
            <div class="brand-logo"></div>
            <div class="brand-text">
                <strong>MythoMap</strong>
                <span>Explore Stories Across the Globe</span>
            </div>
        </div>

        <nav class="nav-links">
            <a href="{{ url('/') }}">Home</a>
            <span class="nav-sep">◆</span>
            <a href="{{ url('/stories') }}">Explore</a>
            <span class="nav-sep">◆</span>
            <a href="{{ url('/about') }}">About</a>
        </nav>

        <div class="nav-actions">
            @guest
                <a class="btn btn-ghost" href="{{ url('/login') }}">Login</a>
                <a class="btn btn-gold" href="{{ url('/register') }}">Join</a>
            @endguest
            @auth
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-ghost">Logout</button>
                </form>
                <a class="btn btn-gold" href="{{ route('stories.create') }}">+ Add Story</a>
            @endauth
        </div>
    </header>

    <div class="app-shell">

        <aside class="legend-panel">
            <div class="panel-header">
                <div class="panel-header-row">
                    <div class="panel-dot"></div>
                    <h2>Legend Highlights</h2>
                </div>
                <p>Myths &amp; tales from across the world.</p>
            </div>

            <div class="ornament">· ✦ ·</div>

            <div id="legendList" class="legend-list"></div>
        </aside>

        <div class="map-area">
            <div id="map"></div>

            <!-- Floating story popup -->
            <div id="storyPopup" class="story-popup">
                <button class="popup-close" id="popupClose">&times;</button>
                <div class="popup-img-wrap" id="popupImgWrap">
                    <span id="popupEmoji">🌍</span>
                </div>
                <div class="popup-body">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                        <div>
                            <h2 class="popup-title" id="popupTitle">—</h2>
                            <div class="popup-country" id="popupCountry">—</div>
                        </div>
                        <div id="popupAudioIcon" style="display:none; color:var(--gold-light); font-size:0.9rem;">🎙️</div>
                    </div>
                    <p class="popup-desc" id="popupDesc">—</p>
                    <a href="#" id="popupLink" class="btn-discover">Discover Story</a>
                </div>
            </div>

            <div class="search-bar">
                <div class="search-wrap">
                    <span class="search-icon">🔍</span>
                    <input id="storySearch" class="search-input" type="search" placeholder="Search Legends...">
                </div>
                <div class="chip-group">
                    <div class="chip active" data-category="all">✦ All</div>
                    <div class="chip" data-category="mitologi">♥ Myths</div>
                    <div class="chip" data-category="folklore">✦ Folktales</div>
                    <div class="chip" data-category="urban legend">♥ Legends</div>
                    <div class="chip" data-category="dongeng">Dongeng</div>
                    <div class="chip" data-category="religi">Religi</div>
                    <div class="chip" data-category="non-fiksi">Non-Fiksi</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const emojiMap = {
            'folklore': '🦊', 'urban legend': '🌆',
            'dongeng': '📖', 'religi': '⛪', 'non-fiksi': '📚', 'default': '🌍'
        };

        function getEmoji(cat) {
            return emojiMap[(cat || '').toLowerCase()] || emojiMap.default;
        }

        const sessionAlert = document.getElementById('sessionAlert');
        if (sessionAlert) {
            setTimeout(() => {
                sessionAlert.style.opacity = '0';
                setTimeout(() => sessionAlert.remove(), 500);
            }, 3000);
        }

        const map = L.map('map', {
            zoomControl: false,
            attributionControl: false,
            minZoom: 2,
            maxBounds: [[-85, -180], [85, 180]],
            maxBoundsViscosity: 1.0,
            worldCopyJump: false,
        }).setView([20, 10], 2);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            noWrap: true, minZoom: 2, maxZoom: 18,
        }).addTo(map);

        L.control.zoom({ position: 'topleft' }).addTo(map);
        L.control.scale({ position: 'bottomleft', imperial: false }).addTo(map);

        // ── State ──
        const storyMarkers  = [];
        let storiesData     = [];
        let activeCategory  = 'all';

        const popup        = document.getElementById('storyPopup');
        const popupImgWrap = document.getElementById('popupImgWrap');
        const popupTitle   = document.getElementById('popupTitle');
        const popupCountry = document.getElementById('popupCountry');
        const popupDesc    = document.getElementById('popupDesc');
        const popupLink    = document.getElementById('popupLink');
        const popupAudio   = document.getElementById('popupAudioIcon');

        document.getElementById('popupClose').onclick = () => popup.classList.remove('visible');
        map.on('click', () => popup.classList.remove('visible'));

        function showPopup(story) {
            popupImgWrap.innerHTML = '';
            let imgSrc = null;
            try {
                if (story.image) {
                    const arr = JSON.parse(story.image);
                    if (arr && arr.length) imgSrc = `{{ asset('storage') }}/${arr[0]}`;
                }
            } catch(e) {}

            if (imgSrc) {
                const img = document.createElement('img');
                img.src = imgSrc;
                popupImgWrap.appendChild(img);
            } else {
                const em = document.createElement('span');
                em.textContent = getEmoji(story.category);
                popupImgWrap.appendChild(em);
            }
            popupTitle.textContent   = story.title;
            popupCountry.textContent = (story.country || '').toUpperCase();
            popupDesc.textContent    = (story.description || `A legendary tale from ${story.country}.`).substring(0, 90) + '...';
            popupLink.href           = `{{ url('/stories') }}/${story.id}`;
            popupAudio.style.display = story.audio ? 'block' : 'none';
            popup.classList.add('visible');
        }

        function createMarker(story) {
            if (!story.latitude || !story.longitude) return null;
            const icon = L.divIcon({
                className: 'custom-marker',
                html: '<div class="marker-ring"><div class="marker-core"></div></div>',
                iconSize: [30, 30], iconAnchor: [15, 30],
            });
            const m = L.marker([story.latitude, story.longitude], { icon }).addTo(map);
            m.on('click', (e) => {
                L.DomEvent.stopPropagation(e);
                map.flyTo(m.getLatLng(), 5, { duration: 1.1 });
                showPopup(story);
            });
            return m;
        }

        function renderList(items) {
            const el = document.getElementById('legendList');
            el.innerHTML = '';

            if (!items.length) {
                el.innerHTML = '<p style="color:var(--ink-faint);font-style:italic;font-size:0.82rem;padding:4px;">No legends found.</p>';
                return;
            }

            items.forEach(s => {
                let imgSrc = null;
                try {
                    if (s.image) {
                        const arr = JSON.parse(s.image);
                        if (arr && arr.length) imgSrc = `{{ asset('storage') }}/${arr[0]}`;
                    }
                } catch(e) {}

                const card = document.createElement('div');
                card.className = 'legend-card';
                card.innerHTML = `
                    <div class="legend-card-img">
                        ${imgSrc ? `<img src="${imgSrc}" alt="${s.title}">` : getEmoji(s.category)}
                    </div>
                    <div class="legend-card-body">
                        <h3>${s.title}</h3>
                        <div class="country">${s.country || ''}</div>
                        <div class="desc">${(s.description || `A tale from ${s.country}.`).substring(0, 65)}...</div>
                        ${s.audio ? `<div class="audio-badge">🎙️ Audio Available</div>` : ''}
                    </div>
                `;
                card.onclick = () => {
                    const found = storyMarkers.find(m => m.id === s.id);
                    if (found && found.marker) map.flyTo(found.marker.getLatLng(), 5, { duration: 1.2 });
                    showPopup(s);
                };
                el.appendChild(card);
            });
        }

        function filter() {
            const q = document.getElementById('storySearch').value.toLowerCase();
            const filtered = storiesData.filter(s => {
                const matchCat  = activeCategory === 'all' || (s.category || '').toLowerCase() === activeCategory;
                const matchText = s.title.toLowerCase().includes(q)
                    || (s.country || '').toLowerCase().includes(q)
                    || (s.category || '').toLowerCase().includes(q);
                return matchCat && matchText;
            });

            storyMarkers.forEach(item => {
                const isVisible = filtered.some(s => s.id === item.id);
                if (isVisible) {
                    item.marker.addTo(map);
                } else {
                    map.removeLayer(item.marker);
                }
            });

            renderList(filtered);
        }

        document.getElementById('storySearch').addEventListener('input', filter);

        document.querySelectorAll('.chip').forEach(btn => {
            btn.onclick = () => {
                document.querySelectorAll('.chip').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.dataset.category;
                filter();
            };
        });

        function loadStories() {
            fetch('{{ url("/api/stories") }}')
                .then(r => r.json())
                .then(stories => {
                    storiesData = stories;
                    storyMarkers.forEach(m => { if(m.marker) map.removeLayer(m.marker); });
                    storyMarkers.length = 0;

                    stories.forEach(s => {
                        const marker = createMarker(s);
                        if (marker) storyMarkers.push({ id: s.id, marker });
                    });

                    filter();

                    setTimeout(() => { map.invalidateSize(); }, 200);
                })
                .catch(e => console.error("Error loading stories:", e));
        }

        document.addEventListener('DOMContentLoaded', loadStories);
        window.addEventListener('resize', () => map.invalidateSize());
    </script>
</body>
</html>
