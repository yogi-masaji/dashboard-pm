<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Tracking</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
</head>

<body>
    @extends('Layouts.app')

    @section('content')

        <!-- [PERBAIKAN] CSS Tambahan untuk mengatasi overlapping pada card -->
        <style>
            /* 1. Kita ganti 'd-flex justify-content-around' dengan class kustom ini */
            .project-card .progress-container-wrapper {
                display: flex;
                justify-content: space-between;
                /* 'space-between' lebih 'pas' daripada 'around' */
                align-items: flex-start;
                /* Jaga agar label atas tetap rata */
                margin-top: auto;
                /* Ini pengganti 'mt-auto' */
                text-align: center;
                /* Ini pengganti 'text-center' */
                width: 100%;
                gap: 4px;
                /* Beri sedikit jarak antar item */
            }

            /* 2. Atur item 'progress-wrapper' agar bisa menyusut */
            .project-card .progress-wrapper {
                flex: 1 1 0;
                /* Izinkan item untuk menyusut (shrink) dan tumbuh (grow) */
                min-width: 0;
                /* PENTING! Ini agar 'flex-shrink' berfungsi dengan benar */
            }

            /* 3. Kecilkan ukuran font label (sesuai permintaan Anda) */
            .project-card .progress-wrapper .small {
                font-size: 0.7rem;
                /* Perkecil font label (mis: 'Checklist Items') */
                white-space: nowrap;
                /* Cegah label agar tidak wrap ke baris baru */
                overflow: hidden;
                /* Sembunyikan jika teks terlalu panjang */
                text-overflow: ellipsis;
                /* Beri '...' jika terlalu panjang */
                display: block;
                /* Pastikan overflow bekerja */
                width: 100%;
                /* Ambil lebar penuh wrapper */
            }

            /* 4. Kecilkan ukuran font persentase */
            .project-card .progress-wrapper .progress-text {
                font-size: 0.85rem;
                /* Perkecil font persentase */
            }

            /*
                                          CATATAN: CSS untuk .progress-circle tidak ada di file ini.
                                          Jika lingkaran progress (progress-circle) Anda masih terlalu besar,
                                          Anda perlu mengecilkan 'width' dan 'height'-nya di file CSS utama Anda
                                          (mungkin di app.css atau yang di-load oleh Layouts.app).
                                          Contoh:
                                          .progress-circle {
                                            width: 60px !important;
                                            height: 60px !important;
                                          }
                                        */
        </style>
        <!-- Akhir CSS Tambahan -->


        <div class="homeheader">
            <h3 class="bolder">Dashboard</h3>
        </div>

        <main>
            <header>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-4">

                    {{-- Kartu Statistik: New Project --}}
                    <div class="col">
                        <div class="card stat-card new-project-card h-100">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon me-3">
                                    <i class="bi bi-folder-plus"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="stat-number">{{ $newProject }}</div>
                                    <div class="stat-label">New Project</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Statistik: On-going --}}
                    <div class="col">
                        <div class="card stat-card ongoing-card h-100">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon me-3">
                                    <i class="bi bi-arrow-repeat"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="stat-number">{{ $ongoingProject }}</div>
                                    <div class="stat-label">On-going</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Statistik: Finished --}}
                    <div class="col">
                        <div class="card stat-card finished-card h-100">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon me-3">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="stat-number">{{ $finishedProject }}</div>
                                    <div class="stat-label">Finished</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kartu Statistik: Total Project --}}
                    <div class="col">
                        <div class="card stat-card total-card h-100">
                            <div class="card-body d-flex align-items-center p-3">
                                <div class="stat-icon me-3">
                                    <i class="bi bi-journal-bookmark-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="stat-number">{{ $totalProject }}</div>
                                    <div class="stat-label">Total Project</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="row mt-3">
                    <div class="col">
                        <div
                            style="width: 100%; height: auto; border: 1px solid rgb(235, 235, 235); border-radius: 10px; background-color: white; padding: 10px;">
                            Active Project Distribution
                            <div class="d-flex flex-wrap">
                                <div style="flex: 1 1 600px; min-width: 300px; height: 340px;">
                                    <canvas id="myChart" style="width: 100%; height: 100%;"></canvas>
                                </div>

                                <div class="card ms-lg-4 mt-3 mt-lg-0 flex-shrink-0"
                                    style="width: 15rem; height: 340px; display: flex; flex-direction: column;">
                                    <div class="card-header text-center fw-bold text-uppercase bg-dark text-white border-0">
                                        Projects
                                    </div>

                                    <ul class="list-group list-group-flush" style="overflow-y: auto; flex-grow: 1;">
                                        @if (isset($bidangUsahaCounts) && $bidangUsahaCounts->count() > 0)
                                            @php
                                                // Definisikan palet warna yang konsisten
                                                $colorPalette = [
                                                    '#3b82f6',
                                                    '#ef4444',
                                                    '#10b981',
                                                    '#f59e0b',
                                                    '#8b5cf6',
                                                    '#64748b',
                                                    '#ec4899',
                                                    '#d946ef',
                                                    '#06b6d4',
                                                ];
                                                $colorIndex = 0;
                                            @endphp
                                            @foreach ($bidangUsahaCounts as $usaha => $count)
                                                @php
                                                    // Ambil warna dari palet
                                                    $color = $colorPalette[$colorIndex % count($colorPalette)];
                                                    $colorIndex++;
                                                @endphp
                                                <li
                                                    class="list-group-item d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-center">
                                                        <span class="d-inline-block me-2 rounded-circle"
                                                            style="width: 12px; height: 12px; background-color: {{ $color }};"></span>
                                                        <span class="small">{{ $usaha }}</span>
                                                    </div>
                                                    <span
                                                        class="badge bg-light text-dark-emphasis border border-light-subtle fw-semibold rounded-pill">{{ $count }}</span>
                                                </li>
                                            @endforeach
                                        @else
                                            <li class="list-group-item text-center small text-muted">No active projects
                                                found.
                                            </li>
                                        @endif
                                    </ul>
                                </div>
                            </div>


                            <script>
                                const chartData = @json($bidangUsahaCounts ?? []);


                                const xValues = Object.keys(chartData);
                                const yValues = Object.values(chartData);


                                const colorPalette = [
                                    "#3b82f6", "#ef4444", "#10b981", "#f59e0b", "#8b5cf6",
                                    "#64748b", "#ec4899", "#d946ef", "#06b6d4"
                                ];
                                const barColors = xValues.map((_, index) => colorPalette[index % colorPalette.length]);

                                // Dataset
                                const datasets = xValues.map((label, index) => ({
                                    label: label,
                                    backgroundColor: barColors[index],
                                    borderColor: barColors[index],
                                    borderWidth: 1,
                                    borderRadius: 10,
                                    data: Array.from({
                                        length: xValues.length
                                    }, (_, i) => i === index ? yValues[index] : 0)
                                }));

                                new Chart("myChart", {
                                    type: "bar",
                                    data: {
                                        labels: xValues,
                                        datasets: datasets
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        plugins: {
                                            legend: {
                                                display: true,
                                                position: 'top',

                                            },
                                            title: {
                                                display: false
                                            }
                                        },
                                        scales: {
                                            x: {
                                                stacked: true,
                                                grid: {
                                                    display: false
                                                }
                                            },
                                            y: {
                                                beginAtZero: true,
                                                grace: '10%'
                                            }
                                        }
                                    }
                                });
                            </script>

                        </div>
                    </div>
                </div>

            </header>

            <div class="mt-4">
                <h5 class="mb-3">Active Projects</h5>

                <!-- [BARU] Filter Bar -->
                <div class="row g-3 mb-3 align-items-center">
                    <div class="col-md-8 col-lg-9">
                        <div class="input-group">
                            <span class="input-group-text" id="search-icon"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" id="projectSearchInput"
                                placeholder="Search by project name..." aria-label="Search project"
                                aria-describedby="search-icon">
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <select class="form-select" id="projectStatusFilter" aria-label="Filter by status">
                            <option value="all" selected>All Status</option>
                            <option value="New Project">New Project</option>
                            <option value="On-going">On-going</option>
                            <option value="Finished">Finished</option>
                        </select>
                    </div>
                </div>
                <!-- Akhir Filter Bar -->

                <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4" id="projectListContainer">

                    @foreach ($projects as $p)
                        @php

                            $progressDisplay = number_format($p->totalprogress, 0, ',', '');
                            $progressItemDisplay = number_format($p->totalprogresItem, 0, ',', '');

                            // [BARU] Hitung progress infra
                            $infraProgressPercent =
                                $p->totalInfraTasksCount > 0
                                    ? ($p->doneInfraTasksCount / $p->totalInfraTasksCount) * 100
                                    : 0;
                            $infraProgressDisplay = number_format($infraProgressPercent, 0, ',', '');
                            $isInfra = auth()->user()->division === 'Infrastructure';

                            $targetRoute = $isInfra
                                ? route('pengerjaan.infra', ['project_name' => $p->project_name])
                                : route('location.page', ['project_name' => $p->project_name]);
                        @endphp


                        <!-- [MODIFIKASI] Menambahkan class 'project-col' dan data attributes -->
                        <div class="col project-col" data-project-name="{{ $p->project_name }}"
                            data-project-status="{{ $p->status }}">

                            <div class="card h-100 project-card" onclick="window.location='{{ $targetRoute }}'">


                                <div class="card-body d-flex flex-column">


                                    <div class="d-flex justify-content-between align-items-start w-100">
                                        <h5 class="card-title fw-bold mb-2 me-2 mb-0">{{ $p->project_name }}</h5>

                                        @if ($p->status == 'Finished')
                                            <span class="badge status-badge finished-status">
                                                <i class="bi bi-check-circle-fill me-1"></i>{{ $p->status }}
                                            </span>
                                        @elseif ($p->status == 'On-going')
                                            <span class="badge status-badge ongoing-status">
                                                <i class="bi bi-arrow-repeat me-1"></i>{{ $p->status }}
                                            </span>
                                        @elseif ($p->status == 'New Project')
                                            <span class="badge status-badge new-project-status">
                                                <i class="bi bi-stars me-1"></i>{{ $p->status }}
                                            </span>
                                        @endif
                                    </div>



                                    <div class="card-text text-muted small my-3">
                                        <div><i class="bi bi-box-seam me-2"></i>Item: {{ $p->totalItemCountSesuai }} of
                                            {{ $p->totalItemCount }}</div>
                                        <div><i class="bi bi-list-check me-2"></i>Task IT:
                                            {{ $p->countFinishedTasksProject }}
                                            of {{ $p->countTasksProject }}</div>
                                        <div><i class="bi bi-list-check me-2"></i>Task Infra:
                                            {{ $p->doneInfraTasksCount }} of {{ $p->totalInfraTasksCount }}</div>
                                    </div>

                                    <!-- [PERUBAHAN DI SINI] Mengganti kelas 'd-flex ...' dengan 'progress-container-wrapper' kustom -->
                                    <div class="progress-container-wrapper">
                                        <div class="progress-wrapper">
                                            <div class="mb-1 small">Checklist Items</div>
                                            <div class="progress-container">
                                                <div class="progress-circle"
                                                    style="--percent: {{ $p->totalprogresItem }};"></div>
                                                <div class="progress-text">{{ $progressItemDisplay }}%</div>
                                            </div>
                                        </div>
                                        <div class="progress-wrapper">
                                            <div class="mb-1 small">Task IT</div>
                                            <div class="progress-container">
                                                <div class="progress-circle" style="--percent: {{ $p->totalprogress }};">
                                                </div>
                                                <div class="progress-text">{{ $progressDisplay }}%</div>
                                            </div>
                                        </div>
                                        <div class="progress-wrapper">
                                            <div class="mb-1 small">Task INFRA</div>
                                            <div class="progress-container">
                                                <div class="progress-circle"
                                                    style="--percent: {{ $infraProgressPercent }};">
                                                </div>
                                                <div class="progress-text">{{ $infraProgressDisplay }}%</div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </main>

        <script>
            const progressContainers = document.querySelectorAll('.progress-container');
            progressContainers.forEach(container => {
                const circle = container.querySelector('.progress-circle');
                const text = container.querySelector('.progress-text');

                const percent = parseInt(circle.style.getPropertyValue('--percent')) || 0;
                // [DIUBAH] Menggunakan textContent dari elemen progress-text itu sendiri
                //          daripada mengaturnya ke 'percent' lagi, karena sudah diatur di PHP.
                // text.textContent = `${percent}%`; // Baris ini tidak lagi diperlukan
            });
        </script>

        <!-- [BARU] Script untuk filter proyek -->
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const searchInput = document.getElementById('projectSearchInput');
                const statusFilter = document.getElementById('projectStatusFilter');
                // [MODIFIKASI] Menggunakan ID yang ditambahkan ke row container
                const projectListContainer = document.getElementById('projectListContainer');

                if (projectListContainer) {
                    const allProjectCards = projectListContainer.querySelectorAll('.project-col');

                    function filterProjects() {
                        if (!searchInput || !statusFilter) {
                            console.warn('Filter elements not found.');
                            return;
                        }

                        const searchText = searchInput.value.toLowerCase().trim();
                        const selectedStatus = statusFilter.value;

                        allProjectCards.forEach(card => {
                            const projectName = (card.dataset.projectName || '').toLowerCase();
                            const projectStatus = card.dataset.projectStatus || '';

                            // Cek kecocokan
                            const nameMatch = projectName.includes(searchText);
                            const statusMatch = (selectedStatus === 'all') || (projectStatus ===
                                selectedStatus);

                            // Tampilkan atau sembunyikan card
                            if (nameMatch && statusMatch) {
                                card.style.display = ''; // Tampilkan
                            } else {
                                card.style.display = 'none'; // Sembunyikan
                            }
                        });
                    }

                    // Tambahkan event listeners
                    if (searchInput) {
                        searchInput.addEventListener('input', filterProjects);
                    }
                    if (statusFilter) {
                        statusFilter.addEventListener('change', filterProjects);
                    }
                } else {
                    console.warn('Project list container (#projectListContainer) not found.');
                }
            });
        </script>
        <!-- Akhir script filter -->

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        {{-- <script>
            $(document).ready(function() {
                setInterval(function() {
                    $.ajax({
                        url: '/check-status',
                        type: 'GET',
                        success: function(response) {
                            console.log(response.message);
                        },
                        error: function(xhr, status, error) {
                            console.error('Terjadi kesalahan: ' + error);
                        }
                    });
                }, 10000);
            });
        </script> --}}

    </body>
@endsection
