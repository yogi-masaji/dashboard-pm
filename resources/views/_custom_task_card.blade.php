{{-- resources/views/_custom_task_card.blade.php --}}
{{-- File ini akan di-include untuk setiap custom task --}}

<div class="card rounded-4 p-4 mb-4 custom-task-card" data-task-id="{{ $customTask->id ?? '' }}">
    <div class="d-flex justify-content-between align-items-center mb-3">
        {{-- Judul Kartu --}}
        <h3 class="text-info">
            <strong class="card-title-display">{{ $customTask->title ?? 'Judul Kustom Baru' }}</strong>
            <input type="text" class="form-control d-none card-title-input"
                value="{{ $customTask->title ?? 'Judul Kustom Baru' }}">
        </h3>
        <div>
            {{-- Tombol Aksi untuk Kartu --}}
            {{-- [FIX] Menambahkan <span> agar teks tombol mudah diubah --}}
            <button class="btn btn-sm btn-outline-secondary me-2 edit-title-btn"><i class="bi bi-pencil"></i> <span>Edit
                    Judul</span></button>
            <button class="btn btn-sm btn-danger delete-card-btn"><i class="bi bi-trash"></i> Hapus Kartu</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover custom-task-table">
            <thead class="table-light text-center">
                <tr>
                    {{-- Render Headers --}}
                    @if (isset($customTask) && !empty($customTask->headers))
                        @foreach ($customTask->headers as $header)
                            <th>
                                <span class="header-text">{{ $header }}</span>
                                <input type="text" class="form-control d-none header-input"
                                    value="{{ $header }}">
                            </th>
                        @endforeach
                    @else
                        {{-- Header default untuk template, akan dihapus oleh JS --}}
                        <th><span class="header-text">Kolom A</span><input type="text"
                                class="form-control d-none header-input" value="Kolom A"></th>
                    @endif
                </tr>
            </thead>
            <tbody>
                {{-- Render Data Rows --}}
                @if (isset($customTask) && !empty($customTask->data))
                    @foreach ($customTask->data as $row)
                        <tr>
                            @foreach ($customTask->headers as $header)
                                <td><input type="text" class="form-control" value="{{ $row[$header] ?? '' }}"></td>
                            @endforeach
                        </tr>
                    @endforeach
                @else
                    {{-- Baris default untuk template, akan dihapus oleh JS --}}
                    <tr>
                        <td><input type="text" class="form-control" value=""></td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <hr>
    {{-- Tombol Aksi untuk Tabel --}}
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-success save-btn"><i class="bi bi-floppy-fill"></i> Simpan</button>
        <button class="btn btn-primary add-row-btn"><i class="bi bi-plus-square"></i> Tambah Baris</button>
        <button class="btn btn-info add-col-btn"><i class="bi bi-plus-circle"></i> Tambah Kolom</button>
        <button class="btn btn-warning remove-row-btn"><i class="bi bi-dash-square"></i> Hapus Baris Terakhir</button>
        <button class="btn btn-warning remove-col-btn"><i class="bi bi-dash-circle"></i> Hapus Kolom Terakhir</button>
    </div>
    <div class="mt-2 save-status" style="display: none;"></div>
</div>
