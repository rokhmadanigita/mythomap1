<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Cerita - MythoMap</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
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
        .page-shell { padding: 32px 40px; max-width: 900px; margin: 0 auto; }
        .page-header { margin-bottom: 32px; }
        .page-header h1 { margin: 0 0 8px 0; font-size: 2.5rem; background: linear-gradient(135deg, #e77f1b, #f4b92d); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; font-weight: 800; }
        .page-header p { margin: 0; color: #90a2bb; font-size: 1.05rem; }
        .page-header .button { float: right; margin-top: -50px; }
        .button { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 20px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.12); background: rgba(255,255,255,0.06); color: #eef2f6; transition: all 0.3s ease; font-weight: 600; }
        .button:hover { transform: translateY(-2px); background: rgba(255,255,255,0.14); border-color: rgba(247,187,83,0.4); box-shadow: 0 8px 16px rgba(0,0,0,0.2); }
        .button.primary { background: linear-gradient(135deg, #e77f1b, #f4b92d); color: #08101a; border-color: transparent; box-shadow: 0 4px 15px rgba(231,127,27,0.3); }
        .button.primary:hover { box-shadow: 0 6px 20px rgba(231,127,27,0.4); }
        .form-shell { background: linear-gradient(135deg, rgba(14,22,34,0.98), rgba(20,32,48,0.95)); border: 1px solid rgba(255,255,255,0.12); border-radius: 24px; box-shadow: 0 24px 70px rgba(0,0,0,0.3); padding: 36px; backdrop-filter: blur(10px); }
        .form-section { margin-bottom: 32px; }
        .form-section h3 { margin: 0 0 20px; font-size: 1.1rem; color: #e8eef8; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9; }
        .form-group { display: grid; gap: 12px; margin-bottom: 20px; }
        label { color: #c8d5e3; font-size: 0.95rem; font-weight: 600; display: flex; align-items: center; gap: 6px; }
        label .required { color: #f4b92d; }
        input, select, textarea { width: 100%; border-radius: 12px; border: 1.5px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.04); color: #eef2f6; padding: 14px 16px; outline: none; transition: all 0.3s ease; font-family: inherit; }
        input::placeholder, textarea::placeholder { color: #5f7a96; }
        input:hover, select:hover, textarea:hover { border-color: rgba(255,255,255,0.15); background: rgba(255,255,255,0.06); }
        input:focus, select:focus, textarea:focus { border-color: rgba(247,187,83,0.6); background: rgba(255,255,255,0.09); box-shadow: 0 0 20px rgba(247,187,83,0.15); }
        select { cursor: pointer; }
        select option { color: #0f172a; background: #ffffff; }
        input[type="number"] { font-family: 'Courier New', monospace; }
        textarea { resize: vertical; min-height: 120px; line-height: 1.5; }
        input[type="file"] { display: none; }
        .file-input-wrapper {
            position: relative;
            display: block;
            cursor: pointer;
            margin-top: 8px;
        }
        .file-input-label {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding: 24px;
            border: 2px dashed rgba(247,187,83,0.4);
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(247,187,83,0.08), rgba(231,127,27,0.06));
            transition: all 0.3s ease;
            cursor: pointer;
            color: #c8d5e3;
            font-weight: 600;
            text-align: center;
            min-height: 80px;
        }
        .file-input-wrapper:hover .file-input-label {
            border-color: rgba(247,187,83,0.7);
            background: linear-gradient(135deg, rgba(247,187,83,0.15), rgba(231,127,27,0.12));
            box-shadow: 0 0 20px rgba(247,187,83,0.1);
        }
        .file-input-wrapper input[type="file"]:focus ~ .file-input-label {
            border-color: rgba(247,187,83,0.8);
            background: linear-gradient(135deg, rgba(247,187,83,0.2), rgba(231,127,27,0.15));
            box-shadow: 0 0 25px rgba(247,187,83,0.15);
        }
        .file-input-icon {
            font-size: 24px;
            opacity: 0.8;
        }
        .file-input-text {
            display: flex;
            flex-direction: column;
            gap: 4px;
            text-align: left;
        }
        .file-input-text .main { color: #e8eef8; font-size: 1rem; }
        .file-input-text .sub { color: #8a9bb4; font-size: 0.85rem; font-weight: 400; }
        .file-list {
            margin-top: 12px;
            display: grid;
            gap: 8px;
        }
        .file-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            border-radius: 8px;
            background: rgba(79, 184, 63, 0.15);
            color: #7dd589;
            font-size: 0.9rem;
        }
        .file-item-info {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1;
        }
        .file-item-info::before {
            content: '✓';
            font-weight: bold;
            flex-shrink: 0;
        }
        .file-item-remove {
            background: rgba(255, 100, 100, 0.2);
            color: #ff8080;
            border: none;
            border-radius: 4px;
            padding: 4px 8px;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }
        .file-item-remove:hover {
            background: rgba(255, 100, 100, 0.4);
        }
        .file-count {
            padding: 8px 12px;
            margin-top: 8px;
            border-radius: 6px;
            background: rgba(247, 187, 83, 0.1);
            color: #f4b92d;
            font-size: 0.85rem;
            text-align: center;
        }
        .input-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 600px) {
            .input-row { grid-template-columns: 1fr; }
        }
        button.submit { width: 100%; padding: 16px 24px; border-radius: 12px; border: none; background: linear-gradient(135deg, #e77f1b, #f4b92d); color: #08101a; font-weight: 700; cursor: pointer; font-size: 1.05rem; transition: all 0.3s ease; box-shadow: 0 4px 15px rgba(231,127,27,0.3); }
        button.submit:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(231,127,27,0.4); }
        button.submit:active { transform: translateY(0); }
        .map-section { margin-top: 24px; }
        .map-picker {
            width: 100%;
            height: 420px;
            border-radius: 16px;
            overflow: hidden;
            margin-top: 16px;
            border: 1.5px solid rgba(255,255,255,0.12);
            background: rgba(255,255,255,0.03);
            box-shadow: inset 0 0 20px rgba(0,0,0,0.2);
        }
        .map-picker .map-title {
            padding: 16px 20px;
            margin: 0;
            font-size: 0.95rem;
            font-weight: 600;
            color: #a8b4c8;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        #locationMap {
            width: 100%;
            height: calc(100% - 54px);
        }
        .leaflet-tile-pane {
            filter: brightness(0.95);
        }
        .leaflet-grid-layer > svg {
            display: none !important;
        }
        .leaflet-attribution-control {
            display: none !important;
        }
        .leaflet-bottom.leaflet-right {
            display: none !important;
        }
        .leaflet-container {
            background: #08101a !important;
        }
        .current-images {
            margin-top: 16px;
            padding: 16px;
            border-radius: 12px;
            background: rgba(79, 184, 63, 0.1);
            border: 1px solid rgba(79, 184, 63, 0.3);
        }
        .current-images h4 {
            margin: 0 0 12px;
            color: #7dd589;
            font-size: 0.95rem;
        }
        .current-images-list {
            display: grid;
            gap: 8px;
        }
        .current-image-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 8px 12px;
            border-radius: 6px;
            background: rgba(79, 184, 63, 0.15);
            color: #7dd589;
            font-size: 0.85rem;
        }
        .form-helper { display: flex; gap: 6px; font-size: 0.85rem; color: #8a9bb4; margin-top: 8px; }
        .form-helper::before { content: 'ℹ'; opacity: 0.6; }
        .error-list { margin-bottom: 20px; padding: 18px 20px; border-radius: 14px; background: linear-gradient(135deg, rgba(184,28,24,0.2), rgba(184,28,24,0.1)); border: 1.5px solid rgba(255,120,120,0.3); color: #ffb5b5; }
        .error-list strong { display: block; margin-bottom: 10px; font-weight: 700; color: #ff9a9a; }
        .error-list ul { margin: 0; padding-left: 20px; }
        .error-list li { margin-bottom: 6px; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="page-shell">
        <div class="page-header">
            <div>
                <h1>Edit Cerita</h1>
                <p>Perbarui detail legenda yang ingin disimpan di peta.</p>
            </div>
            <a href="{{ route('stories.index') }}" class="button">← Kembali ke Daftar Cerita</a>
        </div>

        <div class="form-shell">
            @if($errors->any())
                <div class="error-list">
                    <strong>Ada kesalahan input:</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('stories.update', $story) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-section">
                    <h3>📖 Informasi Dasar</h3>
                    <div class="form-group">
                        <label for="title">Judul <span class="required">*</span></label>
                        <input type="text" id="title" name="title" value="{{ $story->title }}" required>
                    </div>
                    <div class="form-group">
                        <label for="country">Negara <span class="required">*</span></label>
                        <input type="text" id="country" name="country" value="{{ $story->country }}" required>
                    </div>
                    <div class="form-group">
                        <label for="category">Kategori <span class="required">*</span></label>
                        <select id="category" name="category" required>
                            <option value="mitologi" {{ $story->category == 'mitologi' ? 'selected' : '' }}>🏛️ Mitologi</option>
                            <option value="folklore" {{ $story->category == 'folklore' ? 'selected' : '' }}>🎭 Folklor</option>
                            <option value="urban legend" {{ $story->category == 'urban legend' ? 'selected' : '' }}>🌙 Legenda Urban</option>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h3>📝 Deskripsi</h3>
                    <div class="form-group">
                        <label for="description">Cerita Lengkap <span class="required">*</span></label>
                        <textarea id="description" name="description" required>{{ $story->description }}</textarea>
                        <div class="form-helper">Sesuaikan dengan tema dan deskripsi legenda</div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>📍 Lokasi</h3>
                    <div class="input-row">
                        <div class="form-group">
                            <label for="latitude">Latitude <span class="required">*</span></label>
                            <input type="number" id="latitude" name="latitude" step="any" value="{{ $story->latitude }}" required>
                        </div>
                        <div class="form-group">
                            <label for="longitude">Longitude <span class="required">*</span></label>
                            <input type="number" id="longitude" name="longitude" step="any" value="{{ $story->longitude }}" required>
                        </div>
                    </div>
                    <div class="map-picker">
                        <p class="map-title">🗺️ Klik pada peta untuk memperbarui lokasi cerita</p>
                        <div id="locationMap"></div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>🖼️ Media</h3>
                    @php
                        $currentImages = json_decode($story->image, true);
                        if ($currentImages === null && $story->image) {
                            $currentImages = [$story->image];
                        }
                    @endphp
                    
                    @if($currentImages && count($currentImages) > 0)
                        <div class="current-images">
                            <h4>Gambar Saat Ini</h4>
                            <div class="current-images-list">
                                @foreach($currentImages as $imagePath)
                                    <div class="current-image-item">
                                        <span>{{ basename($imagePath) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="form-group">
                        <label for="images">Tambah Gambar Baru</label>
                        <div class="file-input-wrapper">
                            <input type="file" id="images" name="images[]" accept="image/*" multiple>
                            <label for="images" class="file-input-label">
                                <span class="file-input-icon">📸</span>
                                <span class="file-input-text">
                                    <span class="main">Pilih gambar atau drag & drop di sini</span>
                                    <span class="sub">JPG, PNG atau GIF (Max: 2MB per file)</span>
                                </span>
                            </label>
                            <div id="fileList" class="file-list"></div>
                            <div id="fileCount" class="file-count" style="display:none;"></div>
                        </div>
                        <div class="form-helper">Biarkan kosong untuk mempertahankan gambar saat ini</div>
                    </div>
                </div>

                <button type="submit" class="submit">✨ Perbarui Cerita</button>
            </form>
        </div>
    </div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // File input handler for multiple files
        const fileInput = document.getElementById('images');
        const fileList = document.getElementById('fileList');
        const fileCount = document.getElementById('fileCount');
        const fileInputLabel = document.querySelector('.file-input-label');

        function updateFileDisplay() {
            fileList.innerHTML = '';
            const files = Array.from(fileInput.files);
            
            if (files.length > 0) {
                files.forEach((file, index) => {
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);
                    const fileItem = document.createElement('div');
                    fileItem.className = 'file-item';
                    fileItem.innerHTML = `
                        <div class="file-item-info">
                            ${file.name} (${fileSize}MB)
                        </div>
                        <button type="button" class="file-item-remove" onclick="removeFile(${index})">Hapus</button>
                    `;
                    fileList.appendChild(fileItem);
                });
                
                fileCount.textContent = `${files.length} file baru terpilih`;
                fileCount.style.display = 'block';
            } else {
                fileCount.style.display = 'none';
            }
        }

        function removeFile(index) {
            const dataTransfer = new DataTransfer();
            const files = Array.from(fileInput.files);
            
            files.forEach((file, i) => {
                if (i !== index) {
                    dataTransfer.items.add(file);
                }
            });
            
            fileInput.files = dataTransfer.files;
            updateFileDisplay();
        }

        fileInput.addEventListener('change', updateFileDisplay);

        // Drag and drop functionality
        const dropZone = fileInputLabel;
        
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'rgba(247,187,83,0.8)';
            dropZone.style.background = 'linear-gradient(135deg, rgba(247,187,83,0.25), rgba(231,127,27,0.2))';
        });

        dropZone.addEventListener('dragleave', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'rgba(247,187,83,0.4)';
            dropZone.style.background = 'linear-gradient(135deg, rgba(247,187,83,0.08), rgba(231,127,27,0.06))';
        });

        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.style.borderColor = 'rgba(247,187,83,0.4)';
            dropZone.style.background = 'linear-gradient(135deg, rgba(247,187,83,0.08), rgba(231,127,27,0.06))';
            
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                const dataTransfer = new DataTransfer();
                const currentFiles = Array.from(fileInput.files);
                const droppedFiles = Array.from(e.dataTransfer.files);
                
                [...currentFiles, ...droppedFiles].forEach(file => {
                    dataTransfer.items.add(file);
                });
                
                fileInput.files = dataTransfer.files;
                updateFileDisplay();
            }
        });

        const map = L.map('locationMap', {
            center: [0, 0],
            zoom: 2,
            minZoom: 2,
            maxZoom: 18,
            worldCopyJump: false,
            attributionControl: false,
        });

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; <a href="https://carto.com/">Carto</a> &amp; OpenStreetMap contributors',
            noWrap: true,
        }).addTo(map);

        let pickerMarker = null;

        function updateLocationFields(lat, lng) {
            document.getElementById('latitude').value = lat.toFixed(6);
            document.getElementById('longitude').value = lng.toFixed(6);
        }

        map.on('click', function (event) {
            const { lat, lng } = event.latlng;
            if (pickerMarker) {
                pickerMarker.setLatLng(event.latlng);
            } else {
                pickerMarker = L.marker(event.latlng).addTo(map);
            }
            updateLocationFields(lat, lng);
        });

        const initialLat = parseFloat(document.getElementById('latitude').value);
        const initialLng = parseFloat(document.getElementById('longitude').value);
        if (!isNaN(initialLat) && !isNaN(initialLng)) {
            const initialLatLng = [initialLat, initialLng];
            pickerMarker = L.marker(initialLatLng).addTo(map);
            map.setView(initialLatLng, 5);
        }
    </script>
</body>
</html>