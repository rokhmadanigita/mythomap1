<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Record Legend - MythoMap</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Crimson+Text:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/mythomap.css') }}">
    <style>
        .container { max-width: 800px; margin: 0 auto; padding: 60px 24px; position: relative; z-index: 10; }
        .form-card { background: rgba(15, 10, 5, 0.9); border: 1px solid var(--border); padding: 40px; border-radius: 8px; box-shadow: 0 20px 60px rgba(0,0,0,0.7); backdrop-filter: blur(10px); }
        .form-card h1 { font-family: 'Cinzel', serif; color: var(--gold-light); text-align: center; margin-bottom: 30px; text-shadow: 0 0 15px rgba(200,146,42,0.4); }

        .form-section { margin-bottom: 30px; border-bottom: 1px solid rgba(200,146,42,0.1); padding-bottom: 20px; }
        .form-section h3 { font-family: 'Cinzel', serif; color: var(--gold); font-size: 1rem; margin-bottom: 15px; letter-spacing: 1px; }

        label { display: block; color: var(--ink-dim); margin-bottom: 8px; font-family: 'Cinzel', serif; font-size: 0.8rem; letter-spacing: 1px; }
        input, select, textarea {
            width: 100%; background: rgba(200,146,42,0.05); border: 1px solid rgba(200,146,42,0.2);
            padding: 12px; color: var(--ink); font-family: 'Crimson Text', serif; font-size: 1.1rem; border-radius: 4px; outline: none; transition: all 0.3s;
        }
        input:focus, select:focus, textarea:focus { border-color: var(--gold); background: rgba(200,146,42,0.1); }

        select option { background-color: #1a1510; color: #f5ead8; }

        .btn-submit {
            width: 100%; background: linear-gradient(135deg, var(--gold-dim), var(--gold)); color: #000;
            font-family: 'Cinzel', serif; padding: 15px; border: 1px solid var(--gold-light);
            font-weight: bold; cursor: pointer; letter-spacing: 2px; transition: all 0.3s; border-radius: 4px;
        }
        .btn-submit:hover { background: var(--gold-light); transform: translateY(-2px); box-shadow: 0 0 20px rgba(200,146,42,0.4); }

        .image-preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }
        .preview-item {
            position: relative;
            border: 1px solid var(--border);
            border-radius: 4px;
            overflow: hidden;
            aspect-ratio: 1;
            background: rgba(0,0,0,0.3);
        }
        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .preview-item .index-tag {
            position: absolute;
            bottom: 0;
            right: 0;
            background: rgba(0,0,0,0.8);
            color: var(--gold-light);
            font-size: 0.7rem;
            padding: 2px 6px;
            font-family: 'Cinzel', serif;
            border-top-left-radius: 4px;
        }

        .map-picker-container { position: relative; border: 1px solid var(--border); border-radius: 4px; overflow: hidden; margin-top: 10px; }
        .map-picker { height: 350px; width: 100%; }

        #map { filter: sepia(0.3) saturate(0.8) brightness(0.9) hue-rotate(-5deg); }

        .search-container { position: relative; margin-bottom: 15px; }
        .search-loading { position: absolute; right: 12px; top: 38px; color: var(--gold); display: none; }
        .search-loading.active { display: block; }

        .file-upload-wrapper {
            position: relative; width: 100%; height: 60px; background: rgba(200,146,42,0.05);
            border: 2px dashed rgba(200,146,42,0.3); border-radius: 4px; display: flex;
            align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s;
        }
        .file-upload-wrapper:hover { background: rgba(200,146,42,0.1); border-color: var(--gold); }
        .file-upload-wrapper input[type="file"] { position: absolute; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .file-upload-content { display: flex; align-items: center; gap: 12px; color: var(--ink-dim); font-family: 'Cinzel', serif; font-size: 0.85rem; }

        .btn-back-map { color: var(--gold-dim); text-decoration: none; font-family: 'Cinzel', serif; font-size: 0.8rem; transition: 0.3s; }
        .btn-back-map:hover { color: var(--gold-light); }
    </style>
</head>
<body class="global-grain">
    <div class="global-frame"></div>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="{{ url('/') }}" class="btn-back-map">← Return to World Map</a>
        </div>

        @if ($errors->any())
            <div style="background: rgba(220,38,38,0.1); border: 1px solid #dc2626; color: #f87171; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <ul style="margin-left: 20px;">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <h1>Record New Legend</h1>
            <div class="ornament">✦ ✧ ✦</div>

            <form action="{{ route('stories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-section">
                    <h3>Basic Information</h3>
                    <div style="margin-bottom: 15px;">
                        <label>Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. The Lost City of Atlantis">
                    </div>

                    <div class="search-container">
                        <label>Search Location</label>
                        <input type="text" id="locationSearch" placeholder="Search city or landmark...">
                        <div class="search-loading" id="searchLoading">⌛</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label>Country (Auto-filled)</label>
                            <input type="text" name="country" id="country" value="{{ old('country') }}" required readonly>
                        </div>
                        <div>
                            <label>Category</label>
                            <select name="category" required>
                                <option value="mitologi">Mythology</option>
                                <option value="folklore">Folklore</option>
                                <option value="urban legend">Legends</option>
                                <option value="dongeng">Fairy Tale</option>
                                <option value="religi">Religious</option>
                                <option value="non-fiksi">Non-Fiction</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Location on the Map</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 10px;">
                        <div>
                            <label>Latitude</label>
                            <input type="text" name="latitude" id="lat" value="{{ old('latitude', '0') }}" required readonly>
                        </div>
                        <div>
                            <label>Longitude</label>
                            <input type="text" name="longitude" id="lng" value="{{ old('longitude', '0') }}" required readonly>
                        </div>
                    </div>
                    <div class="map-picker-container">
                        <div id="map" class="map-picker"></div>
                    </div>
                    <p style="font-size: 0.75rem; color: var(--gold-dim); margin-top: 8px; font-style: italic;">* Tap the map to set exact coordinates</p>
                </div>

                <div class="form-section">
                    <h3>The Narrative</h3>
                    <label>Description</label>
                    <textarea name="description" rows="6" required placeholder="Write the ancient tale here...">{{ old('description') }}</textarea>
                    <p style="font-size: 0.75rem; color: var(--gold-dim); margin-top: 8px; font-style: italic;">
                        * Tip: Use <code>[IMG_0]</code>, <code>[IMG_1]</code>, etc. in the description to place specific images between paragraphs.
                    </p>
                </div>

                <div class="form-section">
                    <h3>Audio Narrative (Optional)</h3>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-content">
                            <span>🎙️</span> <span id="audioText">Click to upload audio (MP3, WAV, M4A)</span>
                        </div>
                        <input type="file" name="audio" id="audioInput" accept="audio/*">
                    </div>
                </div>

                <div class="form-section">
                    <h3>Illustrations</h3>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-content">
                            <span>🖼️</span> <span id="fileText">Click to upload images</span>
                        </div>
                        <input type="file" name="images[]" id="fileInput" multiple accept="image/*">
                    </div>
                    <div id="imagePreviewContainer" class="image-preview-container"></div>
                </div>

                <button type="submit" class="btn-submit">SEAL THE ARCHIVE</button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('map').setView([0, 0], 2);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png').addTo(map);

        let marker;

        function setLocation(lat, lng, country) {
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map);
            document.getElementById('lat').value = lat.toFixed(6);
            document.getElementById('lng').value = lng.toFixed(6);
            if(country) document.getElementById('country').value = country;
        }

        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            fetch("https://nominatim.openstreetmap.org/reverse?format=json&lat=" + lat + "&lon=" + lng)
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    const country = (data.address && data.address.country) ? data.address.country : "Unknown";
                    setLocation(lat, lng, country);
                });
        });

        const searchInput = document.getElementById('locationSearch');
        const loading = document.getElementById('searchLoading');
        let timeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            loading.classList.add('active');
            timeout = setTimeout(function() {
                const q = searchInput.value;
                if (q.length < 3) {
                    loading.classList.remove('active');
                    return;
                }
                fetch("https://nominatim.openstreetmap.org/search?format=json&q=" + q + "&limit=1")
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        loading.classList.remove('active');
                        if (data[0]) {
                            const lat = parseFloat(data[0].lat);
                            const lng = parseFloat(data[0].lon);
                            const country = data[0].display_name.split(',').pop().trim();
                            map.flyTo([lat, lng], 10);
                            setLocation(lat, lng, country);
                        }
                    });
            }, 800);
        });

        document.getElementById('fileInput').addEventListener('change', function() {
            const container = document.getElementById('imagePreviewContainer');
            container.innerHTML = '';
            const files = Array.from(this.files);
            document.getElementById('fileText').innerText = files.length + " file(s) selected";

            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'preview-item';
                    div.innerHTML = `
                        <img src="${e.target.result}">
                        <span class="index-tag">[IMG_${index}]</span>
                    `;
                    container.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        });

        document.getElementById('audioInput').addEventListener('change', function() {
            if (this.files.length > 0) {
                document.getElementById('audioText').innerText = this.files[0].name;
            }
        });
    </script>
</body>
</html>
