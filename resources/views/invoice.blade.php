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
    <style>
        body.invoice {
            font-family: Arial, sans-serif;
            padding: 20px;
            background-color: #fff;
        }


        @media print {

            .submitbutton,
            .back,
            .signature-controls,
            .invoice-type-buttons {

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

            /* PERUBAHAN DI SINI: Mengubah size ke A4 landscape */
            @page {
                size: A4 landscape;
                margin: 20mm;

            }

            /* **PERBAIKAN MARGIN HALAMAN BARU** */
            /* Pastikan kontainer utama seperti tabel dan signature memiliki margin atas yang jelas */
            /* Ini membantu mencegah konten menempel di tepi atas pada halaman kedua dan seterusnya. */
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

            /* TAMBAHKAN INI:
              Memaksa browser untuk mencetak border tabel saat di-print (Download PDF).
            */
            .table-bordered th,
            .table-bordered td {
                border: 1px solid #dee2e6 !important;
                /* #dee2e6 adalah warna border default Bootstrap */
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
            /* margin-bottom: 1.5rem; */
        }


        .signature-container {
            margin-top: 50px;
            font-size: 14px;
            /* Pastikan kontainer tanda tangan tidak terbagi oleh pemisah halaman */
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
            /* Perubahan: Menggunakan Grid untuk tata letak yang lebih responsif */
            display: grid;
            /* Auto-fit akan mencoba menampung sebanyak mungkin blok dalam 1 baris */
            /* Mengubah minmax ke 150px agar muat 5 blok dalam satu baris A4 landscape */
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 20px;
            padding: 0 10px;
            text-align: center;
        }

        .signature-block {
            /* max-width: 280px; <-- Disesuaikan agar lebih ringkas */
            max-width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            /* Memastikan isinya di tengah */
        }

        .signature-block .signature-label {
            /* Mengurangi margin bawah agar lebih ringkas, dari 60px ke 50px */
            margin-bottom: 50px;
            border-bottom: none;
            width: 100%;
        }

        .signature-block input {
            border: none;
            border-bottom: 1px solid #000;
            text-align: center;
            font-weight: bold;
            width: 90%;
            /* Menggunakan 90% agar ada sedikit padding/margin */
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

            /* TAMBAHKAN INI:
              Ini memaksa browser untuk mencetak warna background
              saat di-print (Download PDF).
            */
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }
    </style>
</head>

<body class="invoice">
    <a href="{{ route('location.page', ['project_name' => $project->project_name]) }}" class="btn btn-secondary back">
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

                // [MODIFIKASI - PERBAIKAN BUG]
                // Hapus logika yang memaksa overwrite jika string diawali 'IR.' atau 'POR.'
                // Biarkan nilai dari DB ($nomor_ir_found / $nomor_por_found) tampil apa adanya.

                $value_ir = $nomor_ir_found ?? $default_doc_from_breakdown;
                // [DIHAPUS] if (str_starts_with($value_ir, 'IR.')) { $value_ir = ... }

                $value_por = $nomor_por_found ?? $default_doc_from_breakdown;
                // [DIHAPUS] if (str_starts_with($value_por, 'POR.')) { $value_por = ... }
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
                <th>No</th>
                <th>Item</th>
                <th>Specification</th>
                <th>Qty</th>
                <th>Unit</th>
                <th>Notes</th>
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
                    <td contenteditable="true" data-nama-item="{{ $item['nama_item'] }}" data-field="specification">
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


    <div classd="d-flex justify-content-end align-items-center">
        <span id="save-status" class="me-3"></span>
        <button id="save-changes-btn" class="btn btn-success submitbutton mb-3">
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

    <div class="signature-container">
        <div class="signature-date-location">
            <input type="text" placeholder="Jakarta" style="width: 100px;">,
            <input type="text" placeholder="Jumat, 30 Juni 2025" style="width: 150px;">
        </div>

        <div class="signature-grid" id="signature-grid">
        </div>
    </div>

    <button class="submitbutton btn btn-primary mt-4" onclick="window.print()">Download PDF</button>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const signerCountSelect = document.getElementById('signer-count');
            const signatureGrid = document.getElementById('signature-grid');

            // Data default khusus untuk pilihan 5 orang
            const defaultSignersFor5 = [{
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

                    // Nilai default (jika bukan 5)
                    let labelValue = 'Mengetahui';
                    let nameValue = '';
                    let titleValue = '';

                    // Logika: Jika jumlah yang dipilih adalah 5, ambil data dari array
                    if (count === 5 && defaultSignersFor5[i]) {
                        labelValue = defaultSignersFor5[i].label;
                        nameValue = defaultSignersFor5[i].name;
                        titleValue = defaultSignersFor5[i].title;
                    }

                    // Render HTML dengan value yang sudah ditentukan
                    signatureBlock.innerHTML = `
                    <input type="text" class="signature-label" value="${labelValue}" />
                    <input type="text" placeholder="Nama" value="${nameValue}" />
                    <input type="text" class="title-input" placeholder="Jabatan" value="${titleValue}" />
                `;
                    signatureGrid.appendChild(signatureBlock);
                }
            }

            signerCountSelect.addEventListener('change', function() {
                const count = parseInt(this.value, 10);
                generateSignatures(count);
            });

            // Generate saat halaman pertama kali dimuat
            generateSignatures(parseInt(signerCountSelect.value, 10));

            // --- BAGIAN SIMPAN (TIDAK BERUBAH DARI KODE ASLI) ---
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
