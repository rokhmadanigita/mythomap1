<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Legend - MythoMap</title>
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

        .remove-btn {
            position: absolute; top: 5px; right: 5px;
            width: 22px; height: 22px; background: rgba(220, 38, 38, 0.8);
            color: white; border: none; border-radius: 50%;
            cursor: pointer; display: flex; align-items: center; justify-content: center;
            font-size: 14px; font-weight: bold; transition: 0.2s; z-index: 10;
        }
        .remove-btn:hover { background: #dc2626; transform: scale(1.1); }

        .btn-remove-audio {
            background: rgba(220, 38, 38, 0.2);
            color: #f87171;
            border: 1px solid rgba(220, 38, 38, 0.4);
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 0.75rem;
            cursor: pointer;
            font-family: 'Cinzel', serif;
            transition: 0.3s;
            margin-left: 10px;
        }
        .btn-remove-audio:hover {
            background: rgba(220, 38, 38, 0.4);
            border-color: #dc2626;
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
            <a href="{{ route('stories.show', $story) }}" class="btn-back-map">← Back to Story</a>
        </div>

        @if ($errors->any())
            <div style="background: rgba(220,38,38,0.1); border: 1px solid #dc2626; color: #f87171; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
                <ul style="margin-left: 20px;">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="form-card">
            <h1>Edit Legend</h1>
            <div class="ornament">✦ ✧ ✦</div>

            <form id="editForm" action="{{ route('stories.update', $story) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" name="removed_images" id="removedImagesInput" value="">
                <input type="hidden" name="remove_audio" id="removeAudioInput" value="0">

                <div class="form-section">
                    <h3>Basic Information</h3>
                    <div style="margin-bottom: 15px;">
                        <label>Title</label>
                        <input type="text" name="title" value="{{ old('title', $story->title) }}" required>
                    </div>

                    <div class="search-container">
                        <label>Update Location Search</label>
                        <input type="text" id="locationSearch" placeholder="Search city or landmark...">
                        <div class="search-loading" id="searchLoading">⌛</div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                        <div>
                            <label>Country</label>
                            <input type="text" name="country" id="country" value="{{ old('country', $story->country) }}" required readonly>
                        </div>
                        <div>
                            <label>Category</label>
                            <select name="category" required>
                                <option value="mitologi" {{ $story->category == 'mitologi' ? 'selected' : '' }}>Mythology</option>
                                <option value="folklore" {{ $story->category == 'folklore' ? 'selected' : '' }}>Folklore</option>
                                <option value="urban legend" {{ $story->category == 'urban legend' ? 'selected' : '' }}>Urban Legend</option>
                                <option value="dongeng" {{ $story->category == 'dongeng' ? 'selected' : '' }}>Fairy Tale</option>
                                <option value="religi" {{ $story->category == 'religi' ? 'selected' : '' }}>Religious</option>
                                <option value="non-fiksi" {{ $story->category == 'non-fiksi' ? 'selected' : '' }}>Non-Fiction</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Location on the Map</h3>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 10px;">
                        <div>
                            <label>Latitude</label>
                            <input type="text" name="latitude" id="lat" value="{{ old('latitude', $story->latitude) }}" required readonly>
                        </div>
                        <div>
                            <label>Longitude</label>
                            <input type="text" name="longitude" id="lng" value="{{ old('longitude', $story->longitude) }}" required readonly>
                        </div>
                    </div>
                    <div class="map-picker-container">
                        <div id="map" class="map-picker"></div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>The Narrative</h3>
                    <label>Description</label>
                    <textarea name="description" rows="6" required>{{ old('description', $story->description) }}</textarea>
                    <p style="font-size: 0.75rem; color: var(--gold-dim); margin-top: 8px; font-style: italic;">
                        * Tip: Use <code>[IMG_0]</code>, <code>[IMG_1]</code>, etc. in the description to place specific images between paragraphs.
                    </p>
                </div>

                <div class="form-section">
                    <h3>Audio Narrative</h3>
                    @if($story->audio)
                        <div id="currentAudioInfo" style="margin-bottom: 10px; color: var(--gold-light); font-size: 0.8rem; display: flex; align-items: center;">
                            <span>Current Audio: {{ basename($story->audio) }}</span>
                            <button type="button" class="btn-remove-audio" onclick="removeAudio()">Remove Audio</button>
                        </div>
                    @endif
                    <div class="file-upload-wrapper">
                        <div class="file-upload-content">
                            <span>🎙️</span> <span id="audioText">Click to update audio (Optional)</span>
                        </div>
                        <input type="file" name="audio" id="audioInput" accept="audio/*">
                    </div>
                </div>

                <div class="form-section">
                    <h3>Illustrations</h3>
                    <div class="file-upload-wrapper">
                        <div class="file-upload-content">
                            <span>🖼️</span> <span id="fileText">Click to add MORE images</span>
                        </div>
                        <input type="file" name="images[]" id="fileInput" multiple accept="image/*">
                    </div>
                    <div id="imagePreviewContainer" class="image-preview-container">
                        @php
                            $images = [];
                            if($story->image) {
                                $decoded = json_decode($story->image, true);
                                $images = is_array($decoded) ? array_values(array_filter($decoded)) : [$story->image];
                            }
                        @endphp
                        @foreach($images as $i => $imgPath)
                            <div class="preview-item existing-preview" data-path="{{ $imgPath }}">
                                <button type="button" class="remove-btn" onclick="removeExistingImage(this, '{{ $imgPath }}')">&times;</button>
                                <img src="{{ asset('storage/' . $imgPath) }}">
                                <span class="index-tag">[IMG_{{ $i }}]</span>
                            </div>
                        @endforeach
                    </div>
                    <p style="font-size: 0.75rem; color: var(--gold-dim); margin-top: 8px;">* You can remove existing images or add new ones. New images will be appended.</p>
                </div>

                <button type="submit" class="btn-submit">UPDATE THE ARCHIVE</button>
            </form>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const initialLat = {{ $story->latitude }};
        const initialLng = {{ $story->longitude }};
        const map = L.map('map').setView([initialLat, initialLng], 6);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png').addTo(map);

        let marker = L.marker([initialLat, initialLng]).addTo(map);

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

        let removedImages = [];
        const removedImagesInput = document.getElementById('removedImagesInput');
        const previewContainer = document.getElementById('imagePreviewContainer');
        const fileInput = document.getElementById('fileInput');
        const fileText = document.getElementById('fileText');

        function removeExistingImage(btn, path) {
            if(confirm('Remove this image?')) {
                removedImages.push(path);
                removedImagesInput.value = JSON.stringify(removedImages);
                btn.parentElement.remove();
                updateIndexes();
            }
        }

        function updateIndexes() {
            const tags = previewContainer.querySelectorAll('.index-tag');
            tags.forEach((tag, i) => {
                tag.innerText = `[IMG_${i}]`;
            });
        }

        fileInput.addEventListener('change', function() {
            const currentNewPreviews = previewContainer.querySelectorAll('.new-preview');
            currentNewPreviews.forEach(el => el.remove());

            const files = Array.from(this.files);
            fileText.innerText = files.length + " new file(s) selected";

            let existingCount = previewContainer.querySelectorAll('.existing-preview').length;

            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const div = document.createElement('div');
                    div.className = 'preview-item new-preview';
                    div.innerHTML = `
                        <img src="${e.target.result}">
                        <span class="index-tag">[IMG_${existingCount + index}]</span>
                    `;
                    previewContainer.appendChild(div);
                }
                reader.readAsDataURL(file);
            });
        });

        const removeAudioInput = document.getElementById('removeAudioInput');
        const currentAudioInfo = document.getElementById('currentAudioInfo');

        function removeAudio() {
            if(confirm('Remove current audio?')) {
                removeAudioInput.value = "1";
                if(currentAudioInfo) currentAudioInfo.style.display = 'none';
                document.getElementById('audioText').innerText = "Audio marked for removal. Click to upload new one.";
            }
        }

        document.getElementById('audioInput').addEventListener('change', function() {
            if (this.files.length > 0) {
                document.getElementById('audioText').innerText = this.files[0].name;
                removeAudioInput.value = "0";
            }
        });
    </script>
</body>
</html>
