<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log History for {{ $project->project_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<style>
    .alert {
        width: 100% !important;
    }
</style>

<body>
    @extends('Layouts.app')

    @section('content')
        <main class="container-fluid mt-4">
            <div class="card content-card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="card-title mb-0">Item Change Log History: {{ $project->project_name }}</h2>
                        <a href="{{ route('projects') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> Back to Projects
                        </a>
                    </div>

                    <p>Silakan pilih tanggal untuk melihat detail perubahan.</p>

                    @if ($dates->isEmpty())
                        <div class="alert alert-info text-center mt-4">
                            <i class="bi bi-info-circle-fill"></i> Tidak ada riwayat log yang ditemukan untuk proyek ini.
                        </div>
                    @else
                        <div class="list-group">
                            @foreach ($dates as $date)
                                <a href="{{ route('item-logs.details', ['project_code' => $project->project_code, 'date' => $date]) }}"
                                    class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                    <span>
                                        <i class="bi bi-calendar-event me-2"></i>
                                        {{ \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM YYYY') }}
                                    </span>
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </main>
    @endsection
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
