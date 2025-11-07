<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item Project</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
{{-- Style untuk memastikan accordion yang 'show' terlihat --}}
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
            <h5 class="bolder">Item Project Data (Model: {{ $project->model_parkir }})</h5>
        </div>

        <main>
            <form class="itemform" method="post"
                action="{{ route('additem.store', ['project_code' => $project->project_code]) }}">
                @csrf
                <div class="topproject">
                    <p class="title-project">Project Code : {{ $project->project_code }}</p>
                    <input type="hidden" name="project_code" value="{{ $project->project_code }}">
                </div>

                <div class="item-form-content">
                    <div class="itemkantongform">
                        {{-- Menggunakan Bootstrap Accordion --}}
                        <div class="accordion" id="itemAccordion">

                            <!-- MODIFIED: Conditionally render ENTRY section -->
                            @if ($total_pm > 0)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingEntry">
                                        <button class="accordion-button text-primary fw-bold" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#collapseEntry" aria-expanded="true"
                                            aria-controls="collapseEntry">
                                            ENTRY CONTROL SYSTEM & HARDWARE
                                        </button>
                                    </h2>
                                    {{-- Tambahkan class 'show' agar terbuka secara default --}}
                                    <div id="collapseEntry" class="accordion-collapse collapse show"
                                        aria-labelledby="headingEntry" data-bs-parent="#itemAccordion">
                                        <div class="accordion-body">
                                            {{-- Konten Asli Entry --}}
                                            <div id="entry-items-container">
                                                @php $noEntry = 1; @endphp
                                                @foreach ($entryItems as $item)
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
                                                                name="nama_item_entry[]" value="{{ $item }}"
                                                                required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="number" class="form-control form-control-sm"
                                                                name="quantity_entry[]" min="1"
                                                                value="{{ $total_pm }}" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select class="form-select form-select-sm"
                                                                name="jenis_permintaan_entry[]">
                                                                <option value="IR">IR</option>
                                                                <option value="POR">POR</option>
                                                                <option value="PARKEE">PARKEE</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button"
                                                class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                                data-container="entry-items-container" data-type="entry"
                                                data-default-quantity="{{ $total_pm }}">+ New Item</button>
                                            {{-- Akhir Konten Asli Entry --}}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- MODIFIED: Conditionally render EXIT section -->
                            @if ($total_pk > 0)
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
                                            {{-- Konten Asli Exit --}}
                                            <div id="exit-items-container">
                                                @php $noExit = 1; @endphp
                                                @foreach ($exitItems as $item)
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
                                                                name="nama_item_exit[]" value="{{ $item }}"
                                                                required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="number" class="form-control form-control-sm"
                                                                name="quantity_exit[]" min="1"
                                                                value="{{ $total_pk }}" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select class="form-select form-select-sm"
                                                                name="jenis_permintaan_exit[]">
                                                                <option value="IR">IR</option>
                                                                <option value="POR">POR</option>
                                                                <option value="PARKEE">PARKEE</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button"
                                                class="btn btn-danger btn-sm mt-2 align-self-start itembutton"
                                                data-container="exit-items-container" data-type="exit"
                                                data-default-quantity="{{ $total_pk }}">+ New Item</button>
                                            {{-- Akhir Konten Asli Exit --}}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- ADMINISTRATION & SERVER (Not repeated) -->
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
                                        {{-- Konten Asli Admin --}}
                                        <div id="admin-items-container">
                                            @php $noAdmin = 1; @endphp
                                            @foreach ($adminItems as $item)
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
                                                            name="nama_item_admin[]" value="{{ $item }}"
                                                            required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="number" class="form-control form-control-sm"
                                                            name="quantity_admin[]" min="1" value="1"
                                                            required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <select class="form-select form-select-sm"
                                                            name="jenis_permintaan_admin[]">
                                                            <option value="IR">IR</option>
                                                            <option value="POR">POR</option>
                                                            <option value="PARKEE">PARKEE</option>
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
                                        {{-- Akhir Konten Asli Admin --}}
                                    </div>
                                </div>
                            </div>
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
                <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">Submit</button>
            </form>

            {{-- [MODIFIKASI] Modal Add Asset --}}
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
        </main>
    @endsection

    {{-- Menambahkan Bootstrap JS Bundle (diperlukan untuk Accordion) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // [BARU] Counter untuk accordion asset baru
            let assetKantongIndex = 0;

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
                if (!container) return; // Tambahkan penjagaan jika container tidak ditemukan
                const rows = container.querySelectorAll('.row.align-items-center');
                rows.forEach((row, index) => {
                    const numberSpan = row.querySelector('.fw-semibold');
                    if (numberSpan) {
                        numberSpan.textContent = `${index + 1}.`;
                    }
                });
            }

            // [MODIFIKASI] Fungsi untuk membuat dan menambahkan accordion asset baru
            // [MODIFIKASI] Tambahkan parameter defaultQty
            function addAssetAccordion(title, items, kantongIndex, defaultQty = 1) {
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

                    itemRowsHtml += `
                    <div class="row align-items-center g-2 mb-2">
                        <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                        <div class="col-auto"><span class="fw-semibold">${index + 1}.</span></div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" name="nama_item_asset_${kantongIndex}[]" value="${cleanItem}" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control form-control-sm" name="quantity_asset_${kantongIndex}[]" min="1" value="${defaultQty}" required> <!-- [MODIFIKASI] Gunakan defaultQty -->
                        </div>
                        <div class="col-md-2">
                            <select class="form-select form-select-sm" name="jenis_permintaan_asset_${kantongIndex}[]">
                                <option value="IR" selected>IR</option>
                                <option value="POR">POR</option>
<option value="PARKEE">PARKEE</option>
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

                // [MODIFIKASI] Logika untuk menentukan title dan items
                let title = '';
                let items = [];
                let defaultQty = 1; // Default quantity untuk item baru

                if (selectedValue === 'fastlane') {
                    title = 'ENTRY & EXIT FAST LANE SYSTEM';
                    items = fastLaneItems;
                    // defaultQty biarkan 1, fungsi addAssetAccordion akan menanganinya
                } else if (selectedValue === 'semimanless') {
                    title = 'EXIT SEMIMANLESS SYSTEM';
                    items = semiManlessItems;
                    // defaultQty biarkan 1
                } else if (selectedValue === 'technology') { // [BARU]
                    title = 'Technology';
                    items = []; // [BARU] Sesuai permintaan, list kosong
                } else if (selectedValue === 'iot') { // [BARU]
                    title = 'Kebutuhan IOT';
                    items = []; // [BARU] Sesuai permintaan, list kosong
                }

                // [MODIFIKASI] Hanya tambah jika title valid
                if (title) {
                    // defaultQty akan dipakai oleh addAssetAccordion jika items kosong,
                    // dan diabaikan jika items terisi (karena item loop punya qty sendiri).
                    // Ini sudah benar, tapi untuk list pre-filled kita ingin qty=1
                    // Fungsi addAssetAccordion sudah menghandle ini (selalu 1)
                    addAssetAccordion(title, items, assetKantongIndex, 1);
                    assetKantongIndex++;
                }
                // [AKHIR MODIFIKASI]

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
<option value="PARKEE">PARKEE</option>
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
                if (newItemButton && !newItemButton.dataset.listenerAttached) {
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
<option value="PARKEE">PARKEE</option>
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

            // [MODIFIKASI] Logika untuk auto-add Fastlane
            // Variabel $add_fastlane ini di-inject oleh PHP/Blade
            const autoAddFastlane = {{ $add_fastlane ?? 0 }};
            // [BARU] Ambil quantity spesifik untuk fastlane, default ke 1 jika tidak ada
            const autoAddFastlaneQty = {{ $total_fastlane ?? 1 }};

            if (autoAddFastlane === 1) {
                // [MODIFIKASI] Panggil fungsi dengan quantity spesifik
                addAssetAccordion('ENTRY & EXIT FAST LANE SYSTEM', fastLaneItems, assetKantongIndex,
                    autoAddFastlaneQty);
                assetKantongIndex++; // Naikan index untuk asset berikutnya
            }
            // [AKHIR MODIFIKASI]
        });
    </script>
</body>
