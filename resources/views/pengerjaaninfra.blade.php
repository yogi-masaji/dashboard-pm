<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengerjaan Infra Lokasi {{ $project_name }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css\styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .accordion-item .accordion-collapse.collapse.show {
            visibility: visible;
        }

        /* Custom styles for the new layout */
        .status-cell {
            text-align: center;
            vertical-align: middle;
        }

        /* Hanya tambahkan cursor pointer jika pengguna berwenang */
        .status-cell.authorized {
            cursor: pointer;
        }

        .status-cell .badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .table th,
        .table td {
            white-space: nowrap;
            padding: 0.5rem;
        }

        .kantong-label {
            font-weight: bold;
            text-transform: uppercase;
        }

        /* [BARU] Style untuk timeline yang bisa diedit */
        .editable-timeline {
            cursor: pointer;
            padding: 5px;
            border-radius: 5px;
            transition: background-color 0.2s ease-in-out;
        }

        .editable-timeline:hover {
            background-color: #f0f0f0;
            /* Warna abu-abu muda saat hover */
        }

        /* [BARU] STYLING UNTUK LAYOUT KARTU ASET BARU */
        .nav-tabs-custom .nav-link {
            color: #6c757d;
            border: none;
            border-bottom: 3px solid transparent;
            font-weight: 600;
            padding: 1rem 1.25rem;
        }

        .nav-tabs-custom .nav-link.active {
            color: #0d6efd;
            border-bottom-color: #0d6efd;
            background-color: transparent;
        }

        /* [DIUBAH] Penyesuaian style untuk accordion */
        .location-group-card.accordion-item {
            border: 1px solid #e0e0e0;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            background-color: #fff;
            overflow: hidden;
            /* Fix untuk border radius */
        }

        .location-group-card.accordion-item:first-of-type,
        .location-group-card.accordion-item:last-of-type {
            border-radius: 0.5rem;
            /* Paksa radius card */
        }

        .location-group-header.accordion-header {
            padding: 0;
            margin-bottom: 0;
            background-color: transparent;
            border-bottom: none;
            /* Hapus border ganda */
        }

        .location-group-header .accordion-button {
            /* Ambil style dari .location-group-header lama */
            padding: 1rem 1.5rem;
            background-color: #f8f9fa;
            border: none;
            color: inherit;

            /* Hapus style default button */
            border-radius: 0;
            box-shadow: none;
        }

        .location-group-header .accordion-button.collapsed {
            border-bottom: none;
            /* Jangan ada border saat tertutup */
            /* Saat tertutup, border-radius atas harus sesuai card */
            border-top-left-radius: calc(0.5rem - 1px);
            border-top-right-radius: calc(0.5rem - 1px);
        }

        /* Saat tertutup, paskan border radius bawah */
        .location-group-header .accordion-button.collapsed {
            border-bottom-left-radius: calc(0.5rem - 1px);
            border-bottom-right-radius: calc(0.5rem - 1px);
        }

        /* Saat terbuka, hapus border radius bawah */
        .location-group-header .accordion-button:not(.collapsed) {
            background-color: #f0f3f5;
            color: #0d6efd;
            border-bottom: 1px solid #e0e0e0;
            /* Border pemisah saat terbuka */
            border-top-left-radius: calc(0.5rem - 1px);
            border-top-right-radius: calc(0.5rem - 1px);
            border-bottom-left-radius: 0;
            border-bottom-right-radius: 0;
        }

        /* Wrapper kustom di dalam button */
        .location-group-header .accordion-button .button-content-wrapper {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            /* Beri ruang untuk panah */
            padding-right: 1rem;
        }

        .location-group-header .accordion-button:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            z-index: 3;
        }

        .location-group-header .accordion-button::after {
            margin-left: 0;
            /* Hapus margin kiri */
        }

        .location-group-card .accordion-collapse {
            border-top: none;
            /* Hapus border atas collapse bawaan */
        }

        .location-group-body {
            padding: 1.5rem;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 1.5rem;
        }

        .asset-card {
            border: 1px solid #dee2e6;
            border-radius: 0.5rem;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.2s ease-in-out;
        }

        .asset-card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .asset-card-body {
            padding: 1.25rem;
        }

        .asset-card-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .asset-card-info {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 1rem;
        }

        .asset-card-progress {
            margin-bottom: 0.5rem;
        }

        .asset-card-progress .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        .asset-card-footer {
            padding: 1rem 1.25rem;
            background-color: #fdfdfd;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 0.5rem;
        }

        /* [BARU] Styling untuk Modal Detail Aset */
        .component-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #eee;
        }

        .component-list-item:last-child {
            border-bottom: none;
        }

        .component-name {
            font-weight: 500;
        }

        .component-status .badge {
            font-size: 0.8rem;
            padding: 0.4em 0.6em;
        }

        /* [BARU] Styling untuk grup task di modal detail */
        .task-group-header {
            font-weight: bold;
            font-size: 1.1rem;
            color: #495057;
            margin-top: 1rem;
            margin-bottom: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #0d6efd;
        }

        .task-group-header:first-of-type {
            margin-top: 0;
        }

        /* [BARU] Styling untuk dropdown UTP */
        .utp-dropdown-wrapper {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        /* [DIUBAH UNTUK DESIGN BARU] */
        .utp-group-container {
            margin-top: 1rem;
            padding-top: 0.5rem;
            /* Border top biru muda seperti di gambar */
            border-top: 1px solid #b3d7ff;
        }

        .utp-header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
            padding-top: 5px;
            padding-bottom: 5px;
            /* Border bottom abu-abu tipis */
            border-bottom: 1px solid #ccc;
            font-weight: bold;
            /* Hapus cursor pointer, ganti logika collapse */
        }

        /* Ganti cursor pointer ke tombol toggle collapse */
        .utp-collapse-toggle {
            cursor: pointer;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }

        .utp-list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px dashed #ddd;
        }

        .utp-list-item:last-child {
            border-bottom: none;
        }

        .utp-item-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            /* Tambahkan padding kiri agar tidak terlalu mepet */
            padding-left: 10px;
        }
    </style>
</head>

