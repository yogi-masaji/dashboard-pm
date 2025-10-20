@extends('Layouts.app')

@section('content')
    {{-- --- MODIFIED: Added HTML boilerplate and CSS links --- --}}

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Data Kantong Parkir</title>
        {{-- Added Bootstrap CSS --}}
        <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        {{-- Added Bootstrap Icons --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
        {{-- [BARU] Flatpickr CSS for easy date picking --}}
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    </head>

    <body>
        {{-- --- BARU: Logika untuk menentukan tampilan berdasarkan variabel $type --- --}}
        @php
            $isPm = isset($type) && $type == 'pm';
            $isPk = isset($type) && $type == 'pk';
            $isBoth = !isset($type) || $type == 'both';
        @endphp

        <div class="container mt-4 mb-5">
            {{-- Judul dinamis --}}
            <h1 class="fw-bold mb-3"> Data Kantong Parkir @if ($isPm)
                    (PM)
                @elseif($isPk)
                    (PK)
                @endif
            </h1>

            @if (isset($project))
                <p class="text-muted">Project: {{ $project->project_name }} ({{ $project->project_code }})</p>
            @endif

            {{-- Action form dinamis --}}
            <form method="POST"
                action="{{ $isBoth ? route('tasks.v2.store.step1', ['project_code' => $project_code]) : route('tasks.v2.store.step1.by_type', ['project_code' => $project_code, 'type' => $type]) }}">
                @csrf
                <div class="row">
                    {{-- Kolom Pintu Masuk (PM) --}}
                    @if ($isPm || $isBoth)
                        <div class="{{ $isBoth ? 'col-md-6' : 'col-md-12' }}">
                            <div class="card shadow-sm">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Access PM (Pintu Masuk)</h5>
                                </div>
                                <div class="card-body">
                                    {{-- [FIX] Tampilkan timeline atau date picker secara kondisional --}}
                                    @if (isset($isAddingKantong) && $isAddingKantong)
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Timeline PM</label>
                                            <div class="alert alert-info py-2">
                                                <i class="bi bi-info-circle-fill me-1"></i>
                                                Menggunakan timeline yang sudah ada:
                                                <strong>{{ \Carbon\Carbon::parse($existingStartDate)->format('d M Y') }} -
                                                    {{ \Carbon\Carbon::parse($existingEndDate)->format('d M Y') }}</strong>
                                            </div>
                                            {{-- [FIX] Hidden inputs ditambahkan untuk mengirim data tanggal yang ada --}}
                                            <input type="hidden" name="start_date_pm" value="{{ $existingStartDate }}">
                                            <input type="hidden" name="end_date_pm" value="{{ $existingEndDate }}">
                                        </div>
                                    @else
                                        {{-- Tampilkan date picker hanya jika ini adalah pembuatan task baru --}}
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Timeline PM</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-calendar-start"></i></span>
                                                <input type="text" name="start_date_pm" class="form-control datepicker"
                                                    placeholder="Start Date" required>
                                                <span class="input-group-text">s/d</span>
                                                <span class="input-group-text"><i class="bi bi-calendar-end"></i></span>
                                                <input type="text" name="end_date_pm" class="form-control datepicker"
                                                    placeholder="End Date" required>
                                            </div>
                                        </div>
                                    @endif
                                    <hr>
                                    <div id="kantong-pm-container">
                                        <label class="form-label">Nama Kantong PM</label>
                                        <div class="input-group mb-2">
                                            <input type="text" name="kantong_pm[]" class="form-control"
                                                placeholder="Nama Kantong Masuk">
                                            <button class="btn btn-outline-danger remove-row-btn" type="button"><i
                                                    class="bi bi-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-light">
                                    <button type="button" class="btn btn-primary btn-sm w-100" onclick="addRow('pm')">
                                        <i class="bi bi-plus-circle"></i> Tambah Kantong PM
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- Kolom Pintu Keluar (PK) --}}
                    @if ($isPk || $isBoth)
                        <div class="{{ $isBoth ? 'col-md-6' : 'col-md-12' }}">
                            <div class="card shadow-sm">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0">Access PK (Pintu Keluar)</h5>
                                </div>
                                <div class="card-body">
                                    {{-- [FIX] Tampilkan timeline atau date picker secara kondisional --}}
                                    @if (isset($isAddingKantong) && $isAddingKantong)
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Timeline PK</label>
                                            <div class="alert alert-info py-2">
                                                <i class="bi bi-info-circle-fill me-1"></i>
                                                Menggunakan timeline yang sudah ada:
                                                <strong>{{ \Carbon\Carbon::parse($existingStartDate)->format('d M Y') }} -
                                                    {{ \Carbon\Carbon::parse($existingEndDate)->format('d M Y') }}</strong>
                                            </div>
                                            {{-- [FIX] Hidden inputs ditambahkan untuk mengirim data tanggal yang ada --}}
                                            <input type="hidden" name="start_date_pk" value="{{ $existingStartDate }}">
                                            <input type="hidden" name="end_date_pk" value="{{ $existingEndDate }}">
                                        </div>
                                    @else
                                        {{-- Tampilkan date picker hanya jika ini adalah pembuatan task baru --}}
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Timeline PK</label>
                                            <div class="input-group">
                                                <span class="input-group-text"><i class="bi bi-calendar-start"></i></span>
                                                <input type="text" name="start_date_pk" class="form-control datepicker"
                                                    placeholder="Start Date" required>
                                                <span class="input-group-text">s/d</span>
                                                <span class="input-group-text"><i class="bi bi-calendar-end"></i></span>
                                                <input type="text" name="end_date_pk" class="form-control datepicker"
                                                    placeholder="End Date" required>
                                            </div>
                                        </div>
                                    @endif
                                    <hr>
                                    <div id="kantong-pk-container">
                                        <label class="form-label">Nama Kantong PK</label>
                                        <div class="input-group mb-2">
                                            <input type="text" name="kantong_pk[]" class="form-control"
                                                placeholder="Nama Kantong Keluar">
                                            <button class="btn btn-outline-danger remove-row-btn" type="button"><i
                                                    class="bi bi-trash"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-light">
                                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="addRow('pk')">
                                        <i class="bi bi-plus-circle"></i> Tambah Kantong PK
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-lg btn-primary">
                        Lanjut ke Data Access <i class="bi bi-arrow-right-circle-fill"></i>
                    </button>
                </div>
            </form>
        </div>

        {{-- [FIX] Hanya muat & jalankan script jika datepicker benar-benar diperlukan --}}
        @if (!isset($isAddingKantong) || $isAddingKantong === false)
            <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
            <script>
                // Inisialisasi Flatpickr hanya jika elemennya ada
                flatpickr(".datepicker", {
                    dateFormat: "Y-m-d",
                });
            </script>
        @endif


        <script>
            function addRow(type) {
                const container = document.getElementById(`kantong-${type}-container`);
                const newRow = document.createElement('div');
                newRow.className = 'input-group mb-2';
                newRow.innerHTML = `
            <input type="text" name="kantong_${type}[]" class="form-control" placeholder="Nama Kantong ${type.toUpperCase()}">
            <button class="btn btn-outline-danger remove-row-btn" type="button"><i class="bi bi-trash"></i></button>
        `;
                container.appendChild(newRow);
            }

            document.body.addEventListener('click', function(e) {
                if (e.target && e.target.closest('.remove-row-btn')) {
                    const container = e.target.closest('.card-body').querySelector('[id^="kantong-"]');
                    if (container.querySelectorAll('.input-group').length > 1) {
                        e.target.closest('.input-group').remove();
                    }
                }
            });
        </script>
    </body>
@endsection
