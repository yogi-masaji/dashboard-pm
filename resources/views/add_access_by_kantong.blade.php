@extends('Layouts.app')

@section('content')
    {{-- --- MODIFIED: Added HTML boilerplate and CSS links --- --}}

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Data Access Kantong</title>
        {{-- Added Bootstrap CSS --}}
        <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        {{-- Added Bootstrap Icons --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    </head>

    <body>
        <div class="container mt-4 mb-5">
            <h1 class="fw-bold mb-3">Data Access Kantong</h1>
            <p class="text-muted">Project: {{ $project->project_name }} ({{ $project->project_code }})</p>

            {{-- Arahkan form ke route yang baru --}}
            <form method="POST" action="{{ route('tasks.v2.store.tasks', ['project_code' => $project->project_code]) }}">
                @csrf

                {{-- --- PERUBAHAN --- --}}
                {{-- Hidden fields untuk membawa data timeline dari langkah 1, menggantikan session --}}
                @if (isset($kantongData['start_date_pm']))
                    <input type="hidden" name="kantong_data[start_date_pm]" value="{{ $kantongData['start_date_pm'] }}">
                @endif
                @if (isset($kantongData['end_date_pm']))
                    <input type="hidden" name="kantong_data[end_date_pm]" value="{{ $kantongData['end_date_pm'] }}">
                @endif
                @if (isset($kantongData['start_date_pk']))
                    <input type="hidden" name="kantong_data[start_date_pk]" value="{{ $kantongData['start_date_pk'] }}">
                @endif
                @if (isset($kantongData['end_date_pk']))
                    <input type="hidden" name="kantong_data[end_date_pk]" value="{{ $kantongData['end_date_pk'] }}">
                @endif
                {{-- --- AKHIR PERUBAHAN --- --}}


                <div class="row">
                    {{-- Kolom Pintu Masuk --}}
                    @if (!empty($kantongData['pm']))
                        <div class="col-md-6">
                            <h4 class="text-primary">Access PM (Pintu Masuk)</h4>
                            @foreach ($kantongData['pm'] as $nama_kantong)
                                <div class="card shadow-sm mb-3">
                                    <div class="card-header"><strong>Zona: {{ $nama_kantong }}</strong></div>
                                    <div class="card-body" id="access-pm-{{ Str::slug($nama_kantong) }}">
                                        <div class="row g-2 align-items-center mb-2">
                                            <div class="col-7">
                                                <select name="access[pm][{{ $nama_kantong }}][jenis][]"
                                                    class="form-select">
                                                    <option value="Mobil">Mobil</option>
                                                    <option value="Motor">Motor</option>
                                                    <option value="Loading">Loading</option>
                                                    <option value="Fastlane">Fastlane</option>
                                                    <option value="MIX">MIX</option>
                                                </select>
                                            </div>
                                            <div class="col-3">
                                                <input type="number" name="access[pm][{{ $nama_kantong }}][jumlah][]"
                                                    class="form-control" placeholder="Jumlah" min="1" value="1">
                                            </div>
                                            <div class="col-2">
                                                <button class="btn btn-sm btn-outline-danger remove-access-row-btn"
                                                    type="button"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-light">
                                        <button type="button" class="btn btn-primary btn-sm w-100"
                                            onclick="addAccessRow('pm', '{{ $nama_kantong }}')">
                                            <i class="bi bi-plus-circle"></i> Tambah Jenis Kendaraan
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    {{-- Kolom Pintu Keluar --}}
                    @if (!empty($kantongData['pk']))
                        <div class="col-md-6">
                            <h4 class="text-danger">Access PK (Pintu Keluar)</h4>
                            @foreach ($kantongData['pk'] as $nama_kantong)
                                <div class="card shadow-sm mb-3">
                                    <div class="card-header"><strong>Zona: {{ $nama_kantong }}</strong></div>
                                    <div class="card-body" id="access-pk-{{ Str::slug($nama_kantong) }}">
                                        <div class="row g-2 align-items-center mb-2">
                                            <div class="col-7">
                                                <select name="access[pk][{{ $nama_kantong }}][jenis][]"
                                                    class="form-select">
                                                    <option value="Mobil">Mobil</option>
                                                    <option value="Motor">Motor</option>
                                                    <option value="Loading">Loading</option>
                                                    <option value="Fastlane">Fastlane</option>
                                                    <option value="MIX">MIX</option>
                                                </select>
                                            </div>
                                            <div class="col-3">
                                                <input type="number" name="access[pk][{{ $nama_kantong }}][jumlah][]"
                                                    class="form-control" placeholder="Jumlah" min="1" value="1">
                                            </div>
                                            <div class="col-2">
                                                <button class="btn btn-sm btn-outline-danger remove-access-row-btn"
                                                    type="button"><i class="bi bi-trash"></i></button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-light">
                                        <button type="button" class="btn btn-danger btn-sm w-100"
                                            onclick="addAccessRow('pk', '{{ $nama_kantong }}')">
                                            <i class="bi bi-plus-circle"></i> Tambah Jenis Kendaraan
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-lg btn-primary">
                        <i class="bi bi-check-circle-fill"></i> Simpan & Buat Semua Tugas
                    </button>
                </div>
            </form>
        </div>

        <script>
            function addAccessRow(type, kantongName) {
                const slug = kantongName.toLowerCase().replace(/ /g, '-').replace(/[^\w-]+/g, '');
                const container = document.getElementById(`access-${type}-${slug}`);
                const newRow = document.createElement('div');
                newRow.className = 'row g-2 align-items-center mb-2';
                newRow.innerHTML = `
            <div class="col-7">
                <select name="access[${type}][${kantongName}][jenis][]" class="form-select">
                    <option value="Mobil">Mobil</option>
                                                <option value="Motor">Motor</option>
                                                <option value="Loading">Loading</option>
                                                <option value="Fastlane">Fastlane</option>
                                                <option value="MIX">MIX</option>
                </select>
            </div>
            <div class="col-3">
                <input type="number" name="access[${type}][${kantongName}][jumlah][]" class="form-control" placeholder="Jumlah" min="1" value="1">
            </div>
            <div class="col-2">
                <button class="btn btn-sm btn-outline-danger remove-access-row-btn" type="button"><i class="bi bi-trash"></i></button>
            </div>
        `;
                container.appendChild(newRow);
            }

            document.body.addEventListener('click', function(e) {
                if (e.target && e.target.closest('.remove-access-row-btn')) {
                    // Pastikan tidak menghapus baris input terakhir
                    const container = e.target.closest('.card-body');
                    if (container.querySelectorAll('.row').length > 1) {
                        e.target.closest('.row').remove();
                    }
                }
            });
        </script>
    </body>


@endsection
