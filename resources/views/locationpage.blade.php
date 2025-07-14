<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location Page</title>
    <link rel="stylesheet" href="{{ asset('css\styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Custom styles for the new layout */
        .status-cell {
            cursor: pointer;
            text-align: center;
            vertical-align: middle;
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
    </style>
</head>

<body class="locationpage">
    @extends('Layouts.app')
    @section('content')

        <div class="homeheader mb-3">
            <h4 class="bolder">Location {{ $project_name }}</h4>
        </div>


        <div class="card shadow-sm rounded-4 border-0 bg-white">
            <div class="card-body px-4 py-5">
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
                            <strong>PIC IT:</strong> <span class="text-muted">{{ $pic_it }}</span>
                        </div>
                        <div class="mb-3">
                            <strong>Alamat:</strong> <span class="text-muted">{{ $alamat }}</span>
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
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-start">
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                        data-bs-target="#ProjectHistoryModal">
                        <i class="bi bi-clock-history me-1"></i> Report Progress
                    </button>
                </div>
            </div>
        </div>

        <br>

        <div class="card p-3 shadow-sm mb-3">
            <div class="d-flex flex-column flex-md-row align-items-md-center gap-3">

                <!-- "View Checklist" Button -->
                <div>
                    <button type="button" class="btn btn-primary w-100 w-md-auto" data-bs-toggle="modal"
                        data-bs-target="#ChecklistModal">
                        View Checklist
                    </button>
                </div>

                <!-- Task Progress or "Create Task" Button Section -->
                <div class="flex-grow-1">
                    {{-- Cek berdasarkan $task_v2 yang baru --}}
                    @if ($task_v2->isEmpty())
                        <!-- Jika belum ada task, tampilkan tombol untuk membuat task baru -->
                        <a href="{{ route('tasks.v2.create.step1', ['project_code' => $project_code]) }}"
                            class="btn btn-primary w-100 w-md-auto">
                            <i class="bi bi-plus-circle-fill me-1"></i> Create Tasks
                        </a>
                    @else
                        <!-- Jika sudah ada task, tampilkan progress bar -->
                        <div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="small text-muted">Progress</span>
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
                    @endif
                </div>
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
            // Filter tasks for PM and PK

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
            $office_tasks = $task_v2->where('tipe_gate', 'OFFICE');
            $pm_tasks = $task_v2->where('tipe_gate', 'PM');
            $pk_tasks = $task_v2->where('tipe_gate', 'PK');
        @endphp


        <!-- =============================================================================== -->
        <!-- Card untuk PERAKITAN ASSET PM -->
        <!-- =============================================================================== -->
        <div class="card rounded-4 p-4 mb-4">
            <h3 class="ms-3 text-primary"><strong>PERAKITAN ASSET PM</strong></h3><br>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Kantong</th>
                            <th>PC Name</th>
                            <th>IP</th>
                            <th>Tipe Gate</th>
                            @foreach ($taskColumns as $col)
                                <th>{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pm_tasks->groupBy('nama_kantong') as $nama_kantong => $tasksInKantong)
                            @php
                                $tasksByGate = $tasksInKantong->groupBy('nama_gate');
                                $kantongRowspan = $tasksByGate->count();
                            @endphp
                            @foreach ($tasksByGate as $nama_gate => $tasks)
                                @php
                                    $tasksMap = $tasks->keyBy('task');
                                    $firstTask = $tasks->first();
                                @endphp
                                <tr>
                                    @if ($loop->first)
                                        <td rowspan="{{ $kantongRowspan }}" class="text-center align-middle kantong-label">
                                            {{ $nama_kantong }}
                                        </td>
                                    @endif
                                    {{-- START: Make PC Name and IP editable --}}
                                    <td class="editable-cell" data-bs-toggle="modal" data-bs-target="#EditGateInfoModal"
                                        data-nama-gate="{{ $nama_gate }}" data-ip-address="{{ $firstTask->ip ?? '' }}">
                                        {{ $nama_gate }}
                                    </td>
                                    <td class="editable-cell" data-bs-toggle="modal" data-bs-target="#EditGateInfoModal"
                                        data-nama-gate="{{ $nama_gate }}" data-ip-address="{{ $firstTask->ip ?? '' }}">
                                        {{ $firstTask->ip ?? '-' }}
                                    </td>
                                    {{-- END: Make PC Name and IP editable --}}
                                    <td><span class="badge bg-info">{{ $firstTask->tipe_gate }}</span></td>
                                    @foreach ($taskColumns as $taskName)
                                        @php $currentTask = $tasksMap->get($taskName); @endphp
                                        <td class="status-cell"
                                            @if ($currentTask) data-bs-toggle="modal"
                                                data-bs-target="#UpdateTaskModal"
                                                data-id-task="{{ $currentTask->id_task }}"
                                                data-task="{{ $currentTask->task }}"
                                                data-nama-gate="{{ $currentTask->nama_gate }}"
                                                data-status="{{ $currentTask->status }}"
                                                data-notes="{{ $currentTask->notes }}"
                                                data-outstanding="{{ $currentTask->outstanding }}"
                                                data-bukti-pekerjaan="{{ $currentTask->bukti_pekerjaan ? asset('storage/bukti_pekerjaan/' . $currentTask->bukti_pekerjaan) : '' }}" @endif>
                                            {{-- Badge logic remains the same --}}
                                            @if ($currentTask && $currentTask->status)
                                                @php
                                                    $badgeClass = 'bg-dark'; // Default
                                                    switch ($currentTask->status) {
                                                        case 'Terpasang':
                                                            $badgeClass = 'bg-primary';
                                                            break;
                                                        case 'Aktif':
                                                            $badgeClass = 'bg-success';
                                                            break;
                                                        case 'Belum Aktif':
                                                            $badgeClass = 'bg-danger';
                                                            break;
                                                        case 'Tidak Pakai':
                                                            $badgeClass = 'bg-secondary';
                                                            break;
                                                        case 'Belum Dikerjakan':
                                                            $badgeClass = 'bg-warning text-dark';
                                                            break;
                                                    }
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $currentTask->status }}</span>
                                            @else
                                                <span class="badge bg-light text-dark">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="{{ count($taskColumns) + 4 }}" class="text-center text-muted">Belum ada data
                                    tugas untuk Pintu Masuk (PM).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- =============================================================================== -->
        <!-- Card untuk PERAKITAN ASSET PK -->
        <!-- =============================================================================== -->
        {{-- Logic for PK table is similar to PM table --}}
        <div class="card rounded-4 p-4 mb-4">
            <h3 class="ms-3 text-danger"><strong>PERAKITAN ASSET PK</strong></h3><br>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Kantong</th>
                            <th>PC Name</th>
                            <th>IP</th>
                            <th>Tipe Gate</th>
                            @foreach ($taskColumns as $col)
                                <th>{{ $col }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pk_tasks->groupBy('nama_kantong') as $nama_kantong => $tasksInKantong)
                            @php
                                $tasksByGate = $tasksInKantong->groupBy('nama_gate');
                                $kantongRowspan = $tasksByGate->count();
                            @endphp
                            @foreach ($tasksByGate as $nama_gate => $tasks)
                                @php
                                    $tasksMap = $tasks->keyBy('task');
                                    $firstTask = $tasks->first();
                                @endphp
                                <tr>
                                    @if ($loop->first)
                                        <td rowspan="{{ $kantongRowspan }}"
                                            class="text-center align-middle kantong-label">
                                            {{ $nama_kantong }}
                                        </td>
                                    @endif
                                    {{-- START: Make PC Name and IP editable --}}
                                    <td class="editable-cell" data-bs-toggle="modal" data-bs-target="#EditGateInfoModal"
                                        data-nama-gate="{{ $nama_gate }}"
                                        data-ip-address="{{ $firstTask->ip ?? '' }}">
                                        {{ $nama_gate }}
                                    </td>
                                    <td class="editable-cell" data-bs-toggle="modal" data-bs-target="#EditGateInfoModal"
                                        data-nama-gate="{{ $nama_gate }}"
                                        data-ip-address="{{ $firstTask->ip ?? '' }}">
                                        {{ $firstTask->ip ?? '-' }}
                                    </td>
                                    {{-- END: Make PC Name and IP editable --}}
                                    <td><span class="badge bg-warning">{{ $firstTask->tipe_gate }}</span></td>
                                    @foreach ($taskColumns as $taskName)
                                        @php $currentTask = $tasksMap->get($taskName); @endphp
                                        <td class="status-cell"
                                            @if ($currentTask) data-bs-toggle="modal"
                                                data-bs-target="#UpdateTaskModal"
                                                data-id-task="{{ $currentTask->id_task }}"
                                                data-task="{{ $currentTask->task }}"
                                                data-nama-gate="{{ $currentTask->nama_gate }}"
                                                data-status="{{ $currentTask->status }}"
                                                data-executor="{{ $currentTask->executor ?? '' }}"
                                                data-notes="{{ $currentTask->notes }}"
                                                data-outstanding="{{ $currentTask->outstanding }}"
                                                data-bukti-pekerjaan="{{ $currentTask->bukti_pekerjaan ? asset('storage/bukti_pekerjaan/' . $currentTask->bukti_pekerjaan) : '' }}" @endif>
                                            {{-- Badge logic remains the same --}}
                                            @if ($currentTask && $currentTask->status)
                                                @php
                                                    $badgeClass = 'bg-dark'; // Default
                                                    switch ($currentTask->status) {
                                                        case 'Terpasang':
                                                            $badgeClass = 'bg-primary';
                                                            break;
                                                        case 'Aktif':
                                                            $badgeClass = 'bg-success';
                                                            break;
                                                        case 'Belum Aktif':
                                                            $badgeClass = 'bg-danger';
                                                            break;
                                                        case 'Tidak Pakai':
                                                            $badgeClass = 'bg-secondary';
                                                            break;
                                                        case 'Belum Dikerjakan':
                                                            $badgeClass = 'bg-warning text-dark';
                                                            break;
                                                    }
                                                @endphp
                                                <span class="badge {{ $badgeClass }}">{{ $currentTask->status }}</span>
                                            @else
                                                <span class="badge bg-light text-dark">-</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="{{ count($taskColumns) + 4 }}" class="text-center text-muted">Belum ada data
                                    tugas untuk Pintu Keluar (PK).</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- =============================================================================== -->
        <!-- Card untuk PERAKITAN ASSET OFFICE -->
        <!-- =============================================================================== -->
        <div class="card rounded-4 p-4 mb-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header text-success">
                    <h4 class="mb-0"><i class="bi bi-building me-2"></i>Perakitan Asset Office</h4>
                </div>
                <div class="card-body">
                    <h5 class="mb-3 text-secondary">Tambah Baris Office Baru</h5>
                    <form action="{{ route('tasks.v2.office.store', ['project_code' => $project_code]) }}" method="POST"
                        class="row gy-3 align-items-end">
                        @csrf
                        <div class="col-md-5">
                            <label for="office_name" class="form-label">Nama Office</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="text" class="form-control" id="office_name" name="nama"
                                    placeholder="e.g., admin-164" required>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <label for="office_ip" class="form-label">Alamat IP</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-hdd-network"></i></span>
                                <input type="text" class="form-control" id="office_ip" name="ip"
                                    placeholder="e.g., 10.18.96.51" required>
                            </div>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-floppy-fill me-1"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Office</th>
                            <th>IP</th>
                            @foreach ($officeTaskColumns as $col)
                                <th>{{ $col }}</th>
                            @endforeach
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($office_tasks->groupBy('nama') as $nama_office => $tasksInOffice)
                            @php
                                $ip_office = $tasksInOffice->first()->ip;
                                $tasksMap = $tasksInOffice->keyBy('task');
                            @endphp
                            <tr>
                                <td class="editable-cell" data-bs-toggle="modal" data-bs-target="#EditOfficeInfoModal"
                                    data-nama="{{ $nama_office }}" data-ip="{{ $ip_office }}">
                                    {{ $nama_office }}
                                </td>
                                <td class="editable-cell" data-bs-toggle="modal" data-bs-target="#EditOfficeInfoModal"
                                    data-nama="{{ $nama_office }}" data-ip="{{ $ip_office }}">
                                    {{ $ip_office }}
                                </td>
                                @foreach ($officeTaskColumns as $taskName)
                                    @php $currentTask = $tasksMap->get($taskName); @endphp
                                    <td class="status-cell"
                                        @if ($currentTask) data-bs-toggle="modal"
                                            data-bs-target="#UpdateTaskModal"
                                            data-id-task="{{ $currentTask->id_task }}"
                                            data-task="{{ $currentTask->task }}"
                                            data-nama-gate="Office: {{ $currentTask->nama }}"
                                            data-status="{{ $currentTask->status }}"
                                            data-executor="{{ $currentTask->executor ?? '' }}"
                                            data-notes="{{ $currentTask->notes }}"
                                            data-outstanding="{{ $currentTask->outstanding }}"
                                            data-bukti-pekerjaan="{{ $currentTask->bukti_pekerjaan ? asset('storage/bukti_pekerjaan/' . $currentTask->bukti_pekerjaan) : '' }}" @endif>
                                        {{-- Badge logic remains the same --}}
                                        @if ($currentTask && $currentTask->status)
                                            @php
                                                $badgeClass = 'bg-dark'; // Default
                                                switch ($currentTask->status) {
                                                    case 'Terpasang':
                                                        $badgeClass = 'bg-primary';
                                                        break;
                                                    case 'Aktif':
                                                        $badgeClass = 'bg-success';
                                                        break;
                                                    case 'Belum Aktif':
                                                        $badgeClass = 'bg-danger';
                                                        break;
                                                    case 'Tidak Pakai':
                                                        $badgeClass = 'bg-secondary';
                                                        break;
                                                    case 'Belum Dikerjakan':
                                                        $badgeClass = 'bg-warning text-dark';
                                                        break;
                                                }
                                            @endphp
                                            <span class="badge {{ $badgeClass }}">{{ $currentTask->status }}</span>
                                        @else
                                            <span class="badge bg-light text-dark">-</span>
                                        @endif
                                    </td>
                                @endforeach
                                {{-- START: Tombol Delete menggunakan Modal --}}
                                <td class="text-center align-middle">
                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#DeleteOfficeModal" data-nama-office="{{ $nama_office }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                                {{-- END: Tombol Delete menggunakan Modal --}}
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($officeTaskColumns) + 3 }}" class="text-center text-muted">Belum
                                    ada data tugas untuk Asset Office.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <hr>
            {{-- Form untuk menambah baris baru tetap sama --}}

        </div>

        {{-- =============================================================================== --}}
        {{-- Bagian untuk CUSTOM TASKS --}}
        {{-- =============================================================================== --}}
        <div id="custom-tasks-container">
            {{-- Loop untuk menampilkan custom tasks yang sudah ada dari database --}}
            @if (isset($customTasks))
                @foreach ($customTasks as $customTask)
                    @include('_custom_task_card', ['customTask' => $customTask])
                @endforeach
            @endif
        </div>

        {{-- Tombol untuk memunculkan modal pembuatan task baru --}}
        <div class="d-grid gap-2 mt-4">
            <button class="btn btn-lg btn-outline-primary" id="create-custom-task-btn" data-bs-toggle="modal"
                data-bs-target="#createCustomTaskModal">
                <i class="bi bi-plus-circle-dotted"></i> Create Custom Task
            </button>
        </div>

        {{-- Template Kartu Baru (disembunyikan, untuk di-clone oleh JavaScript) --}}
        <div id="custom-task-template" style="display: none;">
            @include('_custom_task_card', ['customTask' => null])
        </div>

        {{-- MODALS SECTION --}}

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
                                class="bi bi-plus-circle"></i> Tambah Field Kolom</button>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="confirm_create_task_btn">Buat Kartu</button>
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
                        <h5 class="modal-title">Update Task Progress</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    {{-- Point form action to the new update route for TaskV2 --}}
                    <form method="POST" action="{{ route('tasks.v2.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            {{-- Hidden input for task ID --}}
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

                            <div class="mb-3">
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
                            <button type="submit" class="btn btn-primary">Submit</button>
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

                                                <input type="text" name="project_code[]" value="{{ $project_code }}">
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
                                                <input type="text" name="project_code[]" value="{{ $project_code }}">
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
                    <form method="post">
                        @csrf
                        @method('PUT')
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
                                style="max-width: 1500px; border-collapse: collapse; border: 1px solid #b3b3b3;"">
                                <thead>
                                    <tr class=" table-secondary">
                                        <th>No</th>
                                        <th>Item</th>
                                        <th>Qty</th>
                                        <th>Kategori</th>
                                        {{-- <th>Kantong</th> --}}
                                        <th>Bukti</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($kantongs as $kantong)
                                        @php
                                            $itemEntry = $itemEntries
                                                ->where('nama_kantong', $kantong->nama_kantong)
                                                ->where('project_code', $project_code);
                                            $itemExit = $itemExits
                                                ->where('nama_kantong', $kantong->nama_kantong)
                                                ->where('project_code', $project_code);
                                            $itemAdmin = $itemAdmins
                                                ->where('nama_kantong', $kantong->nama_kantong)
                                                ->where('project_code', $project_code);
                                        @endphp
                                        @foreach ($itemEntry as $entry)
                                            <tr class="{{ $entry->status == 'Tidak Sesuai' ? 'table-danger' : '' }}">
                                                <td>{{ $no++ }}</td>
                                                <td>{{ $entry->nama_item }}</td>
                                                <td>{{ $entry->quantity }}</td>
                                                <td>Entry</td>
                                                {{-- <td>{{ $kantong->nama_kantong }}</td> --}}
                                                <td>
                                                    @if ($entry->bukti_foto != null)
                                                        <a href="{{ asset('storage/bukti_foto/' . $entry->bukti_foto) }}"
                                                            class="btn btn-primary btn-sm" target="_blank"><i
                                                                class="bi bi-images me-1"></i>
                                                            View
                                                            Image</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-sm edit-item-btn"
                                                        data-bs-toggle="modal" data-bs-target="#UpdateItemEntryModal"
                                                        data-item-name-entry="{{ $entry->nama_item }}"
                                                        data-quantity-entry="{{ $entry->quantity }}"
                                                        data-id-entry="{{ $entry->id_entry }}">
                                                        <i class="bi bi-pencil me-1"></i>Update
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        @foreach ($itemExit as $exit)
                                            <tr class="{{ $exit->status == 'Tidak Sesuai' ? 'table-danger' : '' }}">
                                                <td>{{ $no++ }}</td>
                                                <td>{{ $exit->nama_item }}</td>
                                                <td>{{ $exit->quantity }}</td>
                                                <td>Exit</td>
                                                {{-- <td>{{ $kantong->nama_kantong }}</td> --}}
                                                <td>
                                                    @if ($exit->bukti_foto != null)
                                                        <a href="{{ asset('storage/bukti_foto/' . $exit->bukti_foto) }}"
                                                            class="btn btn-primary btn-sm" target="_blank"><i
                                                                class="bi bi-images me-1"></i>
                                                            View
                                                            Image</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-sm edit-item-btn"
                                                        data-bs-toggle="modal" data-bs-target="#UpdateItemExitModal"
                                                        data-item-name-exit="{{ $exit->nama_item }}"
                                                        data-quantity-exit="{{ $exit->quantity }}"
                                                        data-id-exit="{{ $exit->id_exit }}"><i
                                                            class="bi bi-pencil me-1"></i>
                                                        Update
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                        @foreach ($itemAdmin as $admin)
                                            <tr class="{{ $admin->status == 'Tidak Sesuai' ? 'table-danger' : '' }}">
                                                <td>{{ $no++ }}</td>
                                                <td>{{ $admin->nama_item }}</td>
                                                <td>{{ $admin->quantity }}</td>
                                                <td>Admin</td>
                                                {{-- <td>{{ $kantong->nama_kantong }}</td> --}}
                                                <td>
                                                    @if ($admin->bukti_foto != null)
                                                        <a href="{{ asset('storage/bukti_foto/' . $admin->bukti_foto) }}"
                                                            class="btn btn-primary btn-sm" target="_blank"><i
                                                                class="bi bi-images me-1"></i>
                                                            View
                                                            Image</a>
                                                    @endif
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-primary btn-sm edit-item-btn"
                                                        data-bs-toggle="modal" data-bs-target="#UpdateItemAdminModal"
                                                        data-item-name-admin="{{ $admin->nama_item }}"
                                                        data-quantity-admin="{{ $admin->quantity }}"
                                                        data-id-admin="{{ $admin->id_admin }}">
                                                        <i class="bi bi-pencil me-1"></i>Update
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach

                                </tbody>
                            </table>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal fade" id="UpdateItemEntryModal">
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
                                <input type="file" class="form-control" id="bukti" name="bukti_foto" required>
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
        <div class="modal fade" id="UpdateItemExitModal">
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
                                <input type="file" class="form-control" id="bukti" name="bukti_foto" required>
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
        <div class="modal fade" id="UpdateItemAdminModal">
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
                                <input type="file" class="form-control" id="bukti" name="bukti_foto" required>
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
        <div class="modal fade" id="UpdateItemRambuModal">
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
                                <input type="file" class="form-control" id="bukti" name="bukti_foto" required>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST"
                        action="{{ route('tasks.v2.office.update', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="old_nama" id="edit_office_old_nama">
                            <div class="mb-3">
                                <label for="edit_office_nama" class="form-label">Nama Office</label>
                                <input type="text" class="form-control" id="edit_office_nama" name="nama"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_office_ip" class="form-label">Alamat IP</label>
                                <input type="text" class="form-control" id="edit_office_ip" name="ip" required>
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
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form method="POST"
                        action="{{ route('tasks.v2.gate.update', ['project_code' => $project_code]) }}">
                        @csrf
                        @method('PUT')
                        <div class="modal-body">
                            <input type="hidden" name="old_nama_gate" id="edit_gate_old_nama_gate">
                            <div class="mb-3">
                                <label for="edit_gate_nama_gate" class="form-label">PC Name</label>
                                <input type="text" class="form-control" id="edit_gate_nama_gate" name="nama_gate"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_gate_ip_address" class="form-label">Alamat IP</label>
                                <input type="text" class="form-control" id="edit_gate_ip_address" name="ip_address">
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // New script for handling modal pop-up from status cells
            const updateTaskModal = document.getElementById('UpdateTaskModal');
            const projectHistoryModalEl = document.getElementById('ProjectHistoryModal');
            if (updateTaskModal) {
                updateTaskModal.addEventListener('show.bs.modal', function(event) {
                    const cell = event.relatedTarget;

                    const idTask = cell.getAttribute('data-id-task');
                    const task = cell.getAttribute('data-task');
                    const namaGate = cell.getAttribute('data-nama-gate');
                    const status = cell.getAttribute('data-status');
                    const executor = cell.getAttribute('data-executor');
                    // START: Ambil data notes dan outstanding
                    const notes = cell.getAttribute('data-notes');
                    const outstanding = cell.getAttribute('data-outstanding');
                    // END: Ambil data notes dan outstanding
                    const buktiPekerjaan = cell.getAttribute('data-bukti-pekerjaan');

                    const modal = this;
                    modal.querySelector('#modal_id_task').value = idTask;
                    modal.querySelector('#modal_task').value = task;
                    modal.querySelector('#modal_nama_gate').value = namaGate;
                    modal.querySelector('#modal_status').value = status;
                    modal.querySelector('#modal_executor').value = executor || '';
                    // START: Isi field notes dan outstanding di modal
                    modal.querySelector('#modal_notes').value = notes || '';
                    modal.querySelector('#modal_outstanding').value = outstanding || '';
                    // END: Isi field notes dan outstanding di modal
                    modal.querySelector('#modal_bukti_pekerjaan').value = '';

                    const viewBuktiContainer = modal.querySelector('#view-bukti-container');
                    const viewBuktiLink = modal.querySelector('#view-bukti-link');
                    if (buktiPekerjaan) {
                        viewBuktiLink.setAttribute('href', buktiPekerjaan);
                        viewBuktiContainer.style.display = 'block';
                    } else {
                        viewBuktiContainer.style.display = 'none';
                    }
                });
            }


            const deleteOfficeModal = document.getElementById('DeleteOfficeModal');
            if (deleteOfficeModal) {
                deleteOfficeModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const officeName = button.getAttribute('data-nama-office');

                    const modal = this;
                    modal.querySelector('#officeNameToDelete').textContent = officeName;
                    modal.querySelector('#delete_office_nama').value = officeName;
                });
            }

            // START: SCRIPT BARU UNTUK MODAL EDIT INFO OFFICE
            const editOfficeInfoModal = document.getElementById('EditOfficeInfoModal');
            if (editOfficeInfoModal) {
                editOfficeInfoModal.addEventListener('show.bs.modal', function(event) {
                    const cell = event.relatedTarget;
                    const nama = cell.getAttribute('data-nama');
                    const ip = cell.getAttribute('data-ip');

                    const modal = this;
                    modal.querySelector('#edit_office_old_nama').value = nama;
                    modal.querySelector('#edit_office_nama').value = nama;
                    modal.querySelector('#edit_office_ip').value = ip;
                });
            }
            // END: SCRIPT BARU UNTUK MODAL EDIT INFO OFFICE

            // START: SCRIPT BARU UNTUK MODAL EDIT INFO GATE
            const editGateInfoModal = document.getElementById('EditGateInfoModal');
            if (editGateInfoModal) {
                editGateInfoModal.addEventListener('show.bs.modal', function(event) {
                    const cell = event.relatedTarget;
                    const namaGate = cell.getAttribute('data-nama-gate');
                    const ipAddress = cell.getAttribute('data-ip-address');

                    const modal = this;
                    modal.querySelector('#edit_gate_old_nama_gate').value = namaGate;
                    modal.querySelector('#edit_gate_nama_gate').value = namaGate;
                    modal.querySelector('#edit_gate_ip_address').value = ipAddress;
                });
            }

            projectHistoryModalEl.addEventListener('show.bs.modal', function() {
                const historyTableBody = document.getElementById('project_history_table_body');
                const projectCode = '{{ $project_code }}';

                // Tampilkan status loading
                historyTableBody.innerHTML =
                    `<tr><td colspan="6" class="text-center">Memuat riwayat... <div class="spinner-border spinner-border-sm" role="status"><span class="visually-hidden">Loading...</span></div></td></tr>`;

                // Ambil data riwayat proyek
                fetch(`/project/${projectCode}/history`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Gagal mengambil data riwayat proyek.');
                        }
                        return response.json();
                    })
                    .then(data => {
                        historyTableBody.innerHTML = ''; // Hapus status loading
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

        function addAdminTask(index) {
            const accessList = document.getElementById(`add-admin-task-${index}`);
            const namaKantong = accessList.getAttribute('data-nama-kantong');
            const newAdminTask = document.createElement('div');
            newAdminTask.className = '';

            newAdminTask.innerHTML = `
        <div>
    Access Admin ${namaKantong}<br>
    @if ($kantongs->get($index))
            @php   $kantong = $kantongs->get($index); @endphp
            <div class="d-none">
            @for ($k = 1; $k <= 5; $k++)
                       <input type="text" name="project_code[]" value="{{ $project_code }}">
                       <input type="text" name="nama_kantong[]" value="${namaKantong}">
                       <input type="text" name="nama_access[]" value="Access Admin ${namaKantong}">
                       @if ($k == 1)
                   <input type="text" name="task[]" value="Instalasi pc server"><br>
                @elseif ($k == 2)
                <input type="text" name="task[]" value="Instalasi pc admin"><br>
            @elseif ($k == 3)
            <input type="text" name="task[]" value="Instalasi pc remote"><br>
           @elseif ($k == 4)
           <input type="text" name="task[]" value="Instalasi granstream/ip phone"><br>
         @elseif ($k == 5)
            <input type="text" name="task[]" value="Instalasi NVR/CCTV"><br>
        @endif
         @endfor
            </div>
    @else
       <p>Error: Kantong tidak ditemukan untuk indeks {{ $index }}</p>
   @endif
</div>

    `;

            accessList.appendChild(newAdminTask);
            const button = accessList.querySelector('button');
            button.disabled = true;
            button.style.display = 'none';

        }
    </script>



    <script>
        // This script is for the checklist modals, can be kept as is or integrated.
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('.edit-item-btn');

            editButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const itemEntry = this.getAttribute('data-item-name-entry');
                    const itemExit = this.getAttribute('data-item-name-exit');
                    const itemAdmin = this.getAttribute('data-item-name-admin');
                    const itemRambu = this.getAttribute('data-item-name-rambu');

                    const quantityEntry = this.getAttribute('data-quantity-entry');
                    const quantityExit = this.getAttribute('data-quantity-exit');
                    const quantityAdmin = this.getAttribute('data-quantity-admin');
                    const quantityRambu = this.getAttribute('data-quantity-rambu');

                    const idEntry = this.getAttribute('data-id-entry');
                    const idExit = this.getAttribute('data-id-exit');
                    const idAdmin = this.getAttribute('data-id-admin');
                    const idRambu = this.getAttribute('data-id-rambu');

                    document.getElementById('nama_item_entry').value = itemEntry;
                    document.getElementById('nama_item_exit').value = itemExit;
                    document.getElementById('nama_item_admin').value = itemAdmin;
                    document.getElementById('nama_item_rambu').value = itemRambu;

                    document.getElementById('quantity_entry').value = quantityEntry;
                    document.getElementById('quantity_exit').value = quantityExit;
                    document.getElementById('quantity_admin').value = quantityAdmin;
                    document.getElementById('quantity_rambu').value = quantityRambu;

                    document.getElementById('id_entry').value = idEntry;
                    document.getElementById('id_exit').value = idExit;
                    document.getElementById('id_admin').value = idAdmin;
                    document.getElementById('id_rambu').value = idRambu;
                });
            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // =======================================================================
            // SCRIPT UNTUK CUSTOM TASK (LOGIKA BARU)
            // =======================================================================
            const customTasksContainer = document.getElementById('custom-tasks-container');
            const createCustomTaskBtn = document.getElementById('create-custom-task-btn');
            const templateCard = document.getElementById('custom-task-template');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Elemen-elemen Modal Pembuatan Task
            const createTaskModalEl = document.getElementById('createCustomTaskModal');
            const createTaskModal = new bootstrap.Modal(createTaskModalEl);
            const confirmCreateBtn = document.getElementById('confirm_create_task_btn');
            const addNewColumnFieldBtn = document.getElementById('add_new_column_field_btn');
            const columnsContainer = document.getElementById('new_task_columns_container');
            const newTaskTitleInput = document.getElementById('new_task_title');

            // Fungsi untuk menambahkan field input kolom di dalam modal
            function addColumnField(value = '') {
                const colDiv = document.createElement('div');
                colDiv.className = 'input-group mb-2';
                colDiv.innerHTML = `
                <input type="text" class="form-control new-column-name" placeholder="Nama Kolom" value="${value}">
                <button class="btn btn-outline-danger remove-column-field-btn" type="button"><i class="bi bi-trash"></i></button>
            `;
                colDiv.querySelector('.remove-column-field-btn').addEventListener('click', () => colDiv.remove());
                columnsContainer.appendChild(colDiv);
            }

            // 1. Reset dan siapkan modal saat akan ditampilkan
            createTaskModalEl.addEventListener('show.bs.modal', function() {
                columnsContainer.innerHTML = '';
                newTaskTitleInput.value = 'Judul Kustom Baru';
                addColumnField(); // Tambahkan satu field kolom kosong sebagai permulaan
            });

            // Tambah field kolom baru di dalam modal
            addNewColumnFieldBtn.addEventListener('click', () => addColumnField());

            // 2. Buat kartu baru saat tombol "Buat Kartu" di modal diklik
            confirmCreateBtn.addEventListener('click', () => {
                const title = newTaskTitleInput.value.trim();
                const headers = Array.from(columnsContainer.querySelectorAll('.new-column-name'))
                    .map(input => input.value.trim())
                    .filter(name => name !== ''); // Abaikan kolom yang namanya kosong

                if (!title) {
                    alert('Judul task tidak boleh kosong.');
                    return;
                }

                // Clone template kartu
                const newCard = templateCard.firstElementChild.cloneNode(true);
                newCard.setAttribute('data-task-id', '');
                newCard.querySelector('.card-title-display').textContent = title;
                newCard.querySelector('.card-title-input').value = title;

                // Bangun tabel secara dinamis berdasarkan input dari modal
                const table = newCard.querySelector('.custom-task-table');
                const theadTr = table.querySelector('thead tr');
                const tbody = table.querySelector('tbody');

                // Kosongkan isi template default
                theadTr.innerHTML = '';
                tbody.innerHTML = '';

                // Tambahkan header baru
                headers.forEach(headerText => {
                    const th = document.createElement('th');
                    th.innerHTML =
                        `<span class="header-text">${headerText}</span><input type="text" class="form-control d-none header-input" value="${headerText}">`;
                    theadTr.appendChild(th);
                });

                // Tambahkan satu baris data kosong jika ada header
                if (headers.length > 0) {
                    const tr = tbody.insertRow();
                    headers.forEach(() => {
                        const td = tr.insertCell();
                        td.innerHTML = '<input type="text" class="form-control" value="">';
                    });
                }

                // Tambahkan kartu baru ke halaman dan inisialisasi event listener-nya
                customTasksContainer.appendChild(newCard);
                initializeCardEventListeners(newCard);

                // Tutup modal
                createTaskModal.hide();
            });

            // 3. Inisialisasi semua event listener pada sebuah kartu
            function initializeCardEventListeners(card) {
                card.querySelector('.save-btn').addEventListener('click', () => saveOrUpdateTask(card));
                card.querySelector('.delete-card-btn').addEventListener('click', () => deleteTask(card));
                card.querySelector('.edit-title-btn').addEventListener('click', () => toggleTitleEdit(card));

                card.querySelector('.add-row-btn').addEventListener('click', () => {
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
                                newCell.innerHTML = '<input type="text" class="form-control" value="">';
                            }
                        }
                    }
                });

                card.querySelector('.remove-row-btn').addEventListener('click', () => {
                    const table = card.querySelector('.custom-task-table');
                    const rows = table.querySelectorAll('tbody tr');
                    if (rows.length > 1) {
                        rows[rows.length - 1].remove();
                    }
                });

                card.querySelector('.add-col-btn').addEventListener('click', () => {
                    const table = card.querySelector('.custom-task-table');
                    const newHeaderName = prompt("Masukkan nama header kolom baru:", `Kolom Baru`);
                    if (newHeaderName) {
                        const newTh = document.createElement('th');
                        newTh.innerHTML =
                            `<span class="header-text">${newHeaderName}</span><input type="text" class="form-control d-none header-input" value="${newHeaderName}">`;
                        table.querySelector('thead tr').appendChild(newTh);

                        table.querySelectorAll('tbody tr').forEach(row => {
                            const newTd = document.createElement('td');
                            newTd.innerHTML = '<input type="text" class="form-control" value="">';
                            row.appendChild(newTd);
                        });
                    }
                });

                card.querySelector('.remove-col-btn').addEventListener('click', () => {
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

            // 4. Inisialisasi listener untuk kartu yang sudah ada saat halaman dimuat
            document.querySelectorAll('.custom-task-card').forEach(card => {
                initializeCardEventListeners(card);
            });

            // 5. [FIX] Fungsi untuk toggle edit judul dengan UX yang lebih baik
            function toggleTitleEdit(card) {
                const display = card.querySelector('.card-title-display');
                const input = card.querySelector('.card-title-input');
                const button = card.querySelector('.edit-title-btn');
                const buttonText = button.querySelector('span');

                if (display.classList.contains('d-none')) { // Dari mode edit kembali ke mode display
                    display.textContent = input.value;
                    display.classList.remove('d-none');
                    input.classList.add('d-none');
                    buttonText.textContent = 'Edit Judul';
                    button.classList.remove('btn-success');
                    button.classList.add('btn-outline-secondary');
                } else { // Dari mode display ke mode edit
                    input.value = display.textContent;
                    display.classList.add('d-none');
                    input.classList.remove('d-none');
                    input.focus();
                    buttonText.textContent = 'Simpan Judul';
                    button.classList.remove('btn-outline-secondary');
                    button.classList.add('btn-success');
                }
            }

            // 6. Fungsi untuk menyimpan atau memperbarui data (logika fetch tetap sama)
            async function saveOrUpdateTask(card) {
                const taskId = card.getAttribute('data-task-id');
                const isUpdate = taskId !== '';
                const url = isUpdate ? `/custom-tasks/${taskId}` :
                    `/project/{{ $project_code }}/custom-tasks`;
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

            // 7. Fungsi untuk menghapus kartu (logika tetap sama)
            async function deleteTask(card) {
                const taskId = card.getAttribute('data-task-id');
                if (!taskId) {
                    card.remove();
                    return;
                }

                if (confirm('Apakah Anda yakin ingin menghapus kartu ini?')) {
                    try {
                        const response = await fetch(`/custom-tasks/${taskId}`, {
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
</body>

</html>
