<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php

        $legal_short = '';
        if ($project->legal == 'PT. Centrepark Citra Corpora') {
            $legal_short = 'CP';
        } elseif ($project->legal == 'Inovasi Parkir Mandiri') {
            $legal_short = 'IPM';
        } elseif ($project->legal == 'Parkirindo Solusi Gemilang') {
            $legal_short = 'PARKIRINDO';
        } else {
            $legal_short = 'LEGAL';
        }
        $logo_asset = 'logocpp.jpg';

        if ($legal_short == 'CP') {
            $logo_asset = 'logocpp.jpg';
        } elseif ($legal_short == 'IPM') {
            $logo_asset = 'logoipm.png';
        }
        $version_to_display_title = $submission_version ?? 1;

        $submission_date_title = $project->created_at;

        if ($version_to_display_title > 1) {
            $allItemsForDateTitle = $itemEntries
                ->concat($itemExits)
                ->concat($itemAdmins)
                ->concat($itemAssets->flatten());
            $first_item_of_version_title = $allItemsForDateTitle->first();

            if ($first_item_of_version_title) {
                $submission_date_title = $first_item_of_version_title->created_at;
            }
        }

        // Format default jika tidak ada inputan manual
        $default_doc_from_breakdown = 'IT.' . $submission_date_title->format('Y.m.d') . '.' . $project->id_por_ir;

        if ($type == 'IR') {
            // Gunakan nomor IR yang ditemukan, jika null gunakan default IT
            $doc_number_part = $nomor_ir_found ?? $default_doc_from_breakdown;
        } else {
            // Gunakan nomor POR yang ditemukan, jika null gunakan default IT
            $doc_number_part = $nomor_por_found ?? $default_doc_from_breakdown;
        }

        $page_type = $type == 'IR' ? 'Logistik' : 'ISMA';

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


    <title>{{ $final_filename }}</title>

    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Tambahkan library html2pdf -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

    <style>
        body.invoice {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #fff;
        }

        /* --- PERBAIKAN BORDER & LAYOUT PDF --- */
        .table-bordered {
            border: 1px solid #000 !important;
            width: 100% !important;
            table-layout: fixed;
            /* PENTING: Agar kolom nurut sama width % */
        }

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000 !important;
            vertical-align: middle;
            word-wrap: break-word;
            /* PENTING: Teks panjang turun ke bawah, bukan melebar */
            overflow-wrap: break-word;
        }

        tr {
            page-break-inside: avoid;
        }

        /* Kelas khusus saat mode PDF aktif (diinject lewat JS) */
        .pdf-scalled-down .table-bordered th,
        .pdf-scalled-down .table-bordered td {
            font-size: 11px !important;
            /* Perkecil font tabel */
            padding: 3px 4px !important;
            /* Perkecil padding sel */
        }

        .pdf-scalled-down .tier-box {
            font-size: 12px !important;
            padding: 5px 20px !important;
        }

        .pdf-scalled-down h6 {
            font-size: 14px !important;
        }

        /* ---------------------------- */


        @media print {
            .no-print {
                display: none !important;
            }

            td[contenteditable="true"],
            div[contenteditable="true"] {
                border: none !important;
                background-color: transparent !important;
                -webkit-user-modify: read-only;
                padding: 2px 5px !important;
                outline: none !important;
            }

            @page {
                size: A4 landscape;
                margin: 5mm;
                /* Margin tipis biar muat banyak */
            }

            .table-bordered,
            .signature-container {
                margin-top: 15px !important;
            }

            head>title {
                display: none;
            }

            .kantong-header td {
                padding-top: 15px !important;
                padding-bottom: 10px !important;
                background-color: #f8f9fa !important;
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }


        td[contenteditable="true"] {
            cursor: cell;
        }

        td[contenteditable="true"]:focus {
            background-color: #ffffff;
        }

        .invoicetitle {
            margin-bottom: 2rem;
        }

        .invoiceheader {
            display: flex;
            justify-content: space-between;
        }

        .signature-container {
            margin-top: 10px;
            font-size: 14px;
            page-break-inside: avoid;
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
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            padding: 0 10px;
            text-align: center;
        }

        .signature-block {
            max-width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .signature-block .signature-label {
            margin-bottom: 70px;
            border-bottom: none;
            width: 100%;
        }

        .signature-block input {
            border: none;
            border-bottom: 1px solid #000;
            text-align: center;
            font-weight: bold;
            width: 90%;
            margin-bottom: 5px;
            background-color: transparent;
        }

        .signature-block .title-input {
            font-weight: normal;
            border-bottom: none;
        }

        .editable-kantong-title {
            outline: none;
            padding: 2px 5px;
            border: 1px dashed transparent;
            display: inline-block;
            width: 100%;
        }

        .editable-kantong-title:focus {
            border: 1px dashed #0d6efd;
            background-color: #fff;
        }

        .tier-box {
            background-color: #f0ec00 !important;
            border: 2px solid black;
            padding: 10px 50px;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }
    </style>
</head>

<body class="invoice" id="invoice-body">

    <!-- TOMBOL NAVIGASI -->
    <div class="no-print">
        <a href="{{ route('location.page', ['project_name' => $project->project_name]) }}"
            class="btn btn-secondary back">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>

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
    </div>


    <!-- WRAPPER KHUSUS KONTEN CETAK -->
    <div id="printable-area">

        <div class="invoicetitle d-flex align-items-center">
            <img src="{{ asset($logo_asset) }}" style="width: 150px; height: 70px;" alt="Logo"
                onerror="this.onerror=null;this.src='https://placehold.co/150x70/cccccc/000000?text=Logo';">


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
                <div class="tier-box">
                    Setup
                </div>
                <div class="">

                    <div class="tier-box">
                        Tier {{ $project->project_category }}
                    </div>
                </div>


                @php

                    $version_to_display = $submission_version ?? 1;

                    $submission_date = $project->created_at;

                    if ($version_to_display > 1) {
                        $allItemsForDate = $itemEntries
                            ->concat($itemExits)
                            ->concat($itemAdmins)
                            ->concat($itemAssets->flatten());
                        $first_item_of_version = $allItemsForDate->first();

                        if ($first_item_of_version) {
                            $submission_date = $first_item_of_version->created_at;
                        }
                    }

                    $default_doc_from_breakdown = 'IT.' . $submission_date->format('Y.m.d') . '.' . $project->id_por_ir;

                    $value_ir = $nomor_ir_found ?? $default_doc_from_breakdown;
                    $value_por = $nomor_por_found ?? $default_doc_from_breakdown;
                @endphp
                <div style="margin-top: 5px; text-align: right;">
                    <h6 class="fw-bold">
                        @if ($type == 'IR')
                            {{ $value_ir }}
                        @elseif ($type == 'POR')
                            {{ $value_por }}
                        @else
                            {{ $value_ir }}
                        @endif
                    </h6>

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
                    <!-- Menambahkan Lebar Kolom yang Fix agar tidak berantakan -->
                    <th style="width: 5%;">No</th>
                    <th style="width: 25%;">Item</th>
                    <th style="width: 30%;">Specification</th>
                    <th style="width: 5%;">Qty</th>
                    <th style="width: 5%;">Unit</th>
                    <th style="width: 30%;">Notes</th>
                </tr>
            </thead>
            <tbody>

                @php
                    $aggregatedGeneralItems = [];

                    $generalItems = $itemEntries->concat($itemExits)->concat($itemAdmins);

                    foreach ($generalItems as $item) {
                        $itemName = $item->nama_item;
                        $quantity = $item->quantity;

                        if (isset($aggregatedGeneralItems[$itemName])) {
                            $aggregatedGeneralItems[$itemName]['quantity'] += $quantity;
                        } else {
                            $aggregatedGeneralItems[$itemName] = [
                                'nama_item' => $itemName,
                                'quantity' => $quantity,
                                'specification' => $item->specification ?? '',
                                'unit' => '',
                                'notes' => $item->notes ?? '',
                            ];
                        }
                    }
                    $no = 1;
                @endphp


                @foreach ($aggregatedGeneralItems as $item)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ $item['nama_item'] }}</td>
                        <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}"
                            data-field="specification">
                            {{ $item['specification'] }}</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>{{ $item['unit'] }}</td>
                        <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}" data-field="notes">
                            {{ $item['notes'] }}</td>
                    </tr>
                @endforeach


                @if (isset($itemAssets) && $itemAssets instanceof \Illuminate\Support\Collection)
                    @foreach ($itemAssets as $nama_kantong => $items_in_kantong)
                        @if ($nama_kantong == 'Technology' || $nama_kantong == 'Kebutuhan IOT')
                            <tr class="fw-bold kantong-header">
                                <td></td>
                                <td style="padding-top: 10px; padding-bottom: 10px;">

                                    <div contenteditable="true" class="editable-kantong-title">

                                        @if ($nama_kantong == 'Technology')
                                            Technology (DDS, TDS, Panic Button, Pagging, CCTV Area)
                                        @else
                                            {{ $nama_kantong }}
                                        @endif
                                    </div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>


                            @php $no = 1; @endphp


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
                                            'unit' => '',
                                            'notes' => $item_in_kantong->notes ?? '',
                                        ];
                                    }
                                }
                            @endphp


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
                                            'unit' => '',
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

            </tbody>

        </table>

        <div class="signature-container">
            <div class="signature-date-location">
                <input type="text" placeholder="Jakarta" style="width: 100px;">,
                <input type="text" placeholder="Jumat, 30 Juni 2025" style="width: 150px;">
            </div>

            <div class="signature-grid" id="signature-grid">
            </div>
        </div>

    </div> <!-- END PRINTABLE AREA -->


    <!-- Tombol Simpan & Konfigurasi Tanda Tangan (di luar printable area) -->
    <div class="no-print mt-4">
        <div class="d-flex justify-content-end align-items-center mb-3">
            <span id="save-status" class="me-3"></span>
            <button id="save-changes-btn" class="btn btn-success submitbutton">
                <i class="bi bi-save"></i> Simpan Perubahan (Spec & Notes)
            </button>
        </div>

        <div class="signature-controls">
            <label for="signer-count">Jumlah Penanda Tangan:</label>
            <select id="signer-count" class="form-select" style="width: auto;">
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5" selected>5</option>
                <option value="6">6</option>
                <option value="7">7</option>
            </select>
        </div>

        <button class="submitbutton btn btn-primary mt-4" id="download-pdf-btn">Download PDF</button>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const signerCountSelect = document.getElementById('signer-count');
            const signatureGrid = document.getElementById('signature-grid');

            // --- DATA DEFAULT PENANDA TANGAN ---
            const defaultSigners = [{
                    label: 'Prepared By',
                    name: 'Winda',
                    title: 'Staff'
                },
                {
                    label: 'Approved By',
                    name: 'Harry Djohardin',
                    title: 'SPV IT Support & Project'
                },
                {
                    label: 'Final Approved By',
                    name: 'Arlanda Sofyan',
                    title: 'GM Smartpay'
                },
                {
                    label: 'Created PO',
                    name: 'Ismawati',
                    title: 'Adm Purchasing'
                },
                {
                    label: 'Recieved By',
                    name: 'Verawati Kamoto',
                    title: 'Manager Purchasing'
                }
            ];

            function generateSignatures(count) {
                signatureGrid.innerHTML = '';

                for (let i = 0; i < count; i++) {
                    const signatureBlock = document.createElement('div');
                    signatureBlock.className = 'signature-block';

                    const data = defaultSigners[i] || {
                        label: 'Mengetahui',
                        name: '',
                        title: ''
                    };

                    signatureBlock.innerHTML = `
                        <input type="text" class="signature-label" value="${data.label}" />
                        <input type="text" placeholder="Nama" value="${data.name}" />
                        <input type="text" class="title-input" placeholder="Jabatan" value="${data.title}" />
                    `;
                    signatureGrid.appendChild(signatureBlock);
                }
            }


            signerCountSelect.addEventListener('change', function() {
                const count = parseInt(this.value, 10);
                generateSignatures(count);
            });


            generateSignatures(parseInt(signerCountSelect.value, 10));

            const downloadBtn = document.getElementById('download-pdf-btn');
            if (downloadBtn) {
                downloadBtn.addEventListener('click', function() {
                    const btn = this;
                    const originalText = btn.innerText;
                    btn.innerText = 'Processing...';
                    btn.disabled = true;

                    const element = document.getElementById('printable-area');

                    // 1. SIMPAN STYLE ASLI
                    const originalStyle = element.getAttribute('style');
                    const originalClass = element.className;

                    // 2. MODIFIKASI SEMENTARA UNTUK PDF

                    // Gunakan Lebar Kertas A4 (sekitar 1122px) sebagai basis
                    // JANGAN gunakan 1600 atau 1800, itu terlalu besar untuk kertas standar.
                    const a4WidthPx = 1122;

                    // Kita akan memaksa konten selebar 1400px (agar layout lega)
                    // TAPI kita "Zoom Out" agar 1400px itu muat di 1122px.
                    const renderWidth = 1600; // Lebar render internal agar kolom tidak gepeng
                    const scaleFactor = 0.95; // Zoom out ke 75%

                    element.style.width = renderWidth + 'px';
                    element.style.maxWidth = 'none';
                    element.style.backgroundColor = 'white';
                    element.style.margin = '0';

                    // Tambahkan class khusus untuk mengecilkan font & padding tabel
                    element.classList.add('pdf-scalled-down');

                    // Trik Zoom: Gunakan CSS transform / zoom
                    element.style.transform = `scale(${scaleFactor})`;
                    element.style.transformOrigin = 'top left';

                    // Pastikan tabel memenuhi lebar render
                    const tables = element.querySelectorAll('table');
                    tables.forEach(t => {
                        t.style.width = '100%';
                    });

                    // Capture input values
                    const inputs = document.querySelectorAll('#printable-area input');
                    inputs.forEach(input => {
                        if (input.type === 'checkbox' || input.type === 'radio') {
                            if (input.checked) input.setAttribute('checked', 'checked');
                            else input.removeAttribute('checked');
                        } else {
                            input.setAttribute('value', input.value);
                        }
                    });

                    // 3. CONFIG HTML2PDF
                    const opt = {
                        margin: [2, 5, 0, 5], // Margin tipis
                        filename: '{{ $final_filename }}.pdf',
                        image: {
                            type: 'jpeg',
                            quality: 0.98
                        },
                        html2canvas: {
                            scale: 2, // Kualitas gambar tinggi
                            useCORS: true,
                            scrollY: 0,
                            scrollX: 0, // Pastikan mulai dari kiri (atasi cut off kiri)

                            // windowWidth HARUS sama dengan lebar yang kita set (renderWidth)
                            // agar html2canvas tidak bingung memotong
                            windowWidth: renderWidth,
                            width: renderWidth
                        },
                        jsPDF: {
                            unit: 'mm',
                            format: 'a4',
                            orientation: 'landscape'
                        }
                    };

                    // 4. EKSEKUSI
                    html2pdf().set(opt).from(element).save().then(function() {
                        // Reset Tombol
                        btn.innerText = originalText;
                        btn.disabled = false;

                        // Kembalikan Style Awal
                        if (originalStyle) element.setAttribute('style', originalStyle);
                        else element.removeAttribute('style');

                        // Hapus class scaling
                        element.classList.remove('pdf-scalled-down');

                        // Bersihkan transform
                        element.style.transform = '';
                        element.style.transformOrigin = '';

                        tables.forEach(t => {
                            t.style.width = '';
                        });

                    }).catch(function(err) {
                        console.error(err);
                        alert('Error saat generate PDF');
                        btn.innerText = originalText;
                        btn.disabled = false;
                        if (originalStyle) element.setAttribute('style', originalStyle);
                        else element.removeAttribute('style');
                        element.classList.remove('pdf-scalled-down');
                        element.style.transform = '';
                    });
                });
            }


            const saveBtn = document.getElementById('save-changes-btn');
            const saveStatus = document.getElementById('save-status');

            if (saveBtn) {
                saveBtn.addEventListener('click', function() {
                    const tableRows = document.querySelectorAll('tbody tr');
                    const dataToSave = [];
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content');
                    const saveBtnOriginalHtml = this.innerHTML;
                    saveStatus.textContent = '';

                    tableRows.forEach(row => {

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

                                    saveStatus.className = 'badge bg-success me-3';
                                    saveStatus.textContent = 'Berhasil disimpan!';
                                } else {

                                    saveStatus.className = 'badge bg-danger me-3';
                                    saveStatus.textContent = 'Gagal: ' + (result.message || 'Error');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);

                                saveStatus.className = 'text-danger me-3';
                                saveStatus.textContent = 'Error koneksi server.';
                            })
                            .finally(() => {

                                this.disabled = false;
                                this.innerHTML = saveBtnOriginalHtml;


                                setTimeout(() => {
                                    saveStatus.textContent = '';
                                }, 3000);
                            });
                    } else {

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
