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
</style>

<body>
    @extends('Layouts.app')

    @section('content')
        <div class="homeheader">
            <h5 class="bolder">Edit Item Project Data (Model: {{ $project->model_parkir }})</h5>
        </div>

        <main>
            {{-- Form points to the 'edititem.update' route with PUT method --}}
            <form class="itemform" method="post"
                action="{{ route('edititem.update', ['project_code' => $project->project_code]) }}">
                @csrf
                @method('PUT')

                <div class="topproject">
                    <p class="title-project">Project Code : {{ $project->project_code }}</p>
                    <input type="hidden" name="project_code" value="{{ $project->project_code }}" readonly>
                </div>

                <div class="item-form-content">
                    <div class="itemkantongform">
                        {{-- Menggunakan Bootstrap Accordion --}}
                        <div class="accordion" id="itemAccordion">

                            <!-- ENTRY CONTROL SYSTEM & HARDWARE -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingEntry">
                                    <button class="accordion-button text-primary fw-bold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseEntry" aria-expanded="true"
                                        aria-controls="collapseEntry">
                                        ENTRY CONTROL SYSTEM & HARDWARE
                                    </button>
                                </h2>
                                <div id="collapseEntry" class="accordion-collapse collapse" aria-labelledby="headingEntry"
                                    data-bs-parent="#itemAccordion">
                                    <div class="accordion-body">
                                        <div id="entry-items-container">
                                            @php $noEntry = 1; @endphp
                                            {{-- Loop through existing entry items from the database --}}
                                            @foreach ($itemEntries as $item)
                                                <div class="row align-items-center g-2 mb-2">
                                                    <div class="col-auto"><button type="button"
                                                            class="btn btn-outline-danger btn-sm"
                                                            onclick="this.closest('.row').remove()"><i
                                                                class="bi bi-trash3"></i></button></div>
                                                    <div class="col-auto"><span
                                                            class="fw-semibold">{{ $noEntry++ }}.</span>
                                                    </div>
                                                    <div class="col">
                                                        <input type="text" class="form-control form-control-sm"
                                                            name="nama_item_entry[]" value="{{ $item->nama_item }}"
                                                            required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="number" class="form-control form-control-sm"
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
                                                        </select>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button"
                                            class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                            data-container="entry-items-container" data-type="entry"
                                            data-default-quantity="{{ $total_pm }}">+ New Item</button>
                                    </div>
                                </div>
                            </div>

                            <!-- EXIT CONTROL SYSTEM & HARDWARE -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingExit">
                                    <button class="accordion-button collapsed fw-bold text-danger" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseExit" aria-expanded="false"
                                        aria-controls="collapseExit">
                                        EXIT CONTROL SYSTEM & HARDWARE
                                    </button>
                                </h2>
                                <div id="collapseExit" class="accordion-collapse collapse" aria-labelledby="headingExit"
                                    data-bs-parent="#itemAccordion">
                                    <div class="accordion-body">
                                        <div id="exit-items-container">
                                            @php $noExit = 1; @endphp
                                            {{-- Loop through existing exit items from the database --}}
                                            @foreach ($itemExits as $item)
                                                <div class="row align-items-center g-2 mb-2">
                                                    <div class="col-auto"><button type="button"
                                                            class="btn btn-outline-danger btn-sm"
                                                            onclick="this.closest('.row').remove()"><i
                                                                class="bi bi-trash3"></i></button></div>
                                                    <div class="col-auto"><span
                                                            class="fw-semibold">{{ $noExit++ }}.</span>
                                                    </div>
                                                    <div class="col">
                                                        <input type="text" class="form-control form-control-sm"
                                                            name="nama_item_exit[]" value="{{ $item->nama_item }}"
                                                            required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="number" class="form-control form-control-sm"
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
                                                        </select>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button"
                                            class="btn btn-danger btn-sm mt-2 align-self-start itembutton"
                                            data-container="exit-items-container" data-type="exit"
                                            data-default-quantity="{{ $total_pk }}">+ New Item</button>
                                    </div>
                                </div>
                            </div>

                            <!-- ADMINISTRATION & SERVER -->
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingAdmin">
                                    <button class="accordion-button collapsed text-warning fw-bold" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseAdmin" aria-expanded="false"
                                        aria-controls="collapseAdmin">
                                        ADMINISTRATION & SERVER
                                    </button>
                                </h2>
                                <div id="collapseAdmin" class="accordion-collapse collapse"
                                    aria-labelledby="headingAdmin" data-bs-parent="#itemAccordion">
                                    <div class="accordion-body">
                                        <div id="admin-items-container">
                                            @php $noAdmin = 1; @endphp
                                            {{-- Loop through existing admin items from the database --}}
                                            @foreach ($itemAdmins as $item)
                                                <div class="row align-items-center g-2 mb-2">
                                                    <div class="col-auto"><button type="button"
                                                            class="btn btn-outline-danger btn-sm"
                                                            onclick="this.closest('.row').remove()"><i
                                                                class="bi bi-trash3"></i></button></div>
                                                    <div class="col-auto"><span
                                                            class="fw-semibold">{{ $noAdmin++ }}.</span>
                                                    </div>
                                                    <div class="col">
                                                        <input type="text" class="form-control form-control-sm"
                                                            name="nama_item_admin[]" value="{{ $item->nama_item }}"
                                                            required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="number" class="form-control form-control-sm"
                                                            name="quantity_admin[]" min="1"
                                                            value="{{ $item->quantity }}" required>
                                                    </div>
                                                    {{-- [FIX] Un-comment logic 'selected' dan tambahkan null check --}}
                                                    <div class="col-md-2">
                                                        <select class="form-select form-select-sm"
                                                            name="jenis_permintaan_admin[]">
                                                            <option value="IR"
                                                                {{ ($item->jenis_permintaan ?? 'IR') == 'IR' ? 'selected' : '' }}>
                                                                IR</option>
                                                            <option value="POR"
                                                                {{ ($item->jenis_permintaan ?? 'IR') == 'POR' ? 'selected' : '' }}>
                                                                POR</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button"
                                            class="btn btn-secondary btn-sm mt-2 align-self-start itembutton"
                                            data-container="admin-items-container" data-type="admin"
                                            data-default-quantity="1">+
                                            New Item</button>
                                    </div>
                                </div>
                            </div>

                            {{-- [MODIFIKASI] Loop untuk Asset Kantongs yang sudah ada --}}
                            @if (isset($itemAssets) && $itemAssets->count() > 0)
                                @foreach ($itemAssets as $kantongTitle => $items)
                                    @php
                                        // Buat index unik untuk kantong ini.
                                        $kantongIndex = $loop->index;
                                        $accordionId = 'collapseAsset' . $kantongIndex;
                                        $headingId = 'headingAsset' . $kantongIndex;
                                        $containerId = 'asset-items-container-' . $kantongIndex;
                                    @endphp
                                    <div class="accordion-item">
                                        {{-- [MODIFIKASI] Header dibuat flex untuk menampung tombol hapus --}}
                                        <h2 class="accordion-header d-flex align-items-center" id="{{ $headingId }}">
                                            <button class="accordion-button text-success fw-bold" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#{{ $accordionId }}"
                                                aria-expanded="true" aria-controls="{{ $accordionId }}">
                                                {{ $kantongTitle }}
                                            </button>
                                            <!-- [BARU] Tombol Hapus Accordion -->
                                            <button type="button"
                                                class="btn btn-outline-danger btn-sm delete-accordion-btn me-2"
                                                aria-label="Delete Asset">
                                                <i class="bi bi-trash3-fill"></i>
                                            </button>
                                        </h2>
                                        <div id="{{ $accordionId }}" class="accordion-collapse collapse show"
                                            aria-labelledby="{{ $headingId }}" data-bs-parent="#itemAccordion">
                                            <div class="accordion-body">
                                                {{-- Hidden input untuk kantong title --}}
                                                <input type="hidden" name="nama_kantong_asset[]"
                                                    value="{{ $kantongTitle }}">

                                                <div id="{{ $containerId }}">
                                                    @php $noAsset = 1; @endphp
                                                    @foreach ($items as $item)
                                                        <div class="row align-items-center g-2 mb-2">
                                                            {{-- Tombol hapus item (baris) --}}
                                                            <div class="col-auto"><button type="button"
                                                                    class="btn btn-outline-danger btn-sm"
                                                                    onclick="this.closest('.row').remove()"><i
                                                                        class="bi bi-trash3"></i></button></div>
                                                            <div class="col-auto"><span
                                                                    class="fw-semibold">{{ $noAsset++ }}.</span>
                                                            </div>
                                                            <div class="col">
                                                                <input type="text" class="form-control form-control-sm"
                                                                    name="nama_item_asset_{{ $kantongIndex }}[]"
                                                                    value="{{ $item->nama_item }}" required>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <input type="number" class="form-control form-control-sm"
                                                                    name="quantity_asset_{{ $kantongIndex }}[]"
                                                                    min="1" value="{{ $item->quantity }}"
                                                                    required>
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
                                                                </select>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button"
                                                    class="btn btn-success btn-sm mt-2 align-self-start itembutton"
                                                    data-container="{{ $containerId }}"
                                                    data-type="asset_{{ $kantongIndex }}" data-default-quantity="1">+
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

                {{-- [BARU] Tombol Add New Asset --}}
                <div class="px-3">
                    <button type="button" class="btn btn-success btn-sm mt-3" data-bs-toggle="modal"
                        data-bs-target="#addAssetModal">
                        <i class="bi bi-plus-circle"></i> Add New Asset
                    </button>
                </div>

                <br>
                <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">Update Items</button>
            </form>

            {{-- [MODIFIKASI] Modal Add Asset (UI sudah sesuai permintaan) --}}
            <div class="modal fade" id="addAssetModal" tabindex="-1" aria-labelledby="addAssetModalLabel"
                aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="addAssetModalLabel">Pilih Tipe Asset</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            {{-- Menggunakan Select Dropdown --}}
                            <div class="mb-3">
                                <label for="assetTypeSelect" class="form-label">Pilih Tipe Asset:</label>
                                <select class="form-select" id="assetTypeSelect">
                                    <option value="" selected disabled>-- Pilih Tipe --</option>
                                    <option value="fastlane">Fast Lane</option>
                                    <option value="semimanless">Semi Manless</option>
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

        </main>
    @endsection

    {{-- Menambahkan Bootstrap JS Bundle (diperlukan untuk Accordion) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // [MODIFIKASI] Counter untuk accordion asset baru
            // Dimulai dari jumlah asset yang sudah ada dari database
            let assetKantongIndex = {{ isset($itemAssets) ? $itemAssets->count() : 0 }};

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
            function addAssetAccordion(title, items, kantongIndex) {
                const accordionContainer = document.getElementById('itemAccordion');
                if (!accordionContainer) return;

                const accordionId = `collapseAsset${kantongIndex}`;
                const headingId = `headingAsset${kantongIndex}`;
                const containerId = `asset-items-container-${kantongIndex}`;

                // Buat item rows HTML
                let itemRowsHtml = '';
                items.forEach((item, index) => {
                    // Escape single quotes in item names
                    const cleanItem = item.replace(/'/g, "&apos;");

                    // [MODIFIKASI] Baris baru yang ditambahkan (via + New Item) HARUS punya tombol hapus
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
                            </select>
                        </div>
                    </div>
                    `;
                });

                // [MODIFIKASI] Buat accordion item HTML dengan tombol hapus accordion
                const accordionItemHtml = `
                <div class="accordion-item">
                    <h2 class="accordion-header d-flex align-items-center" id="${headingId}">
                        <button class="accordion-button text-success fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#${accordionId}" aria-expanded="true" aria-controls="${accordionId}">
                            ${title}
                        </button>
                        <!-- [BARU] Tombol Hapus Accordion -->
                        <button type="button" class="btn btn-outline-danger btn-sm delete-accordion-btn me-2" aria-label="Delete Asset">
                            <i class="bi bi-trash3-fill"></i>
                        </button>
                    </h2>
                    <div id="${accordionId}" class="accordion-collapse collapse show" aria-labelledby="${headingId}" data-bs-parent="#itemAccordion">
                        <div class="accordion-body">
                            {{-- Hidden input untuk kantong title --}}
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

                // Tambahkan ke DOM di akhir accordion
                accordionContainer.insertAdjacentHTML('beforeend', accordionItemHtml);

                // Renumber rows untuk container baru
                renumberRows(document.getElementById(containerId));
            }

            // [MODIFIKASI] Event listener untuk tombol submit modal
            document.getElementById('submitAssetBtn').addEventListener('click', function() {
                const select = document.getElementById('assetTypeSelect');
                const selectedValue = select.value;

                if (selectedValue === 'fastlane') {
                    addAssetAccordion('ENTRY & EXIT FAST LANE SYSTEM', fastLaneItems, assetKantongIndex);
                    assetKantongIndex++;
                } else if (selectedValue === 'semimanless') {
                    addAssetAccordion('EXIT SEMIMANLESS SYSTEM', semiManlessItems, assetKantongIndex);
                    assetKantongIndex++;
                }
                select.value = ""; // Reset dropdown setelah menambah
            });


            // [MODIFIKASI] Event listener untuk tombol '+ New Item'
            document.querySelectorAll('.itembutton').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const containerId = this.dataset.container;
                    const itemsContainer = document.getElementById(containerId);
                    // [MODIFIKASI] Tipe bisa 'entry', 'exit', 'admin', atau 'asset_0', 'asset_1', dst.
                    const itemType = this.dataset.type;
                    const defaultQuantity = this.dataset.defaultQuantity;

                    if (!itemsContainer) return;

                    const newRow = document.createElement('div');
                    newRow.className = 'row align-items-center g-2 mb-2';

                    // [MODIFIKASI] Atribut nama dinamis berdasarkan itemType
                    let nameAttr = `nama_item_${itemType}[]`;
                    let quantityNameAttr = `quantity_${itemType}[]`;
                    let jenisPermintaanNameAttr = `jenis_permintaan_${itemType}[]`;

                    // Baris baru yang ditambahkan (via + New Item) TETAP punya tombol hapus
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
                            </select>
                        </div>
                    `;
                    itemsContainer.appendChild(newRow);
                    renumberRows(itemsContainer);
                });
            });

            // [MODIFIKASI] Event listener untuk tombol hapus (delegasi)
            document.body.addEventListener('click', function(e) {
                // [MODIFIKASI] Cari tombol remove item (baris), pastikan bukan tombol hapus accordion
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

                // [BARU] Logika untuk menangani tombol '+ New Item' yang baru dibuat secara dinamis
                const newItemButton = e.target.closest('.itembutton');
                // Cek jika tombol diklik DAN belum punya listener
                if (newItemButton && !newItemButton.dataset.listenerAttached) {
                    // Pasang listener
                    newItemButton.addEventListener('click', function(event) {
                        event.preventDefault();
                        const containerId = this.dataset.container;
                        const itemsContainer = document.getElementById(containerId);
                        const itemType = this.dataset.type;
                        const defaultQuantity = this.dataset.defaultQuantity;

                        if (!itemsContainer) return;

                        const newRow = document.createElement('div');
                        newRow.className = 'row align-items-center g-2 mb-2';

                        let nameAttr = `nama_item_${itemType}[]`;
                        let quantityNameAttr = `quantity_${itemType}[]`;
                        let jenisPermintaanNameAttr = `jenis_permintaan_${itemType}[]`;

                        // Baris baru yang ditambahkan (via + New Item) TETAP punya tombol hapus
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
                                </select>
                            </div>
                        `;
                        itemsContainer.appendChild(newRow);
                        renumberRows(itemsContainer);
                    });
                    newItemButton.dataset.listenerAttached = 'true'; // Tandai bahwa listener sudah dipasang
                    newItemButton.click(); // Simulasikan klik pertama kali
                }
            });


            // Lakukan penomoran ulang saat halaman pertama kali dimuat
            renumberRows(document.getElementById('entry-items-container'));
            renumberRows(document.getElementById('exit-items-container'));
            renumberRows(document.getElementById('admin-items-container'));

            // [BARU] Renumber existing asset containers
            @if (isset($itemAssets) && $itemAssets->count() > 0)
                @foreach ($itemAssets as $kantongTitle => $items)
                    renumberRows(document.getElementById('asset-items-container-{{ $loop->index }}'));
                @endforeach
            @endif
        });
    </script>
</body>
