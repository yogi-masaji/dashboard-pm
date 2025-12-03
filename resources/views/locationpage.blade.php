<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengerjaan IT Lokasi {{ $project_name }}</title>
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

            // Cek apakah user adalah helper untuk project ini.
            $projectHelpers = $project->helpers ?? []; // Ambil data helper, default array kosong jika tidak ada atau project null.
            $isHelper = auth()->check() && in_array(auth()->id(), $projectHelpers);
            $projectPicIt = $project->pic_it ?? []; // Ambil data PIC IT (sebagai array)
            $isPicIt = auth()->check() && in_array(auth()->id(), $projectPicIt);

            // Otorisasi diberikan jika user adalah Staff IT, Manajer, ATAU seorang helper.
            $isAuthorized = $isManager || $isHelper || $isPicIt || $isStaffIT;

            $isAuthorizedViewChecklist = $isManager || $isStaffIT || $isHelper || $isPicIt;

            // Otorisasi untuk operation tetap sama
            $isOperation = auth()->check() && auth()->user()->role == 'Operation';
            $isOpertaionAndIT = $isOperation && $isStaffIT;

        @endphp


        <div class="homeheader mb-3">
            <h4 class="bolder">Pengerjaan IT Lokasi: {{ $project_name }}</h4>
        </div>

        {{-- <p>
            Rincian Tasks:
            PM: {{ $count_pm_tasks }} |
            PK: {{ $count_pk_tasks }} |
            Office: {{ $count_office_tasks }} |
            Total: {{ $count_pm_tasks + $count_pk_tasks + $count_office_tasks }}
        </p> --}}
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
                        <div class="mb-3">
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
                        onclick="window.location.href='{{ route('pengerjaan.infra', ['project_name' => $project_name]) }}'">
                        <i class="bi bi-hdd-network-fill"></i> Pengerjaan Infra
                    </button>
                </div>
            </div>
        </div>

        <br>

        <div class="card p-3 shadow-sm mb-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">

                {{-- [MODIFIKASI] Tampilkan konten berdasarkan apakah item ada atau tidak --}}
                @if ($totalItemCount > 0)
                    <div>
                        <button type="button" class="btn btn-primary w-100 w-md-auto" data-bs-toggle="modal"
                            data-bs-target="#ChecklistModal">
                            View Checklist
                        </button>
                    </div>
                    @php
                        $percentage = $totalItemCount > 0 ? ($totalItemSesuaiCount / $totalItemCount) * 100 : 0;
                    @endphp
                    <div class="w-100" style="width: 100%;">
                        <div style="width: 100%;">
                            <h5 class="fw-bold">Item Checklist {{ $totalItemSesuaiCount }} of
                                {{ $totalItemCount }}</h5>

                            <div class="progress mt-2" style="height: 25px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                    role="progressbar" style="width: {{ $percentage }}%;"
                                    aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                    {{ round($percentage) }}%
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    {{-- [BARU] Tampilan jika tidak ada item --}}
                    <div class="w-100 text-center text-md-start">
                        <h5 class="fw-bold">Item Checklist Belum Dibuat</h5>
                        <p class="text-muted mb-2 mb-md-0">Project ini belum memiliki daftar item. Silakan tambahkan item.
                        </p>
                    </div>
                    <div class="ms-md-auto">
                        <a href="{{ route('additem', ['project_code' => $project_code]) }}"
                            class="btn btn-success w-100 w-md-auto">
                            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Item
                        </a>
                    </div>
                @endif
            </div>
        </div>

        @php
            // Define task columns once to be reused
            $taskColumns = [
                'DESPENSER',
                'CPU',
                'INTERCOM',
                'PA2KIT',
                'PRINTER',
                'READER RFID',
                'BARCODE',
                'SPEAKER & AMPLY',
                'UPS',
                'MONITOR',
                'TIANG CAMERA NOPOL',
                'HOUSING',
                'CAM NOPOL',
                'CAM WAJAH',
                'STATUS LPR',
                'STATUS WUZZ',
                'STATUS VO',
                'STATUS INET',
                'DISPLAY TARIF',
                'BOOMGATE',
                'STATUS GATE',
            ];
            $officeTaskColumns = [
                'PC',
                'MONITOR',
                'LCD CCTV',
                'MONITOR TOUCH',
                'KEYBOARD',
                'MOUSE',
                'PRINTER',
                'READER',
                'YEASTAR/Grandstream',
                'FANVIL',
                'NVR',
            ];

            // Filter tasks for each type
            $office_tasks = $task_v2->where('tipe_gate', 'OFFICE');
            $pm_tasks = $task_v2->where('tipe_gate', 'PM');
            $pk_tasks = $task_v2->where('tipe_gate', 'PK');

            // [FIX] Define kantong lists for PM and PK separately for dynamic dropdown
            $pm_kantongs = $pm_tasks->pluck('nama_kantong')->unique()->filter()->values();
            $pk_kantongs = $pk_tasks->pluck('nama_kantong')->unique()->filter()->values();

            // [BARU] Get timeline data for PM and PK
            $pm_timeline_start = $pm_tasks->isNotEmpty() ? $pm_tasks->first()->start_date : null;
            $pm_timeline_end = $pm_tasks->isNotEmpty() ? $pm_tasks->first()->end_date : null;
            $pk_timeline_start = $pk_tasks->isNotEmpty() ? $pk_tasks->first()->start_date : null;
            $pk_timeline_end = $pk_tasks->isNotEmpty() ? $pk_tasks->first()->end_date : null;

            // [BARU] Get timeline data for Office
            $office_timeline_start = $office_tasks->isNotEmpty() ? $office_tasks->first()->start_date : null;
            $office_timeline_end = $office_tasks->isNotEmpty() ? $office_tasks->first()->end_date : null;

            // [BARU] Fungsi untuk mendapatkan badge class
            if (!function_exists('getBadgeClass')) {
                function getBadgeClass($status)
                {
                    switch ($status) {
                        case 'Terpasang':
                            return 'bg-primary';
                        case 'Aktif':
                            return 'bg-success';
                        case 'Belum Aktif':
                            return 'bg-danger';
                        case 'Tidak Pakai':
                            return 'bg-secondary';
                        case 'Belum Dikerjakan':
                            return 'bg-warning text-dark';
                        case 'Terseting Belum Terpasang':
                            return 'bg-info text-dark';
                        case 'Belum Ada Asset':
                            return 'bg-light text-dark';
                        default:
                            return 'bg-dark';
                    }
                }
            }
        @endphp


        <!-- =============================================================================== -->
        <!-- [BARU] STRUKTUR TAB UNTUK PERAKITAN ASET -->
        <!-- =============================================================================== -->
        <div class="card rounded-4 border-0 shadow-sm">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <div class="flex-grow-1">
                    {{-- DIUBAH: Pesan 'else' dihapus, progress bar selalu ditampilkan --}}
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="small text-muted">Progress Pengerjaan IT</span>
                            <span class="small fw-bold">{{ $countFinishedTasksProject }} of {{ $countTasksProject }}
                                Tasks
                                Done</span>
                        </div>
                        <div class="progress" style="height: 20px;">
                            <div class="progress-bar bg-success progress-bar-striped progress-bar-animated d-flex align-items-center justify-content-center"
                                role="progressbar" style="width: {{ $totalprogress }}%;"
                                aria-valuenow="{{ $totalprogress }}" aria-valuemin="0" aria-valuemax="100"
                                aria-label="Project task progress">
                                <span class="fw-bold small text-white">{{ $progressDisplay }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Nav tabs -->
                <ul class="nav nav-tabs nav-tabs-custom" id="assetTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pm-tab" data-bs-toggle="tab" data-bs-target="#pm-pane"
                            type="button" role="tab" aria-controls="pm-pane" aria-selected="true">
                            <i class="bi bi-arrow-down-square-fill me-1 text-primary"></i> Asset PM
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pk-tab" data-bs-toggle="tab" data-bs-target="#pk-pane"
                            type="button" role="tab" aria-controls="pk-pane" aria-selected="false">
                            <i class="bi bi-arrow-up-square-fill me-1 text-danger"></i> Asset PK
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="office-tab" data-bs-toggle="tab" data-bs-target="#office-pane"
                            type="button" role="tab" aria-controls="office-pane" aria-selected="false">
                            <i class="bi bi-building-fill me-1 text-success"></i> Asset Office
                        </button>
                    </li>
                </ul>
            </div>
            <div class="card-body p-4">
                <!-- Tab panes -->
                <div class="tab-content" id="assetTabsContent">

                    <!-- =============================================================================== -->
                    <!-- [BARU] Tab Pane untuk PERAKITAN ASSET PM -->
                    <!-- =============================================================================== -->
                    <div class="tab-pane fade show active" id="pm-pane" role="tabpanel" aria-labelledby="pm-tab"
                        tabindex="0">
                        <!-- Header PM (Tombol, Timeline) -->
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <div class="me-3">
                                <h5 class="text-primary mb-0"><strong>PERAKITAN ASSET PM</strong></h5>
                                @if ($pm_timeline_start && $pm_timeline_end)
                                    <div class="timeline-container @if ($isAuthorized) editable-timeline @endif"
                                        @if ($isAuthorized) data-bs-toggle="modal" 
                                             data-bs-target="#EditTimelineModal" 
                                             data-type="PM" 
                                             data-start-date="{{ \Carbon\Carbon::parse($pm_timeline_start)->format('Y-m-d') }}" 
                                             data-end-date="{{ \Carbon\Carbon::parse($pm_timeline_end)->format('Y-m-d') }}" @endif>
                                        <p class="text-muted mb-0 small">
                                            <i class="bi bi-calendar-range me-1"></i>
                                            <strong>Timeline:</strong>
                                            {{ \Carbon\Carbon::parse($pm_timeline_start)->format('d M Y') }} -
                                            {{ \Carbon\Carbon::parse($pm_timeline_end)->format('d M Y') }}
                                        </p>
                                    </div>
                                @elseif (!$pm_tasks->isEmpty() && $isAuthorized)
                                    <div class="timeline-container editable-timeline" data-bs-toggle="modal"
                                        data-bs-target="#EditTimelineModal" data-type="PM" data-start-date=""
                                        data-end-date="">
                                        <p class="text-muted mb-0 small">
                                            <i class="bi bi-calendar-plus me-1"></i>
                                            <strong>Set Timeline</strong>
                                        </p>
                                    </div>
                                @endif
                            </div>

                            @if ($isAuthorized)
                                <div class="btn-group mt-2 mt-md-0" role="group" aria-label="Task Actions PM">
                                    @if (!$pm_tasks->isEmpty())
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#AddAccessModal" data-tipe-gate="PM">
                                            <i class="bi bi-node-plus-fill me-1"></i> Tambah Access
                                        </button>
                                    @endif
                                    <a href="{{ route('tasks.v2.create.step1.by_type', ['project_code' => $project_code, 'type' => 'pm']) }}"
                                        class="btn {{ !$pm_tasks->isEmpty() ? 'btn-outline-primary' : 'btn-primary' }}">
                                        <i class="bi bi-plus-circle-fill me-1"></i>
                                        {{ $pm_tasks->isEmpty() ? 'Create Task PM' : 'Tambah Kantong' }}
                                    </a>
                                </div>
                            @endif
                        </div>
                        <hr>

                        <!-- [DIUBAH] Layout Kartu PM menjadi Accordion -->
                        <div class="accordion" id="accordionPM">
                            @forelse ($pm_tasks->groupBy('nama_kantong') as $nama_kantong => $tasksInKantong)
                                @php
                                    $gatesInKantong = $tasksInKantong->groupBy('nama_gate');
                                    $totalKantongTasks = 0;
                                    $doneKantongTasks = 0;

                                    foreach ($gatesInKantong as $gateTasks) {
                                        $tasksMap = $gateTasks->keyBy('task');
                                        foreach ($taskColumns as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if (
                                                $currentTask &&
                                                ($currentTask->status == 'Aktif' ||
                                                    $currentTask->status == 'Terpasang' ||
                                                    $currentTask->status == 'Tidak Pakai')
                                            ) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                    }
                                    $kantongProgress =
                                        $totalKantongTasks > 0 ? ($doneKantongTasks / $totalKantongTasks) * 100 : 0;

                                    // Buat ID unik untuk accordion
                                    $kantongSlugPM = Str::slug($nama_kantong) . '-pm';
                                @endphp
                                <div class="location-group-card accordion-item">
                                    <h2 class="location-group-header accordion-header" id="header-{{ $kantongSlugPM }}">
                                        <div class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $kantongSlugPM }}" aria-expanded="false"
                                            aria-controls="collapse-{{ $kantongSlugPM }}">
                                            <div class="button-content-wrapper">
                                                <!-- Konten header asli -->
                                                <div>
                                                    <h5>{{ $nama_kantong }}</h5>
                                                    <span class="asset-count">{{ $gatesInKantong->count() }} Access</span>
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
                                                <!-- Akhir konten header asli -->
                                            </div>
                                        </div>
                                    </h2>
                                    <div id="collapse-{{ $kantongSlugPM }}" class="accordion-collapse collapse"
                                        aria-labelledby="header-{{ $kantongSlugPM }}" data-bs-parent="#accordionPM">
                                        <div class="location-group-body">
                                            @foreach ($gatesInKantong as $nama_gate => $tasks)
                                                @php
                                                    $firstTask = $tasks->first();
                                                    $tasksMap = $tasks->keyBy('task');
                                                    $totalTasks = count($taskColumns);
                                                    $doneTasks = 0;
                                                    $gateTasksData = [];

                                                    foreach ($taskColumns as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            ($currentTask->status == 'Aktif' ||
                                                                $currentTask->status == 'Terpasang' ||
                                                                $currentTask->status == 'Tidak Pakai')
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        // Kumpulkan data untuk modal detail
                                                        $gateTasksData[$taskName] = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Ada Asset',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                    }
                                                    $gateProgress =
                                                        $totalTasks > 0 ? ($doneTasks / $totalTasks) * 100 : 0;
                                                @endphp
                                                <div class="asset-card">
                                                    <div class="asset-card-body">
                                                        <h6 class="asset-card-title">{{ $nama_gate }}</h6>
                                                        <p class="asset-card-info">
                                                            IP Address: {{ $firstTask->ip ?? '-' }}
                                                        </p>
                                                        <div class="asset-card-progress">
                                                            <div class="progress-info">
                                                                <span>Progress</span>
                                                                <span>{{ $doneTasks }}/{{ $totalTasks }}</span>
                                                            </div>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-primary" role="progressbar"
                                                                    style="width: {{ $gateProgress }}%;"
                                                                    aria-valuenow="{{ $gateProgress }}" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="asset-card-footer">
                                                        @php
                                                            // LOGIKA TOMBOL:
                                                            // Jika Authorized -> "Update Status" (Biru)
                                                            // Jika TIDAK -> "Lihat Detail" (Abu-abu Outline)
                                                            $btnText = $isAuthorized ? 'Update Status' : 'Lihat Detail';
                                                            $btnClass = $isAuthorized
                                                                ? 'btn-primary'
                                                                : 'btn-outline-secondary';
                                                        @endphp

                                                        <button type="button"
                                                            class="btn {{ $btnClass }} btn-sm w-100"
                                                            data-bs-toggle="modal" data-bs-target="#AssetDetailModal"
                                                            data-nama-gate="{{ $nama_gate }}"
                                                            data-ip="{{ $firstTask->ip ?? '-' }}"
                                                            data-tipe-gate="{{ $firstTask->tipe_gate }}"
                                                            data-tasks-json="{{ json_encode($gateTasksData) }}">
                                                            {{ $btnText }}
                                                        </button>
                                                        @if ($isAuthorized)
                                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                                data-bs-toggle="modal" data-bs-target="#DeleteGateModal"
                                                                data-nama-gate="{{ $nama_gate }}" title="Hapus Gate">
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
                                    Belum ada data tugas untuk Pintu Masuk (PM).
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- =============================================================================== -->
                    <!-- [BARU] Tab Pane untuk PERAKITAN ASSET PK -->
                    <!-- =============================================================================== -->
                    <div class="tab-pane fade" id="pk-pane" role="tabpanel" aria-labelledby="pk-tab" tabindex="0">
                        <!-- Header PK (Tombol, Timeline) -->
                        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap">
                            <div class="me-3">
                                <h5 class="text-danger mb-0"><strong>PERAKITAN ASSET PK</strong></h5>
                                @if ($pk_timeline_start && $pk_timeline_end)
                                    <div class="timeline-container @if ($isAuthorized) editable-timeline @endif"
                                        @if ($isAuthorized) data-bs-toggle="modal" 
                                             data-bs-target="#EditTimelineModal" 
                                             data-type="PK" 
                                             data-start-date="{{ \Carbon\Carbon::parse($pk_timeline_start)->format('Y-m-d') }}" 
                                             data-end-date="{{ \Carbon\Carbon::parse($pk_timeline_end)->format('Y-m-d') }}" @endif>
                                        <p class="text-muted mb-0 small">
                                            <i class="bi bi-calendar-range me-1"></i>
                                            <strong>Timeline:</strong>
                                            {{ \Carbon\Carbon::parse($pk_timeline_start)->format('d M Y') }} -
                                            {{ \Carbon\Carbon::parse($pk_timeline_end)->format('d M Y') }}
                                        </p>
                                    </div>
                                @elseif (!$pk_tasks->isEmpty() && $isAuthorized)
                                    <div class="timeline-container editable-timeline" data-bs-toggle="modal"
                                        data-bs-target="#EditTimelineModal" data-type="PK" data-start-date=""
                                        data-end-date="">
                                        <p class="text-muted mb-0 small">
                                            <i class="bi bi-calendar-plus me-1"></i>
                                            <strong>Set Timeline</strong>
                                        </p>
                                    </div>
                                @endif
                            </div>

                            @if ($isAuthorized)
                                <div class="btn-group mt-2 mt-md-0" role="group" aria-label="Task Actions PK">
                                    @if (!$pk_tasks->isEmpty())
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                            data-bs-target="#AddAccessModal" data-tipe-gate="PK">
                                            <i class="bi bi-node-plus-fill me-1"></i> Tambah Access
                                        </button>
                                    @endif
                                    <a href="{{ route('tasks.v2.create.step1.by_type', ['project_code' => $project_code, 'type' => 'pk']) }}"
                                        class="btn {{ !$pk_tasks->isEmpty() ? 'btn-outline-danger' : 'btn-danger' }}">
                                        <i class="bi bi-plus-circle-fill me-1"></i>
                                        {{ $pk_tasks->isEmpty() ? 'Create Task PK' : 'Tambah Kantong' }}
                                    </a>
                                </div>
                            @endif
                        </div>
                        <hr>

                        <!-- [DIUBAH] Layout Kartu PK menjadi Accordion -->
                        <div class="accordion" id="accordionPK">
                            @forelse ($pk_tasks->groupBy('nama_kantong') as $nama_kantong => $tasksInKantong)
                                @php
                                    $gatesInKantong = $tasksInKantong->groupBy('nama_gate');
                                    $totalKantongTasks = 0;
                                    $doneKantongTasks = 0;

                                    foreach ($gatesInKantong as $gateTasks) {
                                        $tasksMap = $gateTasks->keyBy('task');
                                        foreach ($taskColumns as $taskName) {
                                            $totalKantongTasks++;
                                            $currentTask = $tasksMap->get($taskName);
                                            if (
                                                $currentTask &&
                                                ($currentTask->status == 'Aktif' ||
                                                    $currentTask->status == 'Terpasang' ||
                                                    $currentTask->status == 'Tidak Pakai')
                                            ) {
                                                $doneKantongTasks++;
                                            }
                                        }
                                    }
                                    $kantongProgress =
                                        $totalKantongTasks > 0 ? ($doneKantongTasks / $totalKantongTasks) * 100 : 0;

                                    // Buat ID unik untuk accordion
                                    $kantongSlugPK = Str::slug($nama_kantong) . '-pk';
                                @endphp
                                <div class="location-group-card accordion-item">
                                    <h2 class="location-group-header accordion-header" id="header-{{ $kantongSlugPK }}">
                                        <div class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $kantongSlugPK }}" aria-expanded="false"
                                            aria-controls="collapse-{{ $kantongSlugPK }}">
                                            <div class="button-content-wrapper">
                                                <!-- Konten header asli -->
                                                <div>
                                                    <h5>{{ $nama_kantong }}</h5>
                                                    <span class="asset-count">{{ $gatesInKantong->count() }}
                                                        Access</span>
                                                </div>
                                                <div class="flex-grow-1 d-flex align-items-center gap-2"
                                                    style="min-width: 200px;">
                                                    <div class="progress" style="height: 10px; flex-grow: 1;">
                                                        <div class="progress-bar bg-danger" role="progressbar"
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
                                                <!-- Akhir konten header asli -->
                                            </div>
                                        </div>
                                    </h2>
                                    <div id="collapse-{{ $kantongSlugPK }}" class="accordion-collapse collapse"
                                        aria-labelledby="header-{{ $kantongSlugPK }}" data-bs-parent="#accordionPK">
                                        <div class="location-group-body">
                                            @foreach ($gatesInKantong as $nama_gate => $tasks)
                                                @php
                                                    $firstTask = $tasks->first();
                                                    $tasksMap = $tasks->keyBy('task');
                                                    $totalTasks = count($taskColumns);
                                                    $doneTasks = 0;
                                                    $gateTasksData = [];

                                                    foreach ($taskColumns as $taskName) {
                                                        $currentTask = $tasksMap->get($taskName);
                                                        if (
                                                            $currentTask &&
                                                            ($currentTask->status == 'Aktif' ||
                                                                $currentTask->status == 'Terpasang' ||
                                                                $currentTask->status == 'Tidak Pakai')
                                                        ) {
                                                            $doneTasks++;
                                                        }
                                                        // Kumpulkan data untuk modal detail
                                                        $gateTasksData[$taskName] = [
                                                            'id_task' => $currentTask->id_task ?? null,
                                                            'status' => $currentTask->status ?? 'Belum Ada Asset',
                                                            'executor' => $currentTask->executor ?? '',
                                                            'notes' => $currentTask->notes ?? '',
                                                            'outstanding' => $currentTask->outstanding ?? '',
                                                            'bukti_pekerjaan' => $currentTask->bukti_pekerjaan
                                                                ? asset(
                                                                    'storage/bukti_pekerjaan/' .
                                                                        $currentTask->bukti_pekerjaan,
                                                                )
                                                                : '',
                                                        ];
                                                    }
                                                    $gateProgress =
                                                        $totalTasks > 0 ? ($doneTasks / $totalTasks) * 100 : 0;
                                                @endphp
                                                <div class="asset-card">
                                                    <div class="asset-card-body">
                                                        <h6 class="asset-card-title">{{ $nama_gate }}</h6>
                                                        <p class="asset-card-info">
                                                            IP Address: {{ $firstTask->ip ?? '-' }}
                                                        </p>
                                                        <div class="asset-card-progress">
                                                            <div class="progress-info">
                                                                <span>Progress</span>
                                                                <span>{{ $doneTasks }}/{{ $totalTasks }}</span>
                                                            </div>
                                                            <div class="progress" style="height: 8px;">
                                                                <div class="progress-bar bg-danger" role="progressbar"
                                                                    style="width: {{ $gateProgress }}%;"
                                                                    aria-valuenow="{{ $gateProgress }}" aria-valuemin="0"
                                                                    aria-valuemax="100"></div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="asset-card-footer">
                                                        @php
                                                            // LOGIKA TOMBOL:
                                                            // Jika Authorized -> "Update Status" (Biru)
                                                            // Jika TIDAK -> "Lihat Detail" (Abu-abu Outline)
                                                            $btnText = $isAuthorized ? 'Update Status' : 'Lihat Detail';
                                                            $btnClass = $isAuthorized
                                                                ? 'btn-primary'
                                                                : 'btn-outline-secondary';
                                                        @endphp

                                                        <button type="button"
                                                            class="btn {{ $btnClass }} btn-sm w-100"
                                                            data-bs-toggle="modal" data-bs-target="#AssetDetailModal"
                                                            data-nama-gate="{{ $nama_gate }}"
                                                            data-ip="{{ $firstTask->ip ?? '-' }}"
                                                            data-tipe-gate="{{ $firstTask->tipe_gate }}"
                                                            data-tasks-json="{{ json_encode($gateTasksData) }}">
                                                            {{ $btnText }}
                                                        </button>
                                                        @if ($isAuthorized)
                                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                                data-bs-toggle="modal" data-bs-target="#DeleteGateModal"
                                                                data-nama-gate="{{ $nama_gate }}" title="Hapus Gate">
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
                                    Belum ada data tugas untuk Pintu Keluar (PK).
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- =============================================================================== -->
                    <!-- [BARU] Tab Pane untuk PERAKITAN ASSET OFFICE -->
                    <!-- =============================================================================== -->
                    <div class="tab-pane fade" id="office-pane" role="tabpanel" aria-labelledby="office-tab"
                        tabindex="0">
                        <!-- Header Office (Tombol, Timeline) -->
                        <div class="d-flex justify-content-between align-items:center mb-3 flex-wrap">
                            <div class="me-3">
                                <h5 class="text-success mb-0"><strong>PERAKITAN ASSET OFFICE</strong></h5>
                                @if ($office_timeline_start && $office_timeline_end)
                                    <div class="timeline-container @if ($isAuthorized) editable-timeline @endif"
                                        @if ($isAuthorized) data-bs-toggle="modal" 
                                             data-bs-target="#EditTimelineModal" 
                                             data-type="OFFICE" 
                                             data-start-date="{{ \Carbon\Carbon::parse($office_timeline_start)->format('Y-m-d') }}" 
                                             data-end-date="{{ \Carbon\Carbon::parse($office_timeline_end)->format('Y-m-d') }}" @endif>
                                        <p class="text-muted mb-0 small">
                                            <i class="bi bi-calendar-range me-1"></i>
                                            <strong>Timeline:</strong>
                                            {{ \Carbon\Carbon::parse($office_timeline_start)->format('d M Y') }} -
                                            {{ \Carbon\Carbon::parse($office_timeline_end)->format('d M Y') }}
                                        </p>
                                    </div>
                                @elseif (!$office_tasks->isEmpty() && $isAuthorized)
                                    <div class="timeline-container editable-timeline" data-bs-toggle="modal"
                                        data-bs-target="#EditTimelineModal" data-type="OFFICE" data-start-date=""
                                        data-end-date="">
                                        <p class="text-muted mb-0 small">
                                            <i class="bi bi-calendar-plus me-1"></i>
                                            <strong>Set Timeline</strong>
                                        </p>
                                    </div>
                                @endif
                            </div>

                            @if ($isAuthorized)
                                <div class="btn-group mt-2 mt-md-0">
                                    <button type="button" class="btn btn-success" data-bs-toggle="modal"
                                        data-bs-target="#AddOfficeModal">
                                        <i class="bi bi-plus-circle-fill me-1"></i>
                                        {{ $office_tasks->isEmpty() ? 'Create Task Office' : 'Tambah Asset' }}
                                    </button>
                                </div>
                            @endif
                        </div>
                        <hr>

                        <!-- [BARU] Layout Kartu Office -->
                        <div class="location-group-body">
                            @forelse ($office_tasks as $task)
                                <div class="asset-card">
                                    <div class="asset-card-body">
                                        <h6 class="asset-card-title">{{ $task->nama }}</h6>
                                        <p class="asset-card-info">
                                            IP Address: {{ $task->ip ?? '-' }}
                                        </p>
                                        @php
                                            $badgeClass = getBadgeClass($task->status);
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ $task->status }}</span>
                                        <p class="small text-muted mt-2" style="white-space: normal; min-height: 40px;">
                                            @if ($task->notes)
                                                <strong>Notes:</strong> {{ $task->notes }}<br>
                                            @endif
                                            @if ($task->outstanding)
                                                <strong>Outstanding:</strong> {{ $task->outstanding }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="asset-card-footer">
                                        @php
                                            // LOGIKA TOMBOL:
                                            // Jika Authorized -> "Update Status" (Biru)
                                            // Jika TIDAK Authorized -> "Lihat Detail" (Abu-abu Outline)
                                            $btnText = $isAuthorized ? 'Update Status' : 'Lihat Detail';
                                            $btnClass = $isAuthorized ? 'btn-primary' : 'btn-outline-secondary';
                                        @endphp

                                        <button type="button"
                                            class="btn {{ $btnClass }} btn-sm w-100 {{ $isAuthorized || $isOpertaionAndIT ? 'authorized' : '' }}"
                                            data-bs-toggle="modal" data-bs-target="#UpdateTaskModal"
                                            data-id-task="{{ $task->id_task }}" data-task=""
                                            data-nama-gate="Office: {{ $task->nama }}"
                                            data-status="{{ $task->status }}"
                                            data-executor="{{ $task->executor ?? '' }}"
                                            data-notes="{{ $task->notes }}"
                                            data-outstanding="{{ $task->outstanding }}"
                                            data-bukti-pekerjaan="{{ $task->bukti_pekerjaan ? asset('storage/bukti_pekerjaan/' . $task->bukti_pekerjaan) : '' }}">
                                            {{ $btnText }}
                                        </button>

                                        {{-- Tombol Edit Info & Hapus: HANYA MUNCUL JIKA AUTHORIZED --}}
                                        @if ($isAuthorized)
                                            <button type="button" class="btn btn-outline-warning btn-sm"
                                                data-bs-toggle="modal" data-bs-target="#EditOfficeInfoModal"
                                                data-nama="{{ $task->nama }}" data-ip="{{ $task->ip }}"
                                                title="Edit Info">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                data-bs-toggle="modal" data-bs-target="#DeleteOfficeModal"
                                                data-nama-office="{{ $task->nama }}" title="Hapus Asset">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4 w-100">
                                    Belum ada data tugas untuk Asset Office.
                                </div>
                            @endforelse
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <br>


        {{-- =============================================================================== --}}
        {{-- Bagian untuk CUSTOM TASKS (Tidak berubah) --}}
        {{-- =============================================================================== --}}
        <div id="custom-tasks-container">
            {{-- Loop untuk menampilkan custom tasks yang sudah ada dari database --}}
            @if (isset($customTasks))
                @foreach ($customTasks as $customTask)
                    {{-- Sertakan variabel isAuthorized ke partial view --}}
                    @include('_custom_task_card', [
                        'customTask' => $customTask,
                        'isAuthorized' => $isAuthorized,
                    ])
                @endforeach
            @endif
        </div>

        {{-- Tombol untuk memunculkan modal pembuatan task baru hanya untuk pengguna yang berwenang --}}
        @if ($isAuthorized)
            <div class="d-grid gap-2 mt-4">
                <button class="btn btn-lg btn-outline-primary" id="create-custom-task-btn" data-bs-toggle="modal"
                    data-bs-target="#createCustomTaskModal">
                    <i class="bi bi-plus-circle-dotted"></i> Create Custom Task
                </button>
            </div>
        @endif

        {{-- Template Kartu Baru (disembunyikan, untuk di-clone oleh JavaScript) --}}
        <div id="custom-task-template" style="display: none;">
            @include('_custom_task_card', ['customTask' => null, 'isAuthorized' => $isAuthorized])
        </div>


        {{-- =============================================================================== --}}
        {{-- =============================================================================== --}}
        {{-- MODALS SECTION --}}
        {{-- =============================================================================== --}}
        {{-- =============================================================================== --}}


        <!-- =============================================================================== -->
        <!-- [BARU] Modal Detail Aset (untuk PM/PK) -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="AssetDetailModal" tabindex="-1" aria-labelledby="AssetDetailModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="AssetDetailModalLabel">Detail Access: </h5>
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
                                        <strong>PC Name:</strong>
                                        <span id="detail_modal_nama_gate" class="text-muted"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>IP Address:</strong>
                                        <span id="detail_modal_ip" class="text-muted"></span>
                                    </div>
                                </div>
                                @if ($isAuthorized)
                                    <hr>
                                    <button type="button" class="btn btn-outline-warning btn-sm"
                                        id="detail_modal_edit_btn" data-bs-toggle="modal"
                                        data-bs-target="#EditGateInfoModal">
                                        <i class="bi bi-pencil-square me-1"></i> Edit Info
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
                                    <!-- Contoh item:
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="component-list-item">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="component-name">DISPENSER</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="d-flex align-items-center gap-2">
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="component-status"><span class="badge bg-warning text-dark">Belum Dikerjakan</span></span>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    <button class="btn btn-primary btn-sm">Update</button>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>


        <!-- =============================================================================== -->
        <!-- [BARU] Modal untuk Tambah Asset Office -->
        <!-- =============================================================================== -->
        <div class="modal fade" id="AddOfficeModal" tabindex="-1" aria-labelledby="AddOfficeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="AddOfficeModalLabel">Tambah Asset Office Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('tasks.v2.office.store', ['project_code' => $project_code]) }}"
                        method="POST">
                        @csrf
                        <div class="modal-body">
                            {{-- [DIUBAH] Tampilkan date picker hanya jika ini adalah pembuatan pertama kali --}}
                            @if ($office_tasks->isEmpty())
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Timeline Office</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-calendar-start"></i></span>
                                        <input type="text" name="start_date" class="form-control datepicker-office"
                                            placeholder="Start Date" required>
                                        <span class="input-group-text">s/d</span>
                                        <span class="input-group-text"><i class="bi bi-calendar-end"></i></span>
                                        <input type="text" name="end_date" class="form-control datepicker-office"
                                            placeholder="End Date" required>
                                    </div>
                                </div>
                                <hr>
                            @endif

                            <div class="mb-3">
                                <label for="modal_office_name" class="form-label">Nama Asset Office</label>
                                <input type="text" class="form-control" id="modal_office_name" name="nama"
                                    placeholder="e.g., admin-164" required>
                            </div>
                            <div class="mb-3">
                                <label for="modal_office_ip" class="form-label">IP Address</label>
                                <input type="text" class="form-control" id="modal_office_ip" name="ip"
                                    placeholder="e.g., 10.18.96.51" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-floppy-fill me-1"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        {{-- =============================================================================== --}}
        {{-- [BARU] Modal untuk Tambah Access Baru --}}
        {{-- =============================================================================== --}}
        <div class="modal fade" id="AddAccessModal" tabindex="-1" aria-labelledby="AddAccessModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="AddAccessModalLabel">Tambah Access Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="addAccessForm" method="POST"
                        action="{{ route('tasks.v2.add.access', ['project_code' => $project_code]) }}">
                        @csrf
                        <div class="modal-body">
                            <input type="hidden" name="tipe_gate" id="modal_add_tipe_gate">

                            <div class="mb-3">
                                <label for="modal_add_nama_kantong" class="form-label">Nama Kantong</label>
                                {{-- [FIX] Select options are now populated by JavaScript --}}
                                <select name="nama_kantong" id="modal_add_nama_kantong" class="form-select" required>
                                    <option value="" disabled selected>Pilih Kantong</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="modal_add_jenis" class="form-label">Jenis Kendaraan</label>
                                <select name="jenis" id="modal_add_jenis" class="form-select" required>
                                    <option value="Mobil">Mobil</option>
                                    <option value="Motor">Motor</option>
                                    <option value="Loading">Loading</option>
                                    <option value="Fastlane">Fastlane</option>
                                    <option value="MIX">MIX</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="modal_add_jumlah" class="form-label">Jumlah Gate</label>
                                <input type="number" name="jumlah" id="modal_add_jumlah" class="form-control"
                                    value="1" min="1" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Simpan & Buat Tugas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        {{-- [BARU] Modal untuk Membuat Custom Task --}}
        <div class="modal fade" id="createCustomTaskModal" tabindex="-1" aria-labelledby="createCustomTaskModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="createCustomTaskModalLabel">Buat Task Kustom Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="new_task_title" class="form-label">Judul Task</label>
                            <input type="text" class="form-control" id="new_task_title"
                                placeholder="Masukkan judul untuk kartu task" value="Judul Kustom Baru">
                        </div>
                        <hr>
                        <h6>Kolom Tabel</h6>
                        <div id="new_task_columns_container">
                            {{-- Input untuk nama kolom akan ditambahkan di sini oleh JavaScript --}}
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-info mt-2" id="add_new_column_field_btn"><i
                                class="bi bi-plus-circle"></i> Tambah Field
                            Kolom</button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="confirm_create_task_btn">Buat
                            Kartu</button>
                    </div>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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

        <div class="modal fade" id="DeleteOfficeModal" tabindex="-1" aria-labelledby="DeleteOfficeModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="DeleteOfficeModalLabel">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="deleteOfficeForm" method="POST"
                        action="{{ route('tasks.v2.office.destroy', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <input type="hidden" name="nama" id="delete_office_nama">
                            <p>Apakah Anda yakin ingin menghapus seluruh baris office asset <strong
                                    id="officeNameToDelete"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="UpdateTaskModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateTaskModalTitle">Update Task Progress</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('tasks.v2.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="id_task" id="modal_id_task">

                            <div class="mb-3">
                                <label class="form-label">Nama Gate:</label>
                                <input type="text" class="form-control" id="modal_nama_gate" readonly>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nama Task:</label>
                                <input type="text" class="form-control" id="modal_task" readonly>
                            </div>

                            <div class="mb-3">
                                <label for="modal_status" class="form-label">Status:</label>
                                <select class="form-select" name="status" id="modal_status">
                                    <option value="Belum Dikerjakan">Belum Dikerjakan</option>
                                    <option value="Terpasang">Terpasang</option>
                                    <option value="Aktif">Aktif</option>
                                    <option value="Belum Aktif">Belum Aktif</option>
                                    <option value="Tidak Pakai">Tidak Pakai</option>
                                    <option value="Terseting Belum Terpasang">Terseting Belum Terpasang</option>
                                    <option value="Belum Ada Asset">Belum Ada Asset</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="modal_executor" class="form-label">Executor:</label>
                                <input type="text" class="form-control" id="modal_executor" name="executor" required>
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

                            <div id="view-bukti-container" class="mb-3" style="display: none;">
                                <label class="form-label">Bukti Pekerjaan Saat Ini:</label>
                                <div>
                                    <a id="view-bukti-link" href="#" target="_blank" class="btn btn-info btn-sm">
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

        <div class="modal fade modal-xl" id="CreateTaskModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title" id="exampleModalLabel">Create Tasks</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('create.task') }}" method="POST">
                            @csrf
                            @foreach ($kantongs as $index => $kantong)
                                <div class="fw-bold">{{ $kantong->nama_kantong }}</div>
                                @php
                                    $Access = $accessData
                                        ->where('nama_kantong', $kantong->nama_kantong)
                                        ->where('project_code', $project_code);
                                    $no = 1;
                                    $index += 0;
                                @endphp
                                @foreach ($Access as $access)
                                    @php
                                        // An array of all possible tasks. This makes it easier to manage.
                                        $tasks = [
                                            'DESPENSER',
                                            'CPU',
                                            'INTERCOM',
                                            'PA2KIT',
                                            'PRINTER',
                                            'READER RFID',
                                            'BARCODE',
                                            'SPEAKER & AMPLY',
                                            'UPS',
                                            'MONITOR',
                                            'TIANG CAMERA NOPOL',
                                            'HOUSING',
                                            'CAM NOPOL',
                                            'CAM WAJAH',
                                            'STATUS LPR',
                                            'STATUS WUZZ',
                                            'STATUS VO',
                                            'STATUS INET',
                                            'DISPLAY TARIF',
                                            'BOOMGATE',
                                            'STATUS GATE',
                                        ];
                                    @endphp


                                    @for ($i = 1; $i <= $access->entry_access; $i++)
                                        Access Entry {{ $access->jenis_kendaraan }} No [{{ $i }}]<br>


                                        @foreach ($tasks as $task)
                                            <div class="d-none">

                                                <input type="text" name="project_code[]"
                                                    value="{{ $project_code }}">
                                                <input type="text" name="nama_kantong[]"
                                                    value="{{ $kantong->nama_kantong }}">
                                                <input type="text" name="nama_access[]"
                                                    value="Access Entry {{ $access->jenis_kendaraan }} No [{{ $i }}]">
                                                <input type="text" name="task[]" value="{{ $task }}"><br>
                                            </div>
                                        @endforeach
                                    @endfor

                                    @for ($i = 1; $i <= $access->exit_access; $i++)
                                        Access Exit {{ $access->jenis_kendaraan }} No [{{ $i }}]<br>

                                        {{-- This loop iterates through the predefined list of tasks for each exit. --}}
                                        @foreach ($tasks as $task)
                                            <div class="d-none">
                                                {{-- These hidden inputs store metadata for each task record. --}}
                                                <input type="text" name="project_code[]"
                                                    value="{{ $project_code }}">
                                                <input type="text" name="nama_kantong[]"
                                                    value="{{ $kantong->nama_kantong }}">
                                                <input type="text" name="nama_access[]"
                                                    value="Access Exit {{ $access->jenis_kendaraan }} No [{{ $i }}]">

                                                {{-- This hidden input stores the specific task name from the array. --}}
                                                <input type="text" name="task[]" value="{{ $task }}"><br>
                                            </div>
                                        @endforeach
                                    @endfor
                                @endforeach
                                <div id="add-admin-task-{{ $index }}"
                                    data-nama-kantong="{{ $kantong->nama_kantong }}">
                                    <button class="btn btn-sm btn-secondary" type="button"
                                        onclick="addAdminTask({{ $index }})">Add
                                        Admin
                                        Task</button>
                                </div><br>
                            @endforeach
                            <br>
                            <button class="btn submitbutton" type="submit">Create Task</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="ChecklistModal">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    @php
                        $percentage = $totalItemCount > 0 ? ($totalItemSesuaiCount / $totalItemCount) * 100 : 0;
                    @endphp

                    <div class="modal-header float-left" style="width: 100%;">
                        <div style="width: 100%;">
                            <h2 class="fw-bold">Item Checklist {{ $totalItemSesuaiCount }} of
                                {{ $totalItemCount }}</h2>

                            <div class="progress mt-2" style="height: 25px;">
                                <div class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                                    role="progressbar" style="width: {{ $percentage }}%;"
                                    aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100">
                                    <!-- Menampilkan teks persentase yang sudah dibulatkan -->
                                    {{ round($percentage) }}%
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="modal-body">
                        @php
                            $no = 1;
                        @endphp
                        <table id="myDataTable" class="table table-hover"
                            style="max-width: 1500px; border-collapse: collapse; border: 1px solid #b3b3b3;">
                            <thead>
                                <tr class="table-secondary">
                                    <th>No</th>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Nomor POR/IR</th>
                                    <th>Bukti</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                {{-- Loop baru untuk item yang sudah digabungkan --}}
                                @forelse ($groupedItems as $item)
                                    <tr class="{{ $item->status == 'Tidak Sesuai' ? 'table-danger' : '' }}">
                                        <td>{{ $no++ }}</td>
                                        <td>{{ $item->nama_item }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td> <!-- [BARU] Kolom untuk POR/IR -->
                                            @if (isset($item->por_ir_list) && is_array($item->por_ir_list) && !empty($item->por_ir_list))
                                                @foreach ($item->por_ir_list as $por_ir_number)
                                                    @php
                                                        // [LOGIKA BARU] Tentukan style badge
                                                        $badgeClass = 'bg-dark'; // Default
                                                        if (strtoupper($por_ir_number) == 'PARKEE') {
                                                            $badgeClass = 'bg-danger'; // Badge hijau untuk PARKEE
                                                        }
                                                    @endphp
                                                    {{-- [MODIFIKASI] Dibuat badge agar rapi --}}
                                                    <span class="badge {{ $badgeClass }} fw-normal mb-1"
                                                        style="white-space: normal; text-align: left;">
                                                        {{ $por_ir_number }}
                                                    </span><br>
                                                @endforeach
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->bukti_foto)
                                                <a href="{{ asset('storage/bukti_foto/' . $item->bukti_foto) }}"
                                                    class="btn btn-info btn-sm" target="_blank">
                                                    <i class="bi bi-images me-1"></i> View Image
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($isOperation || $isAuthorizedViewChecklist)
                                                @php
                                                    // LOGIKA VISUAL TOMBOL
                                                    // Operation & IT -> Update (Biru)
                                                    // Lainnya -> Lihat (Abu-abu Outline)
                                                    $btnClass = $isOperation ? 'btn-primary' : 'btn-secondary';
                                                    $btnText = $isOperation ? 'Update' : 'Lihat';
                                                    $btnIcon = $isOperation ? 'bi-pencil' : 'bi-eye';
                                                @endphp

                                                <button type="button"
                                                    class="btn {{ $btnClass }} btn-sm edit-item-group-btn"
                                                    data-bs-toggle="modal" data-bs-target="#UpdateItemGroupModal"
                                                    data-item-name="{{ $item->nama_item }}"
                                                    data-quantity="{{ $item->quantity }}"
                                                    data-status="{{ $item->status }}"
                                                    data-original-items="{{ $item->original_items }}">
                                                    <i class="bi {{ $btnIcon }} me-1"></i>
                                                    {{ $btnText }}
                                                </button>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">No checklist items found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- [BARU] Modal untuk memperbarui grup item --}}
        <div class="modal fade" id="UpdateItemGroupModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="updateItemGroupModalTitle">Edit Item Group</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST" action="{{ route('update.item.group') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" id="group_original_items" name="original_items">

                            <div class="mb-3">
                                <label for="group_nama_item" class="form-label">Nama Item:</label>
                                <input type="text" class="form-control" id="group_nama_item" name="nama_item"
                                    readonly>
                            </div>
                            <div class="mb-3">
                                <label for="group_quantity" class="form-label">Total Quantity:</label>
                                <input type="number" class="form-control" id="group_quantity" name="quantity" readonly>
                            </div>
                            <div class="mb-3" id="group_bukti_section">
                                <label for="group_bukti" class="form-label">Upload Bukti Baru (Opsional):</label>
                                <input type="file" class="form-control" id="group_bukti" name="bukti_foto">
                                <small class="form-text text-muted">Jika tidak diisi, bukti foto lama tidak akan
                                    berubah.</small>
                            </div>
                            <div class="mb-3">
                                <label for="group_status" class="form-label">Status:</label>
                                <select class="form-select" id="group_status" name="status">
                                    <option value="Sesuai">Sesuai</option>
                                    <option value="Tidak Sesuai">Tidak Sesuai</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="saveItemGroupChangesBtn">Save
                                Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Modal lama disembunyikan karena tidak lagi digunakan secara langsung dari checklist utama --}}
        <div class="modal fade" id="UpdateItemEntryModal" style="display: none;" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Item Entry</h5>
                    </div>
                    <form method="POST" action="{{ route('update.item.entry') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" id="id_entry" name="id_entry">
                            <div>
                                <label for="nama_item" class="form-label">Nama Item:</label>
                                <input type="text" class="form-control" id="nama_item_entry" name="nama_item">
                            </div>
                            <div>
                                <label for="quantity" class="form-label">Quantity:</label>
                                <input type="number" class="form-control" id="quantity_entry" name="quantity">
                            </div>
                            <div>
                                <label for="bukti" class="form-label">Bukti Foto:</label>
                                <input type="file" class="form-control" id="bukti" name="bukti_foto"
                                    required>
                            </div>
                            <div>
                                <label for="status" class="form-label">Status:</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Tidak Sesuai">Tidak Sesuai</option>
                                    <option value="Sesuai">Sesuai</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="UpdateItemExitModal" style="display: none;" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Item Exit</h5>
                    </div>
                    <form method="POST" action="{{ route('update.item.exit') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" class="form-control" id="id_exit" name="id_exit">
                            <div>
                                <label for="nama_item" class="form-label">Nama Item:</label>
                                <input type="text" class="form-control" id="nama_item_exit" name="nama_item">
                            </div>
                            <div>
                                <label for="quantity" class="form-label">Quantity:</label>
                                <input type="number" class="form-control" id="quantity_exit" name="quantity">
                            </div>
                            <div>
                                <label for="bukti" class="form-label">Bukti Foto:</label>
                                <input type="file" class="form-control" id="bukti" name="bukti_foto"
                                    required>
                            </div>
                            <div>
                                <label for="status" class="form-label">Status:</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Tidak Sesuai">Tidak Sesuai</option>
                                    <option value="Sesuai">Sesuai</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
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
                        <h5 class="modal-title" id="EditGroupModalLabel">Edit Nama Kantong</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    {{-- UBAH ACTION KE tasks.v2.group.update --}}
                    <form id="editGroupForm" method="POST"
                        action="{{ route('tasks.v2.group.update', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="old_group_name" id="edit_old_group_name">
                            <input type="hidden" name="group_type" id="edit_group_type">

                            <div class="mb-3">
                                <label for="edit_new_group_name" class="form-label">Nama Kantong Baru</label>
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
                        <h5 class="modal-title" id="DeleteGroupModalLabel">Konfirmasi Hapus Kantong</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    {{-- UBAH ACTION KE tasks.v2.group.destroy --}}
                    <form id="deleteGroupForm" method="POST"
                        action="{{ route('tasks.v2.group.destroy', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <input type="hidden" name="group_name" id="delete_group_name">
                            <input type="hidden" name="group_type" id="delete_group_type">
                            <p>Apakah Anda yakin ingin menghapus kantong <strong id="groupNameToDelete"></strong>? <br>
                                <span class="text-danger">Peringatan: Ini akan menghapus kantong beserta SEMUA Gate/Access
                                    di dalamnya.</span>
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="UpdateItemAdminModal" style="display: none;" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Item Admin</h5>
                    </div>
                    <form method="POST" action="{{ route('update.item.admin') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" class="form-control" id="id_admin" name="id_admin">
                            <div>
                                <label for="nama_item" class="form-label">Nama Item:</label>
                                <input type="text" class="form-control" id="nama_item_admin" name="nama_item">
                            </div>
                            <div>
                                <label for="quantity" class="form-label">Quantity:</label>
                                <input type="number" class="form-control" id="quantity_admin" name="quantity">
                            </div>
                            <div>
                                <label for="bukti" class="form-label">Bukti Foto:</label>
                                <input type="file" class="form-control" id="bukti" name="bukti_foto"
                                    required>
                            </div>
                            <div>
                                <label for="status" class="form-label">Status:</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Tidak Sesuai">Tidak Sesuai</option>
                                    <option value="Sesuai">Sesuai</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="UpdateItemRambuModal" style="display: none;" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Item Rambu</h5>
                    </div>
                    <form method="POST" action="{{ route('update.item.rambu') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" class="form-control" id="id_rambu" name="id_rambu">
                            <div>
                                <label for="nama_item" class="form-label">Nama Item:</label>
                                <input type="text" class="form-control" id="nama_item_rambu" name="nama_item">
                            </div>
                            <div>
                                <label for="quantity" class="form-label">Quantity:</label>
                                <input type="number" class="form-control" id="quantity_rambu" name="quantity">
                            </div>
                            <div>
                                <label for="bukti" class="form-label">Bukti Foto:</label>
                                <input type="file" class="form-control" id="bukti" name="bukti_foto"
                                    required>
                            </div>
                            <div>
                                <label for="status" class="form-label">Status:</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="Tidak Sesuai">Tidak Sesuai</option>
                                    <option value="Sesuai">Sesuai</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save Changes</button>
                        </div>
                    </form>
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

        <!-- START: MODAL BARU UNTUK EDIT INFO OFFICE -->
        <div class="modal fade" id="EditOfficeInfoModal" tabindex="-1" aria-labelledby="EditOfficeInfoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="EditOfficeInfoModalLabel">Edit Informasi Office Asset</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form method="POST"
                        action="{{ route('tasks.v2.office.update', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="old_nama" id="edit_office_old_nama">
                            <div class="mb-3">
                                <label for="edit_office_nama" class="form-label">Nama Asset Office</label>
                                <input type="text" class="form-control" id="edit_office_nama" name="nama"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_office_ip" class="form-label">Alamat IP</label>
                                <input type="text" class="form-control" id="edit_office_ip" name="ip"
                                    required>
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
        <!-- END: MODAL BARU UNTUK EDIT INFO OFFICE -->

        <!-- START: MODAL BARU UNTUK EDIT INFO GATE (PM/PK) -->
        <div class="modal fade" id="EditGateInfoModal" tabindex="-1" aria-labelledby="EditGateInfoModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="EditGateInfoModalLabel">Edit Informasi Gate</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form method="POST"
                        action="{{ route('tasks.v2.gate.update', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="old_nama_gate" id="edit_gate_old_nama_gate">
                            {{-- [FIX] Tambahkan hidden input untuk nama_kantong --}}
                            <input type="hidden" name="nama_kantong" id="edit_gate_nama_kantong">
                            <div class="mb-3">
                                <label for="edit_gate_nama_gate" class="form-label">PC Name</label>
                                <input type="text" class="form-control" id="edit_gate_nama_gate" name="nama_gate"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_gate_ip_address" class="form-label">IP Address</label>
                                <input type="text" class="form-control" id="edit_gate_ip_address"
                                    name="ip_address">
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
        <!-- END: MODAL BARU UNTUK EDIT INFO GATE (PM/PK) -->

        <!-- START: MODAL BARU UNTUK DELETE GATE (PM/PK) -->
        <div class="modal fade" id="DeleteGateModal" tabindex="-1" aria-labelledby="DeleteGateModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="DeleteGateModalLabel">Konfirmasi Hapus Gate</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <form id="deleteGateForm" method="POST"
                        action="{{ route('tasks.v2.gate.destroy', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('DELETE')
                        <div class="modal-body">
                            <input type="hidden" name="nama_gate" id="delete_gate_nama_gate">
                            <p>Apakah Anda yakin ingin menghapus seluruh baris untuk gate <strong
                                    id="gateNameToDelete"></strong>? Tindakan ini akan menghapus semua task terkait dan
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
        <!-- END: MODAL BARU UNTUK DELETE GATE (PM/PK) -->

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
                    <!-- [DIUBAH] Atribut action akan diisi oleh JavaScript -->
                    <form id="editTimelineForm" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <!-- [DIUBAH] Input hidden untuk 'type' dihapus dari sini -->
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


        @if ($errors->any())
            <div class="toast-container position-fixed top-0 end-0">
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
            // Definisikan variabel otorisasi
            const isAuthorized = {{ $isAuthorized ? 'true' : 'false' }};
            const isOpertaionAndIT = {{ $isOpertaionAndIT ? 'true' : 'false' }};
            const authUserName = "{{ auth()->check() ? auth()->user()->name : 'Guest' }}";
            const projectCode = '{{ $project_code }}';

            // Definisikan status yang dianggap "DONE" untuk IT
            const itDoneStatus = ['Terpasang', 'Aktif', 'Tidak Pakai'];

            // [BARU] Variabel global untuk melacak tombol yang sedang diedit
            let currentUpdateBtn = null;

            // [BARU] Fungsi Helper Badge Class
            const getBadgeClass = (status) => {
                switch (status) {
                    case 'Terpasang':
                        return 'bg-primary';
                    case 'Aktif':
                        return 'bg-success';
                    case 'Belum Aktif':
                        return 'bg-danger';
                    case 'Tidak Pakai':
                        return 'bg-secondary';
                    case 'Belum Dikerjakan':
                        return 'bg-warning text-dark';
                    case 'Terseting Belum Terpasang':
                        return 'bg-info text-dark';
                    case 'Belum Ada Asset':
                        return 'bg-light text-dark';
                    default:
                        return 'bg-dark';
                }
            };

            // Inisialisasi Flatpickr
            flatpickr(".datepicker-office", {
                dateFormat: "Y-m-d"
            });
            flatpickr(".datepicker-timeline", {
                dateFormat: "Y-m-d"
            });

            // Elemen DOM
            const updateTaskModalEl = document.getElementById('UpdateTaskModal');
            const updateTaskForm = updateTaskModalEl ? updateTaskModalEl.querySelector('form') : null;
            const assetDetailModal = document.getElementById('AssetDetailModal');

            // ============================================================
            // [FUNGSI UTAMA] HITUNG ULANG PROGRESS (LIVE UPDATE)
            // ============================================================
            function updateProgressUI() {
                let globalTotal = 0;
                let globalDone = 0;

                // 1. Update Progress PM & PK (Berdasarkan JSON di tombol kartu)
                // Selektor ini mencari tombol di tab PM dan PK yang punya data-tasks-json
                const assetButtons = document.querySelectorAll('button[data-tasks-json]');

                assetButtons.forEach(btn => {
                    const card = btn.closest('.asset-card');
                    if (!card) return;

                    let tasksData = JSON.parse(btn.getAttribute('data-tasks-json'));
                    let cardTotal = 0;
                    let cardDone = 0;

                    // Loop JSON object
                    for (let key in tasksData) {
                        // Cek jika item valid
                        if (tasksData[key] && tasksData[key].status) {
                            cardTotal++;
                            if (itDoneStatus.includes(tasksData[key].status)) {
                                cardDone++;
                            }
                        }
                    }

                    // Update Progress Bar di Kartu Aset
                    const percentage = cardTotal > 0 ? (cardDone / cardTotal) * 100 : 0;
                    const progressBar = card.querySelector('.progress-bar');
                    const progressText = card.querySelector('.progress-info span:last-child');

                    if (progressBar) {
                        progressBar.style.width = `${percentage}%`;
                        progressBar.setAttribute('aria-valuenow', percentage);
                        if (percentage === 100) {
                            progressBar.classList.remove('bg-primary', 'bg-danger'); // Hapus warna lama
                            progressBar.classList.add('bg-success');
                        }
                    }
                    if (progressText) {
                        progressText.textContent = `${cardDone}/${cardTotal}`;
                    }

                    // Tambahkan ke Global
                    globalTotal += cardTotal;
                    globalDone += cardDone;
                });

                // 2. Update Progress Accordion (PM & PK - Header Kantong)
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

                // 3. Update Progress OFFICE (Berdasarkan Kartu Langsung)
                const officePane = document.getElementById('office-pane');
                if (officePane) {
                    const officeButtons = officePane.querySelectorAll('button[data-status]');
                    officeButtons.forEach(btn => {
                        globalTotal++;
                        const status = btn.getAttribute('data-status');
                        if (itDoneStatus.includes(status)) {
                            globalDone++;
                        }
                    });
                }

                // 4. Update Global Progress (Top Card)
                const globalPercentage = globalTotal > 0 ? (globalDone / globalTotal) * 100 : 0;
                // Selektor spesifik untuk progress bar paling atas
                const topCard = document.querySelector('.card-header.bg-white.border-0.pt-4.px-4');
                if (topCard) {
                    const globalProgressBar = topCard.querySelector('.progress-bar');
                    const globalTextTitle = topCard.querySelector(
                        '.d-flex.justify-content-between.mb-1 .small.fw-bold');
                    const globalTextBar = topCard.querySelector('.progress-bar span');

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
            // LOGIKA AJAX UPDATE STATUS
            // ============================================================

            // 1. Setup Modal saat dibuka
            if (updateTaskModalEl) {
                updateTaskModalEl.addEventListener('show.bs.modal', function(event) {
                    currentUpdateBtn = event.relatedTarget;
                    if (!currentUpdateBtn) return;

                    const modal = this;
                    // Ambil data dari tombol
                    const idTask = currentUpdateBtn.getAttribute('data-id-task');
                    const task = currentUpdateBtn.getAttribute('data-task');
                    const namaGate = currentUpdateBtn.getAttribute('data-nama-gate');
                    const status = currentUpdateBtn.getAttribute('data-status');
                    const notes = currentUpdateBtn.getAttribute('data-notes');
                    const outstanding = currentUpdateBtn.getAttribute('data-outstanding');
                    const buktiPekerjaan = currentUpdateBtn.getAttribute('data-bukti-pekerjaan');

                    // Isi form
                    modal.querySelector('#modal_id_task').value = idTask;
                    modal.querySelector('#modal_task').value = task;
                    modal.querySelector('#modal_nama_gate').value = namaGate;
                    modal.querySelector('#modal_status').value = status;
                    modal.querySelector('#modal_executor').value = authUserName;
                    modal.querySelector('#modal_notes').value = notes || '';
                    modal.querySelector('#modal_outstanding').value = outstanding || '';
                    modal.querySelector('#modal_bukti_pekerjaan').value = '';

                    // Logic hide task name jika kosong (untuk Office)
                    const taskFormGroup = modal.querySelector('#modal_task').closest('.mb-3');
                    if (task && task.trim() !== '') {
                        taskFormGroup.style.display = 'block';
                    } else {
                        taskFormGroup.style.display = 'none';
                    }

                    // Tampilkan link bukti jika ada
                    const viewBuktiContainer = modal.querySelector('#view-bukti-container');
                    const viewBuktiLink = modal.querySelector('#view-bukti-link');
                    if (buktiPekerjaan) {
                        viewBuktiLink.setAttribute('href', buktiPekerjaan);
                        viewBuktiContainer.style.display = 'block';
                    } else {
                        viewBuktiContainer.style.display = 'none';
                    }

                    // Otorisasi UI
                    const statusSelect = modal.querySelector('#modal_status');
                    const submitButton = modal.querySelector('#submit-task-update-btn');
                    const uploadSection = modal.querySelector('#upload-bukti-section');

                    if (isAuthorized || isOpertaionAndIT) {
                        statusSelect.disabled = false;
                        submitButton.style.display = 'block';
                        uploadSection.style.display = 'block';
                    } else {
                        statusSelect.disabled = true;
                        submitButton.style.display = 'none';
                        uploadSection.style.display = 'none';
                    }
                });
            }

            // 2. Handle Submit AJAX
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
                            if (response.ok) return response;
                            throw new Error('Network response was not ok.');
                        })
                        .then(() => {
                            // === UPDATE DOM LIVE ===
                            if (currentUpdateBtn) {
                                const newStatus = document.getElementById('modal_status').value;
                                const newNotes = document.getElementById('modal_notes').value;
                                const newOutstanding = document.getElementById('modal_outstanding')
                                    .value;

                                // A. Update Data Tombol
                                currentUpdateBtn.setAttribute('data-status', newStatus);
                                currentUpdateBtn.setAttribute('data-notes', newNotes);
                                currentUpdateBtn.setAttribute('data-outstanding', newOutstanding);

                                // B. Update Visual Badge (Bisa di List Modal Detail atau Kartu Office)
                                // Cek apakah ini tombol di Office Card (langsung di halaman utama)
                                const officeCard = currentUpdateBtn.closest('.asset-card');
                                const isOfficeCard = officeCard && !assetDetailModal.contains(
                                    currentUpdateBtn);

                                if (isOfficeCard) {
                                    // Update badge di Kartu Office
                                    const badge = officeCard.querySelector('.asset-card-body .badge');
                                    if (badge) {
                                        badge.className = `badge ${getBadgeClass(newStatus)}`;
                                        badge.textContent = newStatus;
                                    }
                                } else {
                                    // Update badge di List Modal Detail (PM/PK)
                                    const container = currentUpdateBtn.closest('.component-list-item');
                                    if (container) {
                                        let badge = container.querySelector('.component-status .badge');
                                        if (badge) {
                                            badge.className = `badge ${getBadgeClass(newStatus)}`;
                                            badge.textContent = newStatus;
                                        }
                                    }

                                    // C. Update JSON Data di Tombol Halaman Utama (Khusus PM/PK)
                                    // Kita perlu mencari tombol "Update Status" yang membuka modal detail ini
                                    // Kita gunakan data-nama-gate yang tersimpan di Header Modal
                                    const detailNamaGate = document.getElementById(
                                        'detail_modal_nama_gate');
                                    if (detailNamaGate) {
                                        // Format text content biasanya "Gate A (PM)" -> kita ambil Gate A nya saja atau gunakan atribut data
                                        // Cara lebih aman: cari tombol edit yang punya data-nama-gate
                                        const editBtn = document.getElementById(
                                            'detail_modal_edit_btn');
                                        if (editBtn) {
                                            const realNamaGate = editBtn.getAttribute('data-nama-gate');

                                            // Cari tombol di halaman utama
                                            // Selector: button[data-nama-gate="..."][data-tasks-json]
                                            // Escape quote just in case
                                            const safeNamaGate = realNamaGate.replace(/"/g, '\\"');
                                            const mainPageBtn = document.querySelector(
                                                `button[data-nama-gate="${safeNamaGate}"][data-tasks-json]`
                                            );

                                            if (mainPageBtn) {
                                                const taskName = currentUpdateBtn.getAttribute(
                                                    'data-task');
                                                let jsonData = JSON.parse(mainPageBtn.getAttribute(
                                                    'data-tasks-json'));

                                                // Update status di JSON
                                                if (jsonData[taskName]) {
                                                    jsonData[taskName].status = newStatus;
                                                    // Simpan balik
                                                    mainPageBtn.setAttribute('data-tasks-json', JSON
                                                        .stringify(jsonData));
                                                }
                                            }
                                        }
                                    }
                                }
                            }

                            // D. Tutup Modal
                            const modalInstance = bootstrap.Modal.getInstance(updateTaskModalEl);
                            if (modalInstance) modalInstance.hide();

                            // E. Hitung Ulang Semua Progress
                            updateProgressUI();
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Gagal menyimpan data. Silakan coba lagi.');
                        })
                        .finally(() => {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalBtnText;
                        });
                });
            }

            // ============================================================
            // SETUP MODAL LAINNYA
            // ============================================================

            // Modal Detail Aset (PM/PK)
            if (assetDetailModal) {
                assetDetailModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const modal = this;

                    const namaGate = button.getAttribute('data-nama-gate');
                    const ip = button.getAttribute('data-ip');
                    const tipeGate = button.getAttribute('data-tipe-gate');
                    const tasksJson = button.getAttribute('data-tasks-json');
                    const tasksData = JSON.parse(tasksJson);
                    const taskColumns = @json($taskColumns); // Ambil dari PHP

                    modal.querySelector('#AssetDetailModalLabel').textContent = 'Detail Access: ' +
                        namaGate;
                    modal.querySelector('#detail_modal_nama_gate').textContent = namaGate + ' (' +
                        tipeGate + ')';
                    modal.querySelector('#detail_modal_ip').textContent = ip;

                    const editBtn = modal.querySelector('#detail_modal_edit_btn');
                    if (editBtn) {
                        editBtn.setAttribute('data-nama-gate', namaGate);
                        editBtn.setAttribute('data-ip-address', ip);
                        // Coba cari nama kantong dari accordion parent
                        const kantongCard = button.closest('.location-group-card');
                        let namaKantong = '';
                        if (kantongCard) {
                            namaKantong = kantongCard.querySelector('.accordion-button h5').textContent;
                        }
                        editBtn.setAttribute('data-nama-kantong', namaKantong);
                    }

                    const componentList = modal.querySelector('#detail_modal_component_list');
                    componentList.innerHTML = '';

                    taskColumns.forEach(taskName => {
                        const task = tasksData[taskName];
                        if (!task) return;

                        const status = task.status || 'Belum Ada Asset';
                        const badgeClass = getBadgeClass(status);

                        const item = document.createElement('div');
                        item.className = 'component-list-item';

                        let updateButtonHtml = '';

                        // Tampilkan tombol jika task memiliki ID (sudah dibuat)
                        if (task.id_task) {
                            // LOGIKA TOMBOL JS:
                            // isAuthorized didefinisikan di awal script PHP: const isAuthorized = {{ $isAuthorized ? 'true' : 'false' }};
                            const btnText = isAuthorized ? 'Update' : 'Lihat';
                            const btnClass = isAuthorized ? 'btn-primary' : 'btn-outline-secondary';

                            updateButtonHtml = `
        <button class="btn ${btnClass} btn-sm" 
                data-bs-toggle="modal" 
                data-bs-target="#UpdateTaskModal"
                data-id-task="${task.id_task}"
                data-task="${taskName}"
                data-nama-gate="${namaGate}"
                data-status="${status}"
                data-executor="${task.executor || ''}"
                data-notes="${task.notes || ''}"
                data-outstanding="${task.outstanding || ''}"
                data-bukti-pekerjaan="${task.bukti_pekerjaan || ''}">
            ${btnText}
        </button>`;
                        }

                        item.innerHTML = `
    <div><span class="component-name">${taskName}</span></div>
    <div class="d-flex align-items-center gap-2">
        <span class="component-status"><span class="badge ${badgeClass}">${status}</span></span>
        ${updateButtonHtml}
    </div>`;
                        componentList.appendChild(item);
                    });
                });
            }

            // Setup Modal Tambah Access
            const addAccessModal = document.getElementById('AddAccessModal');
            if (addAccessModal) {
                const pmKantongs = @json($pm_kantongs);
                const pkKantongs = @json($pk_kantongs);

                addAccessModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const tipeGate = button.getAttribute('data-tipe-gate');
                    const modal = this;

                    modal.querySelector('#addAccessForm').reset();
                    modal.querySelector('#modal_add_tipe_gate').value = tipeGate;
                    modal.querySelector('#AddAccessModalLabel').textContent = 'Tambah Access Baru (' +
                        tipeGate + ')';

                    const kantongSelect = modal.querySelector('#modal_add_nama_kantong');
                    kantongSelect.innerHTML = '<option value="" disabled selected>Pilih Kantong</option>';

                    const kantongs = (tipeGate === 'PM') ? pmKantongs : pkKantongs;
                    kantongs.forEach(kantong => {
                        if (kantong) {
                            const option = document.createElement('option');
                            option.value = kantong;
                            option.textContent = kantong;
                            kantongSelect.appendChild(option);
                        }
                    });
                });
            }

            // Setup Modal Edit Info Gate
            const editGateInfoModal = document.getElementById('EditGateInfoModal');
            if (editGateInfoModal) {
                editGateInfoModal.addEventListener('show.bs.modal', function(event) {
                    const btn = event.relatedTarget;
                    const modal = this;
                    modal.querySelector('#edit_gate_old_nama_gate').value = btn.getAttribute(
                        'data-nama-gate');
                    modal.querySelector('#edit_gate_nama_gate').value = btn.getAttribute('data-nama-gate');
                    modal.querySelector('#edit_gate_ip_address').value = btn.getAttribute(
                        'data-ip-address');
                    modal.querySelector('#edit_gate_nama_kantong').value = btn.getAttribute(
                        'data-nama-kantong');
                });
            }

            // Setup Modal Hapus Gate
            const deleteGateModal = document.getElementById('DeleteGateModal');
            if (deleteGateModal) {
                deleteGateModal.addEventListener('show.bs.modal', function(event) {
                    const btn = event.relatedTarget;
                    this.querySelector('#gateNameToDelete').textContent = btn.getAttribute(
                        'data-nama-gate');
                    this.querySelector('#delete_gate_nama_gate').value = btn.getAttribute('data-nama-gate');
                });
            }

            // Setup Modal Hapus Office
            const deleteOfficeModal = document.getElementById('DeleteOfficeModal');
            if (deleteOfficeModal) {
                deleteOfficeModal.addEventListener('show.bs.modal', function(event) {
                    const btn = event.relatedTarget;
                    this.querySelector('#officeNameToDelete').textContent = btn.getAttribute(
                        'data-nama-office');
                    this.querySelector('#delete_office_nama').value = btn.getAttribute('data-nama-office');
                });
            }

            // Setup Modal Edit Office Info
            const editOfficeInfoModal = document.getElementById('EditOfficeInfoModal');
            if (editOfficeInfoModal) {
                editOfficeInfoModal.addEventListener('show.bs.modal', function(event) {
                    const btn = event.relatedTarget;
                    this.querySelector('#edit_office_old_nama').value = btn.getAttribute('data-nama');
                    this.querySelector('#edit_office_nama').value = btn.getAttribute('data-nama');
                    this.querySelector('#edit_office_ip').value = btn.getAttribute('data-ip');
                });
            }

            // ============================================================
            // FITUR VIEW HOM & HISTORY
            // ============================================================
            const viewLatestHomBtn = document.getElementById('viewLatestHomBtn');
            if (viewLatestHomBtn) {
                viewLatestHomBtn.addEventListener('click', function() {
                    let historyUrl = "{{ route('hom.index', ['project_code' => ':projectCode']) }}"
                        .replace(':projectCode', projectCode);
                    this.disabled = true;
                    this.innerHTML = `<i class="bi bi-hourglass-split me-2"></i> Loading...`;

                    fetch(historyUrl)
                        .then(r => r.ok ? r.json() : Promise.reject('Gagal'))
                        .then(data => {
                            if (data.history && data.history.length > 0) {
                                let viewUrl = "{{ route('hom.show', ['id' => ':id']) }}".replace(
                                    ':id', data.history[0].id);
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
                        .catch(() => {
                            this.innerHTML =
                                `<i class="bi bi-exclamation-triangle-fill me-2"></i> Error`;
                            setTimeout(() => {
                                this.disabled = false;
                                this.innerHTML = `<i class="bi bi-eye-fill me-2"></i> View HOM`;
                            }, 2000);
                        });
                });
            }

            const homHistoryModalEl = document.getElementById('HomHistoryModal');
            if (homHistoryModalEl) {
                homHistoryModalEl.addEventListener('show.bs.modal', function() {
                    const tbody = document.getElementById('hom_history_table_body');
                    tbody.innerHTML = `<tr><td colspan="4" class="text-center">Loading...</td></tr>`;
                    let url = "{{ route('hom.index', ['project_code' => ':projectCode']) }}".replace(
                        ':projectCode', projectCode);
                    fetch(url).then(r => r.json()).then(data => {
                        tbody.innerHTML = '';
                        if (data.history.length > 0) {
                            data.history.forEach(h => {
                                let viewUrl = "{{ route('hom.show', ['id' => ':id']) }}"
                                    .replace(':id', h.id);
                                let date = new Date(h.created_at).toLocaleString('id-ID');
                                let name = h.uploader ? h.uploader.name : 'N/A';
                                tbody.insertAdjacentHTML('beforeend',
                                    `<tr><td>${date}</td><td>${h.original_name}</td><td>${name}</td><td><a href="${viewUrl}" target="_blank" class="btn btn-primary btn-sm">View</a></td></tr>`
                                );
                            });
                        } else {
                            tbody.innerHTML =
                                `<tr><td colspan="4" class="text-center">Tidak ada riwayat.</td></tr>`;
                        }
                    });
                });
            }

            // Load Project History
            const projectHistoryModalEl = document.getElementById('ProjectHistoryModal');
            if (projectHistoryModalEl) {
                projectHistoryModalEl.addEventListener('show.bs.modal', function() {
                    const tbody = document.getElementById('project_history_table_body');
                    tbody.innerHTML = `<tr><td colspan="6" class="text-center">Loading...</td></tr>`;
                    let url = "{{ route('project.history', ['project_code' => ':projectCode']) }}"
                        .replace(':projectCode', projectCode);
                    fetch(url).then(r => r.json()).then(data => {
                        tbody.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(h => {
                                tbody.insertAdjacentHTML('beforeend',
                                    `<tr><td>${h.tanggal}</td><td>${h.executor}</td><td>${h.action}</td><td>${h.activity}</td><td>${h.keterangan}</td><td>${h.outstanding}</td></tr>`
                                );
                            });
                        } else {
                            tbody.innerHTML =
                                `<tr><td colspan="6" class="text-center">Belum ada riwayat.</td></tr>`;
                        }
                    });
                });
            }
        });
    </script>



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // =======================================================================
            // SCRIPT UNTUK CUSTOM TASK (LOGIKA BARU)
            // =======================================================================
            const isAuthorizedForCustomTask = {{ $isAuthorized ? 'true' : 'false' }};

            const customTasksContainer = document.getElementById('custom-tasks-container');
            const createCustomTaskBtn = document.getElementById('create-custom-task-btn');
            const templateCard = document.getElementById('custom-task-template');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Elemen-elemen Modal Pembuatan Task (Hanya jika pengguna berwenang)
            if (isAuthorizedForCustomTask) {
                const createTaskModalEl = document.getElementById('createCustomTaskModal');
                const createTaskModal = new bootstrap.Modal(createTaskModalEl);
                const confirmCreateBtn = document.getElementById('confirm_create_task_btn');
                const addNewColumnFieldBtn = document.getElementById('add_new_column_field_btn');
                const columnsContainer = document.getElementById('new_task_columns_container');
                const newTaskTitleInput = document.getElementById('new_task_title');

                function addColumnField(value = '') {
                    const colDiv = document.createElement('div');
                    colDiv.className = 'input-group mb-2';
                    colDiv.innerHTML = `
                <input type="text" class="form-control new-column-name" placeholder="Nama Kolom" value="${value}">
                <button class="btn btn-outline-danger remove-column-field-btn" type="button"><i class="bi bi-trash"></i></button>
            `;
                    colDiv.querySelector('.remove-column-field-btn').addEventListener('click', () => colDiv
                        .remove());
                    columnsContainer.appendChild(colDiv);
                }

                createTaskModalEl.addEventListener('show.bs.modal', function() {
                    columnsContainer.innerHTML = '';
                    newTaskTitleInput.value = 'Judul Kustom Baru';
                    addColumnField();
                });

                addNewColumnFieldBtn.addEventListener('click', () => addColumnField());

                confirmCreateBtn.addEventListener('click', () => {
                    const title = newTaskTitleInput.value.trim();
                    const headers = Array.from(columnsContainer.querySelectorAll('.new-column-name'))
                        .map(input => input.value.trim())
                        .filter(name => name !== '');

                    if (!title) {
                        alert('Judul task tidak boleh kosong.');
                        return;
                    }

                    const newCard = templateCard.firstElementChild.cloneNode(true);
                    newCard.setAttribute('data-task-id', '');
                    newCard.querySelector('.card-title-display').textContent = title;
                    newCard.querySelector('.card-title-input').value = title;

                    const table = newCard.querySelector('.custom-task-table');
                    const theadTr = table.querySelector('thead tr');
                    const tbody = table.querySelector('tbody');

                    theadTr.innerHTML = '';
                    tbody.innerHTML = '';

                    headers.forEach(headerText => {
                        const th = document.createElement('th');
                        th.innerHTML =
                            `<span class="header-text">${headerText}</span><input type="text" class="form-control d-none header-input" value="${headerText}">`;
                        theadTr.appendChild(th);
                    });

                    if (headers.length > 0) {
                        const tr = tbody.insertRow();
                        headers.forEach(() => {
                            const td = tr.insertCell();
                            td.innerHTML =
                                '<input type="text" class="form-control" value="">';
                        });
                    }

                    customTasksContainer.appendChild(newCard);
                    initializeCardEventListeners(newCard);
                    createTaskModal.hide();
                });
            }


            function initializeCardEventListeners(card) {
                if (!isAuthorizedForCustomTask) return; // Hentikan jika tidak berwenang

                card.querySelector('.save-btn')?.addEventListener('click', () => saveOrUpdateTask(card));
                card.querySelector('.delete-card-btn')?.addEventListener('click', () => deleteTask(card));
                card.querySelector('.edit-title-btn')?.addEventListener('click', () => toggleTitleEdit(card));

                const addRowBtn = card.querySelector('.add-row-btn');
                if (addRowBtn) {
                    addRowBtn.addEventListener('click', () => {
                        const table = card.querySelector('.custom-task-table');
                        const tbody = table.querySelector('tbody');
                        if (tbody.rows.length > 0) {
                            const newRow = tbody.rows[tbody.rows.length - 1].cloneNode(true);
                            newRow.querySelectorAll('input').forEach(input => input.value = '');
                            tbody.appendChild(newRow);
                        } else {
                            const headers = table.querySelectorAll('thead th');
                            if (headers.length > 0) {
                                const newRow = tbody.insertRow();
                                for (let i = 0; i < headers.length; i++) {
                                    const newCell = newRow.insertCell();
                                    newCell.innerHTML =
                                        '<input type="text" class="form-control" value="">';
                                }
                            }
                        }
                    });
                }

                const removeRowBtn = card.querySelector('.remove-row-btn');
                if (removeRowBtn) {
                    removeRowBtn.addEventListener('click', () => {
                        const table = card.querySelector('.custom-task-table');
                        const rows = table.querySelectorAll('tbody tr');
                        if (rows.length > 1) {
                            rows[rows.length - 1].remove();
                        }
                    });
                }


                const addColBtn = card.querySelector('.add-col-btn');
                if (addColBtn) {
                    addColBtn.addEventListener('click', () => {
                        const table = card.querySelector('.custom-task-table');
                        const newHeaderName = prompt("Masukkan nama header kolom baru:", `Kolom Baru`);
                        if (newHeaderName) {
                            const newTh = document.createElement('th');
                            newTh.innerHTML =
                                `<span class="header-text">${newHeaderName}</span><input type="text" class="form-control d-none header-input" value="${newHeaderName}">`;
                            table.querySelector('thead tr').appendChild(newTh);

                            table.querySelectorAll('tbody tr').forEach(row => {
                                const newTd = document.createElement('td');
                                newTd.innerHTML =
                                    '<input type="text" class="form-control" value="">';
                                row.appendChild(newTd);
                            });
                        }
                    });
                }


                const removeColBtn = card.querySelector('.remove-col-btn');
                if (removeColBtn) {
                    removeColBtn.addEventListener('click', () => {
                        const table = card.querySelector('.custom-task-table');
                        const headers = table.querySelectorAll('thead th');
                        if (headers.length > 1) {
                            headers[headers.length - 1].remove();
                            table.querySelectorAll('tbody tr').forEach(row => {
                                const cells = row.querySelectorAll('td');
                                cells[cells.length - 1].remove();
                            });
                        }
                    });
                }
            }

            document.querySelectorAll('.custom-task-card').forEach(card => {
                initializeCardEventListeners(card);
            });

            function toggleTitleEdit(card) {
                const display = card.querySelector('.card-title-display');
                const input = card.querySelector('.card-title-input');
                const button = card.querySelector('.edit-title-btn');
                const buttonText = button.querySelector('span');

                if (display.classList.contains('d-none')) {
                    display.textContent = input.value;
                    display.classList.remove('d-none');
                    input.classList.add('d-none');
                    buttonText.textContent = 'Edit Judul';
                    button.classList.remove('btn-success');
                    button.classList.add('btn-outline-secondary');
                } else {
                    input.value = display.textContent;
                    display.classList.add('d-none');
                    input.classList.remove('d-none');
                    input.focus();
                    buttonText.textContent = 'Simpan Judul';
                    button.classList.remove('btn-outline-secondary');
                    button.classList.add('btn-success');
                }
            }

            async function saveOrUpdateTask(card) {
                const taskId = card.getAttribute('data-task-id');
                const isUpdate = taskId !== '';

                let url;
                if (isUpdate) {
                    url = "{{ route('custom-tasks.update', ['customTask' => ':taskId']) }}".replace(':taskId',
                        taskId);
                } else {
                    url = "{{ route('custom-tasks.store', ['project_code' => $project_code]) }}";
                }
                const method = isUpdate ? 'PUT' : 'POST';

                const title = card.querySelector('.card-title-display').textContent.trim();
                const headers = Array.from(card.querySelectorAll('thead th .header-text')).map(th => th
                    .textContent.trim());
                const data = Array.from(card.querySelectorAll('tbody tr')).map(row => {
                    const rowData = {};
                    const inputs = row.querySelectorAll('input');
                    headers.forEach((header, index) => {
                        rowData[header] = inputs[index] ? inputs[index].value : '';
                    });
                    return rowData;
                });

                const saveStatus = card.querySelector('.save-status');
                saveStatus.style.display = 'block';
                saveStatus.className = 'save-status alert alert-info';
                saveStatus.textContent = 'Menyimpan...';

                try {
                    const response = await fetch(url, {
                        method: method,
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({
                            title: title,
                            headers: headers,
                            data: data
                        })
                    });

                    const result = await response.json();

                    if (!response.ok) {
                        let errorMessage = result.message || 'Gagal menyimpan data.';
                        if (result.errors) {
                            errorMessage += ' ' + Object.values(result.errors).flat().join(' ');
                        }
                        throw new Error(errorMessage);
                    }

                    saveStatus.className = 'save-status alert alert-success';
                    saveStatus.textContent = result.message;

                    if (!isUpdate && result.task) {
                        card.setAttribute('data-task-id', result.task.id);
                    }

                } catch (error) {
                    console.error('Error:', error);
                    saveStatus.className = 'save-status alert alert-danger';
                    saveStatus.textContent = `Error: ${error.message}`;
                } finally {
                    setTimeout(() => {
                        saveStatus.style.display = 'none';
                    }, 5000);
                }
            }

            async function deleteTask(card) {
                const taskId = card.getAttribute('data-task-id');
                if (!taskId) {
                    card.remove();
                    return;
                }

                if (confirm('Apakah Anda yakin ingin menghapus kartu ini?')) {
                    try {
                        let url = "{{ route('custom-tasks.destroy', ['customTask' => ':taskId']) }}".replace(
                            ':taskId', taskId);

                        const response = await fetch(url, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken
                            }
                        });

                        if (!response.ok) throw new Error('Gagal menghapus kartu dari server.');

                        card.remove();

                    } catch (error) {
                        alert('Gagal menghapus kartu: ' + error.message);
                    }
                }
            }
        });
    </script>

    {{-- Pindahkan script ini ke bawah agar bisa mengakses variabel isAuthorized yang didefinisikan di script sebelumnya --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const isAuthorized = {{ $isAuthorizedViewChecklist ? 'true' : 'false' }};
            const isOpertaionAndIT = {{ $isOpertaionAndIT ? 'true' : 'false' }};

            const editGroupModal = document.getElementById('EditGroupModal');
            if (editGroupModal) {
                editGroupModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const groupName = button.getAttribute('data-group-name');
                    const groupType = button.getAttribute('data-group-type');

                    const modal = this;
                    modal.querySelector('#edit_old_group_name').value = groupName;
                    modal.querySelector('#edit_new_group_name').value = groupName; // Set default value
                    modal.querySelector('#edit_group_type').value = groupType;

                    // Ubah judul modal agar lebih jelas
                    modal.querySelector('#EditGroupModalLabel').textContent = 'Edit Nama Kantong ' +
                        groupType;
                });
            }

            const deleteGroupModal = document.getElementById('DeleteGroupModal');
            if (deleteGroupModal) {
                deleteGroupModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const groupName = button.getAttribute('data-group-name');
                    const groupType = button.getAttribute('data-group-type');

                    const modal = this;
                    modal.querySelector('#groupNameToDelete').textContent = groupName + ' (' + groupType +
                        ')';
                    modal.querySelector('#delete_group_name').value = groupName;
                    modal.querySelector('#delete_group_type').value = groupType;
                });
            }
            const updateItemGroupModal = document.getElementById('UpdateItemGroupModal');
            if (updateItemGroupModal) {
                updateItemGroupModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const modal = this;

                    // Ekstrak informasi dari atribut data-*
                    const itemName = button.getAttribute('data-item-name');
                    const quantity = button.getAttribute('data-quantity');
                    const status = button.getAttribute('data-status');
                    const originalItems = button.getAttribute('data-original-items');

                    // Perbarui konten modal
                    modal.querySelector('#group_nama_item').value = itemName;
                    modal.querySelector('#group_quantity').value = quantity;
                    modal.querySelector('#group_status').value = status;
                    modal.querySelector('#group_original_items').value = originalItems;
                    modal.querySelector('#group_bukti').value = '';

                    // Ambil elemen modal untuk dimanipulasi
                    const modalTitle = modal.querySelector('#updateItemGroupModalTitle');
                    const buktiSection = modal.querySelector('#group_bukti_section');
                    const statusSelect = modal.querySelector('#group_status');
                    const saveButton = modal.querySelector('#saveItemGroupChangesBtn');

                    // Atur modal berdasarkan peran (LOGIKA DIPERBAIKI)
                    if (isOpertaionAndIT) {
                        modalTitle.textContent = 'Update Item Group';
                        buktiSection.style.display = 'block';
                        statusSelect.disabled = false;
                        saveButton.style.display = 'block';
                    } else if (isAuthorized) {
                        modalTitle.textContent = 'Lihat Item Group';
                        buktiSection.style.display = 'none'; // Sembunyikan opsi upload
                        statusSelect.disabled = true; // Nonaktifkan pilihan status
                        saveButton.style.display = 'none'; // Sembunyikan tombol simpan
                    }
                });
            }
        });
    </script>
</body>

</html>
