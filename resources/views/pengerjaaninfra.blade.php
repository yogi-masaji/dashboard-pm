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
            $isAuthorized = $isManager || $isHelper || $isPicIt;

            $isAuthorizedViewChecklist = $isManager || $isStaffIT || $isHelper || $isPicIt;

            // Otorisasi untuk operation tetap sama
            $isOperation = auth()->check() && auth()->user()->role == 'Operation';
        @endphp


        <div class="homeheader mb-3">
            <h4 class="bolder">Pengerjaan Infra Lokasi: {{ $project_name }}</h4>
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
                            <strong>PIC IT:</strong>
                            <span class="text-muted">
                                @php
                                    $picItId = $project->pic_it[0] ?? null; // Ambil ID pertama dari array
                                    $picItName = '-'; // Default jika tidak ada
                                    if ($picItId) {
                                        $picItUser = \App\Models\User::find($picItId);
                                        if ($picItUser) {
                                            $picItName = $picItUser->name;
                                        }
                                    }
                                @endphp
                                {{ $picItName }}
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
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-start flex-wrap gap-2">
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                        data-bs-target="#ProjectHistoryModal">
                        <i class="bi bi-clock-history me-1"></i> Report Progress
                    </button>
                    {{-- <button type="button" class="btn btn-outline-primary"
                        onclick="window.location.href='{{ route('location.page', ['project_name' => $project_name]) }}'">
                        <i class="bi bi-hdd-network-fill"></i> Pengerjaan IT
                    </button> --}}
                </div>
            </div>
        </div>

        <br>

        <main class="flex-1 ">
            <!-- Card: Input Pengerjaan -->
            <div class="bg-white rounded-lg shadow-lg mb-6">
                <div class="flex items-center justify-between bg-gray-700 text-white p-4 rounded-t-lg">
                    <h2 class="text-lg font-semibold">Input Pengerjaan</h2>
                    <button class="text-gray-300 hover:text-white">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                        </svg>
                    </button>
                </div>
                <form class="p-6 space-y-4">
                    <div>
                        <label for="lokasi" class="block text-sm font-medium text-gray-700 mb-1">Nama Lokasi <span
                                class="text-red-500">*</span></label>
                        <select id="lokasi" name="lokasi"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option>1 Park Residences</option>
                            <option>ANCOL</option>
                            <option>Hampton Park Jakarta</option>
                        </select>
                    </div>
                    <div>
                        <label for="nomor_po" class="block text-sm font-medium text-gray-700 mb-1">Nomor PO <span
                                class="text-red-500">*</span></label>
                        <select id="nomor_po" name="nomor_po"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <option>2025.04.045 - Penggantian kabel loop sensor boomgate PK Mobil 1</option>
                            <option>2024.11.430 - Setup awal ( full manless )</option>
                        </select>
                    </div>
                    <div>
                        <label for="ploting_area" class="block text-sm font-medium text-gray-700 mb-1">Ploting Area <span
                                class="text-red-500">*</span></label>
                        <div class="flex items-center space-x-2">
                            <input type="text" id="ploting_area" name="ploting_area" placeholder="Input ploting area"
                                class="flex-1 px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <button type="button"
                                class="bg-green-500 hover:bg-green-600 text-white p-2 rounded-md shadow-sm">
                                <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors duration-200">
                            Submit
                        </button>
                    </div>
                </form>
            </div>

            <!-- Card: List Pengerjaan Infra -->
            <div class="bg-white rounded-lg shadow-lg">
                <div class="bg-gray-700 text-white p-4 rounded-t-lg">
                    <h2 class="text-lg font-semibold">List Pengerjaan Infra</h2>
                </div>
                <div class="p-6">
                    <div class="flex flex-col md:flex-row justify-between items-center mb-4 space-y-2 md:space-y-0">
                        <div class="flex items-center space-x-2">
                            <button
                                class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-4 rounded-lg shadow-sm text-sm">
                                Excel
                            </button>
                            <div class="flex items-center space-x-1">
                                <label for="show_entries" class="text-sm text-gray-600">Show</label>
                                <select id="show_entries" name="show_entries"
                                    class="border border-gray-300 rounded-md shadow-sm text-sm p-1.5 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>10</option>
                                    <option>25</option>
                                    <option>50</option>
                                </select>
                                <span class="text-sm text-gray-600">entries</span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-1">
                            <label for="search" class="text-sm text-gray-600">Search:</label>
                            <input type="search" id="search" name="search"
                                class="w-full md:w-auto px-3 py-1.5 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                        </div>
                    </div>

                    <!-- Tabel -->
                    <div class="overflow-x-auto">
                        <table class="w-full table-auto">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        #</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Nama Lokasi</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Nomor PO</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Progress Pengerjaan</th>
                                    <th
                                        class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                        Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">1</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 font-medium">ANCOL</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">TALANGAN - Pasang kamera
                                        LPR di gerbang pintu masuk</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 w-48">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-4 mr-2">
                                                <div class="bg-green-500 h-4 rounded-full text-xs font-medium text-white text-center leading-none"
                                                    style="width: 16%"></div>
                                            </div>
                                            <span class="font-medium text-green-600">16%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <button
                                            class="open-modal-btn bg-blue-500 hover:bg-blue-600 text-white font-medium py-1.5 px-4 rounded-lg shadow-sm transition-colors duration-200">
                                            Update
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">2</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 font-medium">Hampton Park
                                        Jakarta</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">2024.11.430 - Setup awal
                                        ( full manless )</td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 w-48">
                                        <div class="flex items-center">
                                            <div class="w-full bg-gray-200 rounded-full h-4 mr-2">
                                                <div class="bg-green-500 h-4 rounded-full text-xs font-medium text-white text-center leading-none"
                                                    style="width: 5%"></div>
                                            </div>
                                            <span class="font-medium text-green-600">5%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm">
                                        <button
                                            class="open-modal-btn bg-blue-500 hover:bg-blue-600 text-white font-medium py-1.5 px-4 rounded-lg shadow-sm transition-colors duration-200">
                                            Update
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginasi -->
                    <div class="flex justify-end items-center mt-4">
                        <nav class="flex items-center space-x-1">
                            <a href="#"
                                class="px-3 py-1.5 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">Previous</a>
                            <a href="#"
                                class="px-3 py-1.5 text-sm text-white bg-blue-500 border border-blue-500 rounded-lg">1</a>
                            <a href="#"
                                class="px-3 py-1.5 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100">Next</a>
                        </nav>
                    </div>
                </div>
            </div>
        </main>
        <div id="updateModal"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 transition-opacity duration-300 hidden">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl max-h-[90vh] flex flex-col m-6"
                onclick="event.stopPropagation()">
                <!-- Modal Header -->
                <div
                    class="flex items-center justify-between p-5 border-b border-gray-200 sticky top-0 bg-white rounded-t-lg">
                    <h3 class="text-xl font-semibold text-gray-800">Update Pengerjaan</h3>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-6 overflow-y-auto">
                    <!-- Info & Progress -->
                    <div class="flex flex-col md:flex-row justify-between md:items-center space-y-4 md:space-y-0">
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl font-bold text-gray-800">ANCOL</span>
                            <select
                                class="border border-gray-300 rounded-md shadow-sm p-2 focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm">
                                <option>- pilih ploting -</option>
                                <option>Ploting A</option>
                                <option>Ploting B</option>
                            </select>
                        </div>
                        <span class="text-sm text-gray-500">Last Update: 17-10-2025</span>
                    </div>

                    <div>
                        <span class="text-sm font-medium text-gray-700">Progress</span>
                        <div class="flex items-center mt-1">
                            <div class="w-full bg-gray-200 rounded-full h-5">
                                <div class="bg-green-500 h-5 rounded-full text-xs font-medium text-white text-center leading-5"
                                    style="width: 16%">16%</div>
                            </div>
                        </div>
                    </div>

                    <!-- Form Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                        <!-- Kolom Kiri -->
                        <div class="space-y-5">
                            <h4 class="text-lg font-semibold text-gray-700 border-b pb-2">Penarikan / Piping Kabel</h4>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">UTP</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>done</option>
                                    <option>- input progress -</option>
                                    <option>tidak ada</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">FO</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>tidak ada</option>
                                    <option>- input progress -</option>
                                    <option>done</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Power</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>done</option>
                                    <option>- input progress -</option>
                                    <option>tidak ada</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pasang Panel</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>- input progress -</option>
                                    <option>done</option>
                                    <option>tidak ada</option>
                                </select>
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="space-y-5">
                            <h4 class="text-lg font-semibold text-gray-700 border-b pb-2">Pembuatan Pulau Pos</h4>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pondasi</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>- input progress -</option>
                                    <option>done</option>
                                    <option>tidak ada</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Plester</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>- input progress -</option>
                                    <option>done</option>
                                    <option>tidak ada</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Looping</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>- input progress -</option>
                                    <option>done</option>
                                    <option>tidak ada</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ACI</label>
                                <select
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                                    <option>- input progress -</option>
                                    <option>done</option>
                                    <option>tidak ada</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div
                    class="flex items-center justify-end p-5 border-t border-gray-200 space-x-3 sticky bottom-0 bg-white rounded-b-lg">
                    <button id="deleteBtn"
                        class="bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors duration-200">
                        Hapus
                    </button>
                    <button id="saveBtn"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-5 rounded-lg shadow-sm transition-colors duration-200">
                        Simpan Perubahan
                    </button>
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
    @endsection
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Definisikan variabel otorisasi di JavaScript untuk akses mudah
            const isAuthorized = {{ $isAuthorized ? 'true' : 'false' }};
            const isOperation = {{ $isOperation ? 'true' : 'false' }};


            // [BARU] Definisikan fungsi global untuk badge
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


            // [BARU] Inisialisasi Flatpickr untuk modal office
            flatpickr(".datepicker-office", {
                dateFormat: "Y-m-d",
            });

            // [BARU] Inisialisasi Flatpickr untuk modal timeline
            flatpickr(".datepicker-timeline", {
                dateFormat: "Y-m-d",
            });




            const updateTaskModal = document.getElementById('UpdateTaskModal');
            const projectHistoryModalEl = document.getElementById('ProjectHistoryModal');
            const addAccessModal = document.getElementById('AddAccessModal');
            const deleteGateModal = document.getElementById('DeleteGateModal');
            const editTimelineModal = document.getElementById('EditTimelineModal'); // [BARU]
            const assetDetailModal = document.getElementById('AssetDetailModal'); // [BARU]

            // [BARU] Variabel untuk Modal HOM History
            const homHistoryModalEl = document.getElementById('HomHistoryModal');
            // [BARU] Variabel untuk tombol View HOM
            const viewLatestHomBtn = document.getElementById('viewLatestHomBtn');


















            // [BARU] Event listener untuk tombol View HOM
            if (viewLatestHomBtn) {
                viewLatestHomBtn.addEventListener('click', function() {
                    const projectCode = '{{ $project_code }}';
                    let historyUrl = "{{ route('hom.index', ['project_code' => ':projectCode']) }}";
                    historyUrl = historyUrl.replace(':projectCode', projectCode);

                    // Tampilkan status loading pada tombol
                    this.disabled = true;
                    this.innerHTML = `<i class="bi bi-hourglass-split me-2"></i> Loading...`;

                    fetch(historyUrl)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Gagal mengambil data riwayat HOM.');
                            }
                            return response.json();
                        })
                        .then(data => {
                            const histories = data.history;
                            if (histories && histories.length > 0) {
                                const latestHom = histories[0]; // Ambil yang terbaru
                                let viewUrl = "{{ route('hom.show', ['id' => ':id']) }}";
                                viewUrl = viewUrl.replace(':id', latestHom.id);
                                window.open(viewUrl, '_blank');
                            } else {
                                // Tampilkan pesan tidak ada file di tombol
                                this.innerHTML = `<i class="bi bi-x-circle-fill me-2"></i> No File`;
                                setTimeout(() => {
                                    this.disabled = false;
                                    this.innerHTML =
                                        `<i class="bi bi-eye-fill me-2"></i> View HOM`;
                                }, 2000);
                                return; // Hentikan eksekusi
                            }

                            // Kembalikan tombol ke state normal
                            this.disabled = false;
                            this.innerHTML = `<i class="bi bi-eye-fill me-2"></i> View HOM`;
                        })
                        .catch(error => {
                            console.error('Error fetching latest HOM:', error);
                            // Tampilkan error di tombol
                            this.innerHTML =
                                `<i class="bi bi-exclamation-triangle-fill me-2"></i> Error`;
                            setTimeout(() => {
                                this.disabled = false;
                                this.innerHTML = `<i class="bi bi-eye-fill me-2"></i> View HOM`;
                            }, 2000);
                        });
                });
            }

            // [BARU] Event listener untuk memuat history HOM
            if (homHistoryModalEl) {
                homHistoryModalEl.addEventListener('show.bs.modal', function() {
                    const historyTableBody = document.getElementById('hom_history_table_body');
                    const projectCode = '{{ $project_code }}';

                    historyTableBody.innerHTML =
                        `<tr><td colspan="4" class="text-center">Memuat riwayat... <div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>`;

                    // Gunakan route('hom.index')
                    let historyUrl = "{{ route('hom.index', ['project_code' => ':projectCode']) }}";
                    historyUrl = historyUrl.replace(':projectCode', projectCode);

                    fetch(historyUrl)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Gagal mengambil data riwayat HOM.');
                            }
                            return response.json();
                        })
                        .then(data => {
                            historyTableBody.innerHTML = '';
                            // 'data' akan berisi 'project' dan 'history'
                            const histories = data.history;

                            if (histories && histories.length > 0) {
                                histories.forEach(history => {
                                    // Buat URL untuk tombol view
                                    let viewUrl = "{{ route('hom.show', ['id' => ':id']) }}";
                                    viewUrl = viewUrl.replace(':id', history.id);

                                    // Format tanggal (jika 'created_at' adalah ISO string)
                                    const uploadDate = new Date(history.created_at)
                                        .toLocaleString('id-ID', {
                                            day: '2-digit',
                                            month: 'short',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        });

                                    const uploaderName = history.uploader ? history.uploader
                                        .name : 'N/A';

                                    const row = `
                                        <tr>
                                            <td>${uploadDate}</td>
                                            <td>${history.original_name}</td>
                                            <td>${uploaderName}</td>
                                            <td>
                                                <a href="${viewUrl}" target="_blank" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-eye-fill me-1"></i> View PDF
                                                </a>
                                            </td>
                                        </tr>
                                    `;
                                    historyTableBody.insertAdjacentHTML('beforeend', row);
                                });
                            } else {
                                historyTableBody.innerHTML =
                                    `<tr><td colspan="4" class="text-center text-muted">Belum ada riwayat file HOM.</td></tr>`;
                            }
                        })
                        .catch(error => {
                            console.error('Error fetching HOM history:', error);
                            historyTableBody.innerHTML =
                                `<tr><td colspan="4" class="text-center text-danger">Terjadi kesalahan saat memuat riwayat.</td></tr>`;
                        });
                });
            }

            projectHistoryModalEl.addEventListener('show.bs.modal', function() {
                const historyTableBody = document.getElementById('project_history_table_body');
                const projectCode = '{{ $project_code }}';

                historyTableBody.innerHTML =
                    `<tr><td colspan="6" class="text-center">Memuat riwayat... <div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>`;

                let historyUrl = "{{ route('project.history', ['project_code' => ':projectCode']) }}";
                historyUrl = historyUrl.replace(':projectCode', projectCode);

                fetch(historyUrl)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal mengambil data riwayat proyek.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        historyTableBody.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(history => {
                                const row = `
                                    <tr>
                                        <td>${history.tanggal}</td>
                                        <td>${history.executor}</td>
                                        <td>${history.action}</td>
                                        <td>Perakitan Asset ${history.activity}</td>
                                        <td>${history.keterangan}</td>
                                        <td>${history.outstanding}</td>
                                    </tr>
                                `;
                                historyTableBody.insertAdjacentHTML('beforeend', row);
                            });
                        } else {
                            historyTableBody.innerHTML =
                                `<tr><td colspan="6" class="text-center text-muted">Belum ada riwayat untuk proyek ini.</td></tr>`;
                        }
                    })
                    .catch(error => {
                        console.error('Error fetching project history:', error);
                        historyTableBody.innerHTML =
                            `<tr><td colspan="6" class="text-center text-danger">Terjadi kesalahan saat memuat riwayat.</td></tr>`;
                    });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- Logika Sidebar ---
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const menuInfraToggle = document.getElementById('menuInfraToggle');
            const menuInfraSubmenu = document.getElementById('menuInfraSubmenu');
            const menuInfraIcon = document.getElementById('menuInfraIcon');

            // Toggle sidebar mobile
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                });
            }

            // Toggle submenu 'Menu Infra'
            if (menuInfraToggle) {
                menuInfraToggle.addEventListener('click', () => {
                    if (menuInfraSubmenu.style.maxHeight) {
                        menuInfraSubmenu.style.maxHeight = null;
                        menuInfraIcon.classList.remove('rotate-180');
                    } else {
                        // Atur submenu 'Pengerjaan Infra' aktif
                        menuInfraSubmenu.style.maxHeight = menuInfraSubmenu.scrollHeight + 'px';
                        menuInfraIcon.classList.add('rotate-180');
                    }
                });

                // Buka submenu secara default
                menuInfraToggle.click();
            }

            // --- Logika Modal ---
            const modal = document.getElementById('updateModal');
            const openModalButtons = document.querySelectorAll('.open-modal-btn');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const deleteBtn = document.getElementById('deleteBtn');
            const saveBtn = document.getElementById('saveBtn');

            const openModal = () => {
                if (modal) {
                    modal.classList.remove('hidden');
                    document.body.style.overflow = 'hidden'; // Mencegah scroll body
                }
            };

            const closeModal = () => {
                if (modal) {
                    modal.classList.add('hidden');
                    document.body.style.overflow = 'auto';
                }
            };

            // Event listener untuk tombol 'Update' di tabel
            openModalButtons.forEach(button => {
                button.addEventListener('click', openModal);
            });

            // Event listener untuk tombol 'X' di modal
            if (closeModalBtn) {
                closeModalBtn.addEventListener('click', closeModal);
            }

            // Event listener untuk klik di luar modal (overlay)
            if (modal) {
                modal.addEventListener('click', (event) => {
                    if (event.target === modal) {
                        closeModal();
                    }
                });
            }

            // Event listener untuk tombol 'Hapus' (hanya menutup modal untuk demo)
            if (deleteBtn) {
                deleteBtn.addEventListener('click', () => {
                    console.log('Aksi Hapus Dijalankan');
                    closeModal();
                });
            }

            // Event listener untuk tombol 'Simpan' (hanya menutup modal untuk demo)
            if (saveBtn) {
                saveBtn.addEventListener('click', () => {
                    console.log('Aksi Simpan Dijalankan');
                    // Di sini Anda bisa menambahkan logika validasi atau AJAX save
                    closeModal();
                });
            }

            // Menutup modal dengan tombol Escape
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    closeModal();
                }
            });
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
            const isOperation = {{ $isOperation ? 'true' : 'false' }};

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
                    if (isOperation) {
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
