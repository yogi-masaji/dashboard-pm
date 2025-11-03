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
                                <div class="card ms-lg-4 mt-3 mt-lg-0 flex-shrink-0" style="width: 15rem;">
                                    <div class="card-header text-center fw-bold text-uppercase bg-dark text-white border-0">
                                        Projects
                                    </div>
                                    <ul class="list-group list-group-flush">
                                        <!-- Each list item represents a legend entry -->
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-block me-2 rounded-circle"
                                                    style="width: 12px; height: 12px; background-color: #3b82f6;"></span>
                                                <span class="small">Mall</span>
                                            </div>
                                            <span
                                                class="badge bg-light text-dark-emphasis border border-light-subtle fw-semibold rounded-pill">{{ $countMall ?? 55 }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-block me-2 rounded-circle"
                                                    style="width: 12px; height: 12px; background-color: #ef4444;"></span>
                                                <span class="small">Office</span>
                                            </div>
                                            <span
                                                class="badge bg-light text-dark-emphasis border border-light-subtle fw-semibold rounded-pill">{{ $countOffice ?? 40 }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-block me-2 rounded-circle"
                                                    style="width: 12px; height: 12px; background-color: #10b981;"></span>
                                                <span class="small">Pelabuhan</span>
                                            </div>
                                            <span
                                                class="badge bg-light text-dark-emphasis border border-light-subtle fw-semibold rounded-pill">{{ $countPelabuhan ?? 25 }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-block me-2 rounded-circle"
                                                    style="width: 12px; height: 12px; background-color: #f59e0b;"></span>
                                                <span class="small">Retail</span>
                                            </div>
                                            <span
                                                class="badge bg-light text-dark-emphasis border border-light-subtle fw-semibold rounded-pill">{{ $countRetail ?? 22 }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-block me-2 rounded-circle"
                                                    style="width: 12px; height: 12px; background-color: #8b5cf6;"></span>
                                                <span class="small">Bandara</span>
                                            </div>
                                            <span
                                                class="badge bg-light text-dark-emphasis border border-light-subtle fw-semibold rounded-pill">{{ $countBandara ?? 15 }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="d-inline-block me-2 rounded-circle"
                                                    style="width: 12px; height: 12px; background-color: #64748b;"></span>
                                                <span class="small">Others</span>
                                            </div>
                                            <span
                                                class="badge bg-light text-dark-emphasis border border-light-subtle fw-semibold rounded-pill">{{ $countOthers ?? 10 }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <script>
                                const xValues = ["Mall", "Office", "Pelabuhan", "Retail", "Bandara", "Others"];
                                const yValues = [{{ $countMall }}, {{ $countOffice }}, {{ $countPelabuhan }}, {{ $countRetail }},
                                    {{ $countBandara }}, {{ $countOthers }}
                                ];
                                const barColors = ["#3b82f6", "#ef4444", "#10b981", "#f59e0b", "#8b5cf6", "#64748b"];

                                const datasets = xValues.map((label, index) => ({
                                    label: label,
                                    backgroundColor: barColors[index],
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
                                        scales: {
                                            x: {
                                                stacked: true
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
                <h2 class="mb-3">Active Projects</h2>

                <div class="row g-4 row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4">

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
                        @endphp


                        <div class="col">

                            <div class="card h-100 project-card"
                                onclick="window.location='{{ route('location.page', ['project_name' => $p->project_name]) }}'">


                                <div class="card-body d-flex flex-column">


                                    <div>
                                        <div class="d-flex justify-content-between align-items-start">

                                            <h5 class="card-title fw-bold mb-2 me-2">{{ $p->project_name }}</h5>


                                            @if ($p->status == 'Finished')
                                                <span class="badge status-badge finished-status"><i
                                                        class="bi bi-check-circle-fill me-1"></i>{{ $p->status }}</span>
                                            @elseif ($p->status == 'On-going')
                                                <span class="badge status-badge ongoing-status"><i
                                                        class="bi bi-arrow-repeat me-1"></i>{{ $p->status }}</span>
                                            @elseif ($p->status == 'New Project')
                                                <span class="badge status-badge new-project-status"><i
                                                        class="bi bi-stars me-1"></i>{{ $p->status }}</span>
                                            @endif
                                        </div>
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

                                    <div class="d-flex justify-content-around mt-auto text-center">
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
