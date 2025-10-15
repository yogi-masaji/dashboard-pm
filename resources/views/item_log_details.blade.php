<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Details for {{ \Carbon\Carbon::parse($date)->format('d F Y') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        .badge.bg-created {
            background-color: #198754 !important;
        }

        .badge.bg-updated {
            background-color: #ffc107 !important;
            color: #000 !important;
        }

        .badge.bg-deleted {
            background-color: #dc3545 !important;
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
                        <div>
                            <h2 class="card-title mb-1">Log Details: {{ $project->project_name }}</h2>
                            <h6 class="card-subtitle mb-2 text-muted">Tanggal:
                                {{ \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM YYYY') }}</h6>
                        </div>
                        <a href="{{ route('item-logs.dates', ['project_code' => $project->project_code]) }}"
                            class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Log Dates
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>User</th>
                                    <th>Nama Item</th>
                                    <th>Kantong</th>
                                    <th class="text-center">Aksi</th>
                                    <th>Data Sebelum Diubah</th>
                                    <th>Data Sesudah Diubah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($logs as $log)
                                    <tr>
                                        <td>{{ $log->created_at->format('H:i:s') }}</td>
                                        <td>{{ $log->user->name ?? 'N/A' }}</td>
                                        <td>{{ $log->nama_item }}</td>
                                        <td>{{ $log->kantong }}</td>
                                        <td class="text-center">
                                            @if ($log->action == 'Created')
                                                <span class="badge bg-created">DIBUAT</span>
                                            @elseif($log->action == 'Updated')
                                                <span class="badge bg-updated">DIUBAH</span>
                                            @elseif($log->action == 'Deleted')
                                                <span class="badge bg-deleted">DIHAPUS</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($log->action == 'Updated')
                                                <strong>{{ ucfirst(str_replace('_', ' ', $log->field_changed)) }}:</strong>
                                                {{ $log->old_value }}
                                            @elseif($log->action == 'Deleted')
                                                <em>Item telah dihapus</em>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if ($log->action == 'Updated' || $log->action == 'Created')
                                                <strong>{{ ucfirst(str_replace('_', ' ', $log->field_changed)) }}:</strong>
                                                {{ $log->new_value }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            Tidak ada data log untuk tanggal ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    @endsection
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
