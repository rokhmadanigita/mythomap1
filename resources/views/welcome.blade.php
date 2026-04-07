<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MythoMap - Jelajahi Legenda Dunia</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        :root {
            color-scheme: dark;
            font-family: 'Inter', Arial, sans-serif;
            color: #eef2f6;
            background: #08101a;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(238,242,246,0.12), transparent 25%),
                        radial-gradient(circle at bottom right, rgba(197,150,37,0.14), transparent 20%),
                        #08101a;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 26px 32px;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            background: radial-gradient(circle at 20% 20%, #f1c40f, #d67a10 48%, transparent 55%);
            box-shadow: inset 0 0 14px rgba(255,255,255,0.15);
            position: relative;
        }

        .brand-logo::after {
            content: '';
            position: absolute;
            inset: 10px;
            border-radius: 14px;
            background: rgba(255,255,255,0.08);
        }

        .brand-name {
            display: flex;
            flex-direction: column;
            line-height: 1.1;
        }

        .brand-name strong {
            font-size: 1.1rem;
            letter-spacing: 0.04em;
            color: #fff;
        }

        .brand-name span {
            font-size: 0.8rem;
            color: #9aa5b8;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
            color: #b2c4d8;
        }

        .nav-links a:hover {
            color: #fff;
        }

        .nav-actions {
            display: flex;
            gap: 10px;
        }

        .nav-actions .button {
            padding: 10px 18px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.1);
            transition: background 0.2s ease, transform 0.2s ease;
            color: #eef2f6;
            background: rgba(255,255,255,0.05);
        }

        .nav-actions .button:hover {
            transform: translateY(-1px);
            background: rgba(255,255,255,0.14);
        }

        .button.primary {
            background: linear-gradient(135deg, #e77f1b, #f4b92d);
            color: #08101a;
            border: none;
        }

        .app-shell {
            display: grid;
            grid-template-columns: 360px 1fr;
            min-height: calc(100vh - 112px);
            gap: 24px;
            padding: 0 32px 32px;
        }

        .panel {
            background: rgba(14, 22, 33, 0.92);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            backdrop-filter: blur(18px);
            box-shadow: 0 28px 80px rgba(0,0,0,0.28);
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .panel-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .panel-title {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 14px;
        }

        .panel-title h2 {
            margin: 0;
            font-size: 1.3rem;
            letter-spacing: 0.01em;
        }

        .panel-title small {
            color: #8d9bb2;
            font-size: 0.9rem;
        }

        .legend-list {
            display: grid;
            gap: 14px;
        }

        .legend-card {
            padding: 18px;
            border-radius: 18px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.08);
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
            cursor: pointer;
        }

        .legend-card:hover {
            transform: translateY(-2px);
            border-color: rgba(255,255,255,0.16);
            background: rgba(255,255,255,0.08);
        }

        .legend-card h3 {
            margin: 0 0 8px;
            font-size: 1rem;
            color: #f3f4f8;
        }

        .legend-card p {
            margin: 0;
            font-size: 0.9rem;
            color: #aab1c3;
        }

        .legend-card span {
            display: inline-block;
            margin-top: 12px;
            color: #f9bf63;
            font-size: 0.82rem;
        }

        .map-shell {
            position: relative;
            min-height: 820px;
            border-radius: 32px;
            overflow: hidden;
            box-shadow: inset 0 0 120px rgba(0,0,0,0.45), 0 20px 80px rgba(0,0,0,0.30);
            background: linear-gradient(180deg, rgba(8,16,26,1), rgba(8,16,26,1));
        }

        .map-shell::before {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(circle at center, rgba(255,255,255,0.04), transparent 28%),
                        linear-gradient(180deg, rgba(255,255,255,0.04), transparent 60%);
            mix-blend-mode: screen;
            z-index: 2;
        }

        .map-shell::after {
            content: '';
            position: absolute;
            inset: 0;
            pointer-events: none;
            border: 1px solid rgba(255,255,255,0.06);
            box-shadow: inset 0 0 80px rgba(0,0,0,0.45);
            border-radius: 32px;
            z-index: 2;
        }

        #map {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            background: #08101a;
            z-index: 1;
        }

        .map-glow {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            background: radial-gradient(circle at 50% 35%, rgba(251,191,36,0.18), transparent 20%),
                        radial-gradient(circle at 20% 18%, rgba(59,130,246,0.12), transparent 14%);
            z-index: 3;
            mix-blend-mode: screen;
        }

        .map-overlay {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: linear-gradient(180deg, rgba(8,16,26,0) 0%, rgba(8,16,26,0.78) 100%);
            z-index: 4;
        }

        .map-panel {
            position: absolute;
            left: 32px;
            top: 110px;
            width: 340px;
            padding: 26px 24px;
            border-radius: 28px;
            background: rgba(10, 16, 26, 0.92);
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 30px 90px rgba(0,0,0,0.30);
            z-index: 5;
        }

        .map-panel-close {
            position: absolute;
            top: 12px;
            right: 14px;
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 50%;
            background: rgba(255,255,255,0.08);
            color: #eef2f6;
            font-size: 1.15rem;
            line-height: 1;
            cursor: pointer;
            display: grid;
            place-items: center;
            transition: background 0.2s ease;
        }

        .map-panel-close:hover {
            background: rgba(255,255,255,0.16);
        }

        .leaflet-control-zoom,
        .leaflet-control-scale {
            border-radius: 18px;
            background: rgba(10, 16, 26, 0.92);
            box-shadow: 0 18px 40px rgba(0,0,0,0.22);
            border: 1px solid rgba(255,255,255,0.08);
        }

        .leaflet-control-zoom a,
        .leaflet-control-scale-line {
            color: #eef2f6;
        }

        .leaflet-control-zoom a {
            width: 42px;
            height: 42px;
            line-height: 42px;
            font-size: 1.2rem;
            background: rgba(255,255,255,0.04);
            transition: background 0.2s ease, color 0.2s ease;
        }

        .leaflet-control-zoom a:hover {
            background: rgba(249,115,22,0.18);
            color: #fff;
        }

        .map-panel h3 {
            margin: 0 0 10px;
            color: #fff;
            font-size: 1.45rem;
        }

        .map-panel p {
            margin: 0;
            color: #97a5bb;
            line-height: 1.7;
            font-size: 0.95rem;
        }

        .search-bar {
            position: absolute;
            left: 32px;
            right: 32px;
            bottom: 32px;
            z-index: 4;
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            align-items: center;
        }

        .search-input {
            flex: 1;
            min-width: 260px;
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 18px;
            padding: 16px 18px;
            color: #eef2f6;
        }

        .search-input::placeholder {
            color: rgba(238,242,246,0.55);
        }

        .chip-group {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .chip {
            padding: 12px 16px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.05);
            color: #d5dce8;
            cursor: pointer;
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .chip:hover,
        .chip.active {
            background: rgba(235, 152, 78, 0.20);
            color: #fff;
            transform: translateY(-1px);
        }

        .custom-marker {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .marker-ring {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: rgba(245, 158, 11, 0.16);
            border: 2px solid rgba(245, 158, 11, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 18px rgba(245,158,11,0.28);
        }

        .marker-core {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #facc15;
            box-shadow: 0 0 18px rgba(250,204,21,0.55);
        }

        .leaflet-popup-content-wrapper,
        .leaflet-popup-tip {
            background: rgba(11, 17, 28, 0.98);
            color: #eef2f6;
            border-radius: 18px;
            border: 1px solid rgba(255,255,255,0.12);
        }

        .leaflet-popup-content h3 {
            margin: 0 0 8px;
            font-size: 1rem;
        }

        .leaflet-popup-content p {
            margin: 0 6px 10px 0;
            color: #c5d0e1;
        }

        .leaflet-popup-content a {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 14px;
            border-radius: 999px;
            background: linear-gradient(135deg, #f59e0b, #facc15);
            color: #08101a;
            font-weight: 700;
        }

        @media (max-width: 1200px) {
            .app-shell {
                grid-template-columns: 1fr;
                padding: 0 18px 18px;
            }

            .map-shell {
                min-height: 760px;
            }

            .map-panel {
                left: 18px;
                width: calc(100% - 36px);
            }

            .search-bar {
                left: 18px;
                right: 18px;
                bottom: 18px;
            }
        }

        @media (max-width: 820px) {
            .topbar {
                flex-wrap: wrap;
                gap: 16px;
            }

            .app-shell {
                gap: 18px;
            }

            .panel {
                border-radius: 24px;
            }

            .map-panel {
                position: static;
                width: auto;
                box-shadow: none;
                background: rgba(14,22,33,0.92);
            }

            .search-bar {
                position: static;
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="brand">
            <div class="brand-logo"></div>
            <div class="brand-name">
                <strong>MythoMap</strong>
                <span>Jelajahi Kisah dari Seluruh Dunia</span>
            </div>
        </div>
        <div class="nav-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/stories') }}">Jelajah</a>
            <a href="{{ url('/about') }}">Tentang</a>
        </div>
        <div class="nav-actions">
            @guest
                <a class="button" href="{{ url('/login') }}">Masuk</a>
                <a class="button primary" href="{{ url('/register') }}">Daftar</a>
            @endguest

            @auth
                <form method="POST" action="{{ route('logout') }}" style="display:inline; margin:0;">
                    @csrf
                    <button type="submit" class="button">Keluar</button>
                </form>
                <a class="button primary" href="{{ route('stories.create') }}">Tambah Cerita</a>
            @endauth
        </div>
    </div>

    <div class="app-shell">
        @if(session('success'))
            <div style="grid-column: 1 / -1; padding: 18px 24px; border-radius: 22px; background: rgba(34,197,94,0.16); color: #d7f6d3; border: 1px solid rgba(34,197,94,0.3); margin-bottom: 18px;">
                {{ session('success') }}
            </div>
        @endif
        <section class="panel">
            <div class="panel-content">
                <div class="panel-title">
                    <div>
                        <h2>Sorotan Legenda</h2>
                        <small>Temukan mitos dan dongeng terbaik dari seluruh dunia.</small>
                    </div>
                </div>

                <div id="legendList" class="legend-list"></div>
            </div>
        </section>

        <section class="map-shell">
            <div id="map"></div>
            <div class="map-glow"></div>
            <div class="map-overlay"></div>
            <div class="map-panel">
                <button class="map-panel-close" aria-label="Tutup">×</button>
                <h3>Jelajahi Peta Mitos</h3>
                <p>Klik marker untuk membuka legenda. Setiap marker mewakili cerita budaya dari tanah asalnya.</p>
            </div>
            <div class="search-bar">
                <input id="storySearch" class="search-input" type="search" placeholder="Cari legenda, negara, atau kategori...">
                <div class="chip-group">
                    <div class="chip active" data-category="all">Semua</div>
                    <div class="chip" data-category="folklore">Folklor</div>
                    <div class="chip" data-category="urban legend">Legenda Urban</div>
                </div>
            </div>
        </section>
    </div>

    <script>
        const map = L.map('map', {
            zoomControl: false,
            maxBounds: [[-85, -180], [85, 180]],
            maxBoundsViscosity: 1.0,
            worldCopyJump: false,
            minZoom: 2,
        }).setView([18, 0], 2);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://carto.com/">Carto</a> &amp; OpenStreetMap contributors',
            minZoom: 2,
            maxZoom: 18,
            noWrap: true,
        }).addTo(map);

        L.control.zoom({ position: 'bottomleft' }).addTo(map);
        L.control.scale({ position: 'bottomleft', imperial: false }).addTo(map);

        const storyMarkers = [];
        const listContainer = document.getElementById('legendList');
        const searchInput = document.getElementById('storySearch');
        const categoryButtons = document.querySelectorAll('.chip');
        let storiesData = [];
        let activeCategory = 'all';

        function createMarker(story) {
            const icon = L.divIcon({
                className: 'custom-marker',
                html: '<div class="marker-ring"><div class="marker-core"></div></div>',
                iconSize: [28, 28],
                iconAnchor: [14, 28],
            });

            const marker = L.marker([story.latitude, story.longitude], { icon }).addTo(map);
            marker.bindPopup(`
                <div style="max-width: 260px;">
                    <h3>${story.title}</h3>
                    <p style="margin:0.35rem 0; color:#c8d0e0;"><strong>Negara:</strong> ${story.country}</p>
                    <p style="margin:0.35rem 0 0; color:#c8d0e0;"><strong>Kategori:</strong> ${story.category}</p>
                    <a href="{{ url('/stories') }}/${story.id}">Temukan Cerita</a>
                </div>
            `);
            marker.on('click', () => {
                map.flyTo(marker.getLatLng(), 5, { duration: 1.1 });
            });
            return marker;
        }

        function renderList(items) {
            listContainer.innerHTML = '';
            if (!items.length) {
                listContainer.innerHTML = '<p style="color:#8d9bb2;">Tidak ada cerita yang cocok dengan pencarian.</p>';
                return;
            }

            items.forEach(story => {
                const card = document.createElement('div');
                card.className = 'legend-card';
                card.innerHTML = `
                    <h3>${story.title}</h3>
                    <p>${story.country}</p>
                    <span>${story.category}</span>
                `;
                card.addEventListener('click', () => {
                    const marker = storyMarkers.find(item => item.id === story.id).marker;
                    marker.openPopup();
                    map.flyTo(marker.getLatLng(), 5, { duration: 1.2 });
                });
                listContainer.appendChild(card);
            });
        }

        function filterStories() {
            const query = searchInput.value.toLowerCase();
            const filtered = storiesData.filter(story => {
                const matchCategory = activeCategory === 'all' || story.category === activeCategory;
                const matchText = story.title.toLowerCase().includes(query)
                    || story.country.toLowerCase().includes(query)
                    || story.category.toLowerCase().includes(query);
                return matchCategory && matchText;
            });

            storyMarkers.forEach(item => {
                if (filtered.some(story => story.id === item.id)) {
                    item.marker.addTo(map);
                } else {
                    map.removeLayer(item.marker);
                }
            });
            renderList(filtered);
        }

        fetch('/api/stories')
            .then(response => response.json())
            .then(stories => {
                storiesData = stories;
                stories.forEach(story => {
                    const marker = createMarker(story);
                    storyMarkers.push({ id: story.id, marker });
                });
                renderList(stories);
            });

        searchInput.addEventListener('input', filterStories);
        categoryButtons.forEach(button => {
            button.addEventListener('click', () => {
                categoryButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                activeCategory = button.dataset.category;
                filterStories();
            });
        });

        document.querySelector('.map-panel-close').addEventListener('click', () => {
            document.querySelector('.map-panel').style.display = 'none';
        });
    </script>
</body>
</html>
