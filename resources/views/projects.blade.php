<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Projects</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">

    <style>
        /* Fix Table Width & Layout Shift */
        table.dataTable {
            width: 100% !important;
        }

        .table-compact {
            font-size: 0.85rem;
        }

        .notes-cell {
            max-width: 150px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
        }

        .truncate-cell {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
        }

        .action-cell-wrapper {
            min-width: 210px;
            white-space: normal;
            text-align: center;
        }
    </style>
</head>

<body>
    @extends('Layouts.app')

    @section('content')
        <main class="container-fluid mt-4">
            <div class="card content-card">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="card-title mb-0">Project Database</h2>
                    </div>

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

                    <div class="table-responsive">
                        <table id="projectsTable" class="table table-hover align-middle table-sm table-compact w-100">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th class="truncate-cell">Project Name</th>
                                    <th>Project Code</th>
                                    <th class="d-none">Type</th>
                                    <th>Category</th>
                                    <th>PIC</th>
                                    <th>Target Live</th>
                                    <th class="text-center notes-cell">Notes</th>
                                    <th class="text-center">Status</th>
                                    @if (auth()->check() && in_array(auth()->user()->role, ['Admin', 'Manajer']))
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
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="truncate-cell" data-bs-toggle="tooltip" data-bs-placement="top"
                                            title="{{ $p->project_name }}">
                                            <strong>{{ $p->project_name }}</strong>
                                        </td>
                                        <td>{{ $p->project_code }}</td>
                                        <td class="d-none">{{ $p->project_type }}</td>
                                        <td>{{ $p->project_category }}</td>
                                        <td>{{ $p->pic }}</td>
                                        <td>{{ $p->target_live_project }}</td>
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

                                        @if (auth()->check() && in_array(auth()->user()->role, ['Admin', 'Manajer']))
                                            <td class="action-cell-wrapper" onclick="event.stopPropagation();">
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
                                                            <li>
                                                                <a class="dropdown-item"
                                                                    href="{{ route('project.editaccess', ['project_code' => $p->project_code]) }}">
                                                                    <i class="bi bi-door-open-fill"></i> Edit Access
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <button type="button" class="btn btn-sm btn-danger mb-1"
                                                        data-bs-toggle="modal" data-bs-target="#deleteConfirmationModal"
                                                        data-delete-url="{{ route('projects.destroy', $p->project_code) }}"
                                                        data-project-name="{{ $p->project_name }}">
                                                        <i class="bi bi-trash-fill"></i> Delete
                                                    </button>
                                                @elseif(auth()->user()->role == 'Admin')
                                                    <a class="btn btn-sm btn-primary mb-1"
                                                        href="{{ route('edititem', ['project_code' => $p->project_code]) }}">
                                                        <i class="bi bi-box-seam"></i> Edit Item
                                                    </a>
                                                @endif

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
                        <ul class="list-group" id="invoiceVersionList"></ul>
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
                var table = $('#projectsTable').DataTable({
                    "autoWidth": false, // Disable auto width to prevent layout shift
                });

                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

                $('#filterProjectType').on('change', function() {
                    var selectedValue = $(this).val();
                    if (selectedValue) {
                        table.column(3).search('^' + selectedValue + '$', true, false).draw();
                    } else {
                        table.column(3).search('').draw();
                    }
                });
            });

            const deleteConfirmationModal = document.getElementById('deleteConfirmationModal');
            deleteConfirmationModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const deleteUrl = button.getAttribute('data-delete-url');
                const projectName = button.getAttribute('data-project-name');
                const deleteForm = document.getElementById('deleteForm');
                deleteForm.setAttribute('action', deleteUrl);
                const projectNameInModal = document.getElementById('projectNameInModal');
                projectNameInModal.textContent = projectName;
            });

            const invoiceVersionModal = document.getElementById('invoiceVersionModal');
            if (invoiceVersionModal) {
                invoiceVersionModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    const projectCode = button.getAttribute('data-project-code');
                    const projectName = button.getAttribute('data-project-name');
                    const versions = JSON.parse(button.getAttribute('data-versions'));

                    const modalTitle = document.getElementById('invoiceVersionModalLabel');
                    const modalProjectName = document.getElementById('invoiceProjectName');
                    const versionList = document.getElementById('invoiceVersionList');

                    modalTitle.textContent = `Pilih Pengajuan - ${projectName}`;
                    modalProjectName.textContent = projectName;
                    versionList.innerHTML = '';

                    if (versions && versions.length > 0) {
                        versions.forEach(versionData => {
                            const version = versionData.version;
                            const date = versionData.submission_date;
                            let displayDate = `v${version}`;
                            if (date) {
                                try {
                                    const dateObj = new Date(date + 'T00:00:00');
                                    displayDate = dateObj.toLocaleDateString('id-ID', {
                                        day: '2-digit',
                                        month: 'short',
                                        year: 'numeric'
                                    });
                                } catch (e) {
                                    console.error('Invalid date format:', date);
                                    displayDate = date;
                                }
                            }

                            let irUrl =
                                "{{ route('invoice', ['project_code' => ':code', 'submission_version' => ':ver']) }}?type=IR";
                            irUrl = irUrl.replace(':code', projectCode).replace(':ver', version);

                            let porUrl =
                                "{{ route('invoice', ['project_code' => ':code', 'submission_version' => ':ver']) }}?type=POR";
                            porUrl = porUrl.replace(':code', projectCode).replace(':ver', version);

                            const li = document.createElement('li');
                            li.className = 'list-group-item d-flex justify-content-between align-items-center';
                            li.innerHTML = `
                                <div class="flex-grow-1"><strong>Pengajuan ${displayDate}</strong></div>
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
