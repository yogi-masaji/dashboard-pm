@extends('Layouts.app')

@section('content')
    <div class="container mt-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="fw-bold mb-0">Definisi Pintu & Tugas Otomatis</h1>
                <p class="text-muted">Untuk Proyek: {{ $project->project_name }} ({{ $project->project_code }})</p>
            </div>
        </div>

        <form method="POST" action="{{ route('access.storeTasks', ['project_code' => $project->project_code]) }}">
            @csrf

            {{-- BAGIAN AKSES PINTU MASUK (PM) --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary bg-gradient text-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-box-arrow-in-right me-2"></i>Definisi Pintu Masuk (PM)</h5>
                </div>
                <div class="card-body p-4">
                    <div id="gates-pm-container">
                        {{-- Baris Pintu Masuk Awal --}}
                        <div class="row align-items-center gate-row-pm mb-3">
                            <div class="col-md-5">
                                <label class="form-label small">Nama Pintu (PC NAME)</label>
                                <input type="text" name="gates_pm[0][nama_pintu]" class="form-control"
                                    placeholder="e.g., LGBM1-164" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Jenis Kendaraan</label>
                                <select name="gates_pm[0][jenis_kendaraan]" class="form-select" required>
                                    <option value="Mobil">Mobil</option>
                                    <option value="Motor">Motor</option>
                                    <option value="Loading">Loading</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Lokasi/Zona</label>
                                <select name="gates_pm[0][nama_kantong]" class="form-select" required>
                                    <option value="">-- Pilih Zona --</option>
                                    @foreach ($kantongs as $kantong)
                                        <option value="{{ $kantong->nama_kantong }}">{{ $kantong->nama_kantong }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1 align-self-end text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-gate-btn"
                                    title="Hapus Baris Ini"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="add-gate-pm-btn" class="btn btn-outline-primary mt-2">
                        <i class="bi bi-plus-circle"></i> Tambah Pintu Masuk
                    </button>
                </div>
            </div>

            {{-- BAGIAN AKSES PINTU KELUAR (PK) --}}
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-success bg-gradient text-white">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-box-arrow-right me-2"></i>Definisi Pintu Keluar (PK)</h5>
                </div>
                <div class="card-body p-4">
                    <div id="gates-pk-container">
                        {{-- Baris Pintu Keluar Awal --}}
                        <div class="row align-items-center gate-row-pk mb-3">
                            <div class="col-md-5">
                                <label class="form-label small">Nama Pintu (PC NAME)</label>
                                <input type="text" name="gates_pk[0][nama_pintu]" class="form-control"
                                    placeholder="e.g., KBM1-164">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Jenis Kendaraan</label>
                                <select name="gates_pk[0][jenis_kendaraan]" class="form-select">
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Mobil">Mobil</option>
                                    <option value="Motor">Motor</option>
                                    <option value="Loading">Loading</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Lokasi/Zona</label>
                                <select name="gates_pk[0][nama_kantong]" class="form-select">
                                    <option value="">-- Pilih Zona --</option>
                                    @foreach ($kantongs as $kantong)
                                        <option value="{{ $kantong->nama_kantong }}">{{ $kantong->nama_kantong }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-1 align-self-end text-center">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-gate-btn"
                                    title="Hapus Baris Ini"><i class="bi bi-trash"></i></button>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="add-gate-pk-btn" class="btn btn-outline-success mt-2">
                        <i class="bi bi-plus-circle"></i> Tambah Pintu Keluar
                    </button>
                </div>
            </div>

            <div class="text-end mt-4">
                <a href="{{ route('location.page', ['project_name' => $project->project_name]) }}"
                    class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-lg btn-primary">
                    <i class="bi bi-check-circle-fill me-2"></i> Simpan & Buat Tugas
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let pmIndex = 1;
            let pkIndex = 1;

            // Fungsi untuk menambah baris Pintu Masuk (PM)
            document.getElementById('add-gate-pm-btn').addEventListener('click', function() {
                const container = document.getElementById('gates-pm-container');
                const newRow = document.createElement('div');
                newRow.className = 'row align-items-center gate-row-pm mb-3';
                newRow.innerHTML = `
            <div class="col-md-5"><label class="form-label small d-md-none">Nama Pintu (PC NAME)</label><input type="text" name="gates_pm[${pmIndex}][nama_pintu]" class="form-control" placeholder="e.g., LGBM${pmIndex+1}-164" required></div>
            <div class="col-md-3"><label class="form-label small d-md-none">Jenis Kendaraan</label><select name="gates_pm[${pmIndex}][jenis_kendaraan]" class="form-select" required><option value="Mobil">Mobil</option><option value="Motor">Motor</option><option value="Loading">Loading</option></select></div>
            <div class="col-md-3"><label class="form-label small d-md-none">Lokasi/Zona</label><select name="gates_pm[${pmIndex}][nama_kantong]" class="form-select" required><option value="">-- Pilih Zona --</option>@foreach ($kantongs as $kantong)<option value="{{ $kantong->nama_kantong }}">{{ $kantong->nama_kantong }}</option>@endforeach</select></div>
            <div class="col-md-1 align-self-end text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-gate-btn" title="Hapus Baris Ini"><i class="bi bi-trash"></i></button></div>
        `;
                container.appendChild(newRow);
                pmIndex++;
            });

            // Fungsi untuk menambah baris Pintu Keluar (PK)
            document.getElementById('add-gate-pk-btn').addEventListener('click', function() {
                const container = document.getElementById('gates-pk-container');
                const newRow = document.createElement('div');
                newRow.className = 'row align-items-center gate-row-pk mb-3';
                newRow.innerHTML = `
            <div class="col-md-5"><label class="form-label small d-md-none">Nama Pintu (PC NAME)</label><input type="text" name="gates_pk[${pkIndex}][nama_pintu]" class="form-control" placeholder="e.g., KBM${pkIndex+1}-164"></div>
            <div class="col-md-3"><label class="form-label small d-md-none">Jenis Kendaraan</label><select name="gates_pk[${pkIndex}][jenis_kendaraan]" class="form-select"><option value="">-- Pilih Jenis --</option><option value="Mobil">Mobil</option><option value="Motor">Motor</option><option value="Loading">Loading</option></select></div>
            <div class="col-md-3"><label class="form-label small d-md-none">Lokasi/Zona</label><select name="gates_pk[${pkIndex}][nama_kantong]" class="form-select"><option value="">-- Pilih Zona --</option>@foreach ($kantongs as $kantong)<option value="{{ $kantong->nama_kantong }}">{{ $kantong->nama_kantong }}</option>@endforeach</select></div>
            <div class="col-md-1 align-self-end text-center"><button type="button" class="btn btn-sm btn-outline-danger remove-gate-btn" title="Hapus Baris Ini"><i class="bi bi-trash"></i></button></div>
        `;
                container.appendChild(newRow);
                pkIndex++;
            });

            // Event delegation untuk tombol hapus
            document.body.addEventListener('click', function(e) {
                if (e.target && e.target.closest('.remove-gate-btn')) {
                    e.target.closest('.row').remove();
                }
            });
        });
    </script>
@endsection
