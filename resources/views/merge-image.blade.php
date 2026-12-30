<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Merge Image</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f8fa;
            color: #181c32;
        }

        .navbar {
            background-color: #ffffff;
            box-shadow: 0px 10px 30px 0px rgba(82, 63, 105, 0.05);
            padding: 1rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            color: #181c32;
            font-size: 1.5rem;
        }

        .form-control-solid,
        .form-select-solid {
            background-color: #f5f8fa;
            border-color: #f5f8fa;
            color: #5e6278;
            transition: color 0.2s ease;
        }

        .form-control-solid:focus,
        .form-select-solid:focus {
            background-color: #eef3f7;
            border-color: #eef3f7;
            color: #5e6278;
        }

        .input-group-solid .input-group-text {
            background-color: #f5f8fa;
            border-color: #f5f8fa;
            color: #5e6278;
            font-size: 0.8rem;
        }

        .card-panel {
            border: 0;
            border-radius: 0.85rem;
            box-shadow: 0px 0px 20px 0px rgba(76, 87, 125, 0.04);
            background-color: #ffffff;
        }

        .section-label {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
        }

        .text-danger-custom {
            color: #f1416c;
        }

        .text-primary-custom {
            color: #009ef7;
        }

        /* --- Area Drop / Paste --- */
        .drop-zone {
            border: 2px dashed #b5b5c3;
            border-radius: 0.85rem;
            background-color: #f8faff;
            padding: 2rem 1rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .drop-zone:hover,
        .drop-zone.dragover {
            border-color: #009ef7;
            background-color: #eef6ff;
        }

        .drop-zone i {
            font-size: 2.2rem;
            color: #009ef7;
        }

        kbd {
            background-color: #181c32;
            font-size: 0.75rem;
        }

        /* --- Thumbnail foto (sama seperti form barang) --- */
        #photo_grid {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            min-height: 20px;
        }

        .image-input {
            position: relative;
            display: inline-block;
            border-radius: 0.475rem;
            cursor: grab;
        }

        .image-input-wrapper {
            width: 125px;
            height: 125px;
            border-radius: 0.475rem;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center;
            background-color: #f9f9f9;
            border: 1px solid #e4e6ef;
            box-shadow: 0 0.1rem 1rem 0.25rem rgba(0, 0, 0, 0.05);
        }

        .btn-circle {
            border-radius: 50%;
            padding: 0;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0.5rem 1.5rem 0.5rem rgba(0, 0, 0, 0.075);
            background-color: #ffffff;
            position: absolute;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }

        .btn-circle:hover {
            background-color: #f4f6f8;
        }

        .btn-remove-photo {
            bottom: -10px;
            right: -10px;
        }

        .btn-crop-photo {
            top: -10px;
            right: -10px;
        }

        /* --- Jendela Crop --- */
        .crop-container {
            height: 55vh;
            min-height: 280px;
            background-color: #f5f8fa;
            border-radius: 0.65rem;
            overflow: hidden;
        }

        .crop-container img {
            display: block;
            max-width: 100%;
        }

        .ratio-btn.active {
            background-color: #009ef7;
            border-color: #009ef7;
            color: #fff;
        }

        .photo-number {
            position: absolute;
            top: 6px;
            left: 6px;
            background-color: rgba(24, 28, 50, 0.75);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 600;
            border-radius: 0.4rem;
            padding: 1px 7px;
        }

        .photo-warning {
            position: absolute;
            bottom: 6px;
            left: 6px;
            background-color: #ffc700;
            color: #181c32;
            font-size: 0.7rem;
            border-radius: 0.4rem;
            padding: 1px 6px;
        }

        .sortable-ghost {
            opacity: 0.4;
        }

        /* --- Pratinjau A4 --- */
        .a4-preview-wrap {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: flex-start;
            gap: 1rem;
            max-height: 420px;
            overflow-y: auto;
            padding: 1rem;
            background-color: #f5f8fa;
            border-radius: 0.65rem;
        }

        .a4-preview {
            position: relative;
            width: 130px;
            background-color: #ffffff;
            box-shadow: 0 0.3rem 1rem rgba(0, 0, 0, 0.12);
        }

        .a4-preview.landscape {
            width: 184px;
        }

        .a4-margin-area {
            position: absolute;
            border: 1px dashed #009ef7;
        }

        .a4-preview img,
        .a4-preview .a4-placeholder {
            position: absolute;
        }

        .a4-preview .a4-placeholder {
            background-color: #e4e6ef;
        }

        .a4-page-label {
            font-size: 0.7rem;
            text-align: center;
            margin-top: 4px;
        }

        #loading-text {
            font-size: 0.85rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-layer-group text-primary me-2"></i>FOTOCOPY
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('pas-foto.index') }}" class="btn btn-outline-primary fw-bold">
                    <i class="fas fa-id-badge"></i>
                    <span class="d-none d-sm-inline ms-1">Pas Foto</span>
                </a>

                @auth
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle fw-bold text-dark" type="button"
                            data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <a href="{{ route('home') }}" class="dropdown-item">Katalog</a>
                            </li>
                            @if (Auth::id() == 1)
                                <li>
                                    <a href="{{ route('dashboard.index') }}"
                                        class="dropdown-item text-primary">Dashboard</a>
                                </li>
                            @endif
                            <li>
                                <form action="{{ route('logout.katalog') }}" method="GET">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary fw-bold px-4">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="bg-white pb-2 pt-5 mb-5 border-bottom">
        <div class="container text-center">
            <h1 class="fw-bolder mb-2 text-dark">Merge Image</h1>
            <p class="text-muted mb-4">Gabungkan banyak foto menjadi satu PDF A4 siap cetak.</p>
            <a href="{{ route('home') }}" class="btn btn-sm btn-light mb-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Katalog
            </a>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4">

            {{-- ===== Pengaturan ===== --}}
            <div class="col-lg-4">
                <div class="card card-panel p-4">
                    <h5 class="fw-bold mb-4"><i class="fas fa-sliders-h text-primary me-2"></i>Pengaturan</h5>

                    <div class="mb-4">
                        <div class="section-label">Nama File PDF</div>
                        <input type="text" id="file_name" class="form-control form-control-solid"
                            placeholder="Contoh: bu-rina" value="">
                    </div>

                    <div class="mb-4">
                        <div class="section-label">Margin (mm)</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="text-muted fs-7 mb-1">Atas</label>
                                <div class="input-group input-group-solid">
                                    <input type="number" id="margin_top" class="form-control form-control-solid" autocomplete="off"
                                        min="0" max="100" step="0.5" value="10">
                                    <span class="input-group-text">mm</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="text-muted fs-7 mb-1">Bawah</label>
                                <div class="input-group input-group-solid">
                                    <input type="number" id="margin_bottom" class="form-control form-control-solid" autocomplete="off"
                                        min="0" max="100" step="0.5" value="10">
                                    <span class="input-group-text">mm</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="text-muted fs-7 mb-1">Kiri</label>
                                <div class="input-group input-group-solid">
                                    <input type="number" id="margin_left" class="form-control form-control-solid" autocomplete="off"
                                        min="0" max="100" step="0.5" value="10">
                                    <span class="input-group-text">mm</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="text-muted fs-7 mb-1">Kanan</label>
                                <div class="input-group input-group-solid">
                                    <input type="number" id="margin_right" class="form-control form-control-solid" autocomplete="off"
                                        min="0" max="100" step="0.5" value="10">
                                    <span class="input-group-text">mm</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="section-label">Foto per Lembar</div>
                        <select id="per_page" class="form-select form-select-solid" autocomplete="off">
                            <option value="1" selected>1 foto</option>
                            <option value="2">2 foto</option>
                            <option value="4">4 foto</option>
                            <option value="6">6 foto</option>
                            <option value="8">8 foto</option>
                            <option value="9">9 foto</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <div class="section-label">Orientasi Halaman</div>
                        <select id="orientation" class="form-select form-select-solid">
                            <option value="auto" selected>Otomatis (ikut posisi foto)</option>
                            <option value="portrait">Selalu Portrait</option>
                            <option value="landscape">Selalu Landscape</option>
                        </select>
                    </div>

                    <div>
                        <div class="section-label">
                            Pratinjau <span class="text-muted fw-normal" id="page_count"></span>
                        </div>
                        <div class="a4-preview-wrap" id="a4_pages"></div>
                        <div class="text-muted fs-7 mt-2 text-center">Garis putus-putus = batas margin</div>
                    </div>
                </div>
            </div>

            {{-- ===== Foto ===== --}}
            <div class="col-lg-8">
                <div class="card card-panel p-4">
                    <div class="drop-zone mb-4" id="drop_zone">
                        <i class="fas fa-cloud-upload-alt mb-2"></i>
                        <div class="fw-bold">Tempel foto dengan <kbd>Ctrl</kbd> + <kbd>V</kbd></div>
                        <div class="text-muted fs-7 mt-1">
                            atau seret banyak foto / file ZIP ke sini, atau klik untuk memilih file
                        </div>
                        <input type="file" id="file_input" multiple accept="image/*,.zip" style="display:none">
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="fw-semibold">
                            <span id="photo_count">0</span> foto
                            <span class="text-muted fs-7 ms-1">(seret untuk mengubah urutan)</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-light text-danger" id="btn_clear" disabled>
                            <i class="fas fa-trash me-1"></i> Hapus Semua
                        </button>
                    </div>

                    <div id="empty_state" class="text-center text-muted py-4">
                        <img src="{{ asset('assets/media/svg/files/blank-image.svg') }}" height="70"
                            class="mb-2" style="opacity: 0.5">
                        <div>Belum ada foto.</div>
                    </div>

                    <div id="photo_grid" class="mb-2"></div>

                    <div id="low_res_note" class="alert alert-warning fs-7 mt-3 mb-0" style="display:none">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Foto bertanda kuning resolusinya rendah, hasil cetaknya bisa terlihat pecah.
                    </div>

                    <div class="d-flex justify-content-end align-items-center border-top pt-4 mt-4">
                        <span id="loading-text" class="text-muted me-3"></span>
                        <button type="button" class="btn btn-outline-primary me-2" id="btn_print" disabled>
                            <span class="indicator-label"><i class="fas fa-print me-1"></i> Cetak</span>
                            <span class="indicator-progress" style="display:none">
                                Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                        <button type="button" class="btn btn-primary" id="btn_generate" disabled>
                            <span class="indicator-label"><i class="fas fa-file-pdf me-1"></i> Unduh PDF</span>
                            <span class="indicator-progress" style="display:none">
                                Please wait... <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Jendela Crop ===== --}}
    <div class="modal fade" id="crop_modal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold fs-4 mb-0">Crop Foto <span class="text-muted" id="crop_photo_no"></span></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="d-flex flex-wrap gap-2 mb-3" id="crop_ratios">
                        <button type="button" class="btn btn-sm btn-light ratio-btn" data-ratio="free">Bebas</button>
                        <button type="button" class="btn btn-sm btn-light ratio-btn" data-ratio="paper-p">
                            <i class="fas fa-file me-1"></i>Penuh Kertas (Portrait)
                        </button>
                        <button type="button" class="btn btn-sm btn-light ratio-btn" data-ratio="paper-l">
                            <i class="fas fa-file fa-rotate-90 me-1"></i>Penuh Kertas (Landscape)
                        </button>
                        <button type="button" class="btn btn-sm btn-light ratio-btn" data-ratio="1">1:1</button>
                        <button type="button" class="btn btn-sm btn-light ratio-btn" data-ratio="0.75">3:4</button>
                        <button type="button" class="btn btn-sm btn-light ratio-btn" data-ratio="1.3333">4:3</button>
                        <button type="button" class="btn btn-sm btn-light ratio-btn" data-ratio="1.7778">16:9</button>
                    </div>

                    <div class="crop-container">
                        <img id="crop_image" alt="">
                    </div>

                    <div class="row g-3 align-items-center mt-2">
                        <div class="col-md-auto">
                            <div class="btn-group">
                                <button type="button" class="btn btn-light" id="btn_rotate_left" title="Putar kiri 90°">
                                    <i class="fas fa-undo"></i>
                                </button>
                                <button type="button" class="btn btn-light" id="btn_rotate_right" title="Putar kanan 90°">
                                    <i class="fas fa-redo"></i>
                                </button>
                                <button type="button" class="btn btn-light" id="btn_crop_reset" title="Ulang dari awal">
                                    <i class="fas fa-sync-alt me-1"></i> Reset
                                </button>
                            </div>
                        </div>
                        <div class="col-md">
                            <label class="section-label d-flex justify-content-between mb-0">
                                <span>Luruskan</span><span class="text-muted fw-normal" id="straighten_val">0°</span>
                            </label>
                            <input type="range" class="form-range" id="crop_straighten" min="-15" max="15"
                                step="0.5" value="0">
                        </div>
                        <div class="col-md-auto text-muted fs-7">
                            Hasil: <span id="crop_info">-</span>
                        </div>
                    </div>
                    <div class="text-muted fs-7 mt-1">
                        Seret kotak untuk memilih area, scroll untuk zoom foto.
                        <b>Penuh Kertas</b> = foto memenuhi area cetak tanpa sisa putih.
                    </div>
                </div>

                <div class="modal-footer justify-content-between">
                    <button type="button" class="btn btn-light text-danger" id="btn_crop_remove">
                        <i class="fas fa-times me-1"></i> Hapus Crop
                    </button>
                    <div>
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="btn_crop_apply">
                            <i class="fas fa-check me-1"></i> Terapkan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>

    <script>
        (function() {
            const STORAGE_KEY = 'mergeImageSettings';
            const TARGET_DPI = 300; // resolusi gambar di dalam PDF
            const MIN_DPI = 150; // di bawah ini diberi peringatan
            const IMAGE_EXT = /\.(jpe?g|png|webp|gif|bmp)$/i;
            const GAP = 3; // jarak antar foto (mm) bila lebih dari 1 foto per lembar
            const GRIDS = { // [kolom, baris] pada kertas portrait; landscape dibalik
                1: [1, 1], 2: [1, 2], 4: [2, 2], 6: [2, 3], 8: [2, 4], 9: [3, 3]
            };

            const el = (id) => document.getElementById(id);
            const grid = el('photo_grid');

            // srcUrl = foto asli, url = foto yang dipakai (hasil crop bila ada)
            let photos = []; // { id, srcUrl, url, w, h, origW, origH, cropState }
            let uid = 0;
            let busy = false;

            /* ---------- Pengaturan ---------- */
            function getSettings() {
                const num = (id) => Math.max(0, parseFloat(el(id).value) || 0);
                return {
                    top: num('margin_top'),
                    bottom: num('margin_bottom'),
                    left: num('margin_left'),
                    right: num('margin_right'),
                    orientation: el('orientation').value,
                    perPage: Number(el('per_page').value) || 1,
                    filename: el('file_name').value.trim() || 'merge-image'
                };
            }

            // Margin sengaja tidak disimpan: setiap halaman dimuat ulang kembali ke 10 mm
            function saveSettings() {
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify({
                        orientation: el('orientation').value
                    }));
                } catch (e) {}
            }

            function loadSettings() {
                ['margin_top', 'margin_bottom', 'margin_left', 'margin_right'].forEach(id => el(id).value = 10);
                el('per_page').value = '1';
                try {
                    const s = JSON.parse(localStorage.getItem(STORAGE_KEY));
                    if (s) el('orientation').value = s.orientation || 'auto';
                } catch (e) {}
            }

            /* ---------- Hitung tata letak di A4 (satuan mm) ---------- */
            // Ukuran kertas dan kotak untuk tiap foto
            function sheetGrid(landscape, s) {
                const pw = landscape ? 297 : 210;
                const ph = landscape ? 210 : 297;
                let [cols, rows] = GRIDS[s.perPage];
                if (landscape) [cols, rows] = [rows, cols];
                const cw = (pw - s.left - s.right - GAP * (cols - 1)) / cols;
                const ch = (ph - s.top - s.bottom - GAP * (rows - 1)) / rows;
                return cw > 0 && ch > 0 ? { landscape, pw, ph, cols, rows, cw, ch } : null;
            }

            // Letakkan foto di tiap kotak (utuh, proporsi tetap, di tengah)
            function fillSheet(grid, items, s) {
                const slots = items.map((p, i) => {
                    const scale = Math.min(grid.cw / p.w, grid.ch / p.h);
                    const dw = p.w * scale;
                    const dh = p.h * scale;
                    return {
                        photo: p, dw, dh,
                        x: s.left + (i % grid.cols) * (grid.cw + GAP) + (grid.cw - dw) / 2,
                        y: s.top + Math.floor(i / grid.cols) * (grid.ch + GAP) + (grid.ch - dh) / 2,
                        dpi: p.w / (dw / 25.4)
                    };
                });
                return { ...grid, slots };
            }

            function buildSheet(items, s) {
                let options;
                if (s.orientation !== 'auto') options = [s.orientation === 'landscape'];
                else if (s.perPage === 1) options = [items[0].w > items[0].h];
                else options = [false, true];

                // Mode otomatis: pilih orientasi yang membuat foto paling besar
                const area = (sheet) => sheet.slots.reduce((t, x) => t + x.dw * x.dh, 0);
                return options
                    .map(o => sheetGrid(o, s))
                    .filter(Boolean)
                    .map(g => fillSheet(g, items, s))
                    .sort((a, b) => area(b) - area(a))[0] || null;
            }

            // Satu elemen per lembar; null bila margin terlalu besar
            function buildSheets(s) {
                const sheets = [];
                for (let i = 0; i < photos.length; i += s.perPage) {
                    sheets.push(buildSheet(photos.slice(i, i + s.perPage), s));
                }
                return sheets;
            }

            function loadImage(src) {
                return new Promise((resolve, reject) => {
                    const img = new Image();
                    img.onload = () => resolve(img);
                    img.onerror = () => reject(new Error('Gagal membaca gambar'));
                    img.src = src;
                });
            }

            /* ---------- Tambah foto ---------- */
            function isZip(f) {
                return /zip/.test(f.type) || /\.zip$/i.test(f.name || '');
            }

            async function extractZip(file) {
                const zip = await JSZip.loadAsync(file);
                const entries = Object.values(zip.files)
                    .filter(e => !e.dir && IMAGE_EXT.test(e.name) && !e.name.startsWith('__MACOSX'))
                    .sort((a, b) => a.name.localeCompare(b.name, undefined, { numeric: true }));

                const files = [];
                for (const entry of entries) {
                    const blob = await entry.async('blob');
                    const ext = entry.name.split('.').pop().toLowerCase();
                    const type = 'image/' + (ext === 'jpg' ? 'jpeg' : ext);
                    files.push(new File([blob], entry.name.split('/').pop(), { type }));
                }
                return files;
            }

            async function addFiles(fileList) {
                if (busy) return;
                const files = [];
                try {
                    for (const f of fileList) {
                        if (isZip(f)) files.push(...await extractZip(f));
                        else if ((f.type || '').startsWith('image/') || IMAGE_EXT.test(f.name || '')) files.push(f);
                    }
                } catch (e) {
                    Swal.fire('Gagal', 'File ZIP tidak bisa dibuka.', 'error');
                    return;
                }

                if (!files.length) {
                    Swal.fire('Tidak ada gambar', 'Pilih file JPG, PNG, WEBP, atau ZIP berisi foto.', 'warning');
                    return;
                }

                let failed = 0;
                for (const f of files) {
                    const url = URL.createObjectURL(f);
                    try {
                        const img = await loadImage(url);
                        photos.push({
                            id: ++uid,
                            srcUrl: url,
                            url,
                            w: img.naturalWidth,
                            h: img.naturalHeight,
                            origW: img.naturalWidth,
                            origH: img.naturalHeight,
                            cropState: null
                        });
                    } catch (e) {
                        URL.revokeObjectURL(url);
                        failed++;
                    }
                }
                render();

                if (failed) {
                    Swal.fire('Perhatian', `${failed} file tidak bisa dibaca dan dilewati.`, 'warning');
                }
            }

            /* ---------- Tampilan ---------- */
            function render() {
                const s = getSettings();
                let lowRes = false;
                const sheets = buildSheets(s);
                const slots = new Map(sheets.filter(Boolean).flatMap(x => x.slots).map(x => [x.photo.id, x]));

                grid.innerHTML = photos.map((p, i) => {
                    const lay = slots.get(p.id);
                    const low = lay && lay.dpi < MIN_DPI;
                    if (low) lowRes = true;
                    return `
                        <div class="image-input" data-id="${p.id}">
                            <div class="image-input-wrapper" style="background-image: url('${p.url}')"></div>
                            <span class="photo-number">${i + 1}</span>
                            ${low ? `<span class="photo-warning" title="Resolusi rendah (±${Math.round(lay.dpi)} DPI)"><i class="fas fa-exclamation-triangle"></i></span>` : ''}
                            <span class="btn-circle btn-crop-photo shadow" data-id="${p.id}" title="${p.cropState ? 'Sudah di-crop, klik untuk ubah' : 'Crop'}">
                                <i class="fas fa-crop-alt fs-7 ${p.cropState ? 'text-success' : 'text-primary-custom'}"></i>
                            </span>
                            <span class="btn-circle btn-remove-photo shadow" data-id="${p.id}" title="Hapus">
                                <i class="fas fa-times fs-7 text-danger-custom"></i>
                            </span>
                        </div>`;
                }).join('');

                el('photo_count').textContent = photos.length;
                el('empty_state').style.display = photos.length ? 'none' : 'block';
                el('low_res_note').style.display = lowRes ? 'block' : 'none';
                el('btn_generate').disabled = busy || !photos.length;
                el('btn_print').disabled = busy || !photos.length;
                el('btn_clear').disabled = busy || !photos.length;
                renderPreview(s, sheets);
            }

            function renderPreview(s, sheets) {
                const pct = (v, total) => (v / total * 100) + '%';
                const box = (x, y, w, h, sh) =>
                    `left:${pct(x, sh.pw)};top:${pct(y, sh.ph)};width:${pct(w, sh.pw)};height:${pct(h, sh.ph)}`;

                // Belum ada foto: tampilkan satu lembar contoh
                let list = sheets;
                if (!photos.length) {
                    const sample = sheetGrid(s.orientation === 'landscape', s);
                    list = [sample && fillSheet(sample, Array(s.perPage).fill({ w: 3, h: 4 }), s)];
                }

                el('page_count').textContent = photos.length ? `(${sheets.length} lembar)` : '';

                if (list.some(sh => !sh)) {
                    el('a4_pages').innerHTML = '<div class="text-danger small">Margin terlalu besar.</div>';
                    return;
                }

                const wrap = el('a4_pages');
                const scroll = wrap.scrollTop;
                wrap.innerHTML = list.map((sh, i) => `
                    <div>
                        <div class="a4-preview ${sh.landscape ? 'landscape' : ''}" style="aspect-ratio:${sh.pw} / ${sh.ph}">
                            <div class="a4-margin-area" style="${box(s.left, s.top, sh.pw - s.left - s.right, sh.ph - s.top - s.bottom, sh)}"></div>
                            ${sh.slots.map(x => x.photo.url
                                ? `<img src="${x.photo.url}" alt="" style="${box(x.x, x.y, x.dw, x.dh, sh)}">`
                                : `<div class="a4-placeholder" style="${box(x.x, x.y, x.dw, x.dh, sh)}"></div>`).join('')}
                        </div>
                        <div class="a4-page-label text-muted">${photos.length ? 'Halaman ' + (i + 1) : 'Contoh'}</div>
                    </div>`).join('');
                wrap.scrollTop = scroll;
            }

            function setLoading(on, btnId, text = '') {
                busy = on;
                const btn = el(btnId);
                btn.querySelector('.indicator-label').style.display = on ? 'none' : 'inline';
                btn.querySelector('.indicator-progress').style.display = on ? 'inline' : 'none';
                el('loading-text').textContent = text;
                render();
            }

            /* ---------- Buat PDF ---------- */
            async function buildPdf(sheets) {
                const { jsPDF } = window.jspdf;
                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                const total = sheets.reduce((t, sh) => t + sh.slots.length, 0);
                let doc = null;
                let done = 0;

                for (const sh of sheets) {
                    const orient = sh.landscape ? 'landscape' : 'portrait';
                    if (!doc) {
                        doc = new jsPDF({ orientation: orient, unit: 'mm', format: 'a4', compress: true });
                    } else {
                        doc.addPage('a4', orient);
                    }

                    for (const slot of sh.slots) {
                        el('loading-text').textContent = `Memproses foto ${++done} dari ${total}...`;
                        await new Promise(r => setTimeout(r, 0)); // beri jeda agar tampilan ter-update

                        // Gambar digambar ulang lewat canvas supaya rotasi foto HP ikut benar
                        const img = await loadImage(slot.photo.url);
                        let cw = Math.round(slot.dw / 25.4 * TARGET_DPI);
                        let ch = Math.round(slot.dh / 25.4 * TARGET_DPI);
                        if (cw > img.naturalWidth) { // jangan diperbesar melebihi aslinya
                            cw = img.naturalWidth;
                            ch = img.naturalHeight;
                        }

                        canvas.width = cw;
                        canvas.height = ch;
                        ctx.fillStyle = '#ffffff';
                        ctx.fillRect(0, 0, cw, ch);
                        ctx.imageSmoothingQuality = 'high';
                        ctx.drawImage(img, 0, 0, cw, ch);
                        doc.addImage(canvas.toDataURL('image/jpeg', 0.92), 'JPEG', slot.x, slot.y, slot.dw, slot.dh);
                    }
                }
                return doc;
            }

            let printFrame = null;
            let printUrl = null;

            function printPdf(doc) {
                if (printFrame) printFrame.remove();
                if (printUrl) URL.revokeObjectURL(printUrl);

                printUrl = URL.createObjectURL(doc.output('blob'));
                printFrame = document.createElement('iframe');
                printFrame.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0';
                printFrame.onload = () => {
                    try {
                        printFrame.contentWindow.focus();
                        printFrame.contentWindow.print();
                    } catch (e) {
                        window.open(printUrl, '_blank');
                    }
                };
                printFrame.src = printUrl;
                document.body.appendChild(printFrame);
            }

            async function processPdf(action) {
                if (!photos.length || busy) return;
                const s = getSettings();
                const sheets = buildSheets(s);

                if (sheets.some(sh => !sh)) {
                    Swal.fire('Margin terlalu besar', 'Tidak ada ruang tersisa untuk foto di kertas A4.', 'error');
                    return;
                }

                const btnId = action === 'print' ? 'btn_print' : 'btn_generate';
                const fileName = s.filename.replace(/[\\/:*?"<>|]+/g, '-') + '.pdf';

                setLoading(true, btnId);
                try {
                    const doc = await buildPdf(sheets);

                    if (action !== 'print') {
                        doc.save(fileName);
                        Swal.fire('Berhasil', `PDF berisi ${sheets.length} halaman sudah diunduh.`, 'success');
                    } else if (/Android|iPhone|iPad/i.test(navigator.userAgent) || navigator.pdfViewerEnabled === false) {
                        // Browser HP umumnya tidak bisa mencetak PDF langsung dari halaman
                        doc.save(fileName);
                        Swal.fire('PDF diunduh', 'Perangkat ini tidak mendukung cetak langsung. Buka file PDF lalu pilih Cetak.', 'info');
                    } else {
                        printPdf(doc);
                    }
                } catch (err) {
                    Swal.fire('Gagal', err.message || 'Terjadi kesalahan saat membuat PDF.', 'error');
                } finally {
                    setLoading(false, btnId);
                }
            }

            /* ---------- Event ---------- */
            function revokePhoto(p) {
                if (p.url !== p.srcUrl) URL.revokeObjectURL(p.url);
                URL.revokeObjectURL(p.srcUrl);
            }

            /* ---------- Crop ---------- */
            const cropModalEl = el('crop_modal');
            const cropModal = new bootstrap.Modal(cropModalEl);
            let cropper = null;
            let cropTarget = null;
            let cropRatioKey = 'free';
            let cropBase = 0; // putaran 90°
            let cropFine = 0; // putaran halus (luruskan)

            function ratioValue(key) {
                const s = getSettings();
                if (key === 'free') return NaN;
                if (key === 'paper-p' || key === 'paper-l') {
                    const g = sheetGrid(key === 'paper-l', s);
                    return g ? g.cw / g.ch : 0;
                }
                return parseFloat(key);
            }

            function setRatio(key) {
                const val = ratioValue(key);
                if (key !== 'free' && !(val > 0)) {
                    Swal.fire('Margin terlalu besar', 'Tidak ada area cetak yang tersisa.', 'warning');
                    return;
                }
                cropRatioKey = key;
                document.querySelectorAll('.ratio-btn').forEach(b => b.classList.toggle('active', b.dataset.ratio === key));
                if (cropper) cropper.setAspectRatio(val);
            }

            function applyRotation() {
                el('straighten_val').textContent = cropFine + '°';
                if (cropper) cropper.rotateTo(cropBase + cropFine);
            }

            function updateCropInfo() {
                if (!cropper) return;
                const d = cropper.getData(true);
                el('crop_info').textContent = `${d.width} × ${d.height} px`;
            }

            function openCrop(id) {
                if (busy) return;
                const p = photos.find(x => x.id === id);
                if (!p) return;
                cropTarget = p;
                const st = p.cropState;
                cropRatioKey = st ? st.ratioKey : 'free';
                cropBase = st ? st.base : 0;
                cropFine = st ? st.fine : 0;
                el('crop_straighten').value = cropFine;
                el('straighten_val').textContent = cropFine + '°';
                el('crop_photo_no').textContent = '#' + (photos.indexOf(p) + 1);
                el('btn_crop_remove').style.visibility = st ? 'visible' : 'hidden';
                el('crop_info').textContent = '-';
                document.querySelectorAll('.ratio-btn').forEach(b => b.classList.toggle('active', b.dataset.ratio === cropRatioKey));
                el('crop_image').src = p.srcUrl;
                cropModal.show();
            }

            cropModalEl.addEventListener('shown.bs.modal', () => {
                if (!cropTarget) return;
                const st = cropTarget.cropState;
                cropper = new Cropper(el('crop_image'), {
                    viewMode: 1,
                    autoCropArea: 1,
                    checkOrientation: false, // browser sudah memutar foto HP dengan benar
                    responsive: true,
                    background: true,
                    toggleDragModeOnDblclick: false,
                    ready() {
                        cropper.rotateTo(cropBase + cropFine);
                        cropper.setAspectRatio(ratioValue(cropRatioKey));
                        if (st) cropper.setData(st.data);
                        updateCropInfo();
                    },
                    crop: updateCropInfo
                });
            });

            cropModalEl.addEventListener('hidden.bs.modal', () => {
                if (cropper) cropper.destroy();
                cropper = null;
                cropTarget = null;
            });

            el('crop_ratios').addEventListener('click', (e) => {
                const b = e.target.closest('.ratio-btn');
                if (b) setRatio(b.dataset.ratio);
            });

            el('btn_rotate_left').addEventListener('click', () => {
                cropBase = (cropBase + 270) % 360;
                applyRotation();
            });
            el('btn_rotate_right').addEventListener('click', () => {
                cropBase = (cropBase + 90) % 360;
                applyRotation();
            });
            el('crop_straighten').addEventListener('input', function() {
                cropFine = parseFloat(this.value) || 0;
                applyRotation();
            });
            el('btn_crop_reset').addEventListener('click', () => {
                if (!cropper) return;
                cropBase = 0;
                cropFine = 0;
                el('crop_straighten').value = 0;
                el('straighten_val').textContent = '0°';
                cropper.reset();
                setRatio('free');
            });

            el('btn_crop_apply').addEventListener('click', async () => {
                if (!cropper || !cropTarget) return;
                const canvas = cropper.getCroppedCanvas({
                    fillColor: '#ffffff',
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                    maxWidth: 8000,
                    maxHeight: 8000
                });
                if (!canvas || !canvas.width || !canvas.height) {
                    Swal.fire('Gagal', 'Area crop tidak valid.', 'error');
                    return;
                }

                const blob = await new Promise(r => canvas.toBlob(r, 'image/jpeg', 0.95));
                const p = cropTarget;
                if (p.url !== p.srcUrl) URL.revokeObjectURL(p.url);
                p.url = URL.createObjectURL(blob);
                p.w = canvas.width;
                p.h = canvas.height;
                p.cropState = {
                    data: cropper.getData(true),
                    ratioKey: cropRatioKey,
                    base: cropBase,
                    fine: cropFine
                };
                cropModal.hide();
                render();
            });

            el('btn_crop_remove').addEventListener('click', () => {
                const p = cropTarget;
                if (!p) return;
                if (p.url !== p.srcUrl) URL.revokeObjectURL(p.url);
                p.url = p.srcUrl;
                p.w = p.origW;
                p.h = p.origH;
                p.cropState = null;
                cropModal.hide();
                render();
            });

            // Tempel (Ctrl+V) di mana saja pada halaman
            document.addEventListener('paste', (e) => {
                if (cropTarget) return; // jendela crop sedang terbuka
                const items = e.clipboardData ? Array.from(e.clipboardData.items) : [];
                const files = items.filter(it => it.kind === 'file').map(it => it.getAsFile()).filter(Boolean);
                if (!files.length) return; // biarkan paste teks biasa ke input
                e.preventDefault();
                addFiles(files);
            });

            // Seret & lepas
            const dropZone = el('drop_zone');
            ['dragover', 'drop'].forEach(evt => window.addEventListener(evt, e => e.preventDefault()));
            dropZone.addEventListener('dragover', () => dropZone.classList.add('dragover'));
            dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
            dropZone.addEventListener('drop', (e) => {
                dropZone.classList.remove('dragover');
                addFiles(e.dataTransfer.files);
            });

            // Klik untuk pilih file
            dropZone.addEventListener('click', () => el('file_input').click());
            el('file_input').addEventListener('change', function() {
                addFiles(this.files);
                this.value = '';
            });

            // Crop / hapus satu foto
            grid.addEventListener('click', (e) => {
                if (busy) return;
                const cropBtn = e.target.closest('.btn-crop-photo');
                if (cropBtn) {
                    openCrop(Number(cropBtn.dataset.id));
                    return;
                }
                const btn = e.target.closest('.btn-remove-photo');
                if (!btn) return;
                const id = Number(btn.dataset.id);
                const p = photos.find(x => x.id === id);
                if (p) revokePhoto(p);
                photos = photos.filter(x => x.id !== id);
                render();
            });

            // Klik dua kali pada foto juga membuka crop
            grid.addEventListener('dblclick', (e) => {
                const item = e.target.closest('.image-input');
                if (item && !e.target.closest('.btn-circle')) openCrop(Number(item.dataset.id));
            });

            // Hapus semua
            el('btn_clear').addEventListener('click', () => {
                Swal.fire({
                    title: 'Hapus semua foto?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (!result.isConfirmed) return;
                    photos.forEach(revokePhoto);
                    photos = [];
                    render();
                });
            });

            // Ubah urutan dengan seret
            new Sortable(grid, {
                animation: 150,
                ghostClass: 'sortable-ghost',
                filter: '.btn-remove-photo, .btn-crop-photo',
                preventOnFilter: false,
                onEnd: () => {
                    const order = Array.from(grid.querySelectorAll('.image-input')).map(n => Number(n.dataset.id));
                    photos.sort((a, b) => order.indexOf(a.id) - order.indexOf(b.id));
                    render();
                }
            });

            // Pengaturan berubah -> simpan & perbarui pratinjau
            ['margin_top', 'margin_bottom', 'margin_left', 'margin_right', 'orientation', 'per_page'].forEach(id => {
                el(id).addEventListener('input', () => {
                    saveSettings();
                    render();
                });
            });

            el('btn_generate').addEventListener('click', () => processPdf('download'));
            el('btn_print').addEventListener('click', () => processPdf('print'));

            loadSettings();
            render();
        })();
    </script>

    {{-- ===== Modal akses ditahan (ubah false/true di baris di bawah untuk mati/hidupkan) ===== --}}
    @php
        $aksesDitahan = request()->cookie('perangkat_ditahan') === '1'; // <-- ganti ke false untuk menonaktifkan modal ini
    @endphp
    @if ($aksesDitahan)
        <div class="modal fade" id="akses_modal" tabindex="-1" aria-labelledby="akses_title"
            data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 420px">
                <div class="modal-content border-0 rounded-4" style="box-shadow: 0 1rem 3rem rgba(24,28,50,0.2)">
                    <div class="modal-body p-4 p-sm-5 text-center">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                            style="width:64px;height:64px;background-color:#eef6ff">
                            <i class="fas fa-wallet fs-3 text-primary"></i>
                        </div>
                        <h5 class="fw-bold mb-2" id="akses_title">Pembayaran diperlukan</h5>
                        <p class="text-muted mb-4" style="font-size:0.9rem">
                            Akses ke fitur ini ditahan sementara. Selesaikan pembayaran untuk melanjutkan.
                        </p>

                        <div class="text-start p-3 rounded-3 mb-3" style="background-color:#f5f8fa">
                            <div class="text-muted fs-7 mb-1">Transfer ke GoPay / ShopeePay</div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="fw-bold fs-5" id="akses_nomor">0831-7102-7946</span>
                                <button type="button" class="btn btn-sm btn-light" id="akses_copy" title="Salin nomor">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>

                        <a href="https://wa.me/6283171027946?text={{ urlencode('Halo, saya sudah melakukan pembayaran untuk akses aplikasi ini.') }}"
                            target="_blank" rel="noopener" class="btn btn-success w-100 fw-bold">
                            <i class="fab fa-whatsapp me-1"></i> Konfirmasi lewat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <script>
            (function() {
                const box = document.getElementById('akses_modal');
                if (!box) return;
                new bootstrap.Modal(box).show();

                const copyBtn = document.getElementById('akses_copy');
                copyBtn.addEventListener('click', async () => {
                    const nomor = document.getElementById('akses_nomor').textContent.replace(/-/g, '');
                    try {
                        await navigator.clipboard.writeText(nomor);
                    } catch (e) {
                        const ta = document.createElement('textarea');
                        ta.value = nomor;
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        ta.remove();
                    }
                    const icon = copyBtn.querySelector('i');
                    icon.className = 'fas fa-check text-success';
                    setTimeout(() => icon.className = 'fas fa-copy', 1500);
                });
            })();
        </script>
    @endif
</body>

</html>