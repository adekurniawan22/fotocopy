<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pas Foto</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

        .card-title-sm {
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 1rem;
        }

        .collapse-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0;
            border: 0;
            background: none;
            color: inherit;
            font-weight: 700;
            font-size: 1.05rem;
            text-align: left;
        }

        .collapse-title .fa-chevron-down { transition: transform 0.2s ease; }
        .collapse-title:not(.collapsed) .fa-chevron-down { transform: rotate(180deg); }

        .step-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background-color: #009ef7;
            color: #fff;
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }

        .section-label {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }

        /* --- Area Drop / Paste --- */
        .drop-zone {
            border: 2px dashed #b5b5c3;
            border-radius: 0.85rem;
            background-color: #f8faff;
            padding: 1.25rem 1rem;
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
            font-size: 1.8rem;
            color: #009ef7;
        }

        kbd {
            background-color: #181c32;
            font-size: 0.75rem;
        }

        /* --- Daftar Foto --- */
        #photo_list {
            max-height: 340px;
            overflow-y: auto;
        }

        .photo-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.5rem 0.6rem;
            border-radius: 0.6rem;
            background-color: #f5f8fa;
            border: 2px solid transparent;
            margin-bottom: 0.5rem;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .photo-item:hover {
            background-color: #eef3f7;
        }

        .photo-item.active {
            border-color: #009ef7;
            background-color: #eef6ff;
        }

        .photo-thumb {
            width: 45px;
            height: 60px;
            border-radius: 0.3rem;
            box-shadow: 0 0.1rem 0.5rem rgba(0, 0, 0, 0.1);
            flex-shrink: 0;
        }

        /* --- Warna --- */
        /* --- Panel edit --- */
        .tool-tabs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 4px;
            padding: 4px;
            margin-bottom: 1.25rem;
            background: #f1f3f7;
            border-radius: 0.9rem;
        }

        .tool-tabs .nav-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border: 0;
            border-radius: 0.7rem;
            background: transparent;
            color: #5e6278;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.6rem 0.25rem;
        }

        .tool-tabs .nav-link.active {
            background: #fff;
            color: #009ef7;
            box-shadow: 0 2px 8px rgba(24, 28, 50, 0.1);
        }

        .ctl { margin-bottom: 0.9rem; }

        .ctl-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .ctl-head i { width: 1.5rem; color: #a1a5b7; }

        @media (max-width: 575.98px) {
            #tab_adj .ctl-head i { display: none; }
            #tab_adj .ctl-val { min-width: 36px; }
        }

        .ctl-val {
            border: 0;
            border-radius: 2rem;
            background: #f1f3f7;
            color: #5e6278;
            font-size: 0.75rem;
            min-width: 52px;
            padding: 0.15rem 0.5rem;
        }

        /* Slider lebih tebal agar mudah disentuh */
        #edit_tools .form-range { height: 2rem; }
        #edit_tools .form-range::-webkit-slider-runnable-track { height: 6px; background: #e4e6ef; }
        #edit_tools .form-range::-webkit-slider-thumb {
            width: 22px;
            height: 22px;
            margin-top: -8px;
            background: #fff;
            border: 3px solid #009ef7;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        }

        .tool-grid { display: grid; gap: 0.5rem; margin-bottom: 0.5rem; }
        .tool-grid.cols-1 { grid-template-columns: 1fr; }
        .tool-grid.cols-2 { grid-template-columns: repeat(2, 1fr); }
        .tool-grid.cols-3 { grid-template-columns: repeat(3, 1fr); }

        .tool-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            padding: 0.65rem 0.4rem;
            border: 1px solid #e4e6ef;
            border-radius: 0.75rem;
            background: #fff;
            color: #3f4254;
            font-size: 0.78rem;
            font-weight: 500;
            line-height: 1.2;
        }

        .tool-btn i { font-size: 1.05rem; color: #009ef7; }
        .tool-btn:hover:not(:disabled) { border-color: #009ef7; background: #f4faff; }
        .tool-btn:active:not(:disabled) { transform: scale(0.97); }
        .tool-btn:disabled { opacity: 0.45; }

        .ctl-hint { color: #a1a5b7; font-size: 0.78rem; text-align: center; }

        .bg-switch {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.75rem 1rem;
            margin-bottom: 0.75rem;
            border-radius: 0.75rem;
            background: #f5f8fa;
            cursor: pointer;
        }

        .bg-switch .form-check-input { width: 3rem; height: 1.6rem; }

        /* --- Warna --- */
        .color-row {
            display: flex;
            justify-content: space-between;
            max-width: 360px;
            margin: 0 auto 1rem;
        }

        .color-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.72rem;
            color: #5e6278;
        }

        .swatch,
        .color-item .form-control-color {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #e4e6ef;
            cursor: pointer;
        }

        .color-item .form-control-color { padding: 3px; }
        .color-item .form-control-color::-webkit-color-swatch { border-radius: 50%; }
        .color-item .form-control-color::-moz-color-swatch { border-radius: 50%; }

        .swatch.active {
            border-color: #fff;
            box-shadow: 0 0 0 3px #009ef7;
        }

        /* --- Ukuran --- */
        .size-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.55rem 0.75rem;
            border-radius: 0.6rem;
            background-color: #f5f8fa;
            margin-bottom: 0.5rem;
        }

        .size-row.has-qty {
            background-color: #eef6ff;
        }

        .size-row .size-label {
            font-weight: 600;
        }

        .qty-group {
            width: 130px;
        }

        .qty-group input {
            text-align: center;
        }

        /* --- Editor --- */
        .editor-wrap {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 1.25rem;
            background-color: #f5f8fa;
            border-radius: 0.65rem;
            min-height: 300px;
        }

        #editor {
            box-shadow: 0 0.3rem 1rem rgba(0, 0, 0, 0.15);
            cursor: grab;
            touch-action: none;
            max-width: 100%;
        }

        #editor.dragging {
            cursor: grabbing;
        }

        .editor-overlay {
            position: absolute;
            left: 50%;
            bottom: 1.5rem;
            transform: translateX(-50%);
            background-color: rgba(24, 28, 50, 0.8);
            color: #fff;
            font-size: 0.8rem;
            padding: 0.35rem 0.8rem;
            border-radius: 2rem;
            white-space: nowrap;
        }

        .size-tab.active {
            background-color: #009ef7;
            color: #fff;
            border-color: #009ef7;
        }

        #size_tabs { display: flex; flex-wrap: wrap; gap: 0.25rem; }

        /* --- Kuas rapikan --- */
        #brush_stage {
            position: relative;
            overflow: hidden;
            height: 100%;
            min-height: 260px;
            background: repeating-conic-gradient(#d9dbe4 0 25%, #fff 0 50%) 0 0 / 20px 20px;
            touch-action: none;
        }

        #brush_canvas { position: absolute; inset: 0; width: 100%; height: 100%; cursor: crosshair; }
        #brush_canvas.pan { cursor: grab; }

        /* --- Pratinjau A4 --- */
        #page_previews {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            justify-content: center;
        }

        .page-preview {
            text-align: center;
        }

        .page-preview canvas {
            width: 210px;
            box-shadow: 0 0.3rem 1rem rgba(0, 0, 0, 0.12);
            background-color: #fff;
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
                <a href="{{ route('merge-image.index') }}" class="btn btn-outline-primary fw-bold">
                    <i class="fas fa-images"></i>
                    <span class="d-none d-sm-inline ms-1">Merge Image</span>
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
            <h1 class="fw-bolder mb-2 text-dark">Pas Foto</h1>
            <p class="text-muted mb-4">Hapus background, atur posisi, lalu susun di kertas A4 siap cetak.</p>
            <a href="{{ route('home') }}" class="btn btn-sm btn-light mb-4">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Katalog
            </a>
        </div>
    </div>

    <div class="container pb-5">
        <div class="row g-4">

            {{-- ================= KIRI ================= --}}
            <div class="col-lg-5">

                {{-- 1. Foto --}}
                <div class="card card-panel p-4 mb-4">
                    <div class="card-title-sm"><span class="step-badge">1</span>Foto</div>

                    <div class="drop-zone" id="drop_zone">
                        <i class="fas fa-user-plus mb-2"></i>
                        <div class="fw-bold">Tempel foto dengan <kbd>Ctrl</kbd> + <kbd>V</kbd></div>
                        <div class="text-muted fs-7 mt-1">atau seret beberapa foto sekaligus, atau klik untuk memilih
                        </div>
                        <input type="file" id="file_input" accept="image/*" multiple style="display:none">
                    </div>

                    <div id="photo_list" class="mt-3"></div>
                </div>

                {{-- 2. Foto Terpilih --}}
                <div class="card card-panel p-4 mb-4">
                    <div class="card-title-sm"><span class="step-badge">2</span>Pengaturan <span
                            id="active_title">Foto</span></div>

                    <div id="no_photo_note" class="text-muted fs-7">Tambahkan foto terlebih dahulu.</div>

                    <div id="photo_settings" style="display:none">
                        <div class="section-label">Ukuran &amp; Jumlah</div>
                        <div id="size_list"></div>

                        <button type="button" class="btn btn-sm btn-light w-100 mb-3" id="btn_copy_qty"
                            style="display:none">
                            <i class="fas fa-copy me-1"></i> Samakan jumlah ini ke semua foto
                        </button>

                        <div class="section-label">Tambah ukuran lain (cm)</div>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="number" id="custom_w" class="form-control form-control-solid" min="1"
                                max="20" step="0.1" placeholder="Lebar">
                            <span class="text-muted">×</span>
                            <input type="number" id="custom_h" class="form-control form-control-solid" min="1"
                                max="28" step="0.1" placeholder="Tinggi">
                            <button type="button" class="btn btn-light text-nowrap" id="btn_add_size">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 3. Pengaturan Cetak --}}
                <div class="card card-panel p-4">
                    <button type="button" class="collapse-title collapsed" data-bs-toggle="collapse"
                        data-bs-target="#print_settings" aria-expanded="false" aria-controls="print_settings">
                        <span><span class="step-badge">3</span>Pengaturan Cetak</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>

                    <div class="collapse" id="print_settings">
                    <div class="row g-3 pt-3">
                        <div class="col-6">
                            <div class="section-label">Margin Kertas</div>
                            <div class="input-group input-group-solid">
                                <input type="number" id="paper_margin" class="form-control form-control-solid"
                                    min="0" max="30" step="0.5" value="3">
                                <span class="input-group-text">mm</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="section-label">Border Putih</div>
                            <div class="input-group input-group-solid">
                                <input type="number" id="white_border" class="form-control form-control-solid"
                                    min="0" max="10" step="0.5" value="2">
                                <span class="input-group-text">mm</span>
                            </div>
                        </div>
                        <div class="col-12 mt-1">
                            <div class="text-muted fs-7">Tips: dengan margin 3 mm, border 0 membuat 4R muat 3 per A4.</div>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="allow_rotate" checked>
                                <label class="form-check-label" for="allow_rotate">
                                    Boleh putar foto 90° agar hemat kertas
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="section-label">Garis Potong</div>
                            <select id="cut_style" class="form-select form-select-solid">
                                <option value="sangat">Sangat samar</option>
                                <option value="samar" selected>Samar</option>
                                <option value="jelas">Jelas</option>
                                <option value="tidak">Tanpa garis potong</option>
                            </select>
                            <div class="text-muted fs-7 mt-1">Garis berada di luar border putih.</div>
                        </div>
                        <div class="col-12">
                            <div class="section-label">Nama File PDF</div>
                            <input type="text" id="file_name" class="form-control form-control-solid"
                                placeholder="Contoh: pasfoto-budi">
                        </div>
                    </div>
                    </div>
                </div>
            </div>

            {{-- ================= KANAN ================= --}}
            <div class="col-lg-7">

                {{-- Atur Posisi --}}
                <div class="card card-panel p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div class="card-title-sm mb-0"><i class="fas fa-crop-alt text-primary me-2"></i>Edit
                            Foto <span class="text-muted fw-normal" id="editor_title"></span></div>
                        <div id="size_tabs"></div>
                    </div>

                    <div class="editor-wrap mb-3">
                        <canvas id="editor"></canvas>
                        <div class="editor-overlay" id="editor_overlay" style="display:none"></div>
                    </div>

                    <div id="edge_warning" class="alert alert-warning fs-7 py-2" style="display:none">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        <span id="edge_warning_text"></span>
                    </div>

                    <div id="edit_tools">
                        <div class="tool-tabs nav" role="tablist">
                            <button type="button" class="nav-link active" role="tab" data-bs-toggle="pill" data-bs-target="#tab_pos">
                                <i class="fas fa-arrows-alt"></i><span>Posisi</span>
                            </button>
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="pill" data-bs-target="#tab_adj">
                                <i class="fas fa-sliders-h"></i><span>Koreksi</span>
                            </button>
                            <button type="button" class="nav-link" role="tab" data-bs-toggle="pill" data-bs-target="#tab_bg">
                                <i class="fas fa-fill-drip"></i><span>Latar</span>
                            </button>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="tab_pos" role="tabpanel">
                                <div class="ctl">
                                    <div class="ctl-head">
                                        <label for="zoom"><i class="fas fa-search-plus"></i>Zoom</label>
                                        <button type="button" class="ctl-val" data-reset="zoom" data-default="100"
                                            title="Klik untuk mengembalikan"><span id="zoom_val">100%</span></button>
                                    </div>
                                    <input type="range" class="form-range" id="zoom" min="40" max="500" step="1" value="100" disabled>
                                </div>
                                <div class="ctl">
                                    <div class="ctl-head">
                                        <label for="rotate"><i class="fas fa-ruler-combined"></i>Luruskan</label>
                                        <button type="button" class="ctl-val" data-reset="rotate" data-default="0"
                                            title="Klik untuk mengembalikan"><span id="rotate_val">0°</span></button>
                                    </div>
                                    <input type="range" class="form-range" id="rotate" min="-45" max="45" step="0.5" value="0" disabled>
                                </div>
                                <div class="tool-grid cols-3">
                                    <button type="button" class="tool-btn" id="btn_rot_left">
                                        <i class="fas fa-undo"></i><span>Putar kiri</span>
                                    </button>
                                    <button type="button" class="tool-btn" id="btn_rot_right">
                                        <i class="fas fa-redo"></i><span>Putar kanan</span>
                                    </button>
                                    <button type="button" class="tool-btn" id="btn_flip">
                                        <i class="fas fa-arrows-alt-h"></i><span>Cermin</span>
                                    </button>
                                </div>
                                <div class="tool-grid cols-2">
                                    <button type="button" class="tool-btn" id="btn_auto" disabled>
                                        <i class="fas fa-sync-alt"></i><span>Reset posisi</span>
                                    </button>
                                    <button type="button" class="tool-btn" id="btn_all_sizes" disabled>
                                        <i class="fas fa-clone"></i><span>Samakan ke semua ukuran</span>
                                    </button>
                                </div>
                                <div class="ctl-hint">Seret foto untuk menggeser. Posisi dan zoom disimpan per ukuran.</div>
                            </div>

                            <div class="tab-pane fade" id="tab_adj" role="tabpanel">
                                <div class="row gx-3">
<div class="col-6">
                                <div class="ctl">
                                    <div class="ctl-head">
                                        <label for="adj_bright"><i class="fas fa-sun"></i>Kecerahan</label>
                                        <button type="button" class="ctl-val" data-reset="adj_bright" data-default="0"
                                            title="Klik untuk mengembalikan"><span id="adj_bright_val">0</span></button>
                                    </div>
                                    <input type="range" class="form-range adj" id="adj_bright" data-key="bright" min="-50" max="50" step="1" value="0">
                                </div>
</div>
<div class="col-6">
                                <div class="ctl">
                                    <div class="ctl-head">
                                        <label for="adj_contrast"><i class="fas fa-adjust"></i>Kontras</label>
                                        <button type="button" class="ctl-val" data-reset="adj_contrast" data-default="0"
                                            title="Klik untuk mengembalikan"><span id="adj_contrast_val">0</span></button>
                                    </div>
                                    <input type="range" class="form-range adj" id="adj_contrast" data-key="contrast" min="-50" max="50" step="1" value="0">
                                </div>
</div>
<div class="col-6">
                                <div class="ctl">
                                    <div class="ctl-head">
                                        <label for="adj_sat"><i class="fas fa-tint"></i>Saturasi</label>
                                        <button type="button" class="ctl-val" data-reset="adj_sat" data-default="0"
                                            title="Klik untuk mengembalikan"><span id="adj_sat_val">0</span></button>
                                    </div>
                                    <input type="range" class="form-range adj" id="adj_sat" data-key="sat" min="-50" max="50" step="1" value="0">
                                </div>
</div>
<div class="col-6">
                                <div class="ctl">
                                    <div class="ctl-head">
                                        <label for="adj_warm"><i class="fas fa-thermometer-half"></i>Kehangatan</label>
                                        <button type="button" class="ctl-val" data-reset="adj_warm" data-default="0"
                                            title="Klik untuk mengembalikan"><span id="adj_warm_val">0</span></button>
                                    </div>
                                    <input type="range" class="form-range adj" id="adj_warm" data-key="warm" min="-50" max="50" step="1" value="0">
                                </div>
</div>
                                </div>
                                <div class="tool-grid cols-2">
                                    <button type="button" class="tool-btn" id="btn_adj_reset">
                                        <i class="fas fa-sync-alt"></i><span>Reset koreksi</span>
                                    </button>
                                    <button type="button" class="tool-btn" id="btn_adj_all">
                                        <i class="fas fa-images"></i><span>Terapkan ke semua foto</span>
                                    </button>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="tab_bg" role="tabpanel">
                                <label class="bg-switch" for="remove_bg">
                                    <span>
                                        <span class="d-block fw-semibold">Hapus background</span>
                                        <span class="d-block ctl-hint text-start" id="remove_bg_status"></span>
                                    </span>
                                    <span class="form-check form-switch m-0">
                                        <input class="form-check-input" type="checkbox" id="remove_bg">
                                    </span>
                                </label>
                                <div class="ctl-hint" id="bg_hint">Nyalakan untuk mengganti warna latar foto ini.</div>

                                <div id="color_section">
                                    <div class="color-row">
                                    <div class="color-item">
                                        <button type="button" class="swatch" data-color="#d32f2f" title="Merah" style="background:#d32f2f"></button>
                                        <span>Merah</span>
                                    </div>
                                    <div class="color-item">
                                        <button type="button" class="swatch" data-color="#1565c0" title="Biru" style="background:#1565c0"></button>
                                        <span>Biru</span>
                                    </div>
                                    <div class="color-item">
                                        <button type="button" class="swatch" data-color="#ffffff" title="Putih" style="background:#ffffff"></button>
                                        <span>Putih</span>
                                    </div>
                                    <div class="color-item">
                                        <button type="button" class="swatch" data-color="#ffd600" title="Kuning" style="background:#ffd600"></button>
                                        <span>Kuning</span>
                                    </div>
                                    <div class="color-item">
                                        <input type="color" id="bg_color" class="form-control form-control-color" value="#1565c0" title="Warna lain">
                                        <span>Lainnya</span>
                                    </div>
                                    </div>
                                </div>

                                <div id="bg_tools">
                                <div class="ctl">
                                    <div class="ctl-head">
                                        <label for="refine"><i class="fas fa-magic"></i>Rapikan tepi</label>
                                        <button type="button" class="ctl-val" data-reset="refine" data-default="40"
                                            title="Klik untuk mengembalikan"><span id="refine_val">40%</span></button>
                                    </div>
                                    <input type="range" class="form-range" id="refine" min="0" max="100" step="5" value="40">
                                </div>
                                    <div class="tool-grid cols-1">
                                    <button type="button" class="tool-btn" id="btn_brush">
                                        <i class="fas fa-paint-brush"></i><span>Rapikan manual dengan kuas</span>
                                    </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pratinjau Cetak --}}
                <div class="card card-panel p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="card-title-sm mb-0"><i class="fas fa-print text-primary me-2"></i>Pratinjau
                            Cetak (A4)</div>
                        <span class="text-muted fs-7" id="layout_summary"></span>
                    </div>

                    <div id="page_previews"></div>
                    <div id="empty_preview" class="text-center text-muted py-4">
                        Masukkan foto dan isi jumlah ukuran untuk melihat susunan cetak.
                    </div>

                    <div class="d-flex justify-content-between align-items-center border-top pt-4 mt-4 flex-wrap gap-2">
                        <span class="text-muted fs-7">
                            <i class="fas fa-info-circle me-1"></i>Saat mencetak, pilih skala <b>100% / Actual
                                size</b>.
                        </span>
                        <div class="d-flex align-items-center">
                            <span id="loading-text" class="text-muted me-3"></span>
                            <button type="button" class="btn btn-primary" id="btn_generate" disabled>
                                <span class="indicator-label"><i class="fas fa-file-pdf me-1"></i> Buat PDF</span>
                                <span class="indicator-progress" style="display:none">
                                    Please wait... <span
                                        class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tanpa class "fade" agar buka/tutup langsung, tidak tersangkut jika proses sangat cepat --}}
    <div class="modal" id="bg_modal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 text-center p-4" role="status" aria-live="polite">
                <canvas id="bg_modal_thumb" width="180" height="240" class="rounded shadow-sm mx-auto mb-3"
                    style="width:90px;height:120px"></canvas>
                <div class="spinner-border text-primary mx-auto mb-3"></div>
                <h5 class="fw-bold mb-1">Sedang menghapus background</h5>
                <div class="text-muted fs-7 mb-3">Mohon tunggu dan jangan tutup halaman ini.</div>
                <div class="d-flex justify-content-between fs-7 mb-1">
                    <span id="ai_status_text">Memproses...</span>
                    <span id="ai_status_pct"></span>
                </div>
                <div class="progress mb-3" style="height: 6px;">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" id="ai_progress"
                        style="width: 100%"></div>
                </div>
                <button type="button" class="btn btn-sm btn-light" id="btn_bg_cancel">Batalkan</button>
            </div>
        </div>
    </div>

    <div class="modal fade" id="brush_modal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h5 class="modal-title fw-bold">Rapikan Manual</h5>
                    <button type="button" class="btn btn-primary btn-sm px-4" data-bs-dismiss="modal">Selesai</button>
                </div>
                <div class="modal-body p-0">
                    <div id="brush_stage"><canvas id="brush_canvas"></canvas></div>
                </div>
                <div class="modal-footer d-block py-2">
                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-center mb-2">
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-danger brush-mode active" data-mode="erase">
                                <i class="fas fa-eraser me-1"></i>Hapus</button>
                            <button type="button" class="btn btn-outline-success brush-mode" data-mode="restore">
                                <i class="fas fa-paint-brush me-1"></i>Kembalikan</button>
                            <button type="button" class="btn btn-outline-secondary brush-mode" data-mode="pan">
                                <i class="fas fa-hand-paper me-1"></i>Geser</button>
                        </div>
                        <button type="button" class="btn btn-light btn-sm" id="btn_undo"><i class="fas fa-undo me-1"></i>Undo</button>
                        <button type="button" class="btn btn-light btn-sm" id="btn_paint_reset">Reset kuas</button>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="brush_ghost" checked>
                            <label class="form-check-label fs-7" for="brush_ghost">Bayangan foto asli</label>
                        </div>
                    </div>
                    <div class="row g-2 fs-7">
                        <div class="col-6 col-md-4">Ukuran kuas
                            <input type="range" class="form-range" id="brush_size" min="5" max="120" value="35">
                        </div>
                        <div class="col-6 col-md-4">Kelembutan tepi kuas
                            <input type="range" class="form-range" id="brush_soft" min="0" max="90" value="30">
                        </div>
                        <div class="col-12 col-md-4">Zoom
                            <input type="range" class="form-range" id="brush_zoom" min="100" max="800" value="100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

    <script>
        (function() {
            const BG_REMOVAL_URL = 'https://cdn.jsdelivr.net/npm/@imgly/background-removal@1.7.0/+esm';
            const STORAGE_KEY = 'pasFotoSettings';
            const A4_W = 210;
            const A4_H = 297;
            const PDF_DPI = 300;
            const PREVIEW_PX_PER_MM = 2;
            const MAX_INPUT_SIZE = 2400; // cukup tajam untuk 4R pada 300 DPI
            const NO_ADJ = { bright: 0, contrast: 0, sat: 0, warm: 0 };

            const DEFAULT_SIZES = [
                { id: '2x3', w: 2, h: 3 },
                { id: '3x4', w: 3, h: 4 },
                { id: '4x6', w: 4, h: 6 },
                { id: '2R', name: '2R', w: 6, h: 9 },
                { id: '3R', name: '3R', w: 8.9, h: 12.7 },
                { id: '4R', name: '4R', w: 10.2, h: 15.2 }
            ];

            const el = (id) => document.getElementById(id);
            const editor = el('editor');

            /*
             * Satu foto:
             * { id, img, w, h,                  -> foto asli (canvas)
             *   aiAlpha, baseAlpha,             -> mask AI & mask setelah dirapikan
             *   paintT, paintW, undo,           -> koreksi kuas manual
             *   clean, cut, edges,        -> warna tepi bersih & hasil potongan
             *   removeBg, status, color, qty,   -> pengaturan per foto
             *   adj, adjCanvas,                 -> koreksi warna
             *   angle, views }                  -> luruskan & posisi per ukuran
             * status: 'ready' | 'queued' | 'processing' | 'error'
             */
            let photos = [];
            let activeId = null;
            let uid = 0;
            let sizes = [];
            let activeSizeId = '3x4';
            let lastColor = '#1565c0';
            let lastRefine = 40;
            let bgModule = null;
            let queueRunning = false;
            let busy = false;
            let previewTimer = null;

            const activePhoto = () => photos.find(p => p.id === activeId) || null;
            const hasCutout = (p) => !!(p && p.removeBg && p.cut);
            const totalQty = (p) => sizes.reduce((sum, s) => sum + (p.qty[s.id] || 0), 0);
            const needsAi = (p) => p.removeBg && !p.aiAlpha && p.status !== 'error';

            /* =============== Pengaturan umum =============== */
            function num(id, fallback = 0) {
                const v = parseFloat(el(id).value);
                return isNaN(v) ? fallback : Math.max(0, v);
            }

            function getSettings() {
                return {
                    margin: num('paper_margin', 3),
                    border: num('white_border', 2),
                    cutStyle: el('cut_style').value,
                    allowRotate: el('allow_rotate').checked,
                    refine: num('refine', 40),
                    filename: el('file_name').value.trim() || 'pas-foto'
                };
            }

            function saveSettings() {
                const s = getSettings();
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify({
                        color: lastColor,
                        margin: s.margin,
                        border: s.border,
                        cutStyle: s.cutStyle,
                        allowRotate: s.allowRotate,
                        refine: lastRefine,
                        customSizes: sizes.filter(x => x.custom).map(x => ({ w: x.w, h: x.h }))
                    }));
                } catch (e) {}
            }

            function loadSettings() {
                sizes = DEFAULT_SIZES.map(s => ({ ...s, custom: false }));
                let saved = null;
                try {
                    saved = JSON.parse(localStorage.getItem(STORAGE_KEY));
                } catch (e) {}
                if (!saved) return;

                if (saved.color) lastColor = saved.color;
                if (saved.margin !== undefined) el('paper_margin').value = saved.margin;
                if (saved.border !== undefined) el('white_border').value = saved.border;
                if (saved.cutStyle) el('cut_style').value = saved.cutStyle;
                if (saved.allowRotate !== undefined) el('allow_rotate').checked = saved.allowRotate;
                if (saved.refine !== undefined) lastRefine = saved.refine;
                (saved.customSizes || []).forEach(c => addSize(c.w, c.h, false));
            }

            /* =============== Ukuran =============== */
            function sizeLabel(s) {
                const f = (v) => String(v).replace('.', ',');
                const dim = `${f(s.w)} × ${f(s.h)} cm`;
                return s.name ? `${s.name} (${dim})` : dim;
            }

            function addSize(w, h, notify = true) {
                if (sizes.some(s => s.w === w && s.h === h)) {
                    if (notify) Swal.fire('Sudah ada', 'Ukuran ini sudah ada di daftar.', 'info');
                    return;
                }
                sizes.push({ id: `${w}x${h}`, w, h, custom: true });
            }

            /* =============== Membaca foto =============== */
            function loadImage(src) {
                return new Promise((resolve, reject) => {
                    const img = new Image();
                    img.onload = () => resolve(img);
                    img.onerror = () => reject(new Error('Gagal membaca gambar'));
                    img.src = src;
                });
            }

            function makeCanvas(w, h) {
                const c = document.createElement('canvas');
                c.width = w;
                c.height = h;
                return c;
            }

            const canvasToBlob = (c) => new Promise(r => c.toBlob(r, 'image/jpeg', 0.95));

            // Gambar ulang lewat canvas: rotasi foto HP ikut benar & ukurannya diperkecil
            async function normalizeImage(file) {
                const url = URL.createObjectURL(file);
                try {
                    const img = await loadImage(url);
                    const scale = Math.min(1, MAX_INPUT_SIZE / Math.max(img.naturalWidth, img.naturalHeight));
                    const c = makeCanvas(Math.round(img.naturalWidth * scale), Math.round(img.naturalHeight * scale));
                    const ctx = c.getContext('2d');
                    ctx.fillStyle = '#ffffff'; // PNG transparan jadi putih, bukan hitam
                    ctx.fillRect(0, 0, c.width, c.height);
                    ctx.imageSmoothingQuality = 'high';
                    ctx.drawImage(img, 0, 0, c.width, c.height);
                    return c;
                } finally {
                    URL.revokeObjectURL(url);
                }
            }

            async function addFiles(fileList) {
                const files = Array.from(fileList || []).filter(f => (f.type || '').startsWith('image/'));
                if (!files.length) {
                    Swal.fire('Bukan gambar', 'Pilih file foto (JPG/PNG).', 'warning');
                    return;
                }

                let firstNew = null;
                let failed = 0;

                for (const file of files) {
                    try {
                        const img = await normalizeImage(file);
                        const p = {
                            id: ++uid,
                            img,
                            w: img.width,
                            h: img.height,
                            aiAlpha: null,
                            baseAlpha: null,
                            paintT: null,
                            paintW: null,
                            undo: [],
                            clean: null,
                            cut: null,
                            edges: null,
                            removeBg: false,
                            status: 'ready',
                            color: lastColor,
                            refine: lastRefine,
                            qty: {},
                            adj: { ...NO_ADJ },
                            adjCanvas: null,
                            angle: 0,
                            views: {}
                        };
                        photos.push(p);
                        if (!firstNew) firstNew = p;
                    } catch (e) {
                        failed++;
                    }
                }

                if (firstNew) selectPhoto(firstNew.id);
                if (failed) Swal.fire('Perhatian', `${failed} file tidak bisa dibaca dan dilewati.`, 'warning');
            }

            function removePhoto(id) {
                const idx = photos.findIndex(p => p.id === id);
                if (idx < 0) return;
                if (photos[idx].status === 'processing') {
                    Swal.fire('Tunggu sebentar', 'Foto ini sedang diproses. Hapus setelah selesai.', 'info');
                    return;
                }
                photos.splice(idx, 1);
                if (activeId === id) {
                    const next = photos[idx] || photos[idx - 1];
                    activeId = next ? next.id : null;
                }
                selectPhoto(activeId);
            }

            /* =============== Putar 90° & cermin =============== */
            // op: 'left' | 'right' | 'flip'
            function turnCanvas(src, op) {
                const swap = op !== 'flip';
                const c = makeCanvas(swap ? src.height : src.width, swap ? src.width : src.height);
                const ctx = c.getContext('2d');
                if (op === 'right') {
                    ctx.translate(c.width, 0);
                    ctx.rotate(Math.PI / 2);
                } else if (op === 'left') {
                    ctx.translate(0, c.height);
                    ctx.rotate(-Math.PI / 2);
                } else {
                    ctx.translate(c.width, 0);
                    ctx.scale(-1, 1);
                }
                ctx.drawImage(src, 0, 0);
                return c;
            }

            function turnPlane(a, w, h, op) {
                if (!a) return null;
                const out = new Uint8Array(a.length);
                for (let y = 0; y < h; y++) {
                    for (let x = 0; x < w; x++) {
                        let n;
                        if (op === 'right') n = x * h + (h - 1 - y);
                        else if (op === 'left') n = (w - 1 - x) * h + y;
                        else n = y * w + (w - 1 - x);
                        out[n] = a[y * w + x];
                    }
                }
                return out;
            }

            function turnPhoto(op) {
                const p = activePhoto();
                if (!p) return;
                if (p.status === 'processing') {
                    Swal.fire('Tunggu sebentar', 'Foto ini sedang diproses.', 'info');
                    return;
                }
                ['aiAlpha', 'baseAlpha', 'paintT', 'paintW'].forEach(k => p[k] = turnPlane(p[k], p.w, p.h, op));
                p.img = turnCanvas(p.img, op);
                if (p.clean) p.clean = turnCanvas(p.clean, op);
                if (p.cut) p.cut = turnCanvas(p.cut, op);
                p.w = p.img.width;
                p.h = p.img.height;
                p.undo = [];
                p.views = {};
                p.angle = 0;
                p.adjCanvas = null;
                if (p.cut) p.edges = findEdges(p.cut);
                syncControls();
                refreshAll();
            }

            /* =============== Rapikan tepi hasil AI =============== */
            // Filter min / rata-rata terpisah (horizontal lalu vertikal)
            function filterPlane(a, w, h, r, mode) {
                if (r < 1) return a;
                const pass = (src, len, lines, step, stride) => {
                    const out = new Uint8Array(src.length);
                    for (let l = 0; l < lines; l++) {
                        const base = l * stride;
                        for (let i = 0; i < len; i++) {
                            let v = mode === 'min' ? 255 : 0;
                            for (let k = -r; k <= r; k++) {
                                const j = Math.min(len - 1, Math.max(0, i + k));
                                const s = src[base + j * step];
                                if (mode === 'min') { if (s < v) v = s; } else v += s;
                            }
                            out[base + i * step] = mode === 'min' ? v : Math.round(v / (2 * r + 1));
                        }
                    }
                    return out;
                };
                return pass(pass(a, w, h, 1, w), h, w, w, 1);
            }

            // Ganti warna piksel tepi (masih tercampur latar lama) dengan warna badan di dekatnya
            function cleanEdgeColors(p, strength) {
                const { w, h, aiAlpha, baseAlpha } = p;
                const c = makeCanvas(w, h);
                const ctx = c.getContext('2d');
                ctx.drawImage(p.img, 0, 0);
                if (strength <= 0) return c;

                const data = ctx.getImageData(0, 0, w, h);
                const src = new Uint8ClampedArray(data.data);
                const d = data.data;
                const R = Math.max(3, Math.round(Math.max(w, h) / 300));
                const inner = filterPlane(aiAlpha, w, h, 2, 'min'); // area yang pasti badan

                for (let y = 0; y < h; y++) {
                    for (let x = 0; x < w; x++) {
                        const i = y * w + x;
                        if (baseAlpha[i] === 0 || inner[i] >= 250) continue;
                        let r = 0, g = 0, b = 0, n = 0;
                        for (let yy = Math.max(0, y - R); yy <= Math.min(h - 1, y + R); yy += 2) {
                            for (let xx = Math.max(0, x - R); xx <= Math.min(w - 1, x + R); xx += 2) {
                                const j = yy * w + xx;
                                if (inner[j] < 250) continue;
                                r += src[j * 4];
                                g += src[j * 4 + 1];
                                b += src[j * 4 + 2];
                                n++;
                            }
                        }
                        if (!n) continue;
                        const mix = strength * (1 - baseAlpha[i] / 255 * 0.5);
                        d[i * 4] += (r / n - d[i * 4]) * mix;
                        d[i * 4 + 1] += (g / n - d[i * 4 + 1]) * mix;
                        d[i * 4 + 2] += (b / n - d[i * 4 + 2]) * mix;
                    }
                }
                ctx.putImageData(data, 0, 0);
                return c;
            }

            function refineMask(p) {
                const s = p.refine / 100;
                const { w, h } = p;
                const lo = 100 * s;          // buang sisa semi-transparan yang samar
                const hi = 255 - 50 * s;
                let a = new Uint8Array(p.aiAlpha.length);
                for (let i = 0; i < a.length; i++) {
                    a[i] = Math.max(0, Math.min(255, Math.round((p.aiAlpha[i] - lo) / (hi - lo) * 255)));
                }
                const scale = Math.max(w, h) / 1200;
                a = filterPlane(a, w, h, Math.round(s * 2 * scale), 'min');   // kikis tepi
                a = filterPlane(a, w, h, s > 0 ? Math.max(1, Math.round(scale)) : 0, 'avg'); // haluskan
                p.baseAlpha = a;
                p.clean = cleanEdgeColors(p, s);
                p.cut = makeCanvas(w, h);
                composeRegion(p, 0, 0, w, h);
            }

            // Gabungkan warna + mask + goresan kuas ke p.cut (hanya area yang diminta)
            function composeRegion(p, x, y, w, h) {
                const read = (src) => {
                    const c = makeCanvas(w, h);
                    const ctx = c.getContext('2d', { willReadFrequently: true });
                    ctx.drawImage(src, x, y, w, h, 0, 0, w, h);
                    return ctx.getImageData(0, 0, w, h);
                };
                const out = read(p.clean);
                const d = out.data;
                const orig = p.paintW ? read(p.img).data : null;

                for (let yy = 0; yy < h; yy++) {
                    for (let xx = 0; xx < w; xx++) {
                        const i = (y + yy) * p.w + (x + xx);
                        const o = (yy * w + xx) * 4;
                        let a = p.baseAlpha[i];
                        if (orig && p.paintW[i]) {
                            const m = p.paintW[i] / 255;
                            a += (p.paintT[i] - a) * m;
                            if (p.paintT[i]) { // dikembalikan: pakai warna asli
                                d[o] += (orig[o] - d[o]) * m;
                                d[o + 1] += (orig[o + 1] - d[o + 1]) * m;
                                d[o + 2] += (orig[o + 2] - d[o + 2]) * m;
                            }
                        }
                        d[o + 3] = a;
                    }
                }
                p.cut.getContext('2d').putImageData(out, x, y);
                p.adjCanvas = null;
            }

            /* =============== Koreksi warna =============== */
            const hasAdj = (p) => Object.values(p.adj).some(v => v !== 0);

            function sourceOf(p) {
                const src = hasCutout(p) ? p.cut : p.img;
                if (!hasAdj(p)) return src;
                if (p.adjCanvas && p.adjFrom === src) return p.adjCanvas;

                const c = makeCanvas(p.w, p.h);
                const ctx = c.getContext('2d');
                ctx.drawImage(src, 0, 0);
                const data = ctx.getImageData(0, 0, p.w, p.h);
                const d = data.data;
                const { bright, contrast, sat, warm } = p.adj;
                const cf = 1 + contrast / 100;
                const sf = 1 + sat / 50;
                const lut = [warm * 0.6, 0, -warm * 0.6].map(shift => {
                    const t = new Uint8ClampedArray(256);
                    for (let v = 0; v < 256; v++) t[v] = (v - 128) * cf + 128 + bright * 1.2 + shift;
                    return t;
                });
                for (let i = 0; i < d.length; i += 4) {
                    const r = lut[0][d[i]], g = lut[1][d[i + 1]], b = lut[2][d[i + 2]];
                    const gray = 0.299 * r + 0.587 * g + 0.114 * b;
                    d[i] = gray + (r - gray) * sf;
                    d[i + 1] = gray + (g - gray) * sf;
                    d[i + 2] = gray + (b - gray) * sf;
                }
                ctx.putImageData(data, 0, 0);
                p.adjCanvas = c;
                p.adjFrom = src;
                return c;
            }

            /* =============== Hapus background (AI), satu per satu =============== */
            // Modal tampil selama ada foto yang sedang diproses dan masih ingin dihapus latarnya
            function syncBgModal() {
                const modal = bootstrap.Modal.getOrCreateInstance(el('bg_modal'));
                const p = photos.find(x => x.status === 'processing' && x.removeBg);
                if (!p) {
                    modal.hide();
                    return;
                }
                const thumb = el('bg_modal_thumb');
                const ctx = thumb.getContext('2d');
                const k = Math.max(thumb.width / p.w, thumb.height / p.h);
                ctx.drawImage(p.img, (thumb.width - p.w * k) / 2, (thumb.height - p.h * k) / 2, p.w * k, p.h * k);
                modal.show();
            }

            function setAiStatus(text, pct = null) {
                el('ai_status_text').textContent = text || '';
                el('ai_status_pct').textContent = pct === null ? '' : pct + '%';
                el('ai_progress').style.width = (pct === null ? 100 : pct) + '%';
                el('ai_progress').classList.toggle('progress-bar-animated', pct === null);
                syncBgModal();
            }

            // Beri browser kesempatan menampilkan modal sebelum proses berat dimulai
            const nextPaint = () => new Promise(r => requestAnimationFrame(() => setTimeout(r, 0)));

            async function runQueue() {
                if (queueRunning) return;
                queueRunning = true;
                let errors = 0;

                try {
                    while (true) {
                        const p = photos.find(needsAi);
                        if (!p) break;

                        const left = photos.filter(needsAi).length;
                        const label = `Menghapus background Foto ${photos.indexOf(p) + 1}` +
                            (left > 1 ? ` (sisa ${left} foto)` : '') + '...';
                        p.status = 'processing';
                        setAiStatus(label);
                        refreshAll();
                        await nextPaint();

                        try {
                            if (!bgModule) {
                                setAiStatus('Memuat AI penghapus background...');
                                bgModule = await import(BG_REMOVAL_URL);
                            }
                            const result = await bgModule.removeBackground(await canvasToBlob(p.img), {
                                model: 'isnet_fp16',
                                output: { format: 'image/png' },
                                progress: (key, current, total) => {
                                    if (key.startsWith('fetch') && total) {
                                        setAiStatus('Mengunduh model AI (sekali saja)...',
                                            Math.round(current / total * 100));
                                    } else {
                                        setAiStatus(label);
                                    }
                                }
                            });

                            if (!photos.includes(p)) continue; // foto sudah dihapus
                            const url = URL.createObjectURL(result);
                            const mask = makeCanvas(p.w, p.h);
                            const mctx = mask.getContext('2d');
                            mctx.drawImage(await loadImage(url), 0, 0, p.w, p.h);
                            URL.revokeObjectURL(url);
                            const rgba = mctx.getImageData(0, 0, p.w, p.h).data;
                            p.aiAlpha = new Uint8Array(p.w * p.h);
                            for (let i = 0; i < p.aiAlpha.length; i++) p.aiAlpha[i] = rgba[i * 4 + 3];
                            setAiStatus('Merapikan hasil...');
                            await nextPaint();
                            refineMask(p);
                            p.edges = findEdges(p.cut);
                            p.status = 'ready';
                        } catch (err) {
                            console.error(err);
                            errors++;
                            p.status = 'error';
                            p.removeBg = false;
                        }
                        if (p.id === activeId) syncControls();
                        refreshAll();
                    }
                } finally {
                    queueRunning = false;
                    setAiStatus('');
                    refreshAll();
                }

                if (errors) {
                    Swal.fire('Sebagian gagal',
                        `${errors} foto tidak bisa dihapus background-nya. Foto tersebut dipakai apa adanya. ` +
                        'Periksa koneksi internet, lalu nyalakan lagi "Hapus background" untuk mencoba ulang.',
                        'warning');
                }
            }

            /* =============== Cek tepi hasil potongan =============== */
            // Apakah badan menyentuh tepi foto asli (untuk peringatan potongan)
            function findEdges(cutout) {
                const SW = 200;
                const SH = Math.max(1, Math.round(cutout.height * SW / cutout.width));
                const ctx = makeCanvas(SW, SH).getContext('2d');
                ctx.drawImage(cutout, 0, 0, SW, SH);
                const data = ctx.getImageData(0, 0, SW, SH).data;
                const solid = (x, y) => data[(y * SW + x) * 4 + 3] > 128;
                const edges = { bottom: false, left: false, right: false };
                for (let x = 0; x < SW; x++) edges.bottom = edges.bottom || solid(x, SH - 1);
                for (let y = 0; y < SH; y++) {
                    edges.left = edges.left || solid(0, y);
                    edges.right = edges.right || solid(SW - 1, y);
                }
                return edges;
            }

            /* =============== Posisi (disimpan per ukuran) =============== */
            // pos & skala dalam satuan "tinggi pas foto".
            // Posisi awal sama dengan atau tanpa hapus background: di tengah & memenuhi bingkai.
            function baseScale(p, size) {
                return Math.max(size.w / size.h / p.w, 1 / p.h);
            }

            function getView(p, size) {
                if (!p.views[size.id]) p.views[size.id] = { zoom: 100, ox: 0, oy: 0.5 };
                return p.views[size.id];
            }

            function resetView(p, size) {
                delete p.views[size.id];
                p.angle = 0;
            }

            function drawPhoto(ctx, Wpx, Hpx, p, size) {
                const cut = hasCutout(p);
                const v = getView(p, size);
                ctx.fillStyle = cut ? p.color : '#ffffff';
                ctx.fillRect(0, 0, Wpx, Hpx);

                const cx = p.w / 2;
                const cy = p.h / 2;
                const k = baseScale(p, size) * v.zoom / 100 * Hpx;

                ctx.save();
                ctx.beginPath();
                ctx.rect(0, 0, Wpx, Hpx);
                ctx.clip();
                ctx.translate(Wpx / 2 + v.ox * Hpx, v.oy * Hpx);
                ctx.rotate(p.angle * Math.PI / 180);
                ctx.scale(k, k);
                ctx.imageSmoothingEnabled = true;
                ctx.imageSmoothingQuality = 'high';
                ctx.drawImage(sourceOf(p), -cx, -cy);
                ctx.restore();
            }

            /* =============== Tampilan: daftar foto =============== */
            function renderPhotoList() {
                const list = el('photo_list');
                list.innerHTML = photos.map((p, i) => {
                    const total = totalQty(p);
                    let status = '';
                    if (p.status === 'processing') {
                        status = '<span class="spinner-border spinner-border-sm text-primary" title="Menghapus background"></span>';
                    } else if (p.status === 'queued' && p.removeBg) {
                        status = '<span class="badge bg-light text-muted">Antri</span>';
                    } else if (p.status === 'error') {
                        status = '<span class="badge bg-danger">Gagal</span>';
                    } else if (!p.removeBg) {
                        status = '<span class="badge bg-light text-muted">Asli</span>';
                    }
                    return `
                        <div class="photo-item ${p.id === activeId ? 'active' : ''}" data-id="${p.id}">
                            <canvas class="photo-thumb" width="90" height="120" data-id="${p.id}"></canvas>
                            <div class="flex-grow-1" style="min-width:0">
                                <div class="fw-semibold">Foto ${i + 1}</div>
                                <div class="fs-7 ${total ? 'text-muted' : 'text-warning'}">
                                    ${total ? `${total} lembar` : 'Jumlah belum diisi'}
                                </div>
                            </div>
                            ${status}
                            <button type="button" class="btn btn-sm btn-light text-danger remove-photo" data-id="${p.id}" title="Hapus foto">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>`;
                }).join('');

                list.querySelectorAll('canvas.photo-thumb').forEach(c => {
                    const p = photos.find(x => x.id === Number(c.dataset.id));
                    if (p) drawPhoto(c.getContext('2d'), c.width, c.height, p, { id: '3x4', w: 3, h: 4 });
                });
            }

            /* =============== Tampilan: pengaturan foto terpilih =============== */
            function syncControls() {
                const p = activePhoto();
                const idx = p ? photos.indexOf(p) + 1 : 0;
                el('active_title').textContent = p ? `Foto ${idx}` : 'Foto';
                el('editor_title').textContent = p ? `· Foto ${idx}` : '';
                el('photo_settings').style.display = p ? 'block' : 'none';
                el('edit_tools').style.display = p ? 'block' : 'none';
                el('no_photo_note').style.display = p ? 'none' : 'block';
                if (!p) return;

                el('remove_bg').checked = p.removeBg;
                el('color_section').style.display = p.removeBg ? 'block' : 'none';
                el('bg_hint').style.display = p.removeBg ? 'none' : 'block';
                el('bg_tools').style.display = p.removeBg && p.cut ? 'block' : 'none';
                el('refine').value = p.refine;
                el('bg_color').value = p.color;
                el('zoom').value = getView(p, activeSize()).zoom;
                el('rotate').value = p.angle;
                Object.keys(NO_ADJ).forEach(k => el('adj_' + k).value = p.adj[k]);
                updateSliderLabels();

                const st = {
                    processing: '(sedang diproses...)',
                    queued: p.removeBg ? '(menunggu antrian)' : '',
                    error: '(gagal, coba nyalakan lagi)'
                };
                el('remove_bg_status').textContent = st[p.status] || '';
            }

            function renderSizes() {
                const p = activePhoto();
                el('size_list').innerHTML = sizes.map(s => {
                    const q = p ? (p.qty[s.id] || 0) : 0;
                    return `
                    <div class="size-row ${q > 0 ? 'has-qty' : ''}">
                        <span class="size-label">${sizeLabel(s)}</span>
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm qty-group">
                                <button class="btn btn-light qty-btn" type="button" data-id="${s.id}" data-step="-1"><i class="fas fa-minus"></i></button>
                                <input type="number" class="form-control qty-input" min="0" max="200" value="${q}" data-id="${s.id}">
                                <button class="btn btn-light qty-btn" type="button" data-id="${s.id}" data-step="1"><i class="fas fa-plus"></i></button>
                            </div>
                            ${s.custom ? `<button type="button" class="btn btn-sm btn-light text-danger remove-size" data-id="${s.id}" title="Hapus ukuran"><i class="fas fa-trash"></i></button>` : ''}
                        </div>
                    </div>`;
                }).join('');
                el('btn_copy_qty').style.display = photos.length > 1 ? 'block' : 'none';
                renderTabs();
            }

            function renderTabs() {
                const p = activePhoto();
                const used = p ? sizes.filter(s => (p.qty[s.id] || 0) > 0) : [];
                const list = used.length ? used : sizes;
                if (!list.some(s => s.id === activeSizeId)) activeSizeId = list[0].id;
                const warn = (s) => p && edgeMessage(p, s) ? ' <i class="fas fa-exclamation-triangle text-warning"></i>' : '';

                el('size_tabs').innerHTML = list.map(s => `
                    <button type="button" class="btn btn-sm btn-outline-secondary size-tab ${s.id === activeSizeId ? 'active' : ''}" data-id="${s.id}">
                        ${s.name || sizeLabel(s).replace(' cm', '')}${warn(s)}
                    </button>`).join('');
            }

            function selectPhoto(id) {
                activeId = id;
                renderSizes();
                syncControls();
                refreshAll();
            }

            /* =============== Editor =============== */
            function activeSize() {
                return sizes.find(x => x.id === activeSizeId) || sizes[0];
            }

            function renderEditor() {
                const s = getSettings();
                const p = activePhoto();
                const size = activeSize();
                const maxH = window.innerWidth < 576 ? 300 : 380;
                const maxW = Math.max(150, editor.parentElement.clientWidth - 40);
                const cssH = Math.min(maxH, maxW * size.h / size.w);
                const cssW = cssH * size.w / size.h;
                const dpr = window.devicePixelRatio || 1;

                editor.style.width = cssW + 'px';
                editor.style.height = cssH + 'px';
                editor.width = Math.round(cssW * dpr);
                editor.height = Math.round(cssH * dpr);

                const ctx = editor.getContext('2d');
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                if (!p) {
                    ctx.fillStyle = '#e4e6ef';
                    ctx.fillRect(0, 0, cssW, cssH);
                    ctx.fillStyle = '#7e8299';
                    ctx.font = '14px Poppins, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText('Belum ada foto', cssW / 2, cssH / 2);
                    el('editor_overlay').style.display = 'none';
                    el('edge_warning').style.display = 'none';
                    return;
                }

                drawPhoto(ctx, cssW, cssH, p, size);

                // Garis bantu tengah
                ctx.save();
                ctx.setLineDash([5, 5]);
                ctx.lineWidth = 1;
                ctx.strokeStyle = 'rgba(255,255,255,0.8)';
                ctx.beginPath();
                ctx.moveTo(cssW / 2, 0);
                ctx.lineTo(cssW / 2, cssH);
                ctx.stroke();
                ctx.restore();

                const overlay = el('editor_overlay');
                const msg = p.status === 'processing' ? 'Menghapus background...' :
                    (p.status === 'queued' && p.removeBg) ? 'Menunggu giliran hapus background...' : '';
                overlay.textContent = msg;
                overlay.style.display = msg ? 'block' : 'none';

                const text = edgeMessage(p, size);
                el('edge_warning').style.display = text ? 'block' : 'none';
                el('edge_warning_text').textContent = text;
            }

            function edgeMessage(p, size) {
                const ratio = size.w / size.h;
                const v = getView(p, size);
                const k = baseScale(p, size) * v.zoom / 100;
                const msgs = [];
                let text = '';

                if (hasCutout(p)) {
                    // Potongan badan di tepi foto asli terlihat di dalam pas foto
                    if (p.edges) {
                        const left = ratio / 2 + v.ox - (p.w / 2) * k;
                        const right = ratio / 2 + v.ox + (p.w / 2) * k;
                        const bottom = v.oy + (p.h / 2) * k;
                        if (p.edges.bottom && bottom < 0.995) msgs.push('bagian bawah badan');
                        if (p.edges.left && left > 0.005) msgs.push('sisi kiri');
                        if (p.edges.right && right < ratio - 0.005) msgs.push('sisi kanan');
                    }
                    if (msgs.length) text = `Potongan foto asli terlihat di ${msgs.join(', ')}. Perbesar zoom atau geser foto.`;
                } else if (p.status !== 'processing' && !(p.status === 'queued' && p.removeBg)) {
                    // Foto asli harus menutupi seluruh bingkai
                    const left = ratio / 2 + v.ox - (p.w / 2) * k;
                    const right = ratio / 2 + v.ox + (p.w / 2) * k;
                    const top = v.oy - (p.h / 2) * k;
                    const bottom = v.oy + (p.h / 2) * k;
                    if (left > 0.005) msgs.push('kiri');
                    if (right < ratio - 0.005) msgs.push('kanan');
                    if (top > 0.005) msgs.push('atas');
                    if (bottom < 0.995) msgs.push('bawah');
                    if (msgs.length) text = `Ada area kosong (putih) di sisi ${msgs.join(', ')}. Perbesar zoom atau geser foto.`;
                }

                return text;
            }

            /* =============== Susunan di A4 (MaxRects, boleh diputar) =============== */
            const EPS = 0.01;

            function containsRect(b, a) {
                return a.x >= b.x - EPS && a.y >= b.y - EPS &&
                    a.x + a.w <= b.x + b.w + EPS && a.y + a.h <= b.y + b.h + EPS;
            }

            // Kurangi ruang kosong setelah satu foto ditempatkan
            function splitFree(free, r) {
                const out = [];
                for (const f of free) {
                    const overlap = r.x < f.x + f.w - EPS && r.x + r.w > f.x + EPS &&
                        r.y < f.y + f.h - EPS && r.y + r.h > f.y + EPS;
                    if (!overlap) {
                        out.push(f);
                        continue;
                    }
                    if (r.x > f.x + EPS) out.push({ x: f.x, y: f.y, w: r.x - f.x, h: f.h });
                    if (r.x + r.w < f.x + f.w - EPS) out.push({ x: r.x + r.w, y: f.y, w: f.x + f.w - r.x - r.w, h: f.h });
                    if (r.y > f.y + EPS) out.push({ x: f.x, y: f.y, w: f.w, h: r.y - f.y });
                    if (r.y + r.h < f.y + f.h - EPS) out.push({ x: f.x, y: r.y + r.h, w: f.w, h: f.y + f.h - r.y - r.h });
                }
                return out.filter((a, i) => !out.some((b, j) => j !== i && containsRect(b, a) &&
                    (!containsRect(a, b) || j < i)));
            }

            function packOnePage(items, s, heuristic, allowRotate) {
                let free = [{ x: s.margin, y: s.margin, w: A4_W - s.margin * 2, h: A4_H - s.margin * 2 }];
                const placed = [];
                const rest = [];

                for (const it of items) {
                    const orients = [[it.w, it.h, false]];
                    if (allowRotate && Math.abs(it.w - it.h) > EPS) orients.push([it.h, it.w, true]);

                    let best = null;
                    for (const f of free) {
                        for (const [w, h, rot] of orients) {
                            if (w > f.w + EPS || h > f.h + EPS) continue;
                            let s1, s2;
                            if (heuristic === 'top') {
                                s1 = f.y + h;
                                s2 = f.x;
                            } else if (heuristic === 'side') {
                                s1 = Math.min(f.w - w, f.h - h);
                                s2 = Math.max(f.w - w, f.h - h);
                            } else {
                                s1 = f.w * f.h - w * h;
                                s2 = Math.min(f.w - w, f.h - h);
                            }
                            const better = !best || s1 < best.s1 - EPS ||
                                (Math.abs(s1 - best.s1) <= EPS && (s2 < best.s2 - EPS ||
                                    (Math.abs(s2 - best.s2) <= EPS && !rot && best.rot)));
                            if (better) best = { x: f.x, y: f.y, w, h, rot, s1, s2 };
                        }
                    }

                    if (!best) {
                        rest.push(it);
                        continue;
                    }
                    placed.push({
                        photo: it.photo,
                        size: it.size,
                        x: best.x,
                        y: best.y,
                        cw: best.w,
                        ch: best.h,
                        rot: best.rot
                    });
                    free = splitFree(free, best);
                }
                return { placed, rest };
            }

            function packAll(items, s, heuristic, allowRotate) {
                const pages = [];
                let remaining = items;
                while (remaining.length) {
                    const { placed, rest } = packOnePage(remaining, s, heuristic, allowRotate);
                    if (!placed.length) return null;
                    pages.push(placed);
                    remaining = rest;
                }
                return pages;
            }

            function scoreLayout(pages) {
                const last = pages[pages.length - 1];
                return [
                    pages.length,
                    Math.round(Math.max(...last.map(c => c.y + c.ch)) * 10),
                    pages.flat().filter(c => c.rot).length
                ];
            }

            function buildLayout(s) {
                const items = [];
                photos.forEach(photo => {
                    sizes.forEach(size => {
                        const q = photo.qty[size.id] || 0;
                        for (let i = 0; i < q; i++) {
                            items.push({ photo, size, w: size.w * 10 + s.border * 2, h: size.h * 10 + s.border * 2 });
                        }
                    });
                });
                if (!items.length) return { pages: [], total: 0 };

                const maxW = A4_W - s.margin * 2;
                const maxH = A4_H - s.margin * 2;
                const fits = (it) => (it.w <= maxW + EPS && it.h <= maxH + EPS) ||
                    (s.allowRotate && it.h <= maxW + EPS && it.w <= maxH + EPS);
                const tooBig = items.find(it => !fits(it));
                if (tooBig) return { error: `Ukuran ${sizeLabel(tooBig.size)} terlalu besar untuk kertas A4.` };

                // Coba beberapa cara menyusun, ambil yang paling hemat kertas
                const orders = [
                    (a, b) => b.w * b.h - a.w * a.h || b.h - a.h,
                    (a, b) => Math.max(b.w, b.h) - Math.max(a.w, a.h) || b.w * b.h - a.w * a.h,
                    (a, b) => b.h - a.h || b.w - a.w
                ];
                let best = null;
                for (const order of orders) {
                    const sorted = [...items].sort(order);
                    for (const heuristic of ['top', 'side', 'area']) {
                        for (const rot of s.allowRotate ? [false, true] : [false]) {
                            const pages = packAll(sorted, s, heuristic, rot);
                            if (!pages) continue;
                            const score = scoreLayout(pages);
                            const better = !best || score[0] < best.score[0] ||
                                (score[0] === best.score[0] && (score[1] < best.score[1] ||
                                    (score[1] === best.score[1] && score[2] < best.score[2])));
                            if (better) best = { pages, score };
                        }
                    }
                }
                if (!best) return { error: 'Foto tidak bisa disusun di kertas A4.' };
                return { pages: best.pages, total: items.length };
            }

            // Warna & ketebalan garis potong (warna abu-abu: makin tinggi makin samar)
            const CUT_STYLES = {
                sangat: { gray: 232, width: 0.08 },
                samar: { gray: 210, width: 0.1 },
                jelas: { gray: 150, width: 0.15 }
            };

            function renderPhotoCanvas(photo, size, pxPerMm, rotated = false) {
                const c = document.createElement('canvas');
                c.width = Math.max(1, Math.round(size.w * 10 * pxPerMm));
                c.height = Math.max(1, Math.round(size.h * 10 * pxPerMm));
                drawPhoto(c.getContext('2d'), c.width, c.height, photo, size);
                if (!rotated) return c;

                // Putar 90° searah jarum jam
                const r = document.createElement('canvas');
                r.width = c.height;
                r.height = c.width;
                const ctx = r.getContext('2d');
                ctx.translate(r.width, 0);
                ctx.rotate(Math.PI / 2);
                ctx.drawImage(c, 0, 0);
                return r;
            }

            const cellKey = (cell) => `p${cell.photo.id}_${cell.size.id}${cell.rot ? '_r' : ''}`;

            function renderPreviews() {
                const s = getSettings();
                const wrap = el('page_previews');
                wrap.innerHTML = '';

                const layout = buildLayout(s);
                el('empty_preview').style.display = layout.total ? 'none' : 'block';

                if (layout.error) {
                    el('layout_summary').innerHTML = `<span class="text-danger">${layout.error}</span>`;
                    return;
                }
                el('layout_summary').textContent = layout.total ?
                    `${layout.total} foto · ${layout.pages.length} lembar A4` : '';
                if (!layout.total) return;

                const P = PREVIEW_PX_PER_MM;
                const cache = {};
                const cut = CUT_STYLES[s.cutStyle];
                layout.pages.forEach((page, i) => {
                    const c = document.createElement('canvas');
                    c.width = A4_W * P;
                    c.height = A4_H * P;
                    const ctx = c.getContext('2d');
                    ctx.fillStyle = '#ffffff';
                    ctx.fillRect(0, 0, c.width, c.height);

                    page.forEach(cell => {
                        const key = cellKey(cell);
                        if (!cache[key]) cache[key] = renderPhotoCanvas(cell.photo, cell.size, P, cell.rot);
                        ctx.drawImage(cache[key], (cell.x + s.border) * P, (cell.y + s.border) * P,
                            (cell.cw - s.border * 2) * P, (cell.ch - s.border * 2) * P);
                        if (cut) {
                            ctx.strokeStyle = `rgb(${cut.gray},${cut.gray},${cut.gray})`;
                            ctx.lineWidth = Math.max(0.6, cut.width * P);
                            ctx.strokeRect(cell.x * P, cell.y * P, cell.cw * P, cell.ch * P);
                        }
                    });

                    const item = document.createElement('div');
                    item.className = 'page-preview';
                    item.appendChild(c);
                    const label = document.createElement('div');
                    label.className = 'text-muted fs-7 mt-2';
                    label.textContent = `Lembar ${i + 1}`;
                    item.appendChild(label);
                    wrap.appendChild(item);
                });
            }

            function schedulePreviews() {
                clearTimeout(previewTimer);
                previewTimer = setTimeout(renderPreviews, 150);
            }

            /* =============== Buat PDF =============== */
            async function generatePdf() {
                if (busy || queueRunning) return;
                const s = getSettings();
                const layout = buildLayout(s);
                if (layout.error) {
                    Swal.fire('Tidak muat', layout.error, 'error');
                    return;
                }
                if (!layout.total) {
                    Swal.fire('Jumlah kosong', 'Isi jumlah cetak minimal satu ukuran.', 'warning');
                    return;
                }

                busy = true;
                updateButtons(true);
                el('loading-text').textContent = 'Membuat PDF...';
                await new Promise(r => setTimeout(r, 30));

                try {
                    const { jsPDF } = window.jspdf;
                    const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4', compress: true });
                    const pxPerMm = PDF_DPI / 25.4;
                    const images = {};
                    const cut = CUT_STYLES[s.cutStyle];

                    layout.pages.forEach((page, i) => {
                        if (i > 0) doc.addPage('a4', 'portrait');
                        page.forEach(cell => {
                            const key = cellKey(cell);
                            if (!images[key]) {
                                images[key] = renderPhotoCanvas(cell.photo, cell.size, pxPerMm, cell.rot)
                                    .toDataURL('image/jpeg', 0.95);
                            }
                            // alias yang sama -> foto disimpan sekali saja di PDF
                            doc.addImage(images[key], 'JPEG', cell.x + s.border, cell.y + s.border,
                                cell.cw - s.border * 2, cell.ch - s.border * 2, 'pasfoto_' + key);
                        });

                        // Garis potong digambar setelah semua foto
                        if (cut) {
                            doc.setDrawColor(cut.gray);
                            doc.setLineWidth(cut.width);
                            page.forEach(cell => doc.rect(cell.x, cell.y, cell.cw, cell.ch, 'S'));
                        }
                    });

                    doc.save(s.filename.replace(/[\\/:*?"<>|]+/g, '-') + '.pdf');
                    Swal.fire('Berhasil', `PDF ${layout.pages.length} lembar sudah diunduh.`, 'success');
                } catch (err) {
                    console.error(err);
                    Swal.fire('Gagal', 'Terjadi kesalahan saat membuat PDF.', 'error');
                } finally {
                    busy = false;
                    el('loading-text').textContent = '';
                    updateButtons(false);
                }
            }

            /* =============== Tampilan umum =============== */
            function updateButtons(generating = false) {
                const btn = el('btn_generate');
                btn.querySelector('.indicator-label').style.display = generating ? 'none' : 'inline';
                btn.querySelector('.indicator-progress').style.display = generating ? 'inline' : 'none';

                const p = activePhoto();
                const anyQty = photos.some(x => totalQty(x) > 0);
                btn.disabled = busy || queueRunning || !anyQty;
                el('loading-text').textContent = generating ? 'Membuat PDF...' :
                    (queueRunning && anyQty ? 'Tunggu hapus background selesai...' : '');

                const editable = !!p && !busy;
                el('btn_auto').disabled = !editable;
                el('btn_all_sizes').disabled = !editable;
                el('zoom').disabled = !editable;
                el('rotate').disabled = !editable;
            }

            function updateSliderLabels() {
                el('zoom_val').textContent = el('zoom').value + '%';
                el('rotate_val').textContent = el('rotate').value + '°';
                el('refine_val').textContent = el('refine').value + '%';
                Object.keys(NO_ADJ).forEach(k => el(`adj_${k}_val`).textContent = el('adj_' + k).value);
            }

            function updateSwatches() {
                const p = activePhoto();
                const color = p ? p.color.toLowerCase() : '';
                document.querySelectorAll('.swatch').forEach(sw => {
                    sw.classList.toggle('active', sw.dataset.color === color);
                });
            }

            function refreshAll() {
                updateSliderLabels();
                updateSwatches();
                updateButtons();
                renderPhotoList();
                renderEditor();
                if (activePhoto()) renderTabs();
                schedulePreviews();
            }

            /* =============== Event =============== */
            // Tempel foto (bisa beberapa sekaligus)
            document.addEventListener('paste', (e) => {
                const items = e.clipboardData ? Array.from(e.clipboardData.items) : [];
                const files = items.filter(it => it.kind === 'file' && it.type.startsWith('image/'))
                    .map(it => it.getAsFile()).filter(Boolean);
                if (!files.length) return;
                e.preventDefault();
                addFiles(files);
            });

            // Seret & pilih file
            const dropZone = el('drop_zone');
            ['dragover', 'drop'].forEach(evt => window.addEventListener(evt, e => e.preventDefault()));
            dropZone.addEventListener('dragover', () => dropZone.classList.add('dragover'));
            dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
            dropZone.addEventListener('drop', (e) => {
                dropZone.classList.remove('dragover');
                addFiles(e.dataTransfer.files);
            });
            dropZone.addEventListener('click', () => el('file_input').click());
            el('file_input').addEventListener('change', function() {
                addFiles(this.files);
                this.value = '';
            });

            // Daftar foto: pilih / hapus
            el('photo_list').addEventListener('click', (e) => {
                const rm = e.target.closest('.remove-photo');
                if (rm) {
                    removePhoto(Number(rm.dataset.id));
                    return;
                }
                const item = e.target.closest('.photo-item');
                if (item) selectPhoto(Number(item.dataset.id));
            });

            // Hapus background per foto
            el('remove_bg').addEventListener('change', function() {
                const p = activePhoto();
                if (!p) return;
                p.removeBg = this.checked;
                if (p.removeBg && !p.aiAlpha && p.status !== 'processing') p.status = 'queued';
                if (!p.removeBg && p.status === 'error') p.status = 'ready';
                p.adjCanvas = null;
                syncControls();
                refreshAll();
                if (p.removeBg) runQueue();
                syncBgModal();
            });

            // Batal: foto kembali ke asli (proses yang terlanjur jalan diselesaikan di belakang)
            el('btn_bg_cancel').addEventListener('click', () => {
                photos.filter(p => p.status === 'processing' || p.status === 'queued').forEach(p => {
                    p.removeBg = false;
                });
                syncBgModal();
                syncControls();
                refreshAll();
            });

            // Warna
            function setColor(color) {
                const p = activePhoto();
                if (!p) return;
                p.color = color;
                lastColor = color;
                el('bg_color').value = color;
                saveSettings();
                refreshAll();
            }
            document.querySelectorAll('.swatch').forEach(sw => {
                sw.addEventListener('click', () => setColor(sw.dataset.color));
            });
            el('bg_color').addEventListener('input', function() {
                setColor(this.value);
            });

            // Jumlah & ukuran (per foto)
            function setQty(sizeId, qty) {
                const p = activePhoto();
                if (!p) return;
                p.qty[sizeId] = Math.max(0, Math.min(200, Math.round(qty) || 0));
                if (p.qty[sizeId] > 0) activeSizeId = sizeId;
                renderSizes();
                syncControls();
                refreshAll();
            }

            el('size_list').addEventListener('click', (e) => {
                const btn = e.target.closest('.qty-btn');
                const p = activePhoto();
                if (btn && p) {
                    setQty(btn.dataset.id, (p.qty[btn.dataset.id] || 0) + Number(btn.dataset.step));
                    return;
                }
                const rm = e.target.closest('.remove-size');
                if (rm) {
                    sizes = sizes.filter(x => x.id !== rm.dataset.id);
                    photos.forEach(x => delete x.qty[rm.dataset.id]);
                    saveSettings();
                    renderSizes();
                    refreshAll();
                }
            });
            el('size_list').addEventListener('change', (e) => {
                if (e.target.classList.contains('qty-input')) setQty(e.target.dataset.id, parseFloat(e.target.value));
            });

            el('btn_copy_qty').addEventListener('click', () => {
                const p = activePhoto();
                if (!p) return;
                photos.forEach(x => {
                    if (x !== p) x.qty = { ...p.qty };
                });
                refreshAll();
                Swal.fire({
                    icon: 'success',
                    title: 'Jumlah disamakan',
                    text: `Semua foto sekarang memakai jumlah yang sama dengan Foto ${photos.indexOf(p) + 1}.`,
                    timer: 1800,
                    showConfirmButton: false
                });
            });

            el('btn_add_size').addEventListener('click', () => {
                const w = Math.round(parseFloat(el('custom_w').value) * 10) / 10;
                const h = Math.round(parseFloat(el('custom_h').value) * 10) / 10;
                if (!(w > 0) || !(h > 0)) {
                    Swal.fire('Ukuran belum diisi', 'Isi lebar dan tinggi dalam cm.', 'warning');
                    return;
                }
                addSize(w, h);
                el('custom_w').value = '';
                el('custom_h').value = '';
                saveSettings();
                renderSizes();
                refreshAll();
            });

            el('size_tabs').addEventListener('click', (e) => {
                const tab = e.target.closest('.size-tab');
                if (!tab) return;
                activeSizeId = tab.dataset.id;
                syncControls();
                renderTabs();
                renderEditor();
            });

            // Pengaturan cetak
            ['paper_margin', 'white_border', 'cut_style', 'allow_rotate'].forEach(id => {
                el(id).addEventListener('input', () => {
                    saveSettings();
                    schedulePreviews();
                });
            });

            // Slider zoom (per ukuran) & luruskan (per foto)
            let frame = 0;
            const redrawSoon = () => {
                if (frame) return;
                frame = requestAnimationFrame(() => {
                    frame = 0;
                    updateSliderLabels();
                    renderEditor();
                    schedulePreviews();
                });
            };
            const afterEdit = () => {
                renderPhotoList();
                if (activePhoto()) renderTabs();
            };
            el('zoom').addEventListener('input', function() {
                const p = activePhoto();
                if (p) getView(p, activeSize()).zoom = parseFloat(this.value) || 100;
                redrawSoon();
            });
            el('rotate').addEventListener('input', function() {
                const p = activePhoto();
                if (p) p.angle = parseFloat(this.value) || 0;
                redrawSoon();
            });
            ['zoom', 'rotate'].forEach(id => el(id).addEventListener('change', afterEdit));

            // Putar 90° & cermin
            el('btn_rot_left').addEventListener('click', () => turnPhoto('left'));
            el('btn_rot_right').addEventListener('click', () => turnPhoto('right'));
            el('btn_flip').addEventListener('click', () => turnPhoto('flip'));

            // Koreksi foto
            document.querySelectorAll('.adj').forEach(input => {
                input.addEventListener('input', () => {
                    const p = activePhoto();
                    if (!p) return;
                    p.adj[input.dataset.key] = Number(input.value);
                    p.adjCanvas = null;
                    redrawSoon();
                });
                input.addEventListener('change', afterEdit);
            });
            el('btn_adj_reset').addEventListener('click', () => {
                const p = activePhoto();
                if (!p) return;
                p.adj = { ...NO_ADJ };
                p.adjCanvas = null;
                syncControls();
                refreshAll();
            });
            el('btn_adj_all').addEventListener('click', () => {
                const p = activePhoto();
                if (!p) return;
                photos.forEach(x => {
                    x.adj = { ...p.adj };
                    x.adjCanvas = null;
                });
                refreshAll();
            });

            // Rapikan tepi otomatis
            el('refine').addEventListener('input', updateSliderLabels);
            el('refine').addEventListener('change', function() {
                const p = activePhoto();
                if (!p || !p.aiAlpha) return;
                p.refine = lastRefine = Number(this.value);
                saveSettings();
                el('loading-text').textContent = 'Merapikan tepi...';
                setTimeout(() => {
                    refineMask(p);
                    refreshAll();
                }, 30);
            });

            el('btn_auto').addEventListener('click', () => {
                const p = activePhoto();
                if (!p) return;
                resetView(p, activeSize());
                syncControls();
                refreshAll();
            });
            el('btn_all_sizes').addEventListener('click', () => {
                const p = activePhoto();
                if (!p) return;
                const v = getView(p, activeSize());
                sizes.forEach(s => p.views[s.id] = { ...v });
                refreshAll();
            });

            // Klik angka pada slider untuk kembali ke nilai awal
            document.querySelectorAll('[data-reset]').forEach(btn => {
                btn.addEventListener('click', () => {
                    const input = el(btn.dataset.reset);
                    if (input.disabled) return;
                    input.value = btn.dataset.default;
                    input.dispatchEvent(new Event('input'));
                    input.dispatchEvent(new Event('change'));
                });
            });

            /* ---------- Kuas manual ---------- */
            const brushCanvas = el('brush_canvas');
            const brushModal = new bootstrap.Modal(el('brush_modal'));
            const br = { p: null, mode: 'erase', zoom: 1, panX: 0, panY: 0, drag: null, stroke: null, cursor: null };

            function brushTransform() {
                const rect = brushCanvas.getBoundingClientRect();
                const fit = Math.min(rect.width / br.p.w, rect.height / br.p.h);
                const k = fit * br.zoom;
                return { rect, k, x: (rect.width - br.p.w * k) / 2 + br.panX, y: (rect.height - br.p.h * k) / 2 + br.panY };
            }

            function drawBrush() {
                if (!br.p) return;
                const { rect, k, x, y } = brushTransform();
                const dpr = window.devicePixelRatio || 1;
                const W = Math.round(rect.width * dpr), H = Math.round(rect.height * dpr);
                if (brushCanvas.width !== W || brushCanvas.height !== H) {
                    brushCanvas.width = W;
                    brushCanvas.height = H;
                }
                const ctx = brushCanvas.getContext('2d');
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                ctx.clearRect(0, 0, rect.width, rect.height);
                if (el('brush_ghost').checked) {
                    ctx.globalAlpha = 0.3;
                    ctx.drawImage(br.p.img, x, y, br.p.w * k, br.p.h * k);
                    ctx.globalAlpha = 1;
                }
                ctx.drawImage(br.p.cut, x, y, br.p.w * k, br.p.h * k);
                if (br.cursor && br.mode !== 'pan') {
                    ctx.beginPath();
                    ctx.arc(br.cursor.x, br.cursor.y, Number(el('brush_size').value) / 2, 0, Math.PI * 2);
                    ctx.lineWidth = 1.5;
                    ctx.strokeStyle = br.mode === 'erase' ? '#d32f2f' : '#2e7d32';
                    ctx.stroke();
                }
            }

            // Satu titik goresan (koordinat piksel foto)
            function dab(cx, cy, radius) {
                const p = br.p;
                const target = br.mode === 'restore' ? 255 : 0;
                const soft = Number(el('brush_soft').value) / 100;
                const x0 = Math.max(0, Math.floor(cx - radius)), x1 = Math.min(p.w, Math.ceil(cx + radius) + 1);
                const y0 = Math.max(0, Math.floor(cy - radius)), y1 = Math.min(p.h, Math.ceil(cy + radius) + 1);
                if (x1 <= x0 || y1 <= y0) return;

                for (let y = y0; y < y1; y++) {
                    for (let x = x0; x < x1; x++) {
                        const d = Math.hypot(x - cx, y - cy) / radius;
                        if (d > 1) continue;
                        const n = Math.round(255 * (d <= 1 - soft ? 1 : (1 - d) / soft));
                        const i = y * p.w + x;
                        if (p.paintT[i] === target) {
                            if (n > p.paintW[i]) p.paintW[i] = n;
                        } else if (n >= p.paintW[i]) {
                            p.paintT[i] = target;
                            p.paintW[i] = n;
                        } else {
                            p.paintW[i] -= n;
                        }
                    }
                }
                const b = br.stroke.box;
                b.x0 = Math.min(b.x0, x0); b.y0 = Math.min(b.y0, y0);
                b.x1 = Math.max(b.x1, x1); b.y1 = Math.max(b.y1, y1);
                composeRegion(p, x0, y0, x1 - x0, y1 - y0);
            }

            function paintLine(from, to) {
                const { k, x, y } = brushTransform();
                const radius = Number(el('brush_size').value) / 2 / k;
                const a = { x: (from.x - x) / k, y: (from.y - y) / k };
                const b = { x: (to.x - x) / k, y: (to.y - y) / k };
                const steps = Math.max(1, Math.ceil(Math.hypot(b.x - a.x, b.y - a.y) / Math.max(1, radius / 3)));
                for (let i = 1; i <= steps; i++) {
                    dab(a.x + (b.x - a.x) * i / steps, a.y + (b.y - a.y) * i / steps, radius);
                }
            }

            function cropPlane(plane, w, box) {
                const bw = box.x1 - box.x0;
                const out = new Uint8Array(bw * (box.y1 - box.y0));
                for (let y = box.y0; y < box.y1; y++) {
                    out.set(plane.subarray(y * w + box.x0, y * w + box.x1), (y - box.y0) * bw);
                }
                return out;
            }

            const pointOf = (e) => {
                const r = brushCanvas.getBoundingClientRect();
                return { x: e.clientX - r.left, y: e.clientY - r.top };
            };

            brushCanvas.addEventListener('pointerdown', (e) => {
                if (br.drag || !br.p) return;
                const pt = pointOf(e);
                br.drag = pt;
                brushCanvas.setPointerCapture(e.pointerId);
                if (br.mode !== 'pan') {
                    br.stroke = {
                        t: br.p.paintT.slice(),
                        w: br.p.paintW.slice(),
                        box: { x0: br.p.w, y0: br.p.h, x1: 0, y1: 0 }
                    };
                    paintLine(pt, pt);
                }
                drawBrush();
            });
            brushCanvas.addEventListener('pointermove', (e) => {
                const pt = pointOf(e);
                br.cursor = pt;
                if (br.drag) {
                    if (br.mode === 'pan') {
                        br.panX += pt.x - br.drag.x;
                        br.panY += pt.y - br.drag.y;
                    } else {
                        paintLine(br.drag, pt);
                    }
                    br.drag = pt;
                }
                drawBrush();
            });
            const endStroke = () => {
                br.drag = null;
                const st = br.stroke;
                br.stroke = null;
                if (!st || st.box.x1 <= st.box.x0) return;
                // Simpan hanya area yang berubah agar hemat memori
                br.p.undo.push({ box: st.box, t: cropPlane(st.t, br.p.w, st.box), w: cropPlane(st.w, br.p.w, st.box) });
                if (br.p.undo.length > 30) br.p.undo.shift();
            };
            brushCanvas.addEventListener('pointerup', endStroke);
            brushCanvas.addEventListener('pointercancel', endStroke);
            brushCanvas.addEventListener('pointerleave', () => { br.cursor = null; drawBrush(); });

            el('btn_undo').addEventListener('click', () => {
                const p = br.p;
                const u = p && p.undo.pop();
                if (!u) return;
                const { x0, y0, x1, y1 } = u.box;
                const bw = x1 - x0;
                for (let y = y0; y < y1; y++) {
                    const from = (y - y0) * bw;
                    p.paintT.set(u.t.subarray(from, from + bw), y * p.w + x0);
                    p.paintW.set(u.w.subarray(from, from + bw), y * p.w + x0);
                }
                composeRegion(p, x0, y0, bw, y1 - y0);
                drawBrush();
            });
            el('btn_paint_reset').addEventListener('click', () => {
                const p = br.p;
                if (!p) return;
                p.paintT.fill(0);
                p.paintW.fill(0);
                p.undo = [];
                composeRegion(p, 0, 0, p.w, p.h);
                drawBrush();
            });

            function setBrushZoom(value) {
                const next = Math.max(1, Math.min(8, value));
                br.panX *= next / br.zoom;
                br.panY *= next / br.zoom;
                br.zoom = next;
                if (next === 1) br.panX = br.panY = 0;
                el('brush_zoom').value = next * 100;
                drawBrush();
            }
            el('brush_zoom').addEventListener('input', function() { setBrushZoom(this.value / 100); });
            brushCanvas.addEventListener('wheel', (e) => {
                e.preventDefault();
                setBrushZoom(br.zoom * (e.deltaY < 0 ? 1.15 : 1 / 1.15));
            }, { passive: false });
            el('brush_ghost').addEventListener('change', drawBrush);
            document.querySelectorAll('.brush-mode').forEach(btn => {
                btn.addEventListener('click', () => {
                    br.mode = btn.dataset.mode;
                    brushCanvas.classList.toggle('pan', br.mode === 'pan');
                    document.querySelectorAll('.brush-mode').forEach(b => b.classList.toggle('active', b === btn));
                    drawBrush();
                });
            });

            el('btn_brush').addEventListener('click', () => {
                const p = activePhoto();
                if (!p || !hasCutout(p)) return;
                if (!p.paintW) {
                    p.paintT = new Uint8Array(p.w * p.h);
                    p.paintW = new Uint8Array(p.w * p.h);
                }
                br.p = p;
                br.zoom = 1;
                br.panX = br.panY = 0;
                el('brush_zoom').value = 100;
                brushModal.show();
            });
            el('brush_modal').addEventListener('shown.bs.modal', drawBrush);
            el('brush_modal').addEventListener('hidden.bs.modal', () => {
                if (br.p) br.p.edges = findEdges(br.p.cut);
                br.p = null;
                refreshAll();
            });
            window.addEventListener('resize', drawBrush);

            // Geser foto di editor
            let drag = null;
            editor.addEventListener('pointerdown', (e) => {
                if (!activePhoto() || busy) return;
                drag = { x: e.clientX, y: e.clientY };
                editor.setPointerCapture(e.pointerId);
                editor.classList.add('dragging');
            });
            editor.addEventListener('pointermove', (e) => {
                const p = activePhoto();
                if (!drag || !p) return;
                const h = editor.getBoundingClientRect().height;
                const v = getView(p, activeSize());
                v.ox += (e.clientX - drag.x) / h;
                v.oy += (e.clientY - drag.y) / h;
                drag = { x: e.clientX, y: e.clientY };
                renderEditor();
            });
            const endDrag = () => {
                if (!drag) return;
                drag = null;
                editor.classList.remove('dragging');
                afterEdit();
                schedulePreviews();
            };
            editor.addEventListener('pointerup', endDrag);
            editor.addEventListener('pointercancel', endDrag);

            // Zoom dengan scroll
            editor.addEventListener('wheel', (e) => {
                const p = activePhoto();
                if (!p || busy) return;
                e.preventDefault();
                const z = el('zoom');
                z.value = Math.max(+z.min, Math.min(+z.max, +z.value + (e.deltaY < 0 ? 5 : -5)));
                getView(p, activeSize()).zoom = parseFloat(z.value);
                redrawSoon();
            }, { passive: false });

            window.addEventListener('resize', renderEditor);
            el('btn_generate').addEventListener('click', generatePdf);

            // Mulai
            loadSettings();
            el('bg_color').value = lastColor;
            selectPhoto(null);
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