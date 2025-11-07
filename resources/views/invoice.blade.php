<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- [BARU] Menambahkan CSRF token untuk AJaX request -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        // --- [MODIFIKASI] Logika untuk Nama File PDF ---

        // 1. Set Legal Short
        $legal_short = '';
        if ($project->legal == 'PT. Centrepark Citra Corpora') {
            $legal_short = 'CP';
        } elseif ($project->legal == 'Inovasi Parkir Mandiri') {
            $legal_short = 'IPM';
        } elseif ($project->legal == 'Parkirindo Solusi Gemilang') {
            $legal_short = 'PARKIRINDO';
        } else {
            $legal_short = 'LEGAL'; // Fallback
        }

        // 2. Ambil Nomor Dokumen (sudah dihitung di body)
        // Kita perlu menghitung ulang di sini karena variabel $value_ir / $value_por belum ada di <head>
        // Tentukan versi yang akan ditampilkan (default ke 1 jika null)
        $version_to_display_title = $submission_version ?? 1;
        // Default tanggal ke tanggal pembuatan project (untuk v1)
        $submission_date_title = $project->created_at;

        if ($version_to_display_title > 1) {
            // Jika v2 atau lebih, cari tanggal item pertama dari versi tsb
            $allItemsForDateTitle = $itemEntries
                ->concat($itemExits)
                ->concat($itemAdmins)
                ->concat($itemAssets->flatten());
            $first_item_of_version_title = $allItemsForDateTitle->first();

            if ($first_item_of_version_title) {
                $submission_date_title = $first_item_of_version_title->created_at;
            }
        }

        // Buat nomor default (mengikuti breakdown Anda: IT.YYYY.MM.DD.ID)
        // BUKAN dari $nomor_ir_found karena itu mungkin punya format (IR.xxx)
        $doc_number_part = 'IT.' . $submission_date_title->format('Y.m.d') . '.' . $project->id_por_ir;

        // Jika Anda ingin *tetap* menggunakan $nomor_ir_found / $nomor_por_found
        // (yang mungkin berisi 'IT.2025.02.25.028' sesuai harapan Anda)
        // kita gunakan itu, dengan fallback ke format breakdown.
        $default_doc_from_breakdown = 'IT.' . $submission_date_title->format('Y.m.d') . '.' . $project->id_por_ir;

        if ($type == 'IR') {
            // Gunakan $nomor_ir_found jika ada, jika tidak, gunakan format breakdown
            $doc_number_part = $nomor_ir_found ?? $default_doc_from_breakdown;
        } else {
            // Gunakan $nomor_por_found jika ada, jika tidak, gunakan format breakdown
            $doc_number_part = $nomor_por_found ?? $default_doc_from_breakdown;
        }

        // 3. Set Tipe Halaman
        $page_type = $type == 'IR' ? 'Logistik' : 'ISMA';

        // 4. Susun Nama File Final
        // Format: IT-{LEGAL_SHORT}-{DOC_NUMBER_PART}-{PROJECT_CODE}-{PROJECT_NAME}-{PAGE_TYPE}
        $final_filename =
            'IT-' .
            $legal_short .
            '-' .
            $doc_number_part .
            '-' .
            $project_code .
            '-' .
            $project_name .
            '-' .
            $page_type;
    @endphp

    <!-- [MODIFIKASI] Judul dokumen diubah untuk nama file PDF -->
    <title>{{ $final_filename }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- [BARU] Menambahkan ikon untuk tombol save -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* General body styling for the invoice */
        body.invoice {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #fff;
        }

        /* Styles for elements that shouldn't be printed */
        @media print {

            .submitbutton,
            .back,
            .signature-controls,
            .invoice-type-buttons {
                /* Hide type switch buttons on print */
                display: none !important;
            }

            /* [PERBAIKAN] Hapus styling (border, bg) dari contenteditable saat print */
            td[contenteditable="true"],
            div[contenteditable="true"] {
                /* [MODIFIKASI] Terapkan juga ke div */
                border: none !important;
                /* [PERBAIKAN] Hapus border saat print */
                background-color: transparent !important;
                /* [PERBAIKAN] Hapus background putih saat print */
                -webkit-user-modify: read-only;
                padding: 2px 5px !important;
                /* Biarkan padding agar sejajar */
                outline: none !important;
            }

            /* [MODIFIKASI] Sembunyikan judul saat print agar tidak muncul di header halaman */
            @page {
                size: A4;
                margin: 20mm;
                /* Atur margin cetak jika perlu */
            }

            /* Sembunyikan elemen title agar tidak tercetak di PDF */
            head>title {
                display: none;
            }

            /* [BARU] Pastikan header kantong tetap terlihat bagus saat print */
            .kantong-header td {
                padding-top: 15px !important;
                padding-bottom: 10px !important;
                background-color: #f8f9fa !important;
                /* Paksa warna BG */
                -webkit-print-color-adjust: exact;
                /* Wajib untuk Chrome/Safari */
                color-adjust: exact;
                /* Wajib untuk Firefox */
            }
        }

        /* [BARU] Styling untuk kolom yang bisa diedit */
        td[contenteditable="true"] {

            cursor: cell;

        }

        td[contenteditable="true"]:focus {
            background-color: #ffffff;

        }


        /* Main title section */
        .invoicetitle {
            margin-bottom: 2rem;
        }

        /* Header section with checkboxes and dates */
        .invoiceheader {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1.5rem;
        }

        /* Signature section styling */
        .signature-container {
            margin-top: 50px;
            font-size: 14px;
        }

        .signature-controls {
            margin-top: 30px;
            margin-left: 50px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: Arial, sans-serif;
        }

        .signature-date-location {
            display: flex;
            justify-content: flex-start;
            margin-bottom: 20px;
            margin-left: 50px;
        }

        .signature-date-location input {
            border: none;
            border-bottom: 1px solid #ccc;
            text-align: left;
            margin-left: 5px;
        }

        .signature-date-location input:focus {
            outline: none;
            border-bottom: 1px solid #000;
        }

        .signature-grid {
            display: flex;
            text-align: center;
            flex-wrap: wrap;
            /* Allows blocks to wrap to a new line */
            gap: 20px;
            /* Adds space between blocks */
            padding: 0 10px;
            /* Adds some padding on the sides */
        }

        .signature-block {
            flex: 1 1 220px;
            /* Allows blocks to grow and shrink with a base size */
            max-width: 280px;
            /* Prevents blocks from becoming too wide */
            display: flex;
            flex-direction: column;
        }

        .signature-block .signature-label {
            margin-bottom: 80px;
            border-bottom: none;
        }

        .signature-block input {
            border: none;
            border-bottom: 1px solid #000;
            text-align: center;
            font-weight: bold;
            width: 100%;
            margin-bottom: 5px;
            background-color: transparent;
        }

        .signature-block .title-input {
            font-weight: normal;
            border-bottom: none;
        }

        /* [BARU] Styling untuk judul kantong yang bisa diedit */
        .editable-kantong-title {
            outline: none;
            padding: 2px 5px;
            border: 1px dashed transparent;
            display: inline-block;
            /* Agar border pas dengan teks */
            width: 100%;
            /* Penuhi sel */
        }

        .editable-kantong-title:focus {
            border: 1px dashed #0d6efd;
            /* Biru bootstrap */
            background-color: #fff;
        }
    </style>
</head>

<body class="invoice">
    <a href="{{ route('location.page', ['project_name' => $project->project_name]) }}" class="btn btn-secondary back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>


    <!-- Button Group to Switch Invoice Type -->
    <div class="text-center my-4 invoice-type-buttons">
        <a href="{{ route('invoice', ['project_code' => $project_code, 'type' => 'IR', 'submission_version' => $submission_version]) }}"
            class="btn {{ $type == 'IR' ? 'btn-primary' : 'btn-outline-primary' }}">
            Internal Request (IR)
        </a>
        <a href="{{ route('invoice', ['project_code' => $project_code, 'type' => 'POR', 'submission_version' => $submission_version]) }}"
            class="btn {{ $type == 'POR' ? 'btn-primary' : 'btn-outline-primary' }}">
            Purchase Order Request (POR)
        </a>
    </div>


    <div class="invoicetitle d-flex align-items-center">
        <img src="{{ asset('logocpp.jpg') }}" style="width: 150px; height: 70px;" alt="Logo"
            onerror="this.onerror=null;this.src='https://placehold.co/150x70/cccccc/000000?text=Logo';">

        <!-- Dynamic Title -->
        <div style="margin-left: 160px; font-size: 20px; font-weight: bold;">
            @if ($type == 'IR')
                Internal Request
            @elseif ($type == 'POR')
                Purchase Order Request
            @else
                Invoice
            @endif
        </div>

        <div class="d-block ms-auto">
            <div style="background-color: #f0ec00; border: 2px solid black; padding: 10px 50px; text-align: center;">
                Setup
            </div>
            <div class="">

                <div
                    style="background-color: #f0ec00; border: 2px solid black; padding: 10px 50px; text-align: center;">
                    Tier {{ $project->project_category }}
                </div>
            </div>
            <!-- Dynamic Document Number Prefix -->
            {{-- [PERBAIKAN] Logika untuk menentukan tanggal dan versi penomoran --}}
            @php
                // Tentukan versi yang akan ditampilkan (default ke 1 jika null)
                $version_to_display = $submission_version ?? 1;
                // Default tanggal ke tanggal pembuatan project (untuk v1)
                $submission_date = $project->created_at;

                if ($version_to_display > 1) {
                    // Jika v2 atau lebih, cari tanggal item pertama dari versi tsb
                    $allItemsForDate = $itemEntries
                        ->concat($itemExits)
                        ->concat($itemAdmins)
                        ->concat($itemAssets->flatten());
                    $first_item_of_version = $allItemsForDate->first();

                    if ($first_item_of_version) {
                        $submission_date = $first_item_of_version->created_at;
                    }
                    // Jika tidak ada item (aneh), akan pakai tanggal project sbg fallback
                }

                // [BARU] Buat nomor default JIKA BELUM TERSIMPAN (mengikuti edititem.blade.php)
                // [MODIFIKASI] Diubah agar sesuai breakdown IT.YYYY.MM.DD.ID
                $default_ir = 'IT.' . $submission_date->format('Y.m.d') . '.' . $project->id_por_ir;

                $default_por = 'IT.' . $submission_date->format('Y.m.d') . '.' . $project->id_por_ir;

                // [BARU] Gunakan nomor tersimpan (dari controller), atau default jika null
                // Variabel $nomor_ir_found dan $nomor_por_found dikirim dari InvoiceController
                // Jika $nomor_ir_found adalah 'IR.2025...' (format lama), kita gunakan default baru

                $value_ir = $nomor_ir_found ?? $default_ir;
                if (str_starts_with($value_ir, 'IR.')) {
                    $value_ir = $default_ir;
                }

                $value_por = $nomor_por_found ?? $default_por;
                if (str_starts_with($value_por, 'POR.')) {
                    $value_por = $default_por;
                }

            @endphp
            <div style="margin-top: 7px; text-align: right;font-weight: bold;">
                {{-- [PERBAIKAN] Tampilkan nomor IR/POR yang sudah ditentukan --}}
                @if ($type == 'IR')
                    {{ $value_ir }}
                @elseif ($type == 'POR')
                    {{ $value_por }}
                @else
                    {{-- Fallback --}}
                    {{ $value_ir }}
                @endif
            </div>
        </div>
    </div>

    <div class="invoiceheader">
        <div class="invoiceleft">
            <div class="invoicee">
                <input type="checkbox">
                <label for="new-location">New Location Set Up</label>
            </div>
            <div class="invoicee">
                <input type="checkbox">
                <label for="existing-location">Existing Location Set Up (Mandatory Approval BD)</label>
            </div>
            <div class="invoicee">
                <input type="checkbox">
                <label for="repair">Repair / Replacement Existing Location (BA Attachment)</label>
            </div><br>
            <div class="invoicee" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 6px;">
                    <input type="checkbox">
                    <label>Location: {{ $project_name }}</label>
                </div>
                <div style="border: 3px solid #000; padding: 2px 8px; font-weight: bold;">
                    {{ $project_code }}
                </div>
            </div>

        </div>

        <div class="invoiceright">
            {{-- [PERBAIKAN] Gunakan tanggal submission yang sudah ditentukan --}}
            <div>Submission Date : {{ $submission_date->format('d/m/Y') }}</div>
            <div>Expected Date {{ $type }} :</div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 d-flex justify-content-end">
            <h6 class="fw-bold d-flex gap-4">
                <span>Sistem: {{ $project->sistem_operasional }}</span>
                <span>Live:
                    {{ \Carbon\Carbon::parse($project->target_live_project)->translatedFormat('d F Y') }}</span>
            </h6>
        </div>

    </div>



    <br>
    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Item</th>
                <th>Specification</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            {{-- [MODIFIKASI BESAR] Logika diubah untuk mengelompokkan berdasarkan kantong --}}
            @php
                $aggregatedGeneralItems = [];

                // 1. Gabungkan item non-aset (Entries, Exits, Admins)
                $generalItems = $itemEntries->concat($itemExits)->concat($itemAdmins);

                // 2. Agregasi item non-aset
                foreach ($generalItems as $item) {
                    $itemName = $item->nama_item;
                    $quantity = $item->quantity;

                    if (isset($aggregatedGeneralItems[$itemName])) {
                        // Jika item sudah ada, tambahkan quantity
                        $aggregatedGeneralItems[$itemName]['quantity'] += $quantity;
                    } else {
                        // Jika item baru, tambahkan ke array
                        $aggregatedGeneralItems[$itemName] = [
                            'nama_item' => $itemName,
                            'quantity' => $quantity,
                            'specification' => $item->specification ?? '',
                            'unit' => '', // Default
                            'notes' => $item->notes ?? '',
                        ];
                    }
                }
                $no = 1;
            @endphp

            {{-- 3. Tampilkan item non-aset yang sudah diagregasi --}}
            @foreach ($aggregatedGeneralItems as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item['nama_item'] }}</td>
                    <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}" data-field="specification">
                        {{ $item['specification'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $item['unit'] }}</td>
                    <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}" data-field="notes">
                        {{ $item['notes'] }}</td>
                </tr>
            @endforeach

            {{-- 4. Loop melalui item ASET (yang sudah dikelompokkan oleh Controller) --}}
            @if (isset($itemAssets) && $itemAssets instanceof \Illuminate\Support\Collection)
                @foreach ($itemAssets as $nama_kantong => $items_in_kantong)
                    {{-- Periksa apakah ini kantong spesial --}}
                    @if ($nama_kantong == 'Technology' || $nama_kantong == 'Kebutuhan IOT')
                        {{-- [MODIFIKASI] Ini adalah baris header spesial, dibuat agar sesuai 6 kolom tabel --}}
                        <tr class="fw-bold kantong-header">
                            <td></td> {{-- Kolom No (kosong) --}}
                            <td style="padding-top: 10px; padding-bottom: 10px;">
                                {{-- Judul yang bisa diedit --}}
                                <div contenteditable="true" class="editable-kantong-title">
                                    {{-- [MODIFIKASI] Tampilkan teks lengkap sesuai gambar --}}
                                    @if ($nama_kantong == 'Technology')
                                        Technology (DDS, TDS, Panic Button, Pagging, CCTV Area)
                                    @else
                                        {{ $nama_kantong }} {{-- Fallback untuk Kebutuhan IOT dll --}}
                                    @endif
                                </div>
                            </td>
                            <td></td> {{-- Kolom Specification (kosong) --}}
                            <td></td> {{-- Kolom Qty (kosong) --}}
                            <td></td> {{-- Kolom Unit (kosong) --}}
                            <td></td> {{-- Kolom Notes (kosong) --}}
                        </tr>

                        {{-- Reset nomor untuk grup baru ini --}}
                        @php $no = 1; @endphp

                        {{-- Agregasi item DI DALAM kantong ini --}}
                        @php
                            $aggregatedKantongItems = [];
                            foreach ($items_in_kantong as $item_in_kantong) {
                                $itemName = $item_in_kantong->nama_item;
                                $quantity = $item_in_kantong->quantity;

                                if (isset($aggregatedKantongItems[$itemName])) {
                                    $aggregatedKantongItems[$itemName]['quantity'] += $quantity;
                                } else {
                                    $aggregatedKantongItems[$itemName] = [
                                        'nama_item' => $itemName,
                                        'quantity' => $quantity,
                                        'specification' => $item_in_kantong->specification ?? '',
                                        'unit' => '', // Default
                                        'notes' => $item_in_kantong->notes ?? '',
                                    ];
                                }
                            }
                        @endphp

                        {{-- Tampilkan item untuk kantong ini --}}
                        @foreach ($aggregatedKantongItems as $item)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $item['nama_item'] }}</td>
                                <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}"
                                    data-field="specification">
                                    {{ $item['specification'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>{{ $item['unit'] }}</td>
                                <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}"
                                    data-field="notes">
                                    {{ $item['notes'] }}</td>
                            </tr>
                        @endforeach
                    @else
                        {{-- Handle kantong ASET lainnya (jika ada) --}}
                        {{-- Agregasi dan tampilkan seperti biasa, melanjutkan penomoran --}}
                        @php
                            $aggregatedOtherItems = [];
                            foreach ($items_in_kantong as $item_in_kantong) {
                                $itemName = $item_in_kantong->nama_item;
                                $quantity = $item_in_kantong->quantity;

                                if (isset($aggregatedOtherItems[$itemName])) {
                                    $aggregatedOtherItems[$itemName]['quantity'] += $quantity;
                                } else {
                                    $aggregatedOtherItems[$itemName] = [
                                        'nama_item' => $itemName,
                                        'quantity' => $quantity,
                                        'specification' => $item_in_kantong->specification ?? '',
                                        'unit' => '', // Default
                                        'notes' => $item_in_kantong->notes ?? '',
                                    ];
                                }
                            }
                        @endphp

                        @foreach ($aggregatedOtherItems as $item)
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td>{{ $item['nama_item'] }}</td>
                                <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}"
                                    data-field="specification">
                                    {{ $item['specification'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>{{ $item['unit'] }}</td>
                                <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}"
                                    data-field="notes">
                                    {{ $item['notes'] }}</td>
                            </tr>
                        @endforeach
                    @endif
                @endforeach
            @endif
            {{-- Akhir dari [MODIFIKASI BESAR] --}}
        </tbody>

    </table>

    <!-- [MODIFIKASI] Tombol untuk menyimpan perubahan & pesan status -->
    <div classd="d-flex justify-content-end align-items-center">
        <span id="save-status" class="me-3"></span> <!-- [BARU] Untuk pesan status -->
        <button id="save-changes-btn" class="btn btn-success submitbutton mb-3">
            <i class="bi bi-save"></i> Simpan Perubahan (Spec & Notes)
        </button>
    </div>


    <!-- Controls for selecting the number of signatories -->
    <div class="signature-controls">
        <label for="signer-count">Jumlah Penanda Tangan:</label>
        <select id="signer-count" class="form-select" style="width: auto;">
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3" selected>3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
            <option value="7">7</option>
        </select>
    </div>

    <div class="signature-container">
        <div class="signature-date-location">
            <input type="text" placeholder="Jakarta" style="width: 100px;">,
            <input type="text" placeholder="Jumat, 30 Juni 2025" style="width: 150px;">
        </div>
        <!-- The signature grid will be dynamically populated by JavaScript -->
        <div class="signature-grid" id="signature-grid">
        </div>
    </div>

    <button class="submitbutton btn btn-primary mt-4" onclick="window.print()">Download PDF</button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const signerCountSelect = document.getElementById('signer-count');
            const signatureGrid = document.getElementById('signature-grid');

            function generateSignatures(count) {
                signatureGrid.innerHTML = ''; // Clear existing blocks

                // Adjust justification based on the number of signers for better layout
                if (count === 1) {
                    signatureGrid.style.justifyContent = 'center';
                } else if (count === 2) {
                    signatureGrid.style.justifyContent = 'space-around';
                } else {
                    signatureGrid.style.justifyContent = 'space-between';
                }

                // Create a signature block for each signer
                for (let i = 0; i < count; i++) {
                    const signatureBlock = document.createElement('div');
                    signatureBlock.className = 'signature-block';

                    signatureBlock.innerHTML = `
                        <input type="text" class="signature-label" value="Mengetahui" />
                        <input type="text" placeholder="Nama" />
                        <input type="text" class="title-input" placeholder="Jabatan" />
                    `;
                    signatureGrid.appendChild(signatureBlock);
                }
            }

            // Event listener to regenerate signatures when the count changes
            signerCountSelect.addEventListener('change', function() {
                const count = parseInt(this.value, 10);
                generateSignatures(count);
            });

            // Generate initial signatures based on the default selected value
            generateSignatures(parseInt(signerCountSelect.value, 10));


            // [BARU] Logika untuk tombol Simpan Perubahan
            const saveBtn = document.getElementById('save-changes-btn');
            const saveStatus = document.getElementById('save-status'); // [BARU]

            if (saveBtn) {
                saveBtn.addEventListener('click', function() {
                    const tableRows = document.querySelectorAll('tbody tr');
                    const dataToSave = [];
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content');
                    const saveBtnOriginalHtml = this.innerHTML; // [BARU] Simpan HTML asli
                    saveStatus.textContent = ''; // [BARU] Kosongkan status

                    tableRows.forEach(row => {
                        // [MODIFIKASI] Lewati baris header kantong
                        if (row.classList.contains('kantong-header')) {
                            return;
                        }

                        const namaItemCell = row.querySelector('td:nth-child(2)');
                        const specCell = row.querySelector('td[data-field="specification"]');
                        const notesCell = row.querySelector('td[data-field="notes"]');

                        if (specCell && notesCell && namaItemCell) {
                            dataToSave.push({
                                nama_item: namaItemCell.textContent.trim(),
                                specification: specCell.textContent.trim(),
                                notes: notesCell.textContent.trim()
                            });
                        }
                    });

                    if (dataToSave.length > 0) {
                        // Tampilkan loading
                        this.disabled = true;
                        this.innerHTML =
                            '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Menyimpan...';

                        fetch('{{ route('invoice.update_items', ['project_code' => $project_code]) }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                },
                                body: JSON.stringify(dataToSave)
                            })
                            .then(response => response.json())
                            .then(result => {
                                if (result.success) {
                                    // [MODIFIKASI] Ganti alert
                                    saveStatus.className = 'badge bg-success me-3';
                                    saveStatus.textContent = 'Berhasil disimpan!';
                                } else {
                                    // [MODIFIKASI] Ganti alert
                                    saveStatus.className = 'badge bg-danger me-3';
                                    saveStatus.textContent = 'Gagal: ' + (result.message || 'Error');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                // [MODIFIKASI] Ganti alert
                                saveStatus.className = 'text-danger me-3';
                                saveStatus.textContent = 'Error koneksi server.';
                            })
                            .finally(() => {
                                // Kembalikan tombol ke state normal
                                this.disabled = false;
                                this.innerHTML = saveBtnOriginalHtml; // [MODIFIKASI]

                                // [BARU] Hapus pesan status setelah beberapa detik
                                setTimeout(() => {
                                    saveStatus.textContent = '';
                                }, 3000);
                            });
                    } else {
                        // [MODIFIKASI] Ganti alert
                        saveStatus.className = 'text-warning me-3';
                        saveStatus.textContent = 'Tidak ada data untuk disimpan.';
                        setTimeout(() => {
                            saveStatus.textContent = '';
                        }, 3000);
                    }
                });
            }

        });
    </script>
</body>

</html>
