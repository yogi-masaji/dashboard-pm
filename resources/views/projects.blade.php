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
    {{-- BARU: CSS untuk DataTables Responsive --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    {{-- Link ke file CSS Anda --}}
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    {{-- Custom styles for the notes column --}}
    <style>
        .notes-cell {
            max-width: 250px;
            /* Prevents the cell from getting too wide */
            white-space: nowrap;
            /* Keeps the text on a single line */
            overflow: hidden;
            /* Hides the overflowing text */
            text-overflow: ellipsis;
            /* Adds the '...' at the end */
            cursor: help;
            /* Changes the cursor to indicate more info is available */
        }

        /* Pastikan DataTables mengambil lebar penuh */
        table.dataTable {
            width: 100% !important;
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

                    {{-- Form Pencarian telah dihapus, DataTables akan menanganinya --}}

                    {{-- Tabel Proyek --}}
                    {{-- div table-responsive ini penting untuk fallback jika plugin responsive tidak bisa bekerja --}}
                    <div class="table-responsive">
                        {{-- Menambahkan ID pada table dan style width: 100% --}}
                        <table id="projectsTable" class="table table-hover align-middle" style="width:100%">
                            <thead class="table-light">
                                <tr>
                                    {{-- Kolom Nomor ditambahkan --}}
                                    <th>No.</th>
                                    <th>Project Name</th>
                                    <th>Project Code</th>
                                    <th>Category</th>
                                    <th>Company</th>
                                    <th>PIC</th>
                                    <th>Target Live</th>
                                    <th class="text-center">Notes</th>
                                    <th class="text-center">Status</th>
                                    {{-- Kolom Action hanya ditampilkan untuk Admin atau Manajer --}}
                                    @if (auth()->check() && in_array(auth()->user()->role, ['Admin', 'Manajer']))
                                        <th class="text-center">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $p)
                                    <tr class="table-row" style="cursor: pointer;"
                                        onclick="window.location='{{ route('location.page', ['project_name' => $p->project_name]) }}'">
                                        {{-- Menampilkan nomor iterasi --}}
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $p->project_name }}</strong></td>
                                        <td>{{ $p->project_code }}</td>
                                        <td>{{ $p->project_category }}</td>
                                        <td>{{ $p->perusahaan }}</td>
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
                                            <td class="text-center" onclick="event.stopPropagation();">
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

                                                {{-- Tombol Download/Download IR & POR untuk Admin dan Manajer --}}
                                                <div class="dropdown mb-1 d-inline-block">
                                                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="bi bi-download"></i> Download IR/POR
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('invoice', ['project_code' => $p->project_code, 'type' => 'IR']) }}">
                                                                <i class="bi bi-file-earmark-text"></i> Download IR
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item"
                                                                href="{{ route('invoice', ['project_code' => $p->project_code, 'type' => 'POR']) }}">
                                                                <i class="bi bi-file-earmark-text"></i> Download POR
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <a href="{{ route('item-logs.dates', ['project_code' => $p->project_code]) }}"
                                                    class="btn btn-sm btn-info mb-1" title="Lihat History Perubahan Item">
                                                    <i class="bi bi-clock-history"></i> History
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        {{-- Colspan disesuaikan menjadi 10 untuk mengakomodasi kolom Action --}}
                                        <td colspan="{{ auth()->check() && in_array(auth()->user()->role, ['Admin', 'Manajer']) ? '10' : '9' }}"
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
        <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel"
            aria-hidden="true">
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

        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        {{-- BARU: JS untuk DataTables Responsive --}}
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

        <script>
            $(document).ready(function() {
                // Inisialisasi DataTables dengan opsi responsive
                $('#projectsTable').DataTable({
                    responsive: true // <-- INI YANG DITAMBAHKAN
                });

                // ADDED: Initialize Bootstrap Tooltips
                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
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
        </script>
    @endsection

</body>

</html>