<body class="locationpage">
    @extends('Layouts.app')
    @section('content')
        {{-- Menentukan otorisasi di awal untuk penggunaan berulang --}}
        @php
            // Mengambil data project secara langsung di view untuk mengakses field 'helpers'.
            // Ini adalah solusi praktis karena variabel $project_code sudah tersedia.
            $project = \App\Models\Project::where('project_code', $project_code)->first();

            // Cek role dasar
            $isStaffIT = auth()->check() && (auth()->user()->role == 'Staff' && auth()->user()->division == 'IT');
            $isManager = auth()->check() && auth()->user()->role == 'Manajer';
            $isInfra = auth()->check() && auth()->user()->division == 'Infrastructure';

            // Cek apakah user adalah helper untuk project ini.
            $projectHelpers = $project->helpers ?? []; // Ambil data helper, default array kosong jika tidak ada atau project null.
            $isHelper = auth()->check() && in_array(auth()->id(), $projectHelpers);
            $projectPicIt = $project->pic_it ?? []; // Ambil data PIC IT (sebagai array)
            $isPicIt = auth()->check() && in_array(auth()->id(), $projectPicIt);

            // Otorisasi diberikan jika user adalah Staff IT, Manajer, ATAU seorang helper.
            $isAuthorized = $isManager || $isInfra;

            // [BARU] Status list untuk Infra
            $infraStatusList = ['Belum Dikerjakan', 'Belum Aktif', 'Aktif', 'Tidak Pakai'];
            // [DIUBAH] Status 'Tidak Pakai' tidak dihitung sebagai Selesai
            $infraDoneStatus = ['Aktif'];
            $isOperation = auth()->check() && auth()->user()->role == 'Operation';
            $isOpertaionAndIT = $isOperation && $isStaffIT;

            // [BARU] Ambil data RAB terbaru
            $latestRab = \App\Models\RabHistory::where('project_code', $project_code)
                ->orderBy('created_at', 'desc')
                ->first();
            $latestRabName = $latestRab ? $latestRab->original_name : 'Belum ada file';

        @endphp


        <div class="homeheader mb-3">
            <h5 class="bolder">Pengerjaan Infra Lokasi: {{ $project_name }}</h5>
        </div>


        <div class="card shadow-sm rounded-4 border-0 bg-white">
            <div class="card-body px-4 py-3">
                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <strong>Nama Proyek:</strong> <span class="text-muted">{{ $project_name }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Kode Proyek:</strong> <span class="text-muted">{{ $project_code }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Brand:</strong> <span class="text-muted">{{ $perusahaan }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Legal:</strong> <span class="text-muted">{{ $legal }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>PIC BD:</strong> <span class="text-muted">{{ $pic }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>PIC OPS:</strong> <span class="text-muted">{{ $pic_ops }}</span>
                        </div>
                        <div class="mb-3">
                            {{-- CEK DATABASE: Siapa divisi pembuat project ini? --}}
                            @if (($project->created_by_division ?? '') === 'Infrastructure')
                                <strong>PIC INFRA:</strong>
                            @else
                                <strong>PIC IT:</strong>
                            @endif

                            <span class="text-muted">
                                @php
                                    // Data orangnya tetap diambil dari kolom pic_it
                                    $picId = $project->pic_it[0] ?? null;
                                    $picName = '-';
                                    if ($picId) {
                                        $picUser = \App\Models\User::find($picId);
                                        if ($picUser) {
                                            $picName = $picUser->name;
                                        }
                                    }
                                @endphp
                                {{ $picName }}
                            </span>
                        </div>
                        @php
                            $helperIds = $project->helpers ?? [];

                            if (is_string($helperIds)) {
                                $helperIds = json_decode($helperIds, true);
                            }

                            $helpers = \App\Models\User::whereIn('id', $helperIds)->get(['name']);
                        @endphp
                        <div class="mb-3">
                            <strong>HELPER: </strong>
                            <span class="text-muted">
                                @if ($helpers->isNotEmpty())
                                    {{ $helpers->pluck('name')->join(', ') }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                        <div class="mb-3">
                            <strong>Alamat:</strong> <span class="text-muted">{{ $alamat }}</span>
                        </div>
                        {{-- <div class="mb-3">
                            <div class="d-flex justify-content-start align-items-center">
                                <div>
                                    <strong>HOM :</strong><span class="text-muted">{{ $latestHomName }}</span>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- View HOM Button -->
                                    <button type="button" class="btn btn-outline-info btn-sm d-flex align-items-center"
                                        id="viewLatestHomBtn">
                                        <i class="bi bi-eye-fill me-1"></i> View HOM
                                    </button>
                                    <?php if ($isAuthorized): ?>
                                    <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center"
                                        data-bs-toggle="modal" data-bs-target="#HomUploadModal">
                                        <i class="bi bi-cloud-upload-fill me-1"></i> Upload HOM
                                    </button>

                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm d-flex align-items-center"
                                        data-bs-toggle="modal" data-bs-target="#HomHistoryModal" id="viewHomHistoryBtn">
                                        <i class="bi bi-clock-history me-1"></i> History HOM
                                    </button>
                                    <?php endif; ?>
                                </div>

                            </div>
                        </div> --}}

                        {{-- [DIUBAH] Blok RAB --}}
                        <div class="mb-3">
                            <div class="d-flex justify-content-start align-items-center">
                                <div>
                                    <strong>RAB :</strong><span class="text-muted">{{ $latestRabName }}</span>
                                </div>

                                <div class="d-flex align-items-center gap-2">
                                    <!-- View RAB Button -->
                                    <button type="button" class="btn btn-outline-info btn-sm d-flex align-items-center"
                                        id="viewLatestRabBtn"> {{-- ID Unik --}}
                                        <i class="bi bi-eye-fill me-1"></i> View RAB
                                    </button>
                                    <?php if ($isAuthorized): ?>
                                    <button type="button" class="btn btn-outline-primary btn-sm d-flex align-items-center"
                                        data-bs-toggle="modal" data-bs-target="#RabUploadModal"> {{-- Target Modal Unik --}}
                                        <i class="bi bi-cloud-upload-fill me-1"></i> Upload RAB
                                    </button>

                                    <button type="button"
                                        class="btn btn-outline-secondary btn-sm d-flex align-items-center"
                                        data-bs-toggle="modal" data-bs-target="#RabHistoryModal" id="viewRabHistoryBtn">
                                        {{-- ID & Target Unik --}}
                                        <i class="bi bi-clock-history me-1"></i> History RAB
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-6">
                        <div class="mb-3">
                            <strong>Target Live:</strong> <span class="text-muted">{{ $target_live_project }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Sistem Operasional:</strong> <span class="text-muted">{{ $sistem_operasional }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Jenis Kerjasama:</strong> <span class="text-muted">{{ $jenis_kerjasama }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Bidang Usaha:</strong> <span class="text-muted">{{ $bidang_usaha }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Kategori Proyek:</strong> <span class="text-muted">{{ $project_category }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Model Parkir:</strong> <span class="text-muted">{{ $model_parkir }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Technology:</strong> <span class="text-muted">{{ $technology }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Notes:</strong> <span class="text-muted">{{ $notes }}</span>
                        </div>
                        @php
                            // --- GROUPING PM ---
                            $pmGrouped = [];
                            if (isset($project->access_details['PM'])) {
                                foreach ($project->access_details['PM'] as $item) {
                                    $type = $item['type'];
                                    $qty = $item['quantity'];

                                    if (!isset($pmGrouped[$type])) {
                                        $pmGrouped[$type] = 0;
                                    }
                                    $pmGrouped[$type] += $qty;
                                }
                            }

                            // --- GROUPING PK ---
                            $pkGrouped = [];
                            if (isset($project->access_details['PK'])) {
                                foreach ($project->access_details['PK'] as $item) {
                                    $type = $item['type'];
                                    $qty = $item['quantity'];

                                    if (!isset($pkGrouped[$type])) {
                                        $pkGrouped[$type] = 0;
                                    }
                                    $pkGrouped[$type] += $qty;
                                }
                            }
                        @endphp
                        <div class="row">
                            <!-- Akses PM -->
                            <div class="col-6 mb-4">
                                <strong>Akses PM</strong>

                                @if (count($pmGrouped) > 0)
                                    @foreach ($pmGrouped as $type => $qty)
                                        <div class="mb-1">
                                            <span class="badge bg-primary">
                                                {{ $type }} : {{ $qty }}
                                            </span>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted">Tidak ada data PM.</p>
                                @endif
                            </div>

                            <!-- Akses PK -->
                            <div class="col-6 mb-4">
                                <strong>Akses PK</strong>

                                @if (count($pkGrouped) > 0)
                                    @foreach ($pkGrouped as $type => $qty)
                                        <div class="mb-1">
                                            <span class="badge bg-danger">
                                                {{ $type }} : {{ $qty }}
                                            </span>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted">Tidak ada data PK.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-start flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                        data-bs-target="#ProjectHistoryModal">
                        <i class="bi bi-clock-history me-1"></i> Report Progress
                    </button>
                    <button type="button" class="btn btn-outline-primary"
                        onclick="window.location.href='{{ route('location.page', ['project_name' => $project_name]) }}'">
                        <i class="bi bi-display-fill"></i> Pengerjaan IT
                    </button>
                </div>
            </div>
        </div>

        <br>

        @php
            // Define task columns for INFRA
            // [DIUBAH] UTP kini hanya satu placeholder utama. Task UTP yang sebenarnya akan ditangani dinamis.
            $penarikanTasks = [
                'UTP', // Placeholder untuk grup UTP dinamis
                'FO',
                'Power',
                'Pasang Panel',
                'Splising',
                'Instalasi (UTP)',
                'Instalasi (FO)',
                'Instalasi (Power)',
            ];
            $pulauTasks = [
                'Pondasi',
                'Plester',
                'Looping',
                'ACI',
                'Dispenser',
                'Boomgate',
                'Tiang Kamera',
                'Pedestal',
                'Box Rambu Tarif',
                'TV Rambu Tarif',
                'Connect',
                'Cat Pulau',
                'Lampu Sorot',
                'Camera Nopol',
                'Rambu Sosialisasi',
                'LED Palang',
            ];
            // [BARU] Daftar task yang bisa di-clone untuk UTP baru
            $cloneableUtpTasks = ['UTP 1']; // Default UTP awal, lainnya akan dibuat dinamis
            $allInfraTasks = array_merge($penarikanTasks, $pulauTasks);
            // [DIHAPUS] $totalTaskCountPerPloting tidak lagi statis

            // Filter tasks for INFRA type
            $infra_tasks = $task_v2->where('tipe_gate', 'INFRA');

            // [PERUBAHAN] Filter infra tasks berdasarkan kolom 'nama' (untuk data baru)
            // ATAU 'nama_kantong' (untuk backward compatibility data lama)
            $infra_tasks_pm = $infra_tasks->filter(function ($task) {
                return strtolower($task->nama) == 'pm' ||
                    (is_null($task->nama) && \Illuminate\Support\Str::contains(strtolower($task->nama_kantong), 'pm'));
            });
            $infra_tasks_pk = $infra_tasks->filter(function ($task) {
                return strtolower($task->nama) == 'pk' ||
                    (is_null($task->nama) && \Illuminate\Support\Str::contains(strtolower($task->nama_kantong), 'pk'));
            });
            $infra_tasks_office = $infra_tasks->filter(function ($task) {
                $nama_kantong_lower = strtolower($task->nama_kantong);
                return strtolower($task->nama) == 'office' ||
                    (is_null($task->nama) &&
                        (\Illuminate\Support\Str::contains($nama_kantong_lower, 'office') ||
                            \Illuminate\Support\Str::contains($nama_kantong_lower, 'ofis')));
            });

            // Get timeline data for INFRA
            $infra_timeline_start = $infra_tasks->isNotEmpty() ? $infra_tasks->first()->start_date : null;
            $infra_timeline_end = $infra_tasks->isNotEmpty() ? $infra_tasks->first()->end_date : null;
            $existing_tasks_all = $task_v2->where('tipe_gate', 'INFRA');
            $existing_groups = $existing_tasks_all->where('task', null);
            $existing_groups = $existing_tasks_all->where('task', null)->where('nama', null);

            // [BARU] Filter task untuk Pengerjaan Panel (sub-tipe 'nama' == 'PANEL')
            $panel_groups = $existing_tasks_all->where('task', null)->where('nama', 'PANEL');
            $panel_child_tasks = $existing_tasks_all->where('task', '!=', null)->where('nama', 'PANEL');
            $backbone_groups = $existing_tasks_all->where('task', null)->where('nama', 'BACKBONE');
            $backbone_child_tasks = $existing_tasks_all->where('task', '!=', null)->where('nama', 'BACKBONE');
            $aspal_groups = $existing_tasks_all->where('task', null)->where('nama', 'ASPAL');
            $aspal_child_tasks = $existing_tasks_all->where('task', '!=', null)->where('nama', 'ASPAL');
            $bongkarexisting_groups = $existing_tasks_all->where('task', null)->where('nama', 'BONGKAR');
            $bongkarexisting_child_tasks = $existing_tasks_all->where('task', '!=', null)->where('nama', 'BONGKAR');
            // [BARU] Fungsi untuk mendapatkan badge class
            if (!function_exists('getBadgeClass')) {
                function getBadgeClass($status)
                {
                    switch ($status) {
                        case 'Terpasang': // Digunakan sbg 'On Progress' di PM/PK
                            return 'bg-primary';
                        case 'Aktif': // 'Done'
                            return 'bg-success';
                        case 'Belum Aktif': // 'On Progress'
                            return 'bg-info text-dark';
                        case 'Belum Terpasang': // 'On Progress' (case insensitive)
                            return 'bg-warning text-dark';
                        case 'Existing': // 'Done' untuk existing
                            return 'bg-success';
                        case 'Tidak Pakai': // 'Tidak Ada'
                            return 'bg-secondary';
                        case 'Belum Dikerjakan': // 'To Do'
                            return 'bg-warning text-dark';
                        // Status kustom dari locationpage
                        case 'Terseting Belum Terpasang':
                            return 'bg-info text-dark';
                        case 'Belum Dikerjakan':
                            return 'bg-light text-dark';
                        default:
                            return 'bg-dark';
                    }
                }
            }

            // [BARU] Status list untuk Infra (sesuai permintaan)
            $infraStatusList = [
                'Belum Dikerjakan',
                'Belum Aktif',
                'Belum Terpasang',
                'Terpasang',
                'Aktif',
                'Existing',
                'Tidak Pakai',
                'Terseting Belum Terpasang',
                'Belum Dikerjakan',
            ];
            // [PERUBAHAN] Status yang dianggap "Selesai" untuk perhitungan progress disesuaikan
            $infraDoneStatus = ['Terpasang', 'Aktif', 'Tidak Pakai', 'Terseting Belum Terpasang', 'Existing'];

            // [BARU] Logika untuk menggabungkan semua task UTP dinamis
            // Kita perlu mengidentifikasi semua task yang namanya dimulai dengan 'UTP'
            $utpTasksInPloting = [];
            foreach ($infra_tasks->where('task', '!=', 'K_PLACEHOLDER')->groupBy('nama_gate') as $nama_gate => $tasks) {
                $utpTasks = $tasks
                    ->filter(function ($task) {
                        return \Illuminate\Support\Str::startsWith($task->task, 'UTP');
                    })
                    ->keyBy('task');

                // Jika task 'UTP' (placeholder) ada, hapus dari daftar UTP dinamis agar tidak terhitung ganda
                if ($utpTasks->has('UTP')) {
                    $utpTasks->forget('UTP');
                }

                $utpTasksInPloting[$nama_gate] = $utpTasks;
            }

            // [DIHAPUS] $staticTaskCount dipindahkan ke dalam loop

        @endphp


        <!-- =============================================================================== -->
        <!-- [BARU] STRUKTUR UNTUK PENGERJAAN INFRA -->
        <!-- =============================================================================== -->
        <div class="card rounded-4 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="flex-grow-1">
                    {{-- Progress Bar Keseluruhan Infra --}}
                    @php
                        $totalInfraTasksCount = 0;
                        $doneInfraTasksCount = 0;

                        // Mendefinisikan task statis di luar loop
                        $staticPenarikanTasks = array_diff($penarikanTasks, ['UTP']);
                        $staticPulauTasks = $pulauTasks;
                        $allStaticTasks = array_merge($staticPenarikanTasks, $staticPulauTasks);

                        // Loop melalui SEMUA ploting, tapi Cek Tipe Ploting
                        foreach (
                            $infra_tasks->where('task', '!=', 'K_PLACEHOLDER')->groupBy('nama_gate')
                            as $nama_ploting => $plotingTasks
                        ) {
                            // Ambil satu task representatif untuk cek 'nama' (tipe grup)
                            $representativeTask = $plotingTasks->where('task', null)->first() ?? $plotingTasks->first();

                            $groupType = $representativeTask ? strtolower($representativeTask->nama) : null;

                            // [FIX] HAPUS LOGIKA 'existing' DARI SINI
                            // if ($representativeTask && $representativeTask->nama === null) {
                            //     $groupType = 'existing';
                            // }

                            $tasksMap = $plotingTasks->keyBy('task');
                            $currentPlotingUtpTasks = $utpTasksInPloting[$nama_ploting] ?? collect();

                            // [PERBAIKAN FINAL] Cek HANYA untuk 'pm', 'pk', dan 'office'
                            if (in_array($groupType, ['pm', 'pk', 'office'])) {
                                // Cari task kustom
                                $customTasks = $tasksMap->filter(function ($task, $taskName) use ($allStaticTasks) {
                                    return !in_array($taskName, $allStaticTasks) &&
                                        !\Illuminate\Support\Str::startsWith($taskName, 'UTP') &&
                                        $taskName !== null &&
                                        $taskName !== 'K_PLACEHOLDER';
                                });

                                // 1. Hitung Task Statis (non-UTP)
                                foreach ($staticPenarikanTasks as $taskName) {
                                    $totalInfraTasksCount++;
                                    $currentTask = $tasksMap->get($taskName);
                                    if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                        $doneInfraTasksCount++;
                                    }
                                }
                                // 2. Hitung Task Pulau
                                foreach ($staticPulauTasks as $taskName) {
                                    $totalInfraTasksCount++;
                                    $currentTask = $tasksMap->get($taskName);
                                    if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                        $doneInfraTasksCount++;
                                    }
                                }

                                // 3. Hitung Task UTP Dinamis
                                foreach ($currentPlotingUtpTasks as $utpTask) {
                                    $totalInfraTasksCount++;
                                    if (in_array($utpTask->status, $infraDoneStatus)) {
                                        $doneInfraTasksCount++;
                                    }
                                }

                                // 4. Hitung Task Kustom
                                foreach ($customTasks as $customTask) {
                                    $totalInfraTasksCount++;
                                    if (in_array($customTask->status, $infraDoneStatus)) {
                                        $doneInfraTasksCount++;
                                    }
                                }
                            }
                            // [FIX] Grup lain (Panel, Backbone, Existing/tess 2, dll.)
                            // hanya menghitung child task yang ADA.
                            else {
                                // $plotingTasks di sini berisi SEMUA task untuk 'nama_gate' tsb.
                                // Kita HANYA perlu menghitung task yang BUKAN placeholder group (task != null).
                                $childTasks = $plotingTasks->where('task', '!=', null);

                                foreach ($childTasks as $task) {
                                    $totalInfraTasksCount++;
                                    if (in_array($task->status, $infraDoneStatus)) {
                                        $doneInfraTasksCount++;
                                    }
                                }
                            }
                        } // Akhir foreach

                        $totalInfraProgress =
                            $totalInfraTasksCount > 0 ? ($doneInfraTasksCount / $totalInfraTasksCount) * 100 : 0;
                        $totalInfraProgressDisplay =
                            $totalInfraProgress > 0 ? number_format($totalInfraProgress, 0) : 0;
                    @endphp
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small text-muted">Progress Pengerjaan Infra (Total)</span>
                            <span class="small fw-bold">{{ $doneInfraTasksCount }} of {{ $totalInfraTasksCount }}
                                Tasks
                                Done</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated d-flex align-items-center justify-content-center"
                                role="progressbar" style="width: {{ $totalInfraProgress }}%;"
                                aria-valuenow="{{ $totalInfraProgress }}" aria-valuemin="0" aria-valuemax="100"
                                aria-label="Project task progress">
                                <span class="fw-bold small text-white">{{ $totalInfraProgressDisplay }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">

                <!-- Header Infra (Tombol, Timeline) -->
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                    <div class="me-3">
                        <h5 class="text-primary mb-0"><strong>PENGERJAAN INFRA</strong></h5>
                        @if ($infra_timeline_start && $infra_timeline_end)
                            <div class="timeline-container @if ($isAuthorized) editable-timeline @endif"
                                @if ($isAuthorized) data-bs-toggle="modal"
                                     data-bs-target="#EditTimelineModal"
                                     data-type="INFRA"
                                     data-start-date="{{ \Carbon\Carbon::parse($infra_timeline_start)->format('Y-m-d') }}"
                                     data-end-date="{{ \Carbon\Carbon::parse($infra_timeline_end)->format('Y-m-d') }}" @endif>
                                <p class="text-muted mb-0 small">
                                    <i class="bi bi-calendar-range me-1"></i>
                                    <strong>Timeline:</strong>
                                    {{ \Carbon\Carbon::parse($infra_timeline_start)->format('d M Y') }} -
                                    {{ \Carbon\Carbon::parse($infra_timeline_end)->format('d M Y') }}
                                </p>
                            </div>
                        @elseif (!$infra_tasks->isEmpty() && $isAuthorized)
                            <div class="timeline-container editable-timeline" data-bs-toggle="modal"
                                data-bs-target="#EditTimelineModal" data-type="INFRA" data-start-date=""
                                data-end-date="">
                                <p class="text-muted mb-0 small">
                                    <i class="bi bi-calendar-plus me-1"></i>
                                    <strong>Set Timeline</strong>
                                </p>
                            </div>
                        @endif
                    </div>

                    @if ($isAuthorized)
                        <div class="btn-group mt-2 mt-md-0" role="group" aria-label="Task Actions Infra">
                            @if ($infra_tasks->isEmpty())
                                {{-- Jika belum ada task sama sekali, paksa buat kantong dulu --}}
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#AddKantongInfraModal">
                                    <i class="bi bi-plus-circle-fill me-1"></i> Create Task Infra
                                </button>
                            @else
                                {{-- Jika sudah ada task, pisah tombolnya --}}
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#AddKantongInfraModal">
                                    <i class="bi bi-plus-square-dotted me-1"></i> Tambah Kantong
                                </button>
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#AddPlotingInfraModal">
                                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Akses
                                </button>
                            @endif
                        </div>
                    @endif
                </div>
                <hr>

                <!-- [PERUBAHAN] Navigasi Tabs untuk Infra -->
                <ul class="nav nav-tabs nav-tabs-custom mb-3" id="infraTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="infra-pm-tab" data-bs-toggle="tab"
                            data-bs-target="#infra-pm" type="button" role="tab" aria-controls="infra-pm"
                            aria-selected="true">
                            Pengerjaan Infra PM
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="infra-pk-tab" data-bs-toggle="tab" data-bs-target="#infra-pk"
                            type="button" role="tab" aria-controls="infra-pk" aria-selected="false">
                            Pengerjaan Infra PK
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="infra-office-tab" data-bs-toggle="tab"
                            data-bs-target="#infra-office" type="button" role="tab" aria-controls="infra-office"
                            aria-selected="false">
                            Pengerjaan Infra Office
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="infra-panel-tab" data-bs-toggle="tab" data-bs-target="#infra-panel"
                            type="button" role="tab" aria-controls="infra-panel" aria-selected="false">
                            Pengerjaan Panel
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="infra-backbone-tab" data-bs-toggle="tab"
                            data-bs-target="#infra-backbone" type="button" role="tab"
                            aria-controls="infra-backbone" aria-selected="false">
                            Pengerjaan Backbone
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="infra-aspal-tab" data-bs-toggle="tab" data-bs-target="#infra-aspal"
                            type="button" role="tab" aria-controls="infra-aspal" aria-selected="false">
                            Pengerjaan Aspal
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="infra-bongkar-tab" data-bs-toggle="tab"
                            data-bs-target="#infra-bongkar" type="button" role="tab" aria-controls="infra-bongkar"
                            aria-selected="false">
                            Pengerjaan Bongkar Existing
                        </button>
                    </li>
                    @if ($existing_groups->isNotEmpty())
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="infra-existing-tab" data-bs-toggle="tab"
                                data-bs-target="#infra-existing" type="button" role="tab"
                                aria-controls="infra-existing" aria-selected="false">
                                Pengerjaan Existing
                                <span
                                    class="badge rounded-pill bg-info text-dark ms-1">{{ $existing_groups->count() }}</span>
                            </button>
                        </li>
                    @endif
                </ul>

                <!-- [PERUBAHAN] Konten Tab -->
                <div class="tab-content" id="infraTabContent">

                    <!-- [BARU] Tab Pane Infra PM -->
                    <div class="tab-pane fade show active" id="infra-pm" role="tabpanel"
                        aria-labelledby="infra-pm-tab">
                        <!-- Layout Accordion untuk KANTONG PM -->
                        <div class="accordion" id="accordionInfraPM">
                            @forelse ($infra_tasks_pm->groupBy('nama_kantong') as $nama_kantong => $tasksInKantong)
                                @php
                                    // [DIUBAH] Filter placeholder task dari grup ploting
                                    $plotingsInKantong = $tasksInKantong
                                        ->where('task', '!=', 'K_PLACEHOLDER')
                                        ->groupBy('nama_gate');
                                    $totalKantongTasks = 0;
                                    $doneKantongTasks = 0;

                                    foreach ($plotingsInKantong as $nama_ploting => $gateTasks) {
                                        $tasksMap = $gateTasks->keyBy('task');
                                        $currentPlotingUtpTasks = $utpTasksInPloting[$nama_ploting] ?? collect();

                                        // [BARU] Cari task kustom
                                        $customTasks = $tasksMap->filter(function ($task, $taskName) use (
                                            $allStaticTasks,
                                        ) {
                                            return !in_array($taskName, $allStaticTasks) &&
                                                !\Illuminate\Support\Str::startsWith($taskName, 'UTP');
                                        });

                                        // 1. Hitung Task Statis (non-UTP)
                                        foreach ($staticPenarikanTasks as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                        // 2. Hitung Task Pulau
                                        foreach ($staticPulauTasks as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }

                                        // 3. Hitung Task UTP Dinamis
                                        foreach ($currentPlotingUtpTasks as $utpTask) {
                                            $totalKantongTasks++;
                                            if (in_array($utpTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }

                                        // 4. [BARU] Hitung Task Kustom
                                        foreach ($customTasks as $customTask) {
                                            $totalKantongTasks++;
                                            if (in_array($customTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                    }
                                    $kantongProgress =
                                        $totalKantongTasks > 0 ? ($doneKantongTasks / $totalKantongTasks) * 100 : 0;

                                    // Buat ID unik untuk accordion
                                    $kantongSlugInfra = Str::slug($nama_kantong) . '-infra-pm';
                                @endphp
                                <div class="location-group-card accordion-item">
                                    <h2 class="location-group-header accordion-header"
                                        id="header-{{ $kantongSlugInfra }}">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse-{{ $kantongSlugInfra }}"
                                            aria-expanded="false" aria-controls="collapse-{{ $kantongSlugInfra }}">

                                            <div class="button-content-wrapper">
                                                <div>
                                                    <h5>{{ $nama_kantong }}</h5>
                                                    <span class_location="asset-count">{{ $plotingsInKantong->count() }}
                                                        Akses</span>
                                                </div>

                                                <div class="flex-grow-1 d-flex align-items-center gap-2"
                                                    style="min-width: 200px;">
                                                    <div class="progress" style="height: 10px; flex-grow: 1;">
                                                        <div class="progress-bar bg-primary" role="progressbar"
                                                            style="width: {{ $kantongProgress }}%;"
                                                            aria-valuenow="{{ $kantongProgress }}" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="fw-bold small">{{ round($kantongProgress) }}%</span>
                                                </div>

                                                @if ($isAuthorized)
                                                    <div class="d-flex align-items-center gap-2 ms-2">
                                                        <a href="#"
                                                            class="btn btn-warning btn-sm py-0 px-2 d-flex align-items-center"
                                                            style="height: 30px;" data-bs-toggle="modal"
                                                            data-bs-target="#EditGroupModal"
                                                            data-group-name="{{ $nama_kantong }}" data-group-type="PM"
                                                            onclick="event.stopPropagation();">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>

                                                        <a href="#"
                                                            class="btn btn-danger btn-sm py-0 px-2 d-flex align-items-center"
                                                            style="height: 30px;" data-bs-toggle="modal"
                                                            data-bs-target="#DeleteGroupModal"
                                                            data-group-name="{{ $nama_kantong }}" data-group-type="PM"
                                                            onclick="event.stopPropagation();">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ $kantongSlugInfra }}" class="accordion-collapse collapse"
                                        aria-labelledby="header-{{ $kantongSlugInfra }}"
                                        data-bs-parent="#accordionInfraPM">
                                        <div class="location-group-body">
                                            @foreach ($plotingsInKantong as $nama_ploting => $tasks)
                                                @php
                                                    // ==========================================================
                                                    // [PERBAIKAN LOGIKA PROGRESS DAN DATA MODAL]
                                                    // ==========================================================
                                                    $tasksMap = $tasks->keyBy('task');
                                                    $currentPlotingUtpTasks =
                                                        $utpTasksInPloting[$nama_ploting] ?? collect();

                                                    // [BARU] Tentukan task kustom
                                                    $customTasks = $tasksMap->filter(function ($task, $taskName) use (
                                                        $allStaticTasks,
                                                    ) {
                                                        return !in_array($taskName, $allStaticTasks) &&
                                                            !\Illuminate\Support\Str::startsWith($taskName, 'UTP') &&
                                                            $taskName !== 'K_PLACEHOLDER';
                                                    });

                                                    // [BARU] Hitung total task dinamis
                                                    $totalTaskCountPerPlotingDynamic =
                                                        count($staticPenarikanTasks) +
                                                        count($staticPulauTasks) +
                                                        $currentPlotingUtpTasks->count() +
                                                        $customTasks->count();

                                                    $doneTasks = 0;
                                                    $plotingTasksData = [
                                                        'Penarikan / Piping Kabel' => [],
                                                        'Pembuatan Pulau Pos' => [],
                                                    ];
                                                    // [BARU] Siapkan grup kustom jika ada
                                                    if ($customTasks->isNotEmpty()) {
                                                        $plotingTasksData['New Task'] = [];
                                                    }
                                                    $plotingTasksDataOnly = [];

                                                    // Kelompokkan task untuk modal detail
                                                    // 1. Task Penarikan Kabel Statis (FO, Power, dll.)
                                                    foreach ($staticPenarikanTasks as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            in_array($currentTask->status, $infraDoneStatus)
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask?->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $plotingTasksData['Penarikan / Piping Kabel'][
                                                            $taskName
                                                        ] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }

                                                    // 2. Task UTP Dinamis
                                                    $utpTasksForModal = [];
                                                    foreach ($currentPlotingUtpTasks as $utpTask) {
                                                        if (in_array($utpTask->status, $infraDoneStatus)) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $utpTask->id_task,
                                                            'status' => $utpTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $utpTask->executor ?? '',
                                                            'notes' => $utpTask->notes ?? '',
                                                            'outstanding' => $utpTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $utpTask->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $utpTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $utpTasksForModal[$utpTask->task] = $data;
                                                        $plotingTasksDataOnly[$utpTask->task] = $data;
                                                    }
                                                    // Masukkan data UTP dinamis ke dalam task group 'Penarikan / Piping Kabel' dengan key 'UTP'
                                                    $plotingTasksData['Penarikan / Piping Kabel'][
                                                        'UTP'
                                                    ] = $utpTasksForModal;

                                                    // 3. Task Pembuatan Pulau Pos
                                                    foreach ($staticPulauTasks as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            in_array($currentTask->status, $infraDoneStatus)
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask?->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $plotingTasksData['Pembuatan Pulau Pos'][$taskName] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }

                                                    // 4. [BARU] Task Kustom
                                                    $customTasksForModal = [];
                                                    foreach ($customTasks as $taskName => $task) {
                                                        if (in_array($task->status, $infraDoneStatus)) {
                                                            $doneTasks++; // [BARU] Hitung progress
                                                        }
                                                        $data = [
                                                            'id_task' => $task->id_task ?? null,
                                                            'status' => $task->status ?? 'Belum Dikerjakan',
                                                            'executor' => $task->executor ?? '',
                                                            'notes' => $task->notes ?? '',
                                                            'outstanding' => $task->outstanding ?? '',
                                                            'bukti_pekerjaan' => $task->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' . $task->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $customTasksForModal[$taskName] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }
                                                    if (!empty($customTasksForModal)) {
                                                        $plotingTasksData['Task Kustom'] = $customTasksForModal;
                                                    }
                                                    // ==========================================================
                                                    // [AKHIR PERBAIKAN]
                                                    // ==========================================================

                                                    $plotingProgress =
                                                        $totalTaskCountPerPlotingDynamic > 0
                                                            ? ($doneTasks / $totalTaskCountPerPlotingDynamic) * 100
                                                            : 0;
                                                @endphp
                                                <div class="asset-card">
                                                    <div class="asset-card-body">
                                                        <h6 class="asset-card-title">{{ $nama_ploting }}</h6>
                                                        {{-- <p class="asset-card-info">
                                                            Catatan: ...
                                                        </p> --}}
                                                        <div class="asset-card-progress">
                                                            <div class="progress-info">
                                                                <span>Progress</span>
                                                                <span>{{ $doneTasks }}/{{ $totalTaskCountPerPlotingDynamic }}</span>
                                                            </div>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-primary" role="progressbar"
                                                                    style="width: {{ $plotingProgress }}%;"
                                                                    aria-valuenow="{{ $plotingProgress }}"
                                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="asset-card-footer">
                                                        {{-- [PERUBAHAN] Tombol dinamis berdasarkan $isAuthorized --}}
                                                        @if ($isAuthorized || $isOpertaionAndIT)
                                                            <button type="button" class="btn btn-primary btn-sm w-100"
                                                                data-bs-toggle="modal" data-bs-target="#InfraDetailModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                data-tasks-json="{{ json_encode($plotingTasksData) }}">
                                                                Update Status
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-outline-secondary btn-sm w-100"
                                                                data-bs-toggle="modal" data-bs-target="#InfraDetailModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                data-tasks-json="{{ json_encode($plotingTasksData) }}">
                                                                Lihat Detail
                                                            </button>
                                                        @endif

                                                        @if ($isAuthorized)
                                                            <button type="button" class="btn btn-outline-warning btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#EditPlotingInfoModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                title="Edit Ploting">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#DeletePlotingModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                title="Hapus Ploting">
                                                                <i class="bi bi-trash-fill"></i>
                                                            </button>
                                                        @endif

                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    Belum ada data tugas untuk Pengerjaan Infra PM.

                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- [BARU] Tab Pane Infra PK -->
                    <div class="tab-pane fade" id="infra-pk" role="tabpanel" aria-labelledby="infra-pk-tab">
                        <!-- Layout Accordion untuk KANTONG PK -->
                        <div class="accordion" id="accordionInfraPK">
                            @forelse ($infra_tasks_pk->groupBy('nama_kantong') as $nama_kantong => $tasksInKantong)
                                @php
                                    // [DIUBAH] Filter placeholder task dari grup ploting
                                    $plotingsInKantong = $tasksInKantong
                                        ->where('task', '!=', 'K_PLACEHOLDER')
                                        ->groupBy('nama_gate');
                                    $totalKantongTasks = 0;
                                    $doneKantongTasks = 0;

                                    foreach ($plotingsInKantong as $nama_ploting => $gateTasks) {
                                        $tasksMap = $gateTasks->keyBy('task');
                                        $currentPlotingUtpTasks = $utpTasksInPloting[$nama_ploting] ?? collect();

                                        // [BARU] Cari task kustom
                                        $customTasks = $tasksMap->filter(function ($task, $taskName) use (
                                            $allStaticTasks,
                                        ) {
                                            return !in_array($taskName, $allStaticTasks) &&
                                                !\Illuminate\Support\Str::startsWith($taskName, 'UTP');
                                        });

                                        // 1. Hitung Task Statis (non-UTP)
                                        foreach ($staticPenarikanTasks as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                        // 2. Hitung Task Pulau
                                        foreach ($staticPulauTasks as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }

                                        // 3. Hitung Task UTP Dinamis
                                        foreach ($currentPlotingUtpTasks as $utpTask) {
                                            $totalKantongTasks++;
                                            if (in_array($utpTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }

                                        // 4. [BARU] Hitung Task Kustom
                                        foreach ($customTasks as $customTask) {
                                            $totalKantongTasks++;
                                            if (in_array($customTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                    }
                                    $kantongProgress =
                                        $totalKantongTasks > 0 ? ($doneKantongTasks / $totalKantongTasks) * 100 : 0;

                                    // Buat ID unik untuk accordion
                                    $kantongSlugInfra = Str::slug($nama_kantong) . '-infra-pk';
                                @endphp
                                <div class="location-group-card accordion-item">
                                    <h2 class="location-group-header accordion-header"
                                        id="header-{{ $kantongSlugInfra }}">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse-{{ $kantongSlugInfra }}"
                                            aria-expanded="false" aria-controls="collapse-{{ $kantongSlugInfra }}">

                                            <div class="button-content-wrapper">
                                                <div>
                                                    <h5>{{ $nama_kantong }}</h5>
                                                    <span class_location="asset-count">{{ $plotingsInKantong->count() }}
                                                        Akses</span>
                                                </div>

                                                <div class="flex-grow-1 d-flex align-items-center gap-2"
                                                    style="min-width: 200px;">
                                                    <div class="progress" style="height: 10px; flex-grow: 1;">
                                                        <div class="progress-bar bg-primary" role="progressbar"
                                                            style="width: {{ $kantongProgress }}%;"
                                                            aria-valuenow="{{ $kantongProgress }}" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="fw-bold small">{{ round($kantongProgress) }}%</span>
                                                </div>

                                                @if ($isAuthorized)
                                                    <div class="d-flex align-items-center gap-2 ms-2">
                                                        <a href="#"
                                                            class="btn btn-warning btn-sm py-0 px-2 d-flex align-items-center"
                                                            style="height: 30px;" data-bs-toggle="modal"
                                                            data-bs-target="#EditGroupModal"
                                                            data-group-name="{{ $nama_kantong }}" data-group-type="PK"
                                                            onclick="event.stopPropagation();">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>

                                                        <a href="#"
                                                            class="btn btn-danger btn-sm py-0 px-2 d-flex align-items-center"
                                                            style="height: 30px;" data-bs-toggle="modal"
                                                            data-bs-target="#DeleteGroupModal"
                                                            data-group-name="{{ $nama_kantong }}" data-group-type="PK"
                                                            onclick="event.stopPropagation();">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ $kantongSlugInfra }}" class="accordion-collapse collapse"
                                        aria-labelledby="header-{{ $kantongSlugInfra }}"
                                        data-bs-parent="#accordionInfraPK">
                                        <div class="location-group-body">
                                            @foreach ($plotingsInKantong as $nama_ploting => $tasks)
                                                @php
                                                    // ==========================================================
                                                    // [PERBAIKAN LOGIKA PROGRESS DAN DATA MODAL] - (Salinan untuk PK)
                                                    // ==========================================================
                                                    $tasksMap = $tasks->keyBy('task');
                                                    $currentPlotingUtpTasks =
                                                        $utpTasksInPloting[$nama_ploting] ?? collect();

                                                    // [BARU] Tentukan task kustom
                                                    $customTasks = $tasksMap->filter(function ($task, $taskName) use (
                                                        $allStaticTasks,
                                                    ) {
                                                        return !in_array($taskName, $allStaticTasks) &&
                                                            !\Illuminate\Support\Str::startsWith($taskName, 'UTP') &&
                                                            $taskName !== 'K_PLACEHOLDER';
                                                    });

                                                    // [BARU] Hitung total task dinamis
                                                    $totalTaskCountPerPlotingDynamic =
                                                        count($staticPenarikanTasks) +
                                                        count($staticPulauTasks) +
                                                        $currentPlotingUtpTasks->count() +
                                                        $customTasks->count();

                                                    $doneTasks = 0;
                                                    $plotingTasksData = [
                                                        'Penarikan / Piping Kabel' => [],
                                                        'Pembuatan Pulau Pos' => [],
                                                    ];
                                                    // [BARU] Siapkan grup kustom jika ada
                                                    if ($customTasks->isNotEmpty()) {
                                                        $plotingTasksData['Task Kustom'] = [];
                                                    }
                                                    $plotingTasksDataOnly = [];

                                                    // Kelompokkan task untuk modal detail
                                                    // 1. Task Penarikan Kabel Statis (FO, Power, dll.)
                                                    foreach ($staticPenarikanTasks as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            in_array($currentTask->status, $infraDoneStatus)
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask?->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $plotingTasksData['Penarikan / Piping Kabel'][
                                                            $taskName
                                                        ] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }

                                                    // 2. Task UTP Dinamis
                                                    $utpTasksForModal = [];
                                                    foreach ($currentPlotingUtpTasks as $utpTask) {
                                                        if (in_array($utpTask->status, $infraDoneStatus)) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $utpTask->id_task,
                                                            'status' => $utpTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $utpTask->executor ?? '',
                                                            'notes' => $utpTask->notes ?? '',
                                                            'outstanding' => $utpTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $utpTask->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $utpTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $utpTasksForModal[$utpTask->task] = $data;
                                                        $plotingTasksDataOnly[$utpTask->task] = $data;
                                                    }
                                                    // Masukkan data UTP dinamis ke dalam task group 'Penarikan / Piping Kabel' dengan key 'UTP'
                                                    $plotingTasksData['Penarikan / Piping Kabel'][
                                                        'UTP'
                                                    ] = $utpTasksForModal;

                                                    // 3. Task Pembuatan Pulau Pos
                                                    foreach ($staticPulauTasks as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            in_array($currentTask->status, $infraDoneStatus)
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask?->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $plotingTasksData['Pembuatan Pulau Pos'][$taskName] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }

                                                    // 4. [BARU] Task Kustom
                                                    $customTasksForModal = [];
                                                    foreach ($customTasks as $taskName => $task) {
                                                        if (in_array($task->status, $infraDoneStatus)) {
                                                            $doneTasks++; // [BARU] Hitung progress
                                                        }
                                                        $data = [
                                                            'id_task' => $task->id_task ?? null,
                                                            'status' => $task->status ?? 'Belum Dikerjakan',
                                                            'executor' => $task->executor ?? '',
                                                            'notes' => $task->notes ?? '',
                                                            'outstanding' => $task->outstanding ?? '',
                                                            'bukti_pekerjaan' => $task->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' . $task->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $customTasksForModal[$taskName] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }
                                                    if (!empty($customTasksForModal)) {
                                                        $plotingTasksData['Task Kustom'] = $customTasksForModal;
                                                    }
                                                    // ==========================================================
                                                    // [AKHIR PERBAIKAN]
                                                    // ==========================================================

                                                    $plotingProgress =
                                                        $totalTaskCountPerPlotingDynamic > 0
                                                            ? ($doneTasks / $totalTaskCountPerPlotingDynamic) * 100
                                                            : 0;
                                                @endphp
                                                <div class="asset-card">
                                                    <div class="asset-card-body">
                                                        <h6 class="asset-card-title">{{ $nama_ploting }}</h6>
                                                        {{-- <p class="asset-card-info">
                                                            Catatan: ...
                                                        </p> --}}
                                                        <div class="asset-card-progress">
                                                            <div class="progress-info">
                                                                <span>Progress</span>
                                                                <span>{{ $doneTasks }}/{{ $totalTaskCountPerPlotingDynamic }}</span>
                                                            </div>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-primary" role="progressbar"
                                                                    style="width: {{ $plotingProgress }}%;"
                                                                    aria-valuenow="{{ $plotingProgress }}"
                                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="asset-card-footer">
                                                        {{-- [PERUBAHAN] Tombol dinamis berdasarkan $isAuthorized --}}
                                                        @if ($isAuthorized || $isOpertaionAndIT)
                                                            <button type="button" class="btn btn-primary btn-sm w-100"
                                                                data-bs-toggle="modal" data-bs-target="#InfraDetailModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                data-tasks-json="{{ json_encode($plotingTasksData) }}">
                                                                Update Status
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-outline-secondary btn-sm w-100"
                                                                data-bs-toggle="modal" data-bs-target="#InfraDetailModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                data-tasks-json="{{ json_encode($plotingTasksData) }}">
                                                                Lihat Detail
                                                            </button>
                                                        @endif

                                                        @if ($isAuthorized)
                                                            <button type="button" class="btn btn-outline-warning btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#EditPlotingInfoModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                title="Edit Ploting">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#DeletePlotingModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                title="Hapus Ploting">
                                                                <i class="bi bi-trash-fill"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    Belum ada data tugas untuk Pengerjaan Infra Office.

                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div class="tab-pane fade" id="infra-office" role="tabpanel" aria-labelledby="infra-office-tab">
                        <!-- Layout Accordion untuk KANTONG OFFICE -->
                        <div class="accordion" id="accordionInfraOffice">
                            @forelse ($infra_tasks_office->groupBy('nama_kantong') as $nama_kantong => $tasksInKantong)
                                @php
                                    // Filter placeholder task dari grup ploting
                                    $plotingsInKantong = $tasksInKantong
                                        ->where('task', '!=', 'K_PLACEHOLDER')
                                        ->groupBy('nama_gate');
                                    $totalKantongTasks = 0;
                                    $doneKantongTasks = 0;

                                    foreach ($plotingsInKantong as $nama_ploting => $gateTasks) {
                                        $tasksMap = $gateTasks->keyBy('task');
                                        $currentPlotingUtpTasks = $utpTasksInPloting[$nama_ploting] ?? collect();

                                        // Cari task kustom
                                        $customTasks = $tasksMap->filter(function ($task, $taskName) use (
                                            $allStaticTasks,
                                        ) {
                                            return !in_array($taskName, $allStaticTasks) &&
                                                !\Illuminate\Support\Str::startsWith($taskName, 'UTP');
                                        });

                                        // 1. Hitung Task Statis (non-UTP)
                                        foreach ($staticPenarikanTasks as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                        // 2. Hitung Task Pulau
                                        foreach ($staticPulauTasks as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if ($currentTask && in_array($currentTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }

                                        // 3. Hitung Task UTP Dinamis
                                        foreach ($currentPlotingUtpTasks as $utpTask) {
                                            $totalKantongTasks++;
                                            if (in_array($utpTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }

                                        // 4. Hitung Task Kustom
                                        foreach ($customTasks as $customTask) {
                                            $totalKantongTasks++;
                                            if (in_array($customTask->status, $infraDoneStatus)) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                    }
                                    $kantongProgress =
                                        $totalKantongTasks > 0 ? ($doneKantongTasks / $totalKantongTasks) * 100 : 0;

                                    // Buat ID unik untuk accordion
                                    $kantongSlugInfra = Str::slug($nama_kantong) . '-infra-office';
                                @endphp
                                <div class="location-group-card accordion-item">
                                    <h2 class="location-group-header accordion-header"
                                        id="header-{{ $kantongSlugInfra }}">
                                        <button class="accordion-button collapsed" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapse-{{ $kantongSlugInfra }}"
                                            aria-expanded="false" aria-controls="collapse-{{ $kantongSlugInfra }}">

                                            <div class="button-content-wrapper">
                                                <div>
                                                    <h5>{{ $nama_kantong }}</h5>
                                                    <span class_location="asset-count">{{ $plotingsInKantong->count() }}
                                                        Akses</span>
                                                </div>

                                                <div class="flex-grow-1 d-flex align-items-center gap-2"
                                                    style="min-width: 200px;">
                                                    <div class="progress" style="height: 10px; flex-grow: 1;">
                                                        <div class="progress-bar bg-primary" role="progressbar"
                                                            style="width: {{ $kantongProgress }}%;"
                                                            aria-valuenow="{{ $kantongProgress }}" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="fw-bold small">{{ round($kantongProgress) }}%</span>
                                                </div>

                                                @if ($isAuthorized)
                                                    <div class="d-flex align-items-center gap-2 ms-2">
                                                        <a href="#"
                                                            class="btn btn-warning btn-sm py-0 px-2 d-flex align-items-center"
                                                            style="height: 30px;" data-bs-toggle="modal"
                                                            data-bs-target="#EditGroupModal"
                                                            data-group-name="{{ $nama_kantong }}"
                                                            data-group-type="OFFICE" onclick="event.stopPropagation();">
                                                            <i class="bi bi-pencil-square"></i>
                                                        </a>

                                                        <a href="#"
                                                            class="btn btn-danger btn-sm py-0 px-2 d-flex align-items-center"
                                                            style="height: 30px;" data-bs-toggle="modal"
                                                            data-bs-target="#DeleteGroupModal"
                                                            data-group-name="{{ $nama_kantong }}"
                                                            data-group-type="OFFICE" onclick="event.stopPropagation();">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ $kantongSlugInfra }}" class="accordion-collapse collapse"
                                        aria-labelledby="header-{{ $kantongSlugInfra }}"
                                        data-bs-parent="#accordionInfraOffice">
                                        <div class="location-group-body">
                                            @foreach ($plotingsInKantong as $nama_ploting => $tasks)
                                                @php
                                                    // ==========================================================
                                                    // [PERBAIKAN LOGIKA PROGRESS DAN DATA MODAL] - (Salinan untuk Office)
                                                    // ==========================================================
                                                    $tasksMap = $tasks->keyBy('task');
                                                    $currentPlotingUtpTasks =
                                                        $utpTasksInPloting[$nama_ploting] ?? collect();

                                                    // Tentukan task kustom
                                                    $customTasks = $tasksMap->filter(function ($task, $taskName) use (
                                                        $allStaticTasks,
                                                    ) {
                                                        return !in_array($taskName, $allStaticTasks) &&
                                                            !\Illuminate\Support\Str::startsWith($taskName, 'UTP') &&
                                                            $taskName !== 'K_PLACEHOLDER';
                                                    });

                                                    // Hitung total task dinamis
                                                    $totalTaskCountPerPlotingDynamic =
                                                        count($staticPenarikanTasks) +
                                                        count($staticPulauTasks) +
                                                        $currentPlotingUtpTasks->count() +
                                                        $customTasks->count();

                                                    $doneTasks = 0;
                                                    $plotingTasksData = [
                                                        'Penarikan / Piping Kabel' => [],
                                                        'Pembuatan Pulau Pos' => [],
                                                    ];
                                                    // Siapkan grup kustom jika ada
                                                    if ($customTasks->isNotEmpty()) {
                                                        $plotingTasksData['Task Kustom'] = [];
                                                    }
                                                    $plotingTasksDataOnly = [];

                                                    // Kelompokkan task untuk modal detail
                                                    // 1. Task Penarikan Kabel Statis (FO, Power, dll.)
                                                    foreach ($staticPenarikanTasks as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            in_array($currentTask->status, $infraDoneStatus)
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask?->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $plotingTasksData['Penarikan / Piping Kabel'][
                                                            $taskName
                                                        ] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }

                                                    // 2. Task UTP Dinamis
                                                    $utpTasksForModal = [];
                                                    foreach ($currentPlotingUtpTasks as $utpTask) {
                                                        if (in_array($utpTask->status, $infraDoneStatus)) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $utpTask->id_task,
                                                            'status' => $utpTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $utpTask->executor ?? '',
                                                            'notes' => $utpTask->notes ?? '',
                                                            'outstanding' => $utpTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $utpTask->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $utpTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $utpTasksForModal[$utpTask->task] = $data;
                                                        $plotingTasksDataOnly[$utpTask->task] = $data;
                                                    }
                                                    // Masukkan data UTP dinamis ke dalam task group 'Penarikan / Piping Kabel' dengan key 'UTP'
                                                    $plotingTasksData['Penarikan / Piping Kabel'][
                                                        'UTP'
                                                    ] = $utpTasksForModal;

                                                    // 3. Task Pembuatan Pulau Pos
                                                    foreach ($staticPulauTasks as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            in_array($currentTask->status, $infraDoneStatus)
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        $data = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Dikerjakan',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask?->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $plotingTasksData['Pembuatan Pulau Pos'][$taskName] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }

                                                    // 4. Task Kustom
                                                    $customTasksForModal = [];
                                                    foreach ($customTasks as $taskName => $task) {
                                                        if (in_array($task->status, $infraDoneStatus)) {
                                                            $doneTasks++; // Hitung progress
                                                        }
                                                        $data = [
                                                            'id_task' => $task->id_task ?? null,
                                                            'status' => $task->status ?? 'Belum Dikerjakan',
                                                            'executor' => $task->executor ?? '',
                                                            'notes' => $task->notes ?? '',
                                                            'outstanding' => $task->outstanding ?? '',
                                                            'bukti_pekerjaan' => $task->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' . $task->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                        $customTasksForModal[$taskName] = $data;
                                                        $plotingTasksDataOnly[$taskName] = $data;
                                                    }
                                                    if (!empty($customTasksForModal)) {
                                                        $plotingTasksData['Task Kustom'] = $customTasksForModal;
                                                    }
                                                    // ==========================================================
                                                    // [AKHIR PERBAIKAN]
                                                    // ==========================================================
                                                    $plotingProgress =
                                                        $totalTaskCountPerPlotingDynamic > 0
                                                            ? ($doneTasks / $totalTaskCountPerPlotingDynamic) * 100
                                                            : 0;
                                                @endphp
                                                <div class="asset-card">
                                                    <div class="asset-card-body">
                                                        <h6 class="asset-card-title">{{ $nama_ploting }}</h6>
                                                        {{-- <p class="asset-card-info">
                                                            Catatan: ...
                                                        </p> --}}
                                                        <div class="asset-card-progress">
                                                            <div class="progress-info">
                                                                <span>Progress</span>
                                                                <span>{{ $doneTasks }}/{{ $totalTaskCountPerPlotingDynamic }}</span>
                                                            </div>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-primary" role="progressbar"
                                                                    style="width: {{ $plotingProgress }}%;"
                                                                    aria-valuenow="{{ $plotingProgress }}"
                                                                    aria-valuemin="0" aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="asset-card-footer">
                                                        {{-- Tombol dinamis berdasarkan $isAuthorized --}}
                                                        @if ($isAuthorized || $isOpertaionAndIT)
                                                            <button type="button" class="btn btn-primary btn-sm w-100"
                                                                data-bs-toggle="modal" data-bs-target="#InfraDetailModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                data-tasks-json="{{ json_encode($plotingTasksData) }}">
                                                                Update Status
                                                            </button>
                                                        @else
                                                            <button type="button"
                                                                class="btn btn-outline-secondary btn-sm w-100"
                                                                data-bs-toggle="modal" data-bs-target="#InfraDetailModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                data-tasks-json="{{ json_encode($plotingTasksData) }}">
                                                                Lihat Detail
                                                            </button>
                                                        @endif

                                                        @if ($isAuthorized)
                                                            <button type="button" class="btn btn-outline-warning btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#EditPlotingInfoModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                data-nama-kantong="{{ $nama_kantong }}"
                                                                title="Edit Ploting">
                                                                <i class="bi bi-pencil-square"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#DeletePlotingModal"
                                                                data-nama-ploting="{{ $nama_ploting }}"
                                                                title="Hapus Ploting">
                                                                <i class="bi bi-trash-fill"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4">
                                    Belum ada data tugas untuk Pengerjaan Infra Office.

                                </div>
                            @endforelse
                        </div>
                    </div>

                    @include('tab.tab-panel', [
                        'panel_groups' => $panel_groups,
                        'panel_child_tasks' => $panel_child_tasks,
                        'infraDoneStatus' => $infraDoneStatus,
                        'isAuthorized' => $isAuthorized,
                        'isOpertaionAndIT' => $isOpertaionAndIT,
                        'project_code' => $project_code,
                    ])
                    @include('tab.tab-backbone', [
                        'backbone_groups' => $backbone_groups,
                        'backbone_child_tasks' => $backbone_child_tasks,
                        'infraDoneStatus' => $infraDoneStatus,
                        'isAuthorized' => $isAuthorized,
                        'isOpertaionAndIT' => $isOpertaionAndIT,
                        'project_code' => $project_code,
                    ])
                    @include('tab.tab-aspal', [
                        'aspal_groups' => $aspal_groups,
                        'aspal_child_tasks' => $aspal_child_tasks,
                        'infraDoneStatus' => $infraDoneStatus,
                        'isAuthorized' => $isAuthorized,
                        'isOpertaionAndIT' => $isOpertaionAndIT,
                        'project_code' => $project_code,
                    ])
                    @include('tab.tab-bongkarexisting', [
                        'bongkarexisting_groups' => $bongkarexisting_groups,
                        'bongkarexisting_child_tasks' => $bongkarexisting_child_tasks,
                        'infraDoneStatus' => $infraDoneStatus,
                        'isAuthorized' => $isAuthorized,
                        'isOpertaionAndIT' => $isOpertaionAndIT,
                        'project_code' => $project_code,
                    ])


                    @if ($existing_groups->isNotEmpty())
                        <div class="tab-pane fade" id="infra-existing" role="tabpanel"
                            aria-labelledby="infra-existing-tab">
                            <div class="location-group-body">
                                @foreach ($existing_groups as $group)
                                    @php
                                        $group_name = $group->nama_gate;
                                        // Buat ID Modal yang unik untuk setiap grup
                                        $modal_id =
                                            'addExistingTaskModal_' . Str::slug($group_name) . '_' . $loop->index;

                                        // Ambil semua sub-task yang terkait
                                        $child_tasks = $existing_tasks_all
                                            ->where('nama_gate', $group_name)
                                            ->where('task', '!=', null);

                                        // Hitung progress
                                        $total_child_tasks = $child_tasks->count();
                                        $done_child_tasks = $child_tasks->whereIn('status', $infraDoneStatus)->count();
                                        $groupProgress =
                                            $total_child_tasks > 0 ? ($done_child_tasks / $total_child_tasks) * 100 : 0;
                                    @endphp
                                    <div class="asset-card">
                                        <div class="asset-card-body">
                                            <h6 class="asset-card-title">{{ $group_name }}</h6>

                                            <!-- Progress Bar untuk grup -->
                                            <div class="asset-card-progress">
                                                <div class="progress-info">
                                                    <span>Progress</span>
                                                    <span>{{ $done_child_tasks }}/{{ $total_child_tasks }}</span>
                                                </div>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar bg-primary" role="progressbar"
                                                        style="width: {{ $groupProgress }}%;"
                                                        aria-valuenow="{{ $groupProgress }}" aria-valuemin="0"
                                                        aria-valuemax="100"></div>
                                                </div>
                                            </div>

                                            <!-- Daftar Sub-Task -->
                                            <div class="mt-3"
                                                style="max-height: 250px; overflow-y: auto; border: 1px solid #eee; border-radius: 0.25rem;">
                                                @forelse ($child_tasks as $task)
                                                    <div class="existing-task-item"
                                                        style="display: flex; justify-content: space-between; align-items: center; padding: 0.5rem 0.75rem; border-bottom: 1px solid #f0f0f0;">
                                                        <span
                                                            style="font-size: 0.9rem; font-weight: 500;">{{ $task->task }}</span>

                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="existing-task-status">
                                                                <span class="badge {{ getBadgeClass($task->status) }}">
                                                                    {{ $task->status }}
                                                                </span>
                                                            </span>

                                                            @php
                                                                // LOGIKA SEDERHANA:
                                                                // Jika Authorized -> Tombol "Update" (Biru)
                                                                // Jika BUKAN Authorized -> Tombol "Lihat" (Abu-abu Outline)
                                                                $btnText = $isAuthorized ? 'Update' : 'Lihat';
                                                                $btnClass = $isAuthorized
                                                                    ? 'btn-primary'
                                                                    : 'btn-outline-secondary';
                                                            @endphp

                                                            <button class="btn {{ $btnClass }} btn-sm py-0 px-1"
                                                                style="font-size: 0.75rem;" data-bs-toggle="modal"
                                                                data-bs-target="#UpdateTaskModal"
                                                                data-id-task="{{ $task->id_task }}"
                                                                data-task="{{ $task->task }}"
                                                                data-nama-gate="{{ $task->nama_gate }}"
                                                                data-status="{{ $task->status }}"
                                                                data-executor="{{ $task->executor }}"
                                                                data-notes="{{ $task->notes }}"
                                                                data-outstanding="{{ $task->outstanding }}"
                                                                data-bukti-pekerjaan="{{ $task->bukti_pekerjaan ? asset('storage/bukti_pekerjaan/' . $task->bukti_pekerjaan) : '' }}">
                                                                {{ $btnText }}
                                                            </button>

                                                            @if ($isAuthorized)
                                                                <button type="button"
                                                                    class="btn btn-danger btn-sm py-0 px-1"
                                                                    style="font-size: 0.75rem;" data-bs-toggle="modal"
                                                                    data-bs-target="#DeleteExistingTaskModal"
                                                                    data-id-task="{{ $task->id_task }}"
                                                                    data-task-name="{{ $task->task }}"
                                                                    title="Hapus task ini">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            @endif
                                                        </div>
                                                    </div>
                                                @empty
                                                    <div class="existing-task-item text-muted"
                                                        style="padding: 0.5rem 0.75rem;">
                                                        Belum ada task.
                                                    </div>
                                                @endforelse
                                            </div>
                                        </div>
                                        <div class="asset-card-footer">
                                            @if ($isAuthorized || $isOpertaionAndIT)
                                                <!-- Tombol ini sekarang menargetkan ID Modal yang UNIK -->
                                                <button type="button" class="btn btn-primary btn-sm w-100"
                                                    data-bs-toggle="modal" data-bs-target="#{{ $modal_id }}">
                                                    <i class="bi bi-plus-circle me-1"></i> Tambah Task
                                                </button>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Modal "Tambah Task" sekarang ada DI DALAM LOOP -->
                                    <div class="modal fade" id="{{ $modal_id }}" tabindex="-1"
                                        aria-labelledby="{{ $modal_id }}_label" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <!-- Judul modal sekarang STATIS menggunakan $group_name -->
                                                    <h5 class="modal-title" id="{{ $modal_id }}_label">Tambah
                                                        Task
                                                        ke: {{ $group_name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <form
                                                    action="{{ route('project.infra.store_task', ['project_code' => $project_code]) }}"
                                                    method="POST">
                                                    @csrf
                                                    <div class="modal-body">
                                                        <!-- Nilai 'nama_gate' diisi langsung dari $group_name -->
                                                        <input type="hidden" name="nama_gate"
                                                            value="{{ $group_name }}">

                                                        <div class="mb-3">
                                                            <label for="add_existing_task_name_{{ $loop->index }}"
                                                                class="form-label">Nama Task Baru</label>
                                                            <input type="text" class="form-control"
                                                                id="add_existing_task_name_{{ $loop->index }}"
                                                                name="task_name" placeholder="e.g., Pengecatan ulang"
                                                                required>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="bi bi-floppy-fill me-1"></i> Simpan Task
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div> <!-- End Tab Content -->
            </div>
        </div>
        <br>


        {{-- =============================================================================== --}}
        {{-- =============================================================================== --}}
        {{-- MODALS SECTION --}}
        {{-- =============================================================================== --}}
        {{-- =============================================================================== --}}

        {{-- [BARU] Modal Tambah UTP Task --}}
        <div class="modal fade" id="AddUtpTaskModal" tabindex="-1" aria-labelledby="AddUtpTaskModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="AddUtpTaskModalLabel">Tambah Task UTP Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    {{-- Action ini akan dihandle oleh controller untuk membuat task baru --}}
                    <form id="addUtpTaskForm" method="POST"
                        action="{{ route('tasks.v2.infra.storeUtp', ['project_code' => $project_code]) }}">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="nama_ploting" id="add_utp_nama_ploting">
                            <input type="hidden" name="nama_kantong" id="add_utp_nama_kantong">


                            {{-- [DIUBAH] Menggunakan input teks untuk penamaan bebas (teks dan angka) --}}
                            <div class="mb-3">
                                <label for="utp_name_input" class="form-label">Nama Task UTP </label>
                                <input type="text" class="form-control" id="utp_name_input" name="utp_name"
                                    placeholder="e.g., UTP-A, UTP-Pos2" required>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-plus-circle-fill me-1"></i> Create Task UTP
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        {{-- Modal Hapus --}}
        <div class="modal fade" id="DeleteExistingTaskModal" tabindex="-1"
            aria-labelledby="DeleteExistingTaskModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="DeleteExistingTaskModalLabel">Konfirmasi Hapus Task</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="deleteExistingTaskForm" method="POST" action="{{ route('tasks.v2.destroy') }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <input type="hidden" name="id_task" id="delete_existing_task_id">
                            <p>Apakah Anda yakin ingin menghapus task <strong id="taskNameToDelete"></strong>?.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!-- =============================================================================== -->
        <!-- [BARU] Modal Tambah Kantong Infra -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="AddKantongInfraModal" tabindex="-1" aria-labelledby="AddKantongInfraModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="AddKantongInfraModalLabel">Tambah Kantong Infra Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('tasks.v2.infra.storeKantong', ['project_code' => $project_code]) }}"
                        method="POST">
                        @csrf
                        <div class="modal-body">
                            {{-- Tampilkan date picker hanya jika ini adalah pembuatan pertama kali --}}
                            @if ($infra_tasks->isEmpty())
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Timeline Infra</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-calendar-start"></i></span>
                                        <input type="text" name="start_date" class="form-control datepicker-timeline"
                                            placeholder="Start Date" required>
                                        <span class="input-group-text">s/d</span>
                                        <span class="input-group-text"><i class="bi bi-calendar-end"></i></span>
                                        <input type="text" name="end_date" class="form-control datepicker-timeline"
                                            placeholder="End Date" required>
                                    </div>
                                </div>
                                <hr>
                            @endif

                            <!-- [PERUBAHAN] Tambah field Tipe Kantong -->
                            <div class="mb-3">
                                <label for="modal_infra_tipe_kantong" class="form-label">Tipe Kantong</label>
                                <select class="form-select" id="modal_infra_tipe_kantong" name="tipe_kantong_infra"
                                    required>
                                    <option value="" disabled selected>-- Pilih Tipe --</option>
                                    <option value="PM">PM</option>
                                    <option value="PK">PK</option>
                                    <option value="OFFICE">Office</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="modal_infra_nama_kantong_baru" class="form-label">Nama Kantong</label>
                                <input type="text" class="form-control" id="modal_infra_nama_kantong_baru"
                                    name="nama_kantong" placeholder="Gate A" required>
                                <!-- [DIHAPUS] Helper text yang tidak efektif dihapus -->
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-floppy-fill me-1"></i> Simpan Kantong
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- =============================================================================== -->
        <!-- [DIUBAH] Modal Tambah Akses Infra -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="AddPlotingInfraModal" tabindex="-1" aria-labelledby="AddPlotingInfraModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="AddPlotingInfraModalLabel">Tambah Akses Infra Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('tasks.v2.infra.store', ['project_code' => $project_code]) }}"
                        method="POST">
                        @csrf
                        <div class="modal-body">
                            {{-- Form timeline dihapus dari sini --}}

                            <div class="mb-3">
                                <label for="modal_infra_select_kantong" class="form-label">Pilih Kantong</label>
                                <select class="form-select" id="modal_infra_select_kantong" name="nama_kantong" required>
                                    <option value="" disabled selected>-- Pilih Kantong --</option>
                                    @php
                                        // Ambil semua nama kantong unik
                                        $kantongList = $infra_tasks->pluck('nama_kantong')->unique();
                                    @endphp
                                    @foreach ($kantongList as $kantong)
                                        <option value="{{ $kantong }}">{{ $kantong }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="modal_infra_nama_ploting" class="form-label">Nama Akses</label>
                                <input type="text" class="form-control" id="modal_infra_nama_ploting"
                                    name="nama_ploting" placeholder="e.g., PM Motor" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-floppy-fill me-1"></i> Simpan & Buat Tasks
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- =============================================================================== -->
        <!-- [BARU] Modal Detail Ploting Infra -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="InfraDetailModal" tabindex="-1" aria-labelledby="InfraDetailModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="InfraDetailModalLabel">Detail Ploting: </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Detail Info Card -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Detail Info</h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Nama Akses:</strong>
                                        <span id="detail_modal_nama_ploting" class="text-muted"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Nama Kantong:</strong>
                                        <span id="detail_modal_nama_kantong" class="text-muted"></span>
                                    </div>
                                </div>
                                @if ($isAuthorized)
                                    <hr>
                                    <button type="button" class="btn btn-outline-warning btn-sm"
                                        id="detail_modal_edit_ploting_btn" data-bs-toggle="modal"
                                        data-bs-target="#EditPlotingInfoModal">
                                        <i class="bi bi-pencil-square me-1"></i> Edit Info Ploting
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Status Pengerjaan Card -->
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Status Pengerjaan</h6>
                            </div>
                            <div class="card-body p-2">
                                <div id="detail_modal_component_list" class="px-2">
                                    <!-- Daftar komponen akan di-generate oleh JavaScript di sini -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        @if ($isAuthorized)
                            <!-- [BARU] Tombol Tambah Task Kustom -->
                            <button type="button" class="btn btn-outline-success me-auto"
                                id="detail_modal_add_custom_task_btn" data-bs-toggle="modal"
                                data-bs-target="#AddCustomInfraTaskModal" data-nama-ploting="" data-nama-kantong="">
                                <i class="bi bi-plus-circle-dotted me-1"></i> Create New Task
                            </button>
                        @endif
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal custom task --}}
        <div class="modal fade" id="AddCustomInfraTaskModal" tabindex="-1"
            aria-labelledby="AddCustomInfraTaskModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="AddCustomInfraTaskModalLabel">Tambah Task Kustom Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    {{-- Form ini akan mengirim ke route yang dibuat di TaskV2Controller --}}
                    <form id="addCustomInfraTaskForm" method="POST"
                        action="{{ route('tasks.v2.store.custom_infra', ['project_code' => $project_code]) }}">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="nama_ploting" id="add_custom_nama_ploting">
                            <input type="hidden" name="nama_kantong" id="add_custom_nama_kantong">

                            <p>Menambahkan task baru ke ploting <strong id="custom_ploting_display"></strong>.</p>

                            <div class="mb-3">
                                <label for="custom_task_name_input" class="form-label">Nama Task Kustom</label>
                                <input type="text" class="form-control" id="custom_task_name_input" name="task_name"
                                    placeholder="e.g., Pasang CCTV Tambahan" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-plus-circle-fill me-1"></i> Simpan Task Kustom
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="EditGroupModal" tabindex="-1" aria-labelledby="EditGroupModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="EditGroupModalLabel">Edit Nama Group</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="editGroupForm" method="POST"
                        action="{{ route('project.infra.update_group_name', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="old_group_name" id="edit_old_group_name">
                            <input type="hidden" name="group_type" id="edit_group_type">

                            <div class="mb-3">
                                <label for="edit_new_group_name" class="form-label">Nama Group Baru</label>
                                <input type="text" class="form-control" id="edit_new_group_name"
                                    name="new_group_name" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="DeleteGroupModal" tabindex="-1" aria-labelledby="DeleteGroupModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="DeleteGroupModalLabel">Konfirmasi Hapus Group</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="deleteGroupForm" method="POST"
                        action="{{ route('project.infra.destroy_group', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <input type="hidden" name="group_name" id="delete_group_name">
                            <input type="hidden" name="group_type" id="delete_group_type">
                            <p>Apakah Anda yakin ingin menghapus group <strong id="groupNameToDelete"></strong>? Ini akan
                                menghapus group dan SEMUA task di dalamnya.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- =============================================================================== -->
        <!-- [BARU] Modal Edit Info Ploting Infra -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="EditPlotingInfoModal" tabindex="-1" aria-labelledby="EditPlotingInfoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="EditPlotingInfoModalLabel">Edit Informasi Ploting</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST"
                        action="{{ route('tasks.v2.infra.update', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="old_nama_ploting" id="edit_ploting_old_nama_ploting">
                            <input type="hidden" name="nama_kantong" id="edit_ploting_nama_kantong">
                            <div class="mb-3">
                                <label for="edit_ploting_nama_ploting" class="form-label">Nama Akses</label>
                                <input type="text" class="form-control" id="edit_ploting_nama_ploting"
                                    name="nama_ploting" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- =============================================================================== -->
        <!-- [BARU] Modal Delete Ploting Infra -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="DeletePlotingModal" tabindex="-1" aria-labelledby="DeletePlotingModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="DeletePlotingModalLabel">Konfirmasi Hapus Ploting</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="deletePlotingForm" method="POST"
                        action="{{ route('tasks.v2.infra.destroy', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <input type="hidden" name="nama_ploting" id="delete_ploting_nama_ploting">
                            <p>Apakah Anda yakin ingin menghapus seluruh baris untuk ploting <strong
                                    id="plotingNameToDelete"></strong>? Tindakan ini akan menghapus semua task terkait
                                dan
                                tidak dapat dibatalkan.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- =============================================================================== -->
        <!-- [BARU] Modal Update Task (Sama seperti locationpage, tapi disalin ke sini) -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="UpdateTaskModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateTaskModalTitle">Update Task Progress</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('tasks.v2.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="id_task" id="modal_id_task">

                            <div class="mb-3">
                                <label class="form-label">Nama Akses:</label>
                                <input type="text" class="form-control" id="modal_nama_gate" name="nama_gate"
                                    readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Task:</label>
                                <input type="text" class="form-control" id="modal_task" name="task" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="modal_status" class="form-label">Status:</label>
                                <select class="form-select" name="status" id="modal_status">
                                    @foreach ($infraStatusList as $status)
                                        <option value="{{ $status }}">{{ $status }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="modal_executor" class="form-label">Executor:</label>
                                <input type="text" class="form-control" id="modal_executor" name="executor"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label for="modal_notes" class="form-label">Update Notes:</label>
                                <textarea class="form-control" id="modal_notes" name="notes" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="modal_outstanding" class="form-label">Outstanding:</label>
                                <textarea class="form-control" id="modal_outstanding" name="outstanding" rows="3"></textarea>
                            </div>

                            <div class="mb-3" id="upload-bukti-section">
                                <label for="modal_bukti_pekerjaan" class="form-label">Upload Bukti Baru:</label>
                                <input type="file" class="form-control" name="bukti_pekerjaan"
                                    id="modal_bukti_pekerjaan">
                            </div>

                            <div id="view-bukti-container" class_location="mb-3" style="display: none;">
                                <label class="form-label">Bukti Pekerjaan Saat Ini:</label>
                                <div>
                                    <a id="view-bukti-link" href="#" target="_blank"
                                        class="btn btn-info btn-sm">
                                        <i class="bi bi-images me-1"></i> Lihat Bukti
                                    </a>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="submit-task-update-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- [BARU] Modal untuk Edit Timeline Keseluruhan -->
        <div class="modal fade" id="EditTimelineModal" tabindex="-1" aria-labelledby="EditTimelineModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="EditTimelineModalLabel">Edit Timeline</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form id="editTimelineForm" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <p>Anda akan mengubah timeline untuk semua task di <strong
                                    id="timeline_type_display"></strong>.</p>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Timeline Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-start"></i></span>
                                    <input type="text" name="start_date" id="timeline_start_date"
                                        class="form-control datepicker-timeline" placeholder="Start Date" required>
                                    <span class="input-group-text">s/d</span>
                                    <span class="input-group-text"><i class="bi bi-calendar-end"></i></span>
                                    <input type="text" name="end_date" id="timeline_end_date"
                                        class="form-control datepicker-timeline" placeholder="End Date" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- [BARU] Modal untuk Upload HOM PDF -->
        <div class="modal fade" id="HomUploadModal" tabindex="-1" aria-labelledby="HomUploadModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="HomUploadModalLabel">Upload Hand Over Mutasi (HOM) PDF</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{ route('hom.store', ['project_code' => $project_code]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <p>File akan disimpan sebagai <strong>Hom_{{ Str::slug($project_name, '_') }}.pdf</strong> dan
                                dicatat dalam history.</p>
                            <div class="mb-3">
                                <label for="hom_pdf_upload" class="form-label">Pilih file PDF:</label>
                                <input type="file" class="form-control" id="hom_pdf_upload" name="hom_pdf"
                                    accept=".pdf" required>
                                <small class="text-muted">Maks: 20MB, Tipe: .pdf</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-upload me-1"></i> Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- [BARU] Modal untuk History HOM -->
        <div class="modal fade" id="HomHistoryModal" tabindex="-1" aria-labelledby="HomHistoryModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="HomHistoryModalLabel">Riwayat File HOM: {{ $project_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal Upload</th>
                                        <th>Nama File</th>
                                        <th>Diupload Oleh</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="hom_history_table_body">
                                    <!-- Baris riwayat akan dimasukkan di sini oleh JavaScript -->
                                    <tr>
                                        <td colspan="4" class="text-center">Memuat riwayat...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- [BARU] Modal untuk Upload RAB PDF -->
        <div class="modal fade" id="RabUploadModal" tabindex="-1" aria-labelledby="RabUploadModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="RabUploadModalLabel">Upload Rencana Anggaran Biaya (RAB) PDF</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form action="{{ route('rab.store', ['project_code' => $project_code]) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <p>File akan disimpan sebagai <strong>Rab_{{ Str::slug($project_name, '_') }}.pdf</strong> dan
                                dicatat dalam history.</p>
                            <div class="mb-3">
                                <label for="rab_pdf_upload" class="form-label">Pilih file PDF:</label>
                                <input type="file" class="form-control" id="rab_pdf_upload" name="rab_pdf"
                                    accept=".pdf" required>
                                <small class="text-muted">Maks: 20MB, Tipe: .pdf</small>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-upload me-1"></i> Upload
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- [BARU] Modal untuk History RAB -->
        <div class="modal fade" id="RabHistoryModal" tabindex="-1" aria-labelledby="RabHistoryModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="RabHistoryModalLabel">Riwayat File RAB: {{ $project_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal Upload</th>
                                        <th>Nama File</th>
                                        <th>Diupload Oleh</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="rab_history_table_body">
                                    <!-- Baris riwayat akan dimasukkan di sini oleh JavaScript -->
                                    <tr>
                                        <td colspan="4" class="text-center">Memuat riwayat...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="ProjectHistoryModal" tabindex="-1" aria-labelledby="ProjectHistoryModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="ProjectHistoryModalLabel">Riwayat Progress Proyek:
                            {{ $project_name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Executor</th>
                                        <th>Action</th>
                                        <th>Activity</th>
                                        <th>Keterangan</th>
                                        <th>Outstanding</th>
                                    </tr>
                                </thead>
                                <tbody id="project_history_table_body">
                                    <!-- Baris riwayat akan dimasukkan di sini oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        @if ($errors->any())
            <div class="toast-container position-fixed top-0 end-0 p-3">
                @foreach ($errors->all() as $error)
                    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header">
                            <strong class="me-auto">Error</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast"
                                aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            {{ $error }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    @endsection
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Definisikan variabel otorisasi di JavaScript untuk akses mudah
            const isAuthorized = {{ $isAuthorized ? 'true' : 'false' }};
            const isOpertaionAndIT = {{ $isOpertaionAndIT ? 'true' : 'false' }};
            const authUserName = "{{ auth()->check() ? auth()->user()->name : 'Guest' }}";
            const infraStatusList = @json($infraStatusList);
            const projectCode = '{{ $project_code }}';

            // Definisikan status yang dianggap "DONE"
            const infraDoneStatus = [
                'Terpasang',
                'Aktif',
                'Tidak Pakai',
                'Terseting Belum Terpasang',
                'Existing'
            ];

            // Variabel global untuk melacak tombol mana yang sedang di-edit
            let currentUpdateBtn = null;

            // [BARU] Definisikan fungsi global untuk badge class
            const getBadgeClass = (status) => {
                switch (status) {
                    case 'Terpasang':
                        return 'bg-primary';
                    case 'Aktif':
                        return 'bg-success';
                    case 'Belum Aktif':
                        return 'bg-info text-dark';
                    case 'Tidak Pakai':
                        return 'bg-secondary';
                    case 'Belum Dikerjakan':
                        return 'bg-warning text-dark';
                    case 'Terseting Belum Terpasang':
                        return 'bg-info text-dark';
                    case 'Belum Terpasang':
                        return 'bg-warning text-dark';
                    case 'Existing':
                        return 'bg-success';
                    default:
                        return 'bg-dark';
                }
            };

            // Inisialisasi Flatpickr untuk modal timeline
            flatpickr(".datepicker-timeline", {
                dateFormat: "Y-m-d",
            });

            // Inisialisasi Element DOM
            const updateTaskModalEl = document.getElementById('UpdateTaskModal');
            const updateTaskForm = updateTaskModalEl ? updateTaskModalEl.querySelector('form') : null;
            const projectHistoryModalEl = document.getElementById('ProjectHistoryModal');
            const deletePlotingModal = document.getElementById('DeletePlotingModal');
            const editTimelineModal = document.getElementById('EditTimelineModal');
            const infraDetailModal = document.getElementById('InfraDetailModal');
            const editPlotingInfoModal = document.getElementById('EditPlotingInfoModal');
            const deleteExistingTaskModal = document.getElementById('DeleteExistingTaskModal');
            const addUtpTaskModal = document.getElementById('AddUtpTaskModal');
            const addCustomInfraTaskModal = document.getElementById('AddCustomInfraTaskModal');
            const homHistoryModalEl = document.getElementById('HomHistoryModal');
            const viewLatestHomBtn = document.getElementById('viewLatestHomBtn');
            const rabHistoryModalEl = document.getElementById('RabHistoryModal');
            const viewLatestRabBtn = document.getElementById('viewLatestRabBtn');
            const deleteGroupModal = document.getElementById('DeleteGroupModal');

            // ============================================================
            // [FUNGSI BARU] HITUNG ULANG PROGRESS (LIVE UPDATE)
            // ============================================================
            function updateProgressUI() {
                let globalTotal = 0;
                let globalDone = 0;

                // 1. Update Progress per Asset Card (Ploting)
                const assetCards = document.querySelectorAll('.asset-card');

                assetCards.forEach(card => {
                    // Cek apakah card ini menggunakan sistem JSON (PM/PK/Office) atau DOM (Existing)
                    const updateBtn = card.querySelector('button[data-tasks-json]');

                    if (updateBtn) {
                        // --- LOGIKA UNTUK PM, PK, OFFICE, PANEL (YANG PAKAI JSON) ---
                        let tasksData = JSON.parse(updateBtn.getAttribute('data-tasks-json'));
                        let cardTotal = 0;
                        let cardDone = 0;

                        // Helper recursive untuk loop nested object JSON
                        const countTasks = (obj) => {
                            for (let key in obj) {
                                if (obj[key] && typeof obj[key] === 'object' && !obj[key].status) {
                                    // Ini grup (nested), recurse
                                    countTasks(obj[key]);
                                } else if (obj[key] && obj[key].status) {
                                    // Ini task
                                    cardTotal++;
                                    if (infraDoneStatus.includes(obj[key].status)) {
                                        cardDone++;
                                    }
                                }
                            }
                        };
                        countTasks(tasksData);

                        // Update UI Card Progress Bar
                        const percentage = cardTotal > 0 ? (cardDone / cardTotal) * 100 : 0;
                        const progressBar = card.querySelector('.progress-bar');
                        const progressText = card.querySelector('.progress-info span:last-child');

                        if (progressBar) {
                            progressBar.style.width = `${percentage}%`;
                            progressBar.setAttribute('aria-valuenow', percentage);
                            if (percentage === 100) progressBar.classList.add('bg-success');
                            else progressBar.classList.remove('bg-success');
                        }
                        if (progressText) {
                            progressText.textContent = `${cardDone}/${cardTotal}`;
                        }

                        globalTotal += cardTotal;
                        globalDone += cardDone;

                    } else {
                        // --- LOGIKA UNTUK EXISTING / TAB LAIN (YANG PAKAI LIST DOM LANGSUNG) ---
                        const badges = card.querySelectorAll('.existing-task-status .badge');
                        // Jika tidak ada badge existing, mungkin ini card kosong atau tipe lain
                        if (badges.length > 0) {
                            const localTotal = badges.length;
                            let localDone = 0;
                            badges.forEach(badge => {
                                if (infraDoneStatus.includes(badge.textContent.trim())) {
                                    localDone++;
                                }
                            });

                            const percentage = localTotal > 0 ? (localDone / localTotal) * 100 : 0;
                            const progressBar = card.querySelector('.progress-bar');
                            const progressText = card.querySelector('.progress-info span:last-child');

                            if (progressBar) progressBar.style.width = `${percentage}%`;
                            if (progressText) progressText.textContent = `${localDone}/${localTotal}`;

                            globalTotal += localTotal;
                            globalDone += localDone;
                        }
                    }
                });

                // 2. Update Progress per Accordion Item (Kantong - Header)
                const accordionItems = document.querySelectorAll('.location-group-card.accordion-item');
                accordionItems.forEach(accItem => {
                    const accCards = accItem.querySelectorAll('.asset-card');
                    let accTotal = 0;
                    let accDone = 0;

                    accCards.forEach(card => {
                        const textInfo = card.querySelector('.progress-info span:last-child');
                        if (textInfo) {
                            const parts = textInfo.textContent.split('/');
                            if (parts.length === 2) {
                                accDone += parseInt(parts[0]) || 0;
                                accTotal += parseInt(parts[1]) || 0;
                            }
                        }
                    });

                    const accPercentage = accTotal > 0 ? (accDone / accTotal) * 100 : 0;
                    const accProgressBar = accItem.querySelector('.location-group-header .progress-bar');
                    const accText = accItem.querySelector('.location-group-header .fw-bold.small');

                    if (accProgressBar) accProgressBar.style.width = `${accPercentage}%`;
                    if (accText) accText.textContent = `${Math.round(accPercentage)}%`;
                });

                // 3. Update Global Progress (Top Card)
                const globalPercentage = globalTotal > 0 ? (globalDone / globalTotal) * 100 : 0;
                const topCardHeader = document.querySelector('.card-header.bg-white.border-0.pt-4.px-4');
                if (topCardHeader) {
                    const globalProgressBar = topCardHeader.querySelector('.progress-bar');
                    const globalTextTitle = topCardHeader.querySelector(
                        '.d-flex.justify-content-between.mb-1 .small.fw-bold');
                    const globalTextBar = topCardHeader.querySelector('.progress-bar span');

                    if (globalProgressBar) {
                        globalProgressBar.style.width = `${globalPercentage}%`;
                        globalProgressBar.setAttribute('aria-valuenow', globalPercentage);
                    }

                    if (globalTextTitle) {
                        globalTextTitle.textContent = `${globalDone} of ${globalTotal} Tasks Done`;
                    }

                    if (globalTextBar) {
                        globalTextBar.textContent = `${Math.round(globalPercentage)}%`;
                    }
                }
            }

            // ============================================================
            // [UTAMA] LOGIKA AJAX UPDATE STATUS
            // ============================================================

            // 1. Saat Modal Update Dibuka, Simpan Referensi Tombol Pemicu
            if (updateTaskModalEl) {
                updateTaskModalEl.addEventListener('show.bs.modal', function(event) {
                    currentUpdateBtn = event.relatedTarget;

                    if (!currentUpdateBtn) return;
                    const modal = this;

                    // Ambil data dari atribut tombol
                    const idTask = currentUpdateBtn.getAttribute('data-id-task');
                    const task = currentUpdateBtn.getAttribute('data-task');
                    const namaGate = currentUpdateBtn.getAttribute('data-nama-gate');
                    const status = currentUpdateBtn.getAttribute('data-status');
                    const notes = currentUpdateBtn.getAttribute('data-notes');
                    const outstanding = currentUpdateBtn.getAttribute('data-outstanding');
                    const buktiPekerjaan = currentUpdateBtn.getAttribute('data-bukti-pekerjaan');

                    // Isi form modal
                    modal.querySelector('#modal_id_task').value = idTask;
                    modal.querySelector('#modal_task').value = task;
                    modal.querySelector('#modal_nama_gate').value = namaGate;
                    modal.querySelector('#modal_status').value = status;
                    modal.querySelector('#modal_executor').value = authUserName;
                    modal.querySelector('#modal_notes').value = notes || '';
                    modal.querySelector('#modal_outstanding').value = outstanding || '';
                    modal.querySelector('#modal_bukti_pekerjaan').value = '';

                    // Setup tampilan bukti
                    const viewBuktiContainer = modal.querySelector('#view-bukti-container');
                    const viewBuktiLink = modal.querySelector('#view-bukti-link');
                    if (buktiPekerjaan && buktiPekerjaan !== '') {
                        viewBuktiLink.setAttribute('href', buktiPekerjaan);
                        viewBuktiContainer.style.display = 'block';
                    } else {
                        viewBuktiContainer.style.display = 'none';
                    }

                    // Setup Otorisasi UI
                    const modalTitle = modal.querySelector('#updateTaskModalTitle');
                    const statusSelect = modal.querySelector('#modal_status');
                    const executorInput = modal.querySelector('#modal_executor');
                    const notesTextarea = modal.querySelector('#modal_notes');
                    const outstandingTextarea = modal.querySelector('#modal_outstanding');
                    const uploadSection = modal.querySelector('#upload-bukti-section');
                    const submitButton = modal.querySelector('#submit-task-update-btn');

                    if (isAuthorized || isOpertaionAndIT) {
                        modalTitle.textContent = 'Update Task Progress';
                        statusSelect.disabled = false;
                        executorInput.disabled = false;
                        notesTextarea.disabled = false;
                        outstandingTextarea.disabled = false;
                        uploadSection.style.display = 'block';
                        submitButton.style.display = 'block';
                    } else {
                        modalTitle.textContent = 'Lihat Progress Tugas';
                        statusSelect.disabled = true;
                        executorInput.disabled = true;
                        notesTextarea.disabled = true;
                        outstandingTextarea.disabled = true;
                        uploadSection.style.display = 'none';
                        submitButton.style.display = 'none';
                    }
                });
            }

            // 2. Handle Submit Form dengan AJAX (FIXED: Live Update Accordion)
            if (updateTaskForm) {
                updateTaskForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const submitBtn = document.getElementById('submit-task-update-btn');
                    const originalBtnText = submitBtn.innerHTML;

                    submitBtn.disabled = true;
                    submitBtn.innerHTML =
                        `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...`;

                    const formData = new FormData(this);
                    const actionUrl = this.action;
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content');

                    fetch(actionUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                        .then(response => {
                            if (response.ok) {
                                return response;
                            }
                            throw new Error('Network response was not ok.');
                        })
                        .then(() => {
                            // === LOGIKA LIVE UPDATE DOM (FIXED) ===
                            if (currentUpdateBtn) {
                                const newStatus = document.getElementById('modal_status').value;
                                const newNotes = document.getElementById('modal_notes').value;
                                const newOutstanding = document.getElementById('modal_outstanding')
                                    .value;
                                const newExecutor = document.getElementById('modal_executor').value;

                                // A. Update Atribut Tombol (untuk next click tanpa refresh)
                                currentUpdateBtn.setAttribute('data-status', newStatus);
                                currentUpdateBtn.setAttribute('data-notes', newNotes);
                                currentUpdateBtn.setAttribute('data-outstanding', newOutstanding);
                                currentUpdateBtn.setAttribute('data-executor', newExecutor);

                                // B. Update Badge Status (Visual di List Modal / Tab)
                                const container = currentUpdateBtn.closest('.component-list-item') ||
                                    currentUpdateBtn.closest('.utp-list-item') ||
                                    currentUpdateBtn.closest('.existing-task-item');

                                if (container) {
                                    let badge = container.querySelector('.component-status .badge') ||
                                        container.querySelector('.badge');
                                    if (badge) {
                                        badge.className = `badge ${getBadgeClass(newStatus)}`;
                                        badge.textContent = newStatus;
                                    }
                                }

                                // C. [CRITICAL FIX] Update JSON Data di Tombol Main Page (Accordion)
                                // Cek apakah update ini berasal dari dalam InfraDetailModal
                                const infraDetailModalEl = document.getElementById('InfraDetailModal');

                                // Jika tombol update ada di dalam modal detail (artinya ini PM/PK/Office/Panel)
                                if (infraDetailModalEl && infraDetailModalEl.contains(
                                        currentUpdateBtn)) {

                                    // Ambil Info dari Header Modal Detail (Sumber Kebenaran)
                                    const namaPloting = document.getElementById(
                                        'detail_modal_nama_ploting').textContent.trim();
                                    const namaKantong = document.getElementById(
                                        'detail_modal_nama_kantong').textContent.trim();

                                    // Selector SUPER SPESIFIK: Cari tombol berdasarkan Ploting DAN Kantong
                                    // Menggunakan replace(") untuk safety jika ada quote di nama
                                    const safePloting = namaPloting.replace(/"/g, '\\"');
                                    const safeKantong = namaKantong.replace(/"/g, '\\"');

                                    // Cari tombol di halaman utama
                                    const mainPageBtn = document.querySelector(
                                        `button[data-nama-ploting="${safePloting}"][data-nama-kantong="${safeKantong}"][data-tasks-json]`
                                    );

                                    if (mainPageBtn) {
                                        const taskName = currentUpdateBtn.getAttribute('data-task');
                                        // Parse JSON, update status task spesifik, lalu simpan balik
                                        let jsonData = JSON.parse(mainPageBtn.getAttribute(
                                            'data-tasks-json'));

                                        // Helper Recursive Update
                                        const updateJsonStatus = (obj) => {
                                            for (let key in obj) {
                                                // Cek exact match key dengan taskName
                                                if (key === taskName && obj[key] && (obj[key]
                                                        .status !== undefined || obj[key].id_task
                                                    )) {
                                                    obj[key].status = newStatus;
                                                    return true;
                                                } else if (typeof obj[key] === 'object') {
                                                    if (updateJsonStatus(obj[key])) return true;
                                                }
                                            }
                                            return false;
                                        };

                                        updateJsonStatus(jsonData);

                                        // Simpan kembali JSON baru ke tombol main page
                                        mainPageBtn.setAttribute('data-tasks-json', JSON.stringify(
                                            jsonData));
                                    } else {
                                        console.warn('Main page button not found for update UI');
                                    }
                                }
                            }

                            // D. Tutup Modal Update
                            const modalInstance = bootstrap.Modal.getInstance(updateTaskModalEl);
                            if (modalInstance) {
                                modalInstance.hide();
                            }

                            // E. HITUNG ULANG SEMUA PROGRESS BAR SEKARANG
                            updateProgressUI();

                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        });
                });
            }

            // ============================================================
            // LOGIKA MODAL LAINNYA
            // ============================================================

            if (deleteGroupModal) {
                deleteGroupModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const groupName = button.getAttribute('data-group-name');
                    const groupType = button.getAttribute('data-group-type');
                    const modal = this;
                    modal.querySelector('#groupNameToDelete').textContent = groupName;
                    modal.querySelector('#delete_group_name').value = groupName;
                    modal.querySelector('#delete_group_type').value = groupType;
                });
            }

            if (editTimelineModal) {
                editTimelineModal.addEventListener('show.bs.modal', function(event) {
                    const trigger = event.relatedTarget;
                    const type = trigger.getAttribute('data-type');
                    const startDate = trigger.getAttribute('data-start-date');
                    const endDate = trigger.getAttribute('data-end-date');
                    const modal = this;
                    const form = modal.querySelector('#editTimelineForm');
                    const urlTemplate =
                        "{{ route('tasks.v2.timeline.update', ['project_code' => $project_code, 'type' => ':type']) }}";
                    form.setAttribute('action', urlTemplate.replace(':type', type));
                    if (startDate && endDate) {
                        modal.querySelector('#EditTimelineModalLabel').textContent = 'Edit Timeline ' +
                            type;
                    } else {
                        modal.querySelector('#EditTimelineModalLabel').textContent = 'Set Timeline ' + type;
                    }
                    modal.querySelector('#timeline_type_display').textContent = 'PENGERJAAN ' + type;
                    flatpickr(modal.querySelector('#timeline_start_date'), {
                        dateFormat: "Y-m-d"
                    }).setDate(startDate || null, true);
                    flatpickr(modal.querySelector('#timeline_end_date'), {
                        dateFormat: "Y-m-d"
                    }).setDate(endDate || null, true);
                });
            }

            const editGroupModal = document.getElementById('EditGroupModal');
            if (editGroupModal) {
                editGroupModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const groupName = button.getAttribute('data-group-name');
                    const groupType = button.getAttribute('data-group-type');

                    const modal = this;
                    modal.querySelector('#edit_old_group_name').value = groupName;
                    modal.querySelector('#edit_new_group_name').value =
                        groupName; // Set default ke nama lama
                    modal.querySelector('#edit_group_type').value = groupType;
                });
            }

            if (deleteExistingTaskModal) {
                deleteExistingTaskModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const idTask = button.getAttribute('data-id-task');
                    const taskName = button.getAttribute('data-task-name');
                    const modal = this;
                    modal.querySelector('#taskNameToDelete').textContent = taskName;
                    modal.querySelector('#delete_existing_task_id').value = idTask;
                });
            }

            if (addUtpTaskModal) {
                addUtpTaskModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const namaPloting = button.getAttribute('data-nama-ploting');
                    const namaKantong = button.getAttribute('data-nama-kantong');
                    const modal = this;
                    modal.querySelector('#add_utp_nama_ploting').value = namaPloting;
                    modal.querySelector('#add_utp_nama_kantong').value = namaKantong;
                    modal.querySelector('#utp_name_input').value = '';
                });
            }

            // LOGIKA RENDER ISI MODAL DETAIL (PM/PK/Office)
            if (infraDetailModal) {
                infraDetailModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const modal = this;
                    const namaPloting = button.getAttribute('data-nama-ploting');
                    const namaKantong = button.getAttribute('data-nama-kantong');
                    const tasksJson = button.getAttribute('data-tasks-json');
                    const tasksData = JSON.parse(tasksJson);

                    modal.querySelector('#InfraDetailModalLabel').textContent = 'Detail Ploting: ' +
                        namaPloting;
                    modal.querySelector('#detail_modal_nama_ploting').textContent = namaPloting;
                    modal.querySelector('#detail_modal_nama_kantong').textContent = namaKantong;

                    const editBtn = modal.querySelector('#detail_modal_edit_ploting_btn');
                    if (editBtn) {
                        editBtn.setAttribute('data-nama-ploting', namaPloting);
                        editBtn.setAttribute('data-nama-kantong', namaKantong);
                    }

                    const customTaskBtn = modal.querySelector('#detail_modal_add_custom_task_btn');
                    if (customTaskBtn) {
                        customTaskBtn.setAttribute('data-nama-ploting', namaPloting);
                        customTaskBtn.setAttribute('data-nama-kantong', namaKantong);
                    }

                    const componentList = modal.querySelector('#detail_modal_component_list');
                    componentList.innerHTML = '';

                    const utpCollapseId = 'utp-collapse-' + namaPloting.replace(/[^a-zA-Z0-9]/g, '-');

                    for (const groupName in tasksData) {
                        const groupTasks = tasksData[groupName];
                        const groupHeader = document.createElement('h6');
                        groupHeader.className = 'task-group-header';
                        groupHeader.textContent = groupName;
                        componentList.appendChild(groupHeader);

                        if (groupName === 'Penarikan / Piping Kabel') {
                            for (const taskName in groupTasks) {
                                if (taskName === 'UTP') continue;
                                const task = groupTasks[taskName];
                                if (!task) continue;
                                const status = task.status || 'Belum Dikerjakan';
                                const badgeClass = getBadgeClass(status);
                                const item = document.createElement('div');
                                item.className = 'component-list-item';
                                let actionButtonHtml = '';
                                if (task.id_task) {
                                    const btnText = (isAuthorized || isOpertaionAndIT) ? 'Update' : 'Lihat';
                                    const btnClass = (isAuthorized || isOpertaionAndIT) ? 'btn-primary' :
                                        'btn-outline-secondary';
                                    actionButtonHtml = `
                                    <button class="btn ${btnClass} btn-sm update-task-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#UpdateTaskModal"
                                            data-id-task="${task.id_task}"
                                            data-task="${taskName}"
                                            data-nama-gate="${namaPloting}"
                                            data-status="${status}"
                                            data-executor="${task.executor || ''}"
                                            data-notes="${task.notes || ''}"
                                            data-outstanding="${task.outstanding || ''}"
                                            data-bukti-pekerjaan="${task.bukti_pekerjaan || ''}">
                                        ${btnText}
                                    </button>`;
                                }
                                item.innerHTML = `<div><span class="component-name">${taskName}</span></div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="component-status"><span class="badge ${badgeClass}">${status}</span></span>
                                    ${actionButtonHtml}
                                </div>`;
                                componentList.appendChild(item);
                            }

                            const utpGroupContainer = document.createElement('div');
                            utpGroupContainer.className = 'utp-group-container';
                            const utpHeader = document.createElement('div');
                            utpHeader.className = 'utp-header-row';
                            const utpToggle = document.createElement('a');
                            utpToggle.className = 'utp-collapse-toggle text-decoration-none text-dark';
                            utpToggle.setAttribute('data-bs-toggle', 'collapse');
                            utpToggle.setAttribute('href', '#' + utpCollapseId);
                            utpToggle.setAttribute('role', 'button');
                            utpToggle.setAttribute('aria-expanded', 'true');
                            utpToggle.setAttribute('aria-controls', utpCollapseId);
                            utpToggle.innerHTML =
                                `<span>UTP <i class="bi bi-caret-up-fill" style="font-size: 0.8rem;"></i></span>`;

                            if (isAuthorized || isOpertaionAndIT) {
                                const addUtpButton = document.createElement('button');
                                addUtpButton.className = 'btn btn-success btn-sm';
                                addUtpButton.type = 'button';
                                addUtpButton.setAttribute('data-bs-toggle', 'modal');
                                addUtpButton.setAttribute('data-bs-target', '#AddUtpTaskModal');
                                addUtpButton.setAttribute('data-nama-ploting', namaPloting);
                                addUtpButton.setAttribute('data-nama-kantong', namaKantong);
                                addUtpButton.setAttribute('data-tasks-json', JSON.stringify({
                                    UTP: groupTasks['UTP']
                                }));
                                addUtpButton.textContent = 'tambah UTP';
                                utpHeader.appendChild(addUtpButton);
                            }
                            utpHeader.prepend(utpToggle);
                            utpGroupContainer.appendChild(utpHeader);

                            utpToggle.addEventListener('click', function() {
                                const icon = this.querySelector('i');
                                if (this.classList.contains('collapsed')) {
                                    icon.classList.remove('bi-caret-down-fill');
                                    icon.classList.add('bi-caret-up-fill');
                                } else {
                                    icon.classList.remove('bi-caret-up-fill');
                                    icon.classList.add('bi-caret-down-fill');
                                }
                            });

                            const utpCollapseContent = document.createElement('div');
                            utpCollapseContent.id = utpCollapseId;
                            utpCollapseContent.className = 'collapse show';
                            const utpTasks = groupTasks['UTP'];

                            if (utpTasks && Object.keys(utpTasks).length > 0) {
                                for (const utpTaskName in utpTasks) {
                                    const utpTask = utpTasks[utpTaskName];
                                    const status = utpTask.status || 'Belum Dikerjakan';
                                    const badgeClass = getBadgeClass(status);
                                    const li = document.createElement('div');
                                    li.className = 'utp-list-item';
                                    const taskNameSpan = document.createElement('span');
                                    taskNameSpan.className = 'fw-bold';
                                    taskNameSpan.textContent = utpTaskName;
                                    li.appendChild(taskNameSpan);
                                    const rightContent = document.createElement('div');
                                    rightContent.className = 'd-flex align-items-center gap-1';
                                    rightContent.innerHTML +=
                                        `<span class="badge ${badgeClass}">${status}</span>`;
                                    const btnText = (isAuthorized || isOpertaionAndIT) ? 'Update' : 'Lihat';
                                    const btnClass = (isAuthorized || isOpertaionAndIT) ? 'btn-primary' :
                                        'btn-outline-secondary';
                                    const actionButtonHtml = `
                                    <button class="btn btn-sm ${btnClass} py-0 px-2 update-task-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#UpdateTaskModal"
                                            data-id-task="${utpTask.id_task}"
                                            data-task="${utpTaskName}"
                                            data-nama-gate="${namaPloting}"
                                            data-status="${status}"
                                            data-executor="${utpTask.executor || ''}"
                                            data-notes="${utpTask.notes || ''}"
                                            data-outstanding="${utpTask.outstanding || ''}"
                                            data-bukti-pekerjaan="${utpTask.bukti_pekerjaan || ''}">
                                        ${btnText}
                                    </button>`;
                                    rightContent.innerHTML += actionButtonHtml;
                                    li.appendChild(rightContent);
                                    utpCollapseContent.appendChild(li);
                                }
                                utpGroupContainer.appendChild(utpCollapseContent);
                            } else {
                                const p = document.createElement('p');
                                p.className = 'text-muted small px-2 collapse show';
                                p.textContent = 'Belum ada task UTP.';
                                utpCollapseContent.appendChild(p);
                                utpGroupContainer.appendChild(utpCollapseContent);
                            }
                            componentList.appendChild(utpGroupContainer);
                        } else {
                            for (const taskName in groupTasks) {
                                const task = groupTasks[taskName];
                                if (!task) continue;
                                const status = task.status || 'Belum Dikerjakan';
                                const badgeClass = getBadgeClass(status);
                                const item = document.createElement('div');
                                item.className = 'component-list-item';
                                let actionButtonHtml = '';
                                if (task.id_task) {
                                    const btnText = (isAuthorized || isOpertaionAndIT) ? 'Update' : 'Lihat';
                                    const btnClass = (isAuthorized || isOpertaionAndIT) ? 'btn-primary' :
                                        'btn-outline-secondary';
                                    actionButtonHtml = `
                                    <button class="btn ${btnClass} btn-sm update-task-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#UpdateTaskModal"
                                            data-id-task="${task.id_task}"
                                            data-task="${taskName}"
                                            data-nama-gate="${namaPloting}"
                                            data-status="${status}"
                                            data-executor="${task.executor || ''}"
                                            data-notes="${task.notes || ''}"
                                            data-outstanding="${task.outstanding || ''}"
                                            data-bukti-pekerjaan="${task.bukti_pekerjaan || ''}">
                                        ${btnText}
                                    </button>`;
                                }
                                item.innerHTML = `<div><span class="component-name">${taskName}</span></div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="component-status"><span class="badge ${badgeClass}">${status}</span></span>
                                    ${actionButtonHtml}
                                </div>`;
                                componentList.appendChild(item);
                            }
                        }
                    }
                });
            }

            if (editPlotingInfoModal) {
                editPlotingInfoModal.addEventListener('show.bs.modal', function(event) {
                    const cell = event.relatedTarget;
                    const namaPloting = cell.getAttribute('data-nama-ploting');
                    const namaKantong = cell.getAttribute('data-nama-kantong');
                    const modal = this;
                    modal.querySelector('#edit_ploting_old_nama_ploting').value = namaPloting;
                    modal.querySelector('#edit_ploting_nama_ploting').value = namaPloting;
                    modal.querySelector('#edit_ploting_nama_kantong').value = namaKantong;
                });
            }

            if (deletePlotingModal) {
                deletePlotingModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const namaPloting = button.getAttribute('data-nama-ploting');
                    const modal = this;
                    modal.querySelector('#plotingNameToDelete').textContent = namaPloting;
                    modal.querySelector('#delete_ploting_nama_ploting').value = namaPloting;
                });
            }

            if (addCustomInfraTaskModal) {
                addCustomInfraTaskModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    if (!button) return;
                    const namaPloting = button.getAttribute('data-nama-ploting');
                    const namaKantong = button.getAttribute('data-nama-kantong');
                    const modal = this;
                    modal.querySelector('#add_custom_nama_ploting').value = namaPloting;
                    modal.querySelector('#add_custom_nama_kantong').value = namaKantong;
                    modal.querySelector('#custom_ploting_display').textContent = namaPloting;
                });
            }

            if (viewLatestHomBtn) {
                viewLatestHomBtn.addEventListener('click', function() {
                    let historyUrl = "{{ route('hom.index', ['project_code' => ':projectCode']) }}";
                    historyUrl = historyUrl.replace(':projectCode', projectCode);
                    this.disabled = true;
                    this.innerHTML = `<i class="bi bi-hourglass-split me-2"></i> Loading...`;
                    fetch(historyUrl)
                        .then(response => response.ok ? response.json() : Promise.reject(
                            'Gagal ambil data'))
                        .then(data => {
                            const histories = data.history;
                            if (histories && histories.length > 0) {
                                const latestHom = histories[0];
                                let viewUrl = "{{ route('hom.show', ['id' => ':id']) }}";
                                viewUrl = viewUrl.replace(':id', latestHom.id);
                                window.open(viewUrl, '_blank');
                            } else {
                                this.innerHTML = `<i class="bi bi-x-circle-fill me-2"></i> No File`;
                                setTimeout(() => {
                                    this.disabled = false;
                                    this.innerHTML =
                                        `<i class="bi bi-eye-fill me-2"></i> View HOM`;
                                }, 2000);
                                return;
                            }
                            this.disabled = false;
                            this.innerHTML = `<i class="bi bi-eye-fill me-2"></i> View HOM`;
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            this.innerHTML =
                                `<i class="bi bi-exclamation-triangle-fill me-2"></i> Error`;
                            setTimeout(() => {
                                this.disabled = false;
                                this.innerHTML = `<i class="bi bi-eye-fill me-2"></i> View HOM`;
                            }, 2000);
                        });
                });
            }

            if (homHistoryModalEl) {
                homHistoryModalEl.addEventListener('show.bs.modal', function() {
                    const historyTableBody = document.getElementById('hom_history_table_body');
                    historyTableBody.innerHTML =
                        `<tr><td colspan="4" class="text-center">Memuat riwayat... <div class="spinner-border spinner-border-sm" role="status"></div></td></tr>`;
                    let historyUrl = "{{ route('hom.index', ['project_code' => ':projectCode']) }}";
                    historyUrl = historyUrl.replace(':projectCode', projectCode);
                    fetch(historyUrl)
                        .then(response => response.ok ? response.json() : Promise.reject('Gagal'))
                        .then(data => {
                            historyTableBody.innerHTML = '';
                            const histories = data.history;
                            if (histories && histories.length > 0) {
                                histories.forEach(history => {
                                    let viewUrl = "{{ route('hom.show', ['id' => ':id']) }}";
                                    viewUrl = viewUrl.replace(':id', history.id);
                                    const uploadDate = new Date(history.created_at)
                                        .toLocaleString('id-ID');
                                    const uploaderName = history.uploader ? history.uploader
                                        .name : 'N/A';
                                    const row =
                                        `<tr><td>${uploadDate}</td><td>${history.original_name}</td><td>${uploaderName}</td><td><a href="${viewUrl}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill me-1"></i> View PDF</a></td></tr>`;
                                    historyTableBody.insertAdjacentHTML('beforeend', row);
                                });
                            } else {
                                historyTableBody.innerHTML =
                                    `<tr><td colspan="4" class="text-center text-muted">Belum ada riwayat file HOM.</td></tr>`;
                            }
                        })
                        .catch(() => {
                            historyTableBody.innerHTML =
                                `<tr><td colspan="4" class="text-center text-danger">Terjadi kesalahan saat memuat riwayat.</td></tr>`;
                        });
                });
            }

            if (viewLatestRabBtn) {
                viewLatestRabBtn.addEventListener('click', function() {
                    let historyUrl = "{{ route('rab.index', ['project_code' => ':projectCode']) }}";
                    historyUrl = historyUrl.replace(':projectCode', projectCode);
                    this.disabled = true;
                    this.innerHTML = `<i class="bi bi-hourglass-split me-2"></i> Loading...`;
                    fetch(historyUrl)
                        .then(response => response.ok ? response.json() : Promise.reject('Gagal'))
                        .then(data => {
                            const histories = data.history;
                            if (histories && histories.length > 0) {
                                const latestRab = histories[0];
                                let viewUrl = "{{ route('rab.show', ['id' => ':id']) }}";
                                viewUrl = viewUrl.replace(':id', latestRab.id);
                                window.open(viewUrl, '_blank');
                            } else {
                                this.innerHTML = `<i class="bi bi-x-circle-fill me-2"></i> No File`;
                                setTimeout(() => {
                                    this.disabled = false;
                                    this.innerHTML =
                                        `<i class="bi bi-eye-fill me-2"></i> View RAB`;
                                }, 2000);
                                return;
                            }
                            this.disabled = false;
                            this.innerHTML = `<i class="bi bi-eye-fill me-2"></i> View RAB`;
                        })
                        .catch(error => {
                            this.innerHTML =
                                `<i class="bi bi-exclamation-triangle-fill me-2"></i> Error`;
                            setTimeout(() => {
                                this.disabled = false;
                                this.innerHTML = `<i class="bi bi-eye-fill me-2"></i> View RAB`;
                            }, 2000);
                        });
                });
            }

            if (rabHistoryModalEl) {
                rabHistoryModalEl.addEventListener('show.bs.modal', function() {
                    const historyTableBody = document.getElementById('rab_history_table_body');
                    historyTableBody.innerHTML =
                        `<tr><td colspan="4" class="text-center">Memuat riwayat... <div class="spinner-border spinner-border-sm" role="status"></div></td></tr>`;
                    let historyUrl = "{{ route('rab.index', ['project_code' => ':projectCode']) }}";
                    historyUrl = historyUrl.replace(':projectCode', projectCode);
                    fetch(historyUrl)
                        .then(response => response.ok ? response.json() : Promise.reject('Gagal'))
                        .then(data => {
                            historyTableBody.innerHTML = '';
                            const histories = data.history;
                            if (histories && histories.length > 0) {
                                histories.forEach(history => {
                                    let viewUrl = "{{ route('rab.show', ['id' => ':id']) }}";
                                    viewUrl = viewUrl.replace(':id', history.id);
                                    const uploadDate = new Date(history.created_at)
                                        .toLocaleString('id-ID');
                                    const uploaderName = history.uploader ? history.uploader
                                        .name : 'N/A';
                                    const row =
                                        `<tr><td>${uploadDate}</td><td>${history.original_name}</td><td>${uploaderName}</td><td><a href="${viewUrl}" target="_blank" class="btn btn-primary btn-sm"><i class="bi bi-eye-fill me-1"></i> View PDF</a></td></tr>`;
                                    historyTableBody.insertAdjacentHTML('beforeend', row);
                                });
                            } else {
                                historyTableBody.innerHTML =
                                    `<tr><td colspan="4" class="text-center text-muted">Belum ada riwayat file RAB.</td></tr>`;
                            }
                        })
                        .catch(() => {
                            historyTableBody.innerHTML =
                                `<tr><td colspan="4" class="text-center text-danger">Terjadi kesalahan saat memuat riwayat.</td></tr>`;
                        });
                });
            }

            if (projectHistoryModalEl) {
                projectHistoryModalEl.addEventListener('show.bs.modal', function() {
                    const historyTableBody = document.getElementById('project_history_table_body');
                    historyTableBody.innerHTML =
                        `<tr><td colspan="6" class="text-center">Memuat riwayat... <div class="spinner-border spinner-border-sm" role="status"></div></td></tr>`;
                    let historyUrl = "{{ route('project.history', ['project_code' => ':projectCode']) }}";
                    historyUrl = historyUrl.replace(':projectCode', projectCode);
                    fetch(historyUrl)
                        .then(response => response.ok ? response.json() : Promise.reject('Gagal'))
                        .then(data => {
                            historyTableBody.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(history => {
                                    const row =
                                        `<tr><td>${history.tanggal}</td><td>${history.executor}</td><td>${history.action}</td><td>${history.activity}</td><td>${history.keterangan}</td><td>${history.outstanding}</td></tr>`;
                                    historyTableBody.insertAdjacentHTML('beforeend', row);
                                });
                            } else {
                                historyTableBody.innerHTML =
                                    `<tr><td colspan="6" class="text-center text-muted">Belum ada riwayat untuk proyek ini.</td></tr>`;
                            }
                        })
                        .catch(error => {
                            historyTableBody.innerHTML =
                                `<tr><td colspan="6" class="text-center text-danger">Terjadi kesalahan saat memuat riwayat.</td></tr>`;
                        });
                });
            }
        });
    </script>
</body>

</html>
