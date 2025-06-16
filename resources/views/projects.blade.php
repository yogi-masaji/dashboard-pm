<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Projects</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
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
                        {{-- <a href="#" class="btn btn-primary">
                            <i class="bi bi-plus-circle-fill me-2"></i>Add New Project
                        </a> --}}
                    </div>

                    {{-- Form Pencarian --}}
                    <form method="GET" action="{{ route('projects.search') }}" class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="text" class="form-control" name="search"
                                placeholder="Search by project name, code, company..." value="{{ request('search') }}">
                            <button type="submit" class="btn btn-outline-secondary">Search</button>
                        </div>
                    </form>

                    {{-- Tabel Proyek --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Project Name</th>
                                    <th>Project Code</th>
                                    <th>Category</th>
                                    <th>Company</th>
                                    <th>PIC</th>
                                    <th>Target Live</th>
                                    <th class="text-center">Status</th>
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
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="bi bi-exclamation-triangle-fill fs-1 text-warning"></i>
                                            <h5 class="mt-3">No Projects Found</h5>
                                            <p class="text-muted">There are no projects matching your search criteria.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Paginasi (dikembalikan ke versi sebelumnya) --}}
                    <div class="d-flex justify-content-end mt-3">
                        <nav>
                            <ul class="pagination">
                                <li class="page-item {{ $projects->onFirstPage() ? 'disabled' : '' }}">
                                    <a class="page-link" href="{{ $projects->previousPageUrl() }}" aria-label="Previous">
                                        <span aria-hidden="true">&laquo;</span>
                                    </a>
                                </li>

                                @if ($projects->hasPages())
                                    @foreach ($projects->links()->elements[0] as $page => $url)
                                        <li class="page-item {{ $page == $projects->currentPage() ? 'active' : '' }}">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endforeach
                                @endif

                                <li class="page-item {{ $projects->hasMorePages() ? '' : 'disabled' }}">
                                    <a class="page-link" href="{{ $projects->nextPageUrl() }}" aria-label="Next">
                                        <span aria-hidden="true">&raquo;</span>
                                    </a>
                                </li>
                            </ul>
                        </nav>
                    </div>

                </div>
            </div>
        </main>
    @endsection

</body>

</html>
