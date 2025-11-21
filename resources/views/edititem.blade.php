<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item Project</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<style>
    .accordion-item .accordion-collapse.collapse.show {
        visibility: visible;
    }

    /* [BARU] Style untuk tombol hapus accordion */
    .accordion-header .btn-outline-danger {
        flex-shrink: 0;
        /* Mencegah tombol mengecil */
    }

    /* [BARU] Style untuk card versi */
    .card-header-version {
        background-color: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }

    /* [BARU] Style untuk form baru yang di-clone */
    .new-submission-card {
        border: 2px dashed #0d6efd;
        /* Border biru putus-putus */
    }
</style>

<body>
    @extends('Layouts.app')

    @section('content')
        <div class="homeheader">
            {{-- [UI EDIT] Mengubah judul --}}
            <h5 class="bolder">Edit Item (Model: {{ $project->model_parkir }})</h5>
            <div class="topproject">
                {{-- [UI EDIT] Mengubah teks --}}
                <p class="title-project">Kode Lokasi : {{ $project->project_code }}</p>
                <input type="hidden" name="project_code" value="{{ $project->project_code }}" readonly>
            </div>
        </div>

        <main class="py-3">

            {{-- [MODIFIKASI] Loop utama untuk setiap versi pengajuan --}}
            @forelse($versionsData as $version => $data)
                {{-- [PERBAIKAN] Logika untuk menentukan tanggal submission yang benar --}}
                @php
                    $submission_date = $project->created_at; // Default untuk v1
                    if ($version > 1) {
                        // Jika v2+, cari tanggal item pertama dari versi ini
                        $first_item =
                            $data['itemEntries']->first() ??
                            ($data['itemExits']->first() ??
                                ($data['itemAdmins']->first() ?? $data['itemAssets']->flatten()->first()));
                        if ($first_item) {
                            $submission_date = $first_item->created_at;
                        }
                    }
                @endphp
                {{-- [MODIFIKASI] Tambahkan ID unik untuk card, agar bisa di-clone --}}
                <div class="card mb-4" id="version-card-{{ $version }}">
                    {{-- [MODIFIKASI HEADER] Ditambahkan d-flex untuk layout tombol hapus --}}
                    <div class="card-header card-header-version d-flex justify-content-between align-items-center">
                        {{-- [MODIFIKASI] Ubah judul dari Versi ke Tanggal --}}
                        <h5 class="mb-0 fw-bold">Pengajuan Tanggal {{ $submission_date->format('d F Y') }}</h5>

                        {{-- [BARU] Form Hapus dengan MODAL TRIGGER --}}
                        {{-- Kita beri ID unik pada form ini: delete-submission-form-v1, v2, dst --}}
                        <form id="delete-submission-form-v{{ $version }}"
                            action="{{ route('submission.destroy', ['project_code' => $project->project_code, 'version' => $version]) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            {{-- Tombol ini tipe "button" (bukan submit) agar tidak langsung kirim --}}
                            {{-- Data target dikirim via atribut data-* --}}
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                data-bs-target="#deleteConfirmationModal"
                                data-form-id="delete-submission-form-v{{ $version }}"
                                data-date-text="{{ $submission_date->format('d F Y') }}">
                                <i class="bi bi-trash3-fill"></i> Hapus
                            </button>
                        </form>
                    </div>
                    <div class="card-body">
                        {{-- [MODIFIKASI] Form sekarang ada di dalam loop, satu per versi --}}
                        <form class="itemform" method="post"
                            action="{{ route('edititem.update', ['project_code' => $project->project_code]) }}">
                            @csrf
                            @method('PUT')

                            {{-- [MODIFIKASI] Hidden input untuk mengirimkan versi mana yang di-update --}}
                            <input type="hidden" name="submission_version" value="{{ $version }}">

                            @php
                                // [BARU] Cari nomor POR/IR yang sudah tersimpan untuk versi ini
                                // Ambil dari item pertama yang memilikinya, karena seharusnya sama untuk semua item di versi ini

                                // Cari nomor IR yang sudah ada
                                $current_ir =
                                    $data['itemEntries']->firstWhere('nomor_ir', '!=', null)?->nomor_ir ??
                                    ($data['itemExits']->firstWhere('nomor_ir', '!=', null)?->nomor_ir ??
                                        ($data['itemAdmins']->firstWhere('nomor_ir', '!=', null)?->nomor_ir ??
                                            $data['itemAssets']->flatten()->firstWhere('nomor_ir', '!=', null)
                                                ?->nomor_ir));

                                // Cari nomor POR yang sudah ada
                                $current_por =
                                    $data['itemEntries']->firstWhere('nomor_por', '!=', null)?->nomor_por ??
                                    ($data['itemExits']->firstWhere('nomor_por', '!=', null)?->nomor_por ??
                                        ($data['itemAdmins']->firstWhere('nomor_por', '!=', null)?->nomor_por ??
                                            $data['itemAssets']->flatten()->firstWhere('nomor_por', '!=', null)
                                                ?->nomor_por));

                                // Buat nomor default JIKA BELUM TERSIMPAN
                                $default_ir =
                                    'IR.' .
                                    $submission_date->format('Y.m.d') .
                                    '-' .
                                    $project->id_por_ir .
                                    '-' .
                                    str_pad($version, 2, '0', STR_PAD_LEFT);
                                $default_por =
                                    'POR.' .
                                    $submission_date->format('Y.m.d') .
                                    '-' .
                                    $project->id_por_ir .
                                    '-' .
                                    str_pad($version, 2, '0', STR_PAD_LEFT);

                                // Gunakan nomor tersimpan, atau default jika null
                                $value_ir = $current_ir ?? $default_ir;
                                $value_por = $current_por ?? $default_por;
                            @endphp

                            <!-- [MODIFIKASI] Input Manual untuk Nomor IR dan POR dipindah ke dalam form -->
                            <!-- [PERBAIKAN UI] Menggunakan form-control-sm dan label yang lebih rapi -->
                            <div class="row g-3 mb-4 px-3">
                                <div class="col-md-6">
                                    <label for="header_nomor_ir_v{{ $version }}" class="form-label fw-semibold">Nomor
                                        IR:</label>
                                    <input type="text" class="form-control form-control-sm"
                                        id="header_nomor_ir_v{{ $version }}" name="header_nomor_ir"
                                        value="{{ $value_ir }}" placeholder="Contoh: IR.2025.01.01-123-01">
                                </div>
                                <div class="col-md-6">
                                    <label for="header_nomor_por_v{{ $version }}" class="form-label fw-semibold">Nomor
                                        POR:</label>
                                    <input type="text" class="form-control form-control-sm"
                                        id="header_nomor_por_v{{ $version }}" name="header_nomor_por"
                                        value="{{ $value_por }}" placeholder="Contoh: POR.2025.01.01-123-01">
                                </div>
                            </div>
                            <!-- Akhir Input Manual -->


                            <div class="item-form-content">
                                <div class="itemkantongform">
                                    {{-- [MODIFIKASI] Accordion ID dibuat unik per versi --}}
                                    <div class="accordion" id="itemAccordion_v{{ $version }}">

                                        <!-- ENTRY CONTROL SYSTEM & HARDWARE -->
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingEntry_v{{ $version }}">
                                                <button class="accordion-button text-primary fw-bold" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#collapseEntry_v{{ $version }}"
                                                    aria-expanded="true"
                                                    aria-controls="collapseEntry_v{{ $version }}">
                                                    ENTRY CONTROL SYSTEM & HARDWARE
                                                </button>
                                            </h2>
                                            {{-- [MODIFIKASI] ID dan data-bs-parent dibuat unik --}}
                                            <div id="collapseEntry_v{{ $version }}"
                                                class="accordion-collapse collapse"
                                                aria-labelledby="headingEntry_v{{ $version }}"
                                                data-bs-parent="#itemAccordion_v{{ $version }}">
                                                <div class="accordion-body">
                                                    {{-- [MODIFIKASI] ID container dibuat unik --}}
                                                    <div id="entry-items-container_v{{ $version }}">
                                                        @php $noEntry = 1; @endphp
                                                        {{-- [MODIFIKASI] Loop dari $data['itemEntries'] --}}
                                                        @foreach ($data['itemEntries'] as $item)
                                                            <div class="row align-items-center g-2 mb-2">
                                                                <div class="col-auto"><button type="button"
                                                                        class="btn btn-outline-danger btn-sm"
                                                                        onclick="this.closest('.row').remove()"><i
                                                                            class="bi bi-trash3"></i></button></div>
                                                                <div class="col-auto"><span
                                                                        class="fw-semibold">{{ $noEntry++ }}.</span>
                                                                </div>
                                                                <div class="col">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm"
                                                                        name="nama_item_entry[]"
                                                                        value="{{ $item->nama_item }}" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        name="quantity_entry[]" min="1"
                                                                        value="{{ $item->quantity }}" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <select class="form-select form-select-sm"
                                                                        name="jenis_permintaan_entry[]">
                                                                        <option value="IR"
                                                                            {{ $item->jenis_permintaan == 'IR' ? 'selected' : '' }}>
                                                                            IR</option>
                                                                        <option value="POR"
                                                                            {{ $item->jenis_permintaan == 'POR' ? 'selected' : '' }}>
                                                                            POR</option>
                                                                        {{-- [BARU] Tambahkan opsi PARKEE --}}
                                                                        <option value="PARKEE"
                                                                            {{ $item->jenis_permintaan == 'PARKEE' ? 'selected' : '' }}>
                                                                            PARKEE</option>
                                                                        {{-- [AKHIR BARU] --}}
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    {{-- [MODIFIKASI] data-container dibuat unik --}}
                                                    <button type="button"
                                                        class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                                        data-container="entry-items-container_v{{ $version }}"
                                                        data-type="entry" data-default-quantity="{{ $total_pm }}">+
                                                        New
                                                        Item</button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- EXIT CONTROL SYSTEM & HARDWARE -->
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingExit_v{{ $version }}">
                                                <button class="accordion-button collapsed fw-bold text-danger"
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapseExit_v{{ $version }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapseExit_v{{ $version }}">
                                                    EXIT CONTROL SYSTEM & HARDWARE
                                                </button>
                                            </h2>
                                            <div id="collapseExit_v{{ $version }}"
                                                class="accordion-collapse collapse"
                                                aria-labelledby="headingExit_v{{ $version }}"
                                                data-bs-parent="#itemAccordion_v{{ $version }}">
                                                <div class="accordion-body">
                                                    <div id="exit-items-container_v{{ $version }}">
                                                        @php $noExit = 1; @endphp
                                                        {{-- [MODIFIKASI] Loop dari $data['itemExits'] --}}
                                                        @foreach ($data['itemExits'] as $item)
                                                            <div class="row align-items-center g-2 mb-2">
                                                                <div class="col-auto"><button type="button"
                                                                        class="btn btn-outline-danger btn-sm"
                                                                        onclick="this.closest('.row').remove()"><i
                                                                            class="bi bi-trash3"></i></button></div>
                                                                <div class="col-auto"><span
                                                                        class="fw-semibold">{{ $noExit++ }}.</span>
                                                                </div>
                                                                <div class="col">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm"
                                                                        name="nama_item_exit[]"
                                                                        value="{{ $item->nama_item }}" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        name="quantity_exit[]" min="1"
                                                                        value="{{ $item->quantity }}" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <select class="form-select form-select-sm"
                                                                        name="jenis_permintaan_exit[]">
                                                                        <option value="IR"
                                                                            {{ $item->jenis_permintaan == 'IR' ? 'selected' : '' }}>
                                                                            IR</option>
                                                                        <option value="POR"
                                                                            {{ $item->jenis_permintaan == 'POR' ? 'selected' : '' }}>
                                                                            POR</option>
                                                                        {{-- [BARU] Tambahkan opsi PARKEE --}}
                                                                        <option value="PARKEE"
                                                                            {{ $item->jenis_permintaan == 'PARKEE' ? 'selected' : '' }}>
                                                                            PARKEE</option>
                                                                        {{-- [AKHIR BARU] --}}
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <button type="button"
                                                        class="btn btn-danger btn-sm mt-2 align-self-start itembutton"
                                                        data-container="exit-items-container_v{{ $version }}"
                                                        data-type="exit" data-default-quantity="{{ $total_pk }}">+
                                                        New Item</button>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ADMINISTRATION & SERVER -->
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="headingAdmin_v{{ $version }}">
                                                <button class="accordion-button collapsed text-warning fw-bold"
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#collapseAdmin_v{{ $version }}"
                                                    aria-expanded="false"
                                                    aria-controls="collapseAdmin_v{{ $version }}">
                                                    ADMINISTRATION & SERVER
                                                </button>
                                            </h2>
                                            <div id="collapseAdmin_v{{ $version }}"
                                                class="accordion-collapse collapse"
                                                aria-labelledby="headingAdmin_v{{ $version }}"
                                                data-bs-parent="#itemAccordion_v{{ $version }}">
                                                <div class="accordion-body">
                                                    <div id="admin-items-container_v{{ $version }}">
                                                        @php $noAdmin = 1; @endphp
                                                        {{-- [MODIFIKASI] Loop dari $data['itemAdmins'] --}}
                                                        @foreach ($data['itemAdmins'] as $item)
                                                            <div class="row align-items-center g-2 mb-2">
                                                                <div class="col-auto"><button type="button"
                                                                        class="btn btn-outline-danger btn-sm"
                                                                        onclick="this.closest('.row').remove()"><i
                                                                            class="bi bi-trash3"></i></button></div>
                                                                <div class="col-auto"><span
                                                                        class="fw-semibold">{{ $noAdmin++ }}.</span>
                                                                </div>
                                                                <div class="col">
                                                                    <input type="text"
                                                                        class="form-control form-control-sm"
                                                                        name="nama_item_admin[]"
                                                                        value="{{ $item->nama_item }}" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <input type="number"
                                                                        class="form-control form-control-sm"
                                                                        name="quantity_admin[]" min="1"
                                                                        value="{{ $item->quantity }}" required>
                                                                </div>
                                                                <div class="col-md-2">
                                                                    <select class="form-select form-select-sm"
                                                                        name="jenis_permintaan_admin[]">
                                                                        <option value="IR"
                                                                            {{ ($item->jenis_permintaan ?? 'IR') == 'IR' ? 'selected' : '' }}>
                                                                            IR</option>
                                                                        <option value="POR"
                                                                            {{ ($item->jenis_permintaan ?? 'IR') == 'POR' ? 'selected' : '' }}>
                                                                            POR</option>
                                                                        {{-- [BARU] Tambahkan opsi PARKEE --}}
                                                                        <option value="PARKEE"
                                                                            {{ ($item->jenis_permintaan ?? 'IR') == 'PARKEE' ? 'selected' : '' }}>
                                                                            PARKEE</option>
                                                                        {{-- [AKHIR BARU] --}}
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <button type="button"
                                                        class="btn btn-secondary btn-sm mt-2 align-self-start itembutton"
                                                        data-container="admin-items-container_v{{ $version }}"
                                                        data-type="admin" data-default-quantity="1">+
                                                        New Item</button>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- [MODIFIKASI] Loop untuk Asset Kantongs dari $data['itemAssets'] --}}
                                        @if (isset($data['itemAssets']) && $data['itemAssets']->count() > 0)
                                            @foreach ($data['itemAssets'] as $kantongTitle => $items)
                                                @php
                                                    // Buat index unik untuk kantong ini.
                                                    $kantongIndex = $loop->index;
                                                    $accordionId = 'collapseAsset' . $kantongIndex . '_v' . $version;
                                                    $headingId = 'headingAsset' . $kantongIndex . '_v' . $version;
                                                    $containerId =
                                                        'asset-items-container-' . $kantongIndex . '_v' . $version;
                                                @endphp
                                                <div class="accordion-item">
                                                    <h2 class="accordion-header d-flex align-items-center"
                                                        id="{{ $headingId }}">
                                                        <button class="accordion-button text-success fw-bold"
                                                            type="button" data-bs-toggle="collapse"
                                                            data-bs-target="#{{ $accordionId }}" aria-expanded="true"
                                                            aria-controls="{{ $accordionId }}">
                                                            {{ $kantongTitle }}
                                                        </button>
                                                        <button type="button"
                                                            class="btn btn-outline-danger btn-sm delete-accordion-btn me-2"
                                                            aria-label="Delete Asset">
                                                            <i class="bi bi-trash3-fill"></i>
                                                        </button>
                                                    </h2>
                                                    <div id="{{ $accordionId }}"
                                                        class="accordion-collapse collapse show"
                                                        aria-labelledby="{{ $headingId }}"
                                                        data-bs-parent="#itemAccordion_v{{ $version }}">
                                                        <div class="accordion-body">
                                                            <input type="hidden" name="nama_kantong_asset[]"
                                                                value="{{ $kantongTitle }}">

                                                            <div id="{{ $containerId }}">
                                                                @php $noAsset = 1; @endphp
                                                                @foreach ($items as $item)
                                                                    <div class="row align-items-center g-2 mb-2">
                                                                        <div class="col-auto"><button type="button"
                                                                                class="btn btn-outline-danger btn-sm"
                                                                                onclick="this.closest('.row').remove()"><i
                                                                                    class="bi bi-trash3"></i></button>
                                                                        </div>
                                                                        <div class="col-auto"><span
                                                                                class="fw-semibold">{{ $noAsset++ }}.</span>
                                                                        </div>
                                                                        <div class="col">
                                                                            <input type="text"
                                                                                class="form-control form-control-sm"
                                                                                name="nama_item_asset_{{ $kantongIndex }}[]"
                                                                                value="{{ $item->nama_item }}" required>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <input type="number"
                                                                                class="form-control form-control-sm"
                                                                                name="quantity_asset_{{ $kantongIndex }}[]"
                                                                                min="1"
                                                                                value="{{ $item->quantity }}" required>
                                                                        </div>
                                                                        <div class="col-md-2">
                                                                            <select class="form-select form-select-sm"
                                                                                name="jenis_permintaan_asset_{{ $kantongIndex }}[]">
                                                                                <option value="IR"
                                                                                    {{ $item->jenis_permintaan == 'IR' ? 'selected' : '' }}>
                                                                                    IR</option>
                                                                                <option value="POR"
                                                                                    {{ $item->jenis_permintaan == 'POR' ? 'selected' : '' }}>
                                                                                    POR</option>
                                                                                {{-- [BARU] Tambahkan opsi PARKEE --}}
                                                                                <option value="PARKEE"
                                                                                    {{ $item->jenis_permintaan == 'PARKEE' ? 'selected' : '' }}>
                                                                                    PARKEE</option>
                                                                                {{-- [AKHIR BARU] --}}
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <button type="button"
                                                                class="btn btn-success btn-sm mt-2 align-self-start itembutton"
                                                                data-container="{{ $containerId }}"
                                                                data-type="asset_{{ $kantongIndex }}"
                                                                data-default-quantity="1">+
                                                                New Item</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endif
                                        {{-- Akhir Loop Asset --}}

                                    </div>
                                </div>
                            </div>

                            {{-- [MODIFIKASI] Tombol Add New Asset sekarang ada di dalam form/card --}}
                            <div class="px-3">
                                <button type="button" class="btn btn-success btn-sm mt-3" data-bs-toggle="modal"
                                    data-bs-target="#addAssetModal" {{-- [MODIFIKASI] Kirim data versi dan index asset ke modal --}}
                                    data-version="{{ $version }}"
                                    data-kantong-index-start="{{ isset($data['itemAssets']) ? $data['itemAssets']->count() : 0 }}">
                                    <i class="bi bi-plus-circle"></i> Add New Asset
                                </button>
                            </div>

                            <br>
                            {{-- [MODIFIKASI] Tombol submit sekarang ada di dalam form/card --}}
                            {{-- [UI EDIT] Mengubah teks tombol --}}
                            <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">
                                Update
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                {{-- [BARU] Tampilan jika tidak ada versi sama sekali --}}
                <div class="alert alert-warning text-center">
                    <p class="fs-5">Belum ada item yang ditambahkan untuk project ini.</p>
                    <a href="{{ route('additem', ['project_code' => $project->project_code]) }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Tambah Item Pengajuan Pertama
                    </a>
                </div>
            @endforelse

            {{-- [BARU] Container untuk form baru yang di-clone --}}
            <div id="new-submission-container"></div>

            {{-- [MODIFIKASI] Tombol untuk membuat pengajuan baru, hanya tampil jika sudah ada versi --}}
            @if ($versionsData->count() > 0)
                <div class="p-3 text-center border-top mt-4">
                    {{-- [MODIFIKASI] Ubah <a> link menjadi <button> dengan ID --}}
                    {{-- [UI EDIT] Mengubah teks tombol --}}
                    {{-- [PERBAIKAN] Hapus data-original-date karena tidak dipakai lagi --}}
                    <button type="button" class="btn btn-lg btn-success" id="createNewSubmissionBtn"
                        data-latest-version="{{ $versionsData->keys()->max() }}">
                        <i class="bi bi-plus-circle-fill"></i> Buat Pengajuan Baru
                    </button>

                </div>
            @endif

        </main>


        {{-- [MODIFIKASI] Modal Add Asset (tetap global, di luar loop) --}}
        <div class="modal fade" id="addAssetModal" tabindex="-1" aria-labelledby="addAssetModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="addAssetModalLabel">Pilih Tipe Asset</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{-- Menggunakan Select Dropdown --}}
                        <div class="mb-3">
                            <label for="assetTypeSelect" class="form-label">Pilih Tipe Asset:</label>
                            <select class="form-select" id="assetTypeSelect">
                                <option value="" selected disabled>-- Pilih Tipe --</option>
                                <option value="fastlane">Fast Lane</option>
                                <option value="semimanless">Semi Manless</option>
                                <!-- [BARU] Tambahan dari user -->
                                <option value="technology">Technology</option>
                                <option value="iot">Kebutuhan IOT</option>
                                <!-- [AKHIR BARU] -->
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        {{-- Tombol Batal dan Tombol Tambah (Submit) --}}
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-primary" id="submitAssetBtn"
                            data-bs-dismiss="modal">Tambah</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- [BARU] Modal Konfirmasi Hapus Pengajuan (Global, di luar loop) --}}
        <div class="modal fade" id="deleteConfirmationModal" tabindex="-1"
            aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="deleteConfirmationModalLabel"><i
                                class="bi bi-exclamation-triangle-fill me-2"></i>Hapus Pengajuan</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Apakah Anda yakin ingin menghapus pengajuan tanggal <strong id="deleteDateText"></strong>?</p>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        {{-- Tombol ini akan mentrigger submit form yang ID-nya disimpan --}}
                        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">Hapus</button>
                    </div>
                </div>
            </div>
        </div>

    @endsection

    {{-- Menambahkan Bootstrap JS Bundle (diperlukan untuk Accordion) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // [HAPUS] let assetKantongIndex = ... (dihapus dari global)

            // [BARU] Script untuk Modal Hapus
            const deleteModal = document.getElementById('deleteConfirmationModal');
            let formIdToDelete = null;

            // Saat modal akan tampil, ambil data dari tombol penekan
            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', event => {
                    const button = event.relatedTarget; // Tombol yang men-trigger modal
                    formIdToDelete = button.getAttribute('data-form-id'); // Ambil ID form
                    const dateText = button.getAttribute('data-date-text'); // Ambil teks tanggal

                    // Update teks di dalam modal
                    const modalDateText = document.getElementById('deleteDateText');
                    if (modalDateText) {
                        modalDateText.textContent = dateText;
                    }
                });
            }

            // Saat tombol "Ya, Hapus" ditekan
            const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');
            if (confirmDeleteBtn) {
                confirmDeleteBtn.addEventListener('click', () => {
                    if (formIdToDelete) {
                        const form = document.getElementById(formIdToDelete);
                        if (form) {
                            form.submit(); // Submit form yang ID-nya tersimpan
                        }
                    }
                });
            }


            // [BARU] Daftar item untuk asset
            const fastLaneItems = [
                'Barrier Gate MX 80 Including Loop Detector',
                'Barrier Gate Access Pro',
                'Dispenser Slim',
                'Cpu Cashless + PCIO 4 Port',
                'Booster',
                'Speaker + Amply',
                'IP Camera + Tiang Tinggi for Vehicle & Streaming Recording CCTV',
                'UPS Manless 1400va',
                'Card Reader STI/MSI Entry + Sam Brizi',
                'Intercome PA 2 Kit',
                'LED Accessories for Barrier Gate (Optional for Access Pro)',
                'VLD Loop Detector for Vehicle',
            ];

            const semiManlessItems = [
                'Barrier Gate MX 80 Including Loop Detector',
                'Barrier Gate Access Pro',
                'Computer Workstation',
                'Monitor LCD + Kabel VGA for Fee Display',
                'Exit Ticket Printer Epson TM U220D',
                'QR Barcode Scanner Zebra',
                'PPDI Interface',
                'IP Camera + Tiang Pendek + Housing',
                'UPS Manless 1400va',
                'Card Reader STI/MSI (Deduct)',
                'LED Accessories for Barrier Gate (Optional for Access Pro)',
                'Exit Booth',
            ];


            function renumberRows(container) {
                if (!container) return;
                const rows = container.querySelectorAll('.row.align-items-center');
                rows.forEach((row, index) => {
                    const numberSpan = row.querySelector('.fw-semibold');
                    if (numberSpan) {
                        numberSpan.textContent = `${index + 1}.`;
                    }
                });
            }

            // [MODIFIKASI] Fungsi untuk membuat dan menambahkan accordion asset baru
            // Sekarang menerima 'version' (bisa string, cth: 'v3' atau 'new')
            function addAssetAccordion(title, items, kantongIndex, versionSuffix) {
                // [MODIFIKASI] Target accordion container yang spesifik untuk versi itu
                const accordionContainer = document.getElementById('itemAccordion' + versionSuffix);
                if (!accordionContainer) return;

                // [MODIFIKASI] Buat ID unik dengan versi
                const accordionId = `collapseAsset${kantongIndex}${versionSuffix}`;
                const headingId = `headingAsset${kantongIndex}${versionSuffix}`;
                const containerId = `asset-items-container-${kantongIndex}${versionSuffix}`;

                // Buat item rows HTML
                let itemRowsHtml = '';
                items.forEach((item, index) => {
                    // Escape single quotes in item names
                    const cleanItem = item.replace(/'/g, "&apos;");

                    itemRowsHtml += `
                    <div class="row align-items-center g-2 mb-2">
                         <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                        <div class="col-auto"><span class="fw-semibold">${index + 1}.</span></div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" name="nama_item_asset_${kantongIndex}[]" value="${cleanItem}" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control form-control-sm" name="quantity_asset_${kantongIndex}[]" min="1" value="1" required>
                        </div>
                        <div class="col-md-2">
                            <select class="form-select form-select-sm" name="jenis_permintaan_asset_${kantongIndex}[]">
                                <option value="IR" selected>IR</option>
                                <option value="POR">POR</option>
                                {{-- [BARU] Tambahkan opsi PARKEE --}}
                                <option value="PARKEE">PARKEE</option>
                                {{-- [AKHIR BARU] --}}
                            </select>
                        </div>
                    </div>
                    `;
                });

                // [MODIFIKASI] Buat accordion item HTML dengan ID unik
                const accordionItemHtml = `
                <div class="accordion-item">
                    <h2 class="accordion-header d-flex align-items-center" id="${headingId}">
                        <button class="accordion-button text-success fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#${accordionId}" aria-expanded="true" aria-controls="${accordionId}">
                            ${title}
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm delete-accordion-btn me-2" aria-label="Delete Asset">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </h2>
                    <div id="${accordionId}" class="accordion-collapse collapse show" aria-labelledby="${headingId}" data-bs-parent="#itemAccordion${versionSuffix}">
                        <div class="accordion-body">
                            <input type="hidden" name="nama_kantong_asset[]" value="${title}">
                            
                            <div id="${containerId}">
                                ${itemRowsHtml}
                            </div>
                            <button type="button"
                                class="btn btn-success btn-sm mt-2 align-self-start itembutton"
                                data-container="${containerId}" 
                                data-type="asset_${kantongIndex}" 
                                data-default-quantity="1">+ New Item</button>
                        </div>
                    </div>
                </div>
                `;

                accordionContainer.insertAdjacentHTML('beforeend', accordionItemHtml);
                renumberRows(document.getElementById(containerId));
            }

            // [BARU] Event listener untuk modal, untuk mentransfer data dari tombol ke modal
            const addAssetModal = document.getElementById('addAssetModal');
            addAssetModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget; // Tombol yang memicu modal
                const version = button.dataset.version; // Ini bisa jadi '2' atau 'new'
                const kantongIndexStart = button.dataset.kantongIndexStart;

                // Simpan data di tombol submit modal
                const submitBtn = document.getElementById('submitAssetBtn');
                submitBtn.dataset.version = version;
                submitBtn.dataset.kantongIndexStart = kantongIndexStart;

                // [MODIFIKASI] Simpan juga di tombol pemicu agar index-nya update
                button.dataset.kantongIndexStart = parseInt(kantongIndexStart, 10);
            });


            // [MODIFIKASI] Event listener untuk tombol submit modal
            document.getElementById('submitAssetBtn').addEventListener('click', function() {
                const select = document.getElementById('assetTypeSelect');
                const selectedValue = select.value;

                // [BARU] Ambil data dari tombol submit
                const version = this.dataset.version; // '2' atau 'new'
                let kantongIndex = parseInt(this.dataset.kantongIndexStart, 10);

                // [MODIFIKASI] Tentukan suffix yang benar
                const versionSuffix = (version === 'new') ? '_new' : `_v${version}`;

                // [MODIFIKASI] Logika untuk menentukan title dan items
                let title = '';
                let items = [];

                if (selectedValue === 'fastlane') {
                    title = 'ENTRY & EXIT FAST LANE SYSTEM';
                    items = fastLaneItems;
                } else if (selectedValue === 'semimanless') {
                    title = 'EXIT SEMIMANLESS SYSTEM';
                    items = semiManlessItems;
                } else if (selectedValue === 'technology') { // [BARU]
                    title = 'Technology';
                    items = []; // [BARU] List kosong
                } else if (selectedValue === 'iot') { // [BARU]
                    title = 'Kebutuhan IOT';
                    items = []; // [BARU] List kosong
                }

                // [MODIFIKASI] Hanya tambah jika title valid
                if (title) {
                    addAssetAccordion(title, items, kantongIndex, versionSuffix);
                    this.dataset.kantongIndexStart = kantongIndex + 1; // Update index
                }
                // [AKHIR MODIFIKASI]

                select.value = ""; // Reset dropdown setelah menambah
            });


            // [MODIFIKASI] Event listener untuk tombol '+ New Item'
            // Menggunakan delegasi event pada 'main' untuk menangani tombol yang dibuat dinamis
            document.querySelector('main').addEventListener('click', function(e) {
                const newItemButton = e.target.closest('.itembutton');
                if (newItemButton) {
                    e.preventDefault();
                    const containerId = newItemButton.dataset.container;
                    const itemsContainer = document.getElementById(containerId);
                    const itemType = newItemButton.dataset.type; // e.g., "entry", "exit", "asset_0"
                    const defaultQuantity = newItemButton.dataset.defaultQuantity;

                    if (!itemsContainer) return;

                    const newRow = document.createElement('div');
                    newRow.className = 'row align-items-center g-2 mb-2';

                    let nameAttr = `nama_item_${itemType}[]`;
                    let quantityNameAttr = `quantity_${itemType}[]`;
                    let jenisPermintaanNameAttr = `jenis_permintaan_${itemType}[]`;

                    newRow.innerHTML = `
                        <div class="col-auto">
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.row').remove()">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                        <div class="col-auto">
                            <span class="fw-semibold">0.</span>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" name="${nameAttr}" value="" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control form-control-sm" name="${quantityNameAttr}" min="1" value="${defaultQuantity}" required>
                        </div>
                        <div class="col-md-2">
                             <select class="form-select form-select-sm" name="${jenisPermintaanNameAttr}">
                                <option value="IR" selected>IR</option>
                                <option value="POR">POR</option>
                                {{-- [BARU] Tambahkan opsi PARKEE --}}
                                <option value="PARKEE">PARKEE</option>
                                {{-- [AKHIR BARU] --}}
                            </select>
                        </div>
                    `;
                    itemsContainer.appendChild(newRow);
                    renumberRows(itemsContainer);
                }

                // [MODIFIKASI] Event listener untuk tombol hapus (delegasi)
                const removeItemButton = e.target.closest('.btn-outline-danger:not(.delete-accordion-btn)');
                if (removeItemButton) {
                    const rowToRemove = removeItemButton.closest('.row');
                    if (rowToRemove) {
                        const container = rowToRemove.parentElement;
                        rowToRemove.remove();
                        // Renumber rows di container yang tepat
                        renumberRows(container);
                    }
                }

                // [BARU] Cari tombol hapus accordion
                const removeAccordionButton = e.target.closest('.delete-accordion-btn');
                if (removeAccordionButton) {
                    const accordionItemToRemove = removeAccordionButton.closest('.accordion-item');
                    if (accordionItemToRemove) {
                        // Hapus accordion item dari DOM
                        accordionItemToRemove.remove();
                    }
                }
            });

            // [MODIFIKASI] Lakukan penomoran ulang saat halaman pertama kali dimuat
            // Loop melalui semua versi dan panggil renumberRows
            @if (isset($versionsData))
                @foreach ($versionsData as $version => $data)
                    renumberRows(document.getElementById('entry-items-container_v{{ $version }}'));
                    renumberRows(document.getElementById('exit-items-container_v{{ $version }}'));
                    renumberRows(document.getElementById('admin-items-container_v{{ $version }}'));

                    @if (isset($data['itemAssets']) && $data['itemAssets']->count() > 0)
                        @foreach ($data['itemAssets'] as $kantongTitle => $items)
                            renumberRows(document.getElementById(
                                'asset-items-container-{{ $loop->index }}_v{{ $version }}'));
                        @endforeach
                    @endif
                @endforeach
            @endif


            // [BARU] Logika untuk tombol "Buat Pengajuan Baru"
            const createBtn = document.getElementById('createNewSubmissionBtn');
            if (createBtn) {
                createBtn.addEventListener('click', function() {
                    const latestVersion = parseInt(this.dataset.latestVersion, 10);
                    const newVersion = latestVersion + 1;
                    const oldVersionSuffix = '_v' + latestVersion;
                    const newVersionSuffix = '_new'; // Suffix unik untuk form baru

                    // [NEW] Ambil tanggal hari ini format YYYY.MM.DD
                    const today = new Date();
                    const yyyy = today.getFullYear();
                    const mm = String(today.getMonth() + 1).padStart(2, '0');
                    const dd = String(today.getDate()).padStart(2, '0');
                    const todayStr = `${yyyy}.${mm}.${dd}`;

                    // [BARU] Buat format tanggal untuk header (e.g., "06 November 2025")
                    const todayHeaderFormat = today.toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'long',
                        year: 'numeric'
                    });


                    // 1. Cari card versi terbaru
                    const latestCard = document.getElementById('version-card-' + latestVersion);
                    if (!latestCard) {
                        alert('Error: Tidak dapat menemukan card versi terakhir.');
                        return;
                    }

                    // 2. Clone card tersebut
                    const newCard = latestCard.cloneNode(true);
                    newCard.id = 'version-card-' + newVersion; // ID card baru
                    newCard.classList.add('new-submission-card'); // Tambah style border

                    // [HAPUS BUTTON DELETE DI CARD BARU]
                    // Karena ini belum disimpan, kita tidak butuh tombol hapus server-side.
                    // Kita ganti tombol hapus dengan tombol "Batal" client-side.
                    const headerDiv = newCard.querySelector('.card-header');
                    const existingDeleteForm = headerDiv.querySelector('form');
                    if (existingDeleteForm) {
                        existingDeleteForm.remove(); // Hapus form delete lama
                    }

                    // Tambahkan tombol Batal
                    const cancelButton = document.createElement('button');
                    cancelButton.type = 'button';
                    cancelButton.className = 'btn btn-secondary btn-sm ms-auto'; // ms-auto push to right
                    cancelButton.innerHTML = '<i class="bi bi-x-circle"></i> Batal';
                    cancelButton.onclick = function() {
                        newCard.remove();
                        createBtn.disabled = false;
                        createBtn.innerHTML =
                            '<i class="bi bi-plus-circle-fill"></i> Buat Pengajuan Baru';
                    };
                    headerDiv.appendChild(cancelButton);


                    // 3. Modifikasi header text
                    const headerTitle = newCard.querySelector('.card-header h5');
                    if (headerTitle) {
                        // [MODIFIKASI] Gunakan format tanggal hari ini untuk header
                        headerTitle.textContent = `Pengajuan Baru (Tanggal ${todayHeaderFormat})`;
                    }


                    // 4. Modifikasi form
                    const form = newCard.querySelector('form.itemform'); // Cari form spesifik
                    form.action =
                        "{{ route('submission.store', ['project_code' => $project->project_code]) }}";

                    // Hapus input _method (PUT)
                    const methodInput = form.querySelector('input[name="_method"]');
                    if (methodInput) {
                        methodInput.remove();
                    }

                    // Hapus input submission_version
                    const versionInput = form.querySelector('input[name="submission_version"]');
                    if (versionInput) {
                        versionInput.remove();
                    }

                    // [MODIFIKASI] 4a. Modifikasi value input Nomor IR/POR
                    const dateRegex = /\d{4}\.\d{2}\.\d{2}/; // Regex untuk mencari tanggal

                    // Update Input IR
                    const inputIR = newCard.querySelector('input[name="header_nomor_ir"]');
                    if (inputIR) {
                        let newValue = inputIR.value;
                        // 1. Ganti tanggal LAMA dengan tanggal HARI INI
                        newValue = newValue.replace(dateRegex, todayStr);
                        // 2. Ganti nomor versi lama dengan yang baru
                        newValue = newValue.replace(
                            `-${String(latestVersion).padStart(2, '0')}`,
                            `-${String(newVersion).padStart(2, '0')}`
                        );
                        inputIR.value = newValue;
                    }

                    // Update Input POR
                    const inputPOR = newCard.querySelector('input[name="header_nomor_por"]');
                    if (inputPOR) {
                        let newValue = inputPOR.value;
                        // 1. Ganti tanggal LAMA dengan tanggal HARI INI
                        newValue = newValue.replace(dateRegex, todayStr);
                        // 2. Ganti nomor versi lama dengan yang baru
                        newValue = newValue.replace(
                            `-${String(latestVersion).padStart(2, '0')}`,
                            `-${String(newVersion).padStart(2, '0')}`
                        );
                        inputPOR.value = newValue;
                    }


                    // 5. Ganti ID unik untuk Bootstrap
                    newCard.querySelectorAll('[id]').forEach(el => {
                        el.id = el.id.replace(oldVersionSuffix, newVersionSuffix);
                    });
                    newCard.querySelectorAll('[data-bs-target]').forEach(el => {
                        el.dataset.bsTarget = el.dataset.bsTarget.replace(oldVersionSuffix,
                            newVersionSuffix);
                    });
                    newCard.querySelectorAll('[aria-controls]').forEach(el => {
                        el.setAttribute('aria-controls', el.getAttribute('aria-controls')
                            .replace(oldVersionSuffix, newVersionSuffix));
                    });
                    newCard.querySelectorAll('[data-bs-parent]').forEach(el => {
                        el.dataset.bsParent = el.dataset.bsParent.replace(oldVersionSuffix,
                            newVersionSuffix);
                    });
                    newCard.querySelectorAll('[aria-labelledby]').forEach(el => {
                        el.setAttribute('aria-labelledby', el.getAttribute('aria-labelledby')
                            .replace(oldVersionSuffix, newVersionSuffix));
                    });

                    // [MODIFIKASI] Ganti 'for' pada label input IR/POR
                    newCard.querySelectorAll('label[for^="header_nomor_ir_v"]').forEach(el => {
                        el.htmlFor = el.htmlFor.replace(oldVersionSuffix, newVersionSuffix);
                    });
                    newCard.querySelectorAll('label[for^="header_nomor_por_v"]').forEach(el => {
                        el.htmlFor = el.htmlFor.replace(oldVersionSuffix, newVersionSuffix);
                    });


                    // 6. Update data-container pada tombol "+ New Item"
                    newCard.querySelectorAll('button.itembutton').forEach(el => {
                        el.dataset.container = el.dataset.container.replace(oldVersionSuffix,
                            newVersionSuffix);
                    });

                    // 7. Update tombol "Add New Asset"
                    newCard.querySelectorAll('button[data-bs-target="#addAssetModal"]').forEach(el => {
                        el.dataset.version = 'new'; // Set versi ke 'new'
                        // kantong-index-start sudah benar karena di-clone
                    });

                    // 8. Update tombol Submit
                    const submitBtn = newCard.querySelector('button[type="submit"]');
                    submitBtn.textContent = `Simpan Pengajuan Baru`;
                    submitBtn.classList.remove('btn-primary'); // Ganti style jika perlu
                    submitBtn.classList.add('btn-success'); // Ganti jadi hijau

                    // 9. Tambahkan card baru ke container
                    document.getElementById('new-submission-container').appendChild(newCard);

                    // 10. Disable tombol "Buat Pengajuan Baru"
                    this.disabled = true;
                    this.textContent = 'Form Baru Telah Ditambahkan di Bawah';

                    // 11. Scroll ke form baru
                    newCard.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            }

        });
    </script>
</body>
