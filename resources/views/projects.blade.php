<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Projects</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    {{-- CSS untuk DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">

    {{-- Link ke file CSS Anda --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    {{-- Custom styles for the notes column --}}
    <style>
        /* GAYA BARU: Mengecilkan font tabel */
        .table-compact {
            font-size: 0.8rem;
            /* Dikecilkan ke 80% */
        }

        /* MODIFIKASI: Diterapkan juga ke .truncate-cell dan dibuat lebih kecil */
        .notes-cell {
            max-width: 150px;
            /* Dikecilkan dari 250px */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
        }

        /* GAYA BARU: Untuk memotong teks di kolom lain */
        .truncate-cell {
            max-width: 200px;
            /* Batas lebar untuk nama & perusahaan */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
        }

        /* GAYA BARU: Untuk mengatur kolom 'Action' */
        .action-cell-wrapper {
            min-width: 210px;
            /* Lebar minimum agar tombol tidak terlalu berantakan */
            white-space: normal;
            /* Izinkan tombol untuk wrap ke baris baru */
            text-align: center;
        }
    </style>
</head>

<body>
    @extends('Layouts.app')

    @section('content')
        <main class="container-fluid mt-4">
            {{-- Kartu Konten Utama --}}
            <div class="card content-card">
                <div class="card-body p-4">

                    {{-- Header dan Toolbar --}}
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="card-title mb-0">Project Database</h2>
                    </div>

                    {{-- [BARU] Filter Section --}}
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label for="filterProjectType" class="form-label fw-bold">Filter Project Type:</label>
                            <select id="filterProjectType" class="form-select form-select-sm">
                                <option value="">All Types</option>
                                @foreach ($projectTypes as $type)
                                    <option value="{{ $type }}">{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Tabel Proyek --}}
                    <div class="table-responsive">
                        {{-- MODIFIKASI: Menambahkan class .table-sm dan .table-compact --}}
                        <table id="projectsTable" class="table table-hover align-middle table-sm table-compact">
                            <thead class="table-light">
                                <tr>
                                    {{-- Kolom Nomor ditambahkan --}}
                                    <th>No.</th>
                                    {{-- MODIFIKASI: Menambahkan class untuk memotong teks --}}
                                    <th class="truncate-cell">Project Name</th>
                                    <th>Project Code</th>

                                    {{-- [BARU] Kolom Hidden untuk Project Type --}}
                                    <th class="d-none">Type</th>

                                    <th>Category</th>
                                    {{-- MODIFIKASI: Menambahkan class untuk memotong teks --}}
                                    {{-- <th class="truncate-cell">Company</th> --}}
                                    <th>PIC</th>
                                    <th>Target Live</th>
                                    {{-- MODIFIKASI: Menambahkan class .notes-cell di <th> --}}
                                    <th class="text-center notes-cell">Notes</th>
                                    <th class="text-center">Status</th>
                                    {{-- Kolom Action hanya ditampilkan untuk Admin atau Manajer --}}
                                    @if (auth()->check() && in_array(auth()->user()->role, ['Admin', 'Manajer']))
                                        {{-- MODIFIKASI: Mengganti class untuk wrapper tombol action --}}
                                        <th class="action-cell-wrapper">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $p)
                                    @php
                                        $isInfra = auth()->user()->division === 'Infrastructure';

                                        $targetRoute = $isInfra
                                            ? route('pengerjaan.infra', ['project_name' => $p->project_name])
                                            : route('location.page', ['project_name' => $p->project_name]);
                                    @endphp
                                    <tr class="table-row" style="cursor: pointer;"
                                        onclick="window.location='{{ $targetRoute }}'">
                                        {{-- Menampilkan nomor iterasi --}}
                                        <td>{{ $loop->iteration }}</td>
                                        {{-- MODIFIKASI: Menambahkan class & tooltip --}}
                                        <td class="truncate-cell" data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="{{ $p->project_name }}">
                                            <strong>{{ $p->project_name }}</strong>
                                        </td>
                                        <td>{{ $p->project_code }}</td>

                                        {{-- [BARU] Kolom Hidden Data untuk Project Type --}}
                                        <td class="d-none">{{ $p->project_type }}</td>

                                        <td>{{ $p->project_category }}</td>
                                        {{-- MODIFIKASI: Menambahkan class & tooltip --}}
                                        {{-- <td class="truncate-cell" data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="{{ $p->perusahaan }}">
                                            {{ $p->perusahaan }}
                                        </td> --}}
                                        <td>{{ $p->pic }}</td>
                                        <td>{{ $p->target_live_project }}</td>
                                        {{-- MODIFIED: Added a class and attributes for tooltip functionality --}}
                                        <td class="notes-cell" data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="{{ $p->notes }}">
                                            {{ $p->notes }}
                                        </td>
                                        <td class="text-center">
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
                                        </td>

                                        {{-- Logika untuk menampilkan tombol Action berdasarkan role --}}
                                        @if (auth()->check() && in_array(auth()->user()->role, ['Admin', 'Manajer']))
                                            {{-- MODIFIKASI: Mengganti class untuk wrapper tombol action --}}
                                            <td class="action-cell-wrapper" onclick="event.stopPropagation();">
                                                {{-- Role Manajer memiliki akses penuh --}}
                                                @if (auth()->user()->role == 'Manajer')
                                                    <div class="dropdown mb-1 d-inline-block">
                                                        <button class="btn btn-sm btn-primary dropdown-toggle"
                                                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <i class="bi bi-pencil-fill"></i> Edit
                                                        </button>
                                                        <ul class="dropdown-menu">
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('projects.edit', ['project_code' => $p->project_code]) }}">
                                                                    <i class="bi bi-gear-fill"></i> Edit Project
                                                                </a>
                                                            </li>
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('edititem', ['project_code' => $p->project_code]) }}">
                                                                    <i class="bi bi-box-seam"></i> Edit Item
                                                                </a>
                                                            </li>
                                                            {{-- [BARU] Tambahan tombol Edit Access --}}
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('project.editaccess', ['project_code' => $p->project_code]) }}">
                                                                    <i class="bi bi-door-open-fill"></i> Edit Access
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    {{-- Tombol Hapus --}}
                                                    <button type="button" class="btn btn-sm btn-danger mb-1"
                                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmationModal"
                                                        data-delete-url="{{ route('projects.destroy', $p->project_code) }}"
                                                        data-project-name="{{ $p->project_name }}">
                                                        <i class="bi bi-trash-fill"></i> Delete
                                                    </button>
                                                @elseif(auth()->user()->role == 'Admin')
                                                    {{-- Role Admin hanya bisa edit item --}}
                                                    <a class="btn btn-sm btn-primary mb-1"
                                                        href="{{ route('edititem', ['project_code' => $p->project_code]) }}">
                                                        <i class="bi bi-box-seam"></i> Edit Item
                                                    </a>
                                                @endif

                                                {{-- [MODIFIKASI] Tombol "Download IR/POR" diubah menjadi Modal Trigger --}}
                                                <button type="button" class="btn btn-sm btn-secondary mb-1"
                                                    data-bs-toggle="modal" data-bs-target="#invoiceVersionModal"
                                                    data-project-code="{{ $p->project_code }}"
                                                    data-project-name="{{ $p->project_name }}"
                                                    data-versions="{{ $p->submission_versions->toJson() }}">
                                                    <i class="bi bi-download"></i> Download IR/POR
                                                </button>

                                                <a href="{{ route('item-logs.dates', ['project_code' => $p->project_code]) }}"
                                                    class="btn btn-sm btn-info mb-1" title="Lihat History Perubahan Item">
                                                    <i class="bi bi-clock-history"></i> History
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        {{-- Colspan disesuaikan menjadi 11 untuk mengakomodasi kolom Action dan kolom hidden Type --}}
                                        <td colspan="{{ auth()->check() && in_array(auth()->user()->role, ['Admin', 'Manajer']) ? '11' : '10' }}"
                                            class="text-center py-5">
                                            <i class="bi bi-exclamation-triangle-fill fs-1 text-warning"></i>
                                            <h5 class="mt-3">No Projects Found</h5>
                                            <p class="text-muted">There are no projects matching your search criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>

        {{-- Modal Konfirmasi Hapus --}}
        <div class="modal fade" id="deleteConfirmationModal" tabindex="-1"
            aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteConfirmationModalLabel">Confirm Deletion</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete project <strong id="projectNameInModal"></strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form id="deleteForm" method="POST" action="">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- [BARU] Modal untuk Memilih Versi Invoice --}}
        <div class="modal fade" id="invoiceVersionModal" tabindex="-1" aria-labelledby="invoiceVersionModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="invoiceVersionModalLabel">Pilih Pengajuan POR/IR</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Pilih pengajuan untuk <strong id="invoiceProjectName"></strong>:</p>
                        <ul class="list-group" id="invoiceVersionList">
                            {{-- List akan diisi oleh JavaScript --}}
                        </ul>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

        <script>
            $(document).ready(function() {
                // Inisialisasi DataTables
                var table = $('#projectsTable').DataTable();

                // ADDED: Initialize Bootstrap Tooltips
                // Ini sekarang akan mengaktifkan tooltip untuk Notes, Project Name, dan Company
                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

                // [BARU] Filter Logic
                $('#filterProjectType').on('change', function() {
                    var selectedValue = $(this).val();

                    // Cari kolom index 3 (Type - Hidden)
                    if (selectedValue) {
                        // Regex exact match: ^value$
                        table.column(3).search('^' + selectedValue + '$', true, false).draw();
                    } else {
                        // Reset filter
                        table.column(3).search('').draw();
                    }
                });
            });

            // Ambil elemen modal
            const deleteConfirmationModal = document.getElementById('deleteConfirmationModal');

            // Tambahkan event listener yang akan berjalan saat modal akan ditampilkan
            deleteConfirmationModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const deleteUrl = button.getAttribute('data-delete-url');
                const projectName = button.getAttribute('data-project-name');

                // Cari form di dalam modal dan atur action-nya sesuai URL
                const deleteForm = document.getElementById('deleteForm');
                deleteForm.setAttribute('action', deleteUrl);

                // Tampilkan nama proyek di dalam modal untuk konfirmasi
                const projectNameInModal = document.getElementById('projectNameInModal');
                projectNameInModal.textContent = projectName;
            });

            // [MODIFIKASI] JavaScript untuk Modal Invoice diubah total
            const invoiceVersionModal = document.getElementById('invoiceVersionModal');
            if (invoiceVersionModal) {
                invoiceVersionModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const projectCode = button.getAttribute('data-project-code');
                    const projectName = button.getAttribute('data-project-name');
                    // data-versions sekarang berisi array of objects: [{version: 1, submission_date: '...'}, ...]
                    const versions = JSON.parse(button.getAttribute('data-versions'));

                    const modalTitle = document.getElementById('invoiceVersionModalLabel');
                    const modalProjectName = document.getElementById('invoiceProjectName');
                    const versionList = document.getElementById('invoiceVersionList');

                    // Set nama project
                    modalTitle.textContent = `Pilih Pengajuan - ${projectName}`;
                    modalProjectName.textContent = projectName;

                    // Kosongkan list sebelumnya
                    versionList.innerHTML = '';

                    if (versions && versions.length > 0) {
                        versions.forEach(versionData => {
                            // [MODIFIKASI] Ambil data versi dan tanggal
                            const version = versionData.version;
                            const date = versionData.submission_date; // Ini format 'YYYY-MM-DD'

                            // [MODIFIKASI] Format tanggal untuk ditampilkan
                            let displayDate = `v${version}`; // Fallback jika tanggal tidak ada
                            if (date) {
                                try {
                                    // Tambahkan 'T00:00:00' untuk memastikan parsing sbg tanggal lokal, bukan UTC
                                    const dateObj = new Date(date + 'T00:00:00');
                                    displayDate = dateObj.toLocaleDateString('id-ID', {
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric'
                                    });
                                } catch (e) {
                                    console.error('Invalid date format:', date);
                                    displayDate = date; // Tampilkan tanggal apa adanya jika parsing error
                                }
                            }

                            // Buat route URL (route tetap pakai nomor versi)
                            let irUrl =
                                "{{ route('invoice', ['project_code' => ':code', 'submission_version' => ':ver']) }}?type=IR";
                            irUrl = irUrl.replace(':code', projectCode).replace(':ver', version);

                            let porUrl =
                                "{{ route('invoice', ['project_code' => ':code', 'submission_version' => ':ver']) }}?type=POR";
                            porUrl = porUrl.replace(':code', projectCode).replace(':ver', version);

                            const li = document.createElement('li');
                            li.className =
                                'list-group-item d-flex justify-content-between align-items-center';

                            // [MODIFIKASI] Tampilkan tanggal sesuai permintaan, plus nomor versi
                            li.innerHTML = `
                                <div class="flex-grow-1">
                                    <strong>Pengajuan ${displayDate}</strong>
                                
                                </div>
                                <div>
                                    <a href="${irUrl}" class="btn btn-outline-primary btn-sm">Buka IR</a>
                                    <a href="${porUrl}" class="btn btn-outline-primary btn-sm ms-2">Buka POR</a>
                                </div>
                            `;
                            versionList.appendChild(li);
                        });
                    } else {
                        const li = document.createElement('li');
                        li.className = 'list-group-item text-muted';
                        li.textContent = 'Belum ada versi pengajuan untuk project ini.';
                        versionList.appendChild(li);
                    }
                });
            }
        </script>
    @endsection

</body>

</html>
