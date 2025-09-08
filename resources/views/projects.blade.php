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
                    <div class="table-responsive">
                        {{-- Menambahkan ID pada table untuk inisialisasi DataTables --}}
                        <table id="projectsTable" class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Project Name</th>
                                    <th>Project Code</th>
                                    <th>Category</th>
                                    <th>Company</th>
                                    <th>PIC</th>
                                    <th>Target Live</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($projects as $p)
                                    <tr class="table-row" style="cursor: pointer;"
                                        onclick="window.location='{{ route('location.page', ['project_name' => $p->project_name]) }}'">
                                        <td><strong>{{ $p->project_name }}</strong></td>
                                        <td>{{ $p->project_code }}</td>
                                        <td>{{ $p->project_category }}</td>
                                        <td>{{ $p->perusahaan }}</td>
                                        <td>{{ $p->pic }}</td>
                                        <td>{{ $p->target_live_project }}</td>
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
                                        <td class="text-center" onclick="event.stopPropagation();"> {{-- Mencegah row click --}}
                                            @if (auth()->check() && (auth()->user()->role == 'Admin' || auth()->user()->role == 'Manajer'))
                                                <div class="dropdown mb-1">
                                                    <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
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
                                                {{-- Tombol Hapus: Diubah untuk memicu modal --}}
                                                <button type="button" class="btn btn-sm btn-danger mb-1"
                                                    data-bs-toggle="modal" data-bs-target="#deleteConfirmationModal"
                                                    data-delete-url="{{ route('projects.destroy', $p->project_code) }}"
                                                    data-project-name="{{ $p->project_name }}">
                                                    <i class="bi bi-trash-fill"></i> Delete
                                                </button>
                                            @endif



                                            {{-- Tombol Download --}}
                                            <div class="dropdown mb-1">
                                                <button class="btn btn-sm btn-secondary dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="bi bi-download"></i> Download IR/POR
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        {{-- Menggunakan route 'invoice' untuk melihat halaman, dan menambahkan parameter type 'IR' --}}
                                                        <a class="dropdown-item"
                                                            href="{{ route('invoice', ['project_code' => $p->project_code, 'type' => 'IR']) }}">
                                                            <i class="bi bi-file-earmark-text"></i> Lihat IR
                                                        </a>
                                                    </li>
                                                    <li>
                                                        {{-- Menggunakan route 'invoice' untuk melihat halaman, dan menambahkan parameter type 'POR' --}}
                                                        <a class="dropdown-item"
                                                            href="{{ route('invoice', ['project_code' => $p->project_code, 'type' => 'POR']) }}">
                                                            <i class="bi bi-file-earmark-text"></i> Lihat POR
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-exclamation-triangle-fill fs-1 text-warning"></i>
                                            <h5 class="mt-3">No Projects Found</h5>
                                            <p class="text-muted">There are no projects matching your search criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginasi telah dihapus, DataTables akan menanganinya --}}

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
                        {{-- Form ini akan dikirim saat tombol "Delete" di modal diklik --}}
                        <form id="deleteForm" method="POST" action="">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- Sisipkan script di sini atau di file JS terpisah --}}
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        {{-- JS untuk DataTables --}}
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

        <script>
            // Inisialisasi DataTables
            $(document).ready(function() {
                $('#projectsTable').DataTable();
            });

            // Ambil elemen modal
            const deleteConfirmationModal = document.getElementById('deleteConfirmationModal');

            // Tambahkan event listener yang akan berjalan saat modal akan ditampilkan
            deleteConfirmationModal.addEventListener('show.bs.modal', function(event) {
                // 'event.relatedTarget' adalah tombol yang memicu modal
                const button = event.relatedTarget;

                // Ambil URL untuk hapus dari atribut data-* di tombol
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
