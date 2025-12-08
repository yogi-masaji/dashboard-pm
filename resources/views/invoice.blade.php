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
        
        // [FIX DEADLOCK] Ubah gambar jadi Base64 agar server tidak timeout
        $logo_filename = 'logocpp.jpg';
        if ($legal_short == 'IPM') {
            $logo_filename = 'logoipm.png';
        }

        $logo_path = public_path($logo_filename);
        $logo_base64 = '';
        
        if (file_exists($logo_path)) {
            $typeImg = pathinfo($logo_path, PATHINFO_EXTENSION);
            $dataImg = file_get_contents($logo_path);
            $logo_base64 = 'data:image/' . $typeImg . ';base64,' . base64_encode($dataImg);
        }

        $version_to_display_title = $submission_version ?? 1;
        $submission_date_title = $project->created_at;

        if ($version_to_display_title > 1) {
            $allItemsForDateTitle = $itemEntries
                ->concat($itemExits)
                ->concat($itemAdmins)
                ->concat($itemAssets->flatten());
            $first_item = $allItemsForDateTitle->first();
            if ($first_item) {
                $submission_date_title = $first_item->created_at;
            }
        }

        $default_doc = 'IT.' . $submission_date_title->format('Y.m.d') . '.' . $project->id_por_ir;
        $doc_number_part = ($type == 'IR' ? $nomor_ir_found : $nomor_por_found) ?? $default_doc;
        $page_type = $type == 'IR' ? 'Logistik' : 'ISMA';

        $final_filename = 'IT-' . $legal_short . '-' . $doc_number_part . '-' . $project_code . '-' . $project_name . '-' . $page_type;
    @endphp

    <title>{{ $final_filename }}</title>
    
    <style>
        @php
            $cssPath = public_path('css/styles.css');
            if (file_exists($cssPath)) {
                echo file_get_contents($cssPath);
            }
        @endphp
    </style>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body.invoice { font-family: Arial, sans-serif; padding: 20px; background-color: #fff; }
        @media print {
            .submitbutton, .back, .signature-controls, .invoice-type-buttons, #save-changes-btn, #save-status { display: none !important; }
            td[contenteditable="true"], div[contenteditable="true"] { border: none !important; background: transparent !important; padding: 2px 5px !important; }
            @page { size: A4 landscape; margin: 0mm; }
            .table-bordered, .signature-container { margin-top: 15px !important; }
            .table-bordered th, .table-bordered td { border: 1px solid #dee2e6 !important; }
            .kantong-header td { padding-top: 15px !important; background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; }
            
            /* [FIX] Styling Checkbox agar terlihat jelas saat print */
            input[type="checkbox"] {
                -webkit-appearance: none;
                appearance: none;
                width: 16px;
                height: 16px;
                border: 2px solid #000 !important; /* Border lebih tebal */
                background-color: #fff;
                display: inline-block;
                position: relative;
                vertical-align: middle;
                margin-right: 5px;
                -webkit-print-color-adjust: exact; /* Paksa warna keluar */
                print-color-adjust: exact;
            }
            
            input[type="checkbox"]:checked {
                background-color: #1d52ff !important; /* Hitam penuh saat dicentang */
            }
            
            input[type="checkbox"]:checked::after {
                content: '✓';
                font-size: 14px;
                color: #fff; /* Centang putih */
                position: absolute;
                top: -3px;
                left: 1px;
                font-weight: bold;
                display: block;
            }
        }
        td[contenteditable="true"] { cursor: cell; }
        td[contenteditable="true"]:focus { background-color: #ffffff; }
        .invoicetitle { margin-bottom: 2rem; }
        .invoiceheader { display: flex; justify-content: space-between; }
        .signature-container { margin-top: 50px; font-size: 14px; page-break-inside: avoid; }
        .signature-controls { margin-top: 30px; margin-left: 50px; display: flex; align-items: center; gap: 10px; }
        .signature-date-location { display: flex; justify-content: flex-start; margin-bottom: 20px; margin-left: 50px; }
        .signature-date-location input { border: none; border-bottom: 1px solid #ccc; text-align: left; margin-left: 5px; }
        .signature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; padding: 0 10px; text-align: center; }
        .signature-block { max-width: 100%; display: flex; flex-direction: column; align-items: center; }
        .signature-block .signature-label { margin-bottom: 50px; border-bottom: none; width: 100%; }
        .signature-block input { border: none;  text-align: center; font-weight: bold; width: 90%; margin-bottom: 5px; background: transparent; }
        .signature-block .title-input { font-weight: normal; border-bottom: none; }
        .editable-kantong-title { outline: none; padding: 2px 5px; border: 1px dashed transparent; display: inline-block; width: 100%; }
        .editable-kantong-title:focus { border: 1px dashed #0d6efd; background-color: #fff; }
        .tier-box { background-color: #f0ec00 !important; border: 2px solid black; padding: 10px 50px; text-align: center; font-weight: bold; font-size: 16px; -webkit-print-color-adjust: exact; color-adjust: exact; }
    </style>
</head>

<body class="invoice">
    <a href="{{ route('location.page', ['project_name' => $project->project_name]) }}" class="btn btn-secondary back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <div class="text-center my-4 invoice-type-buttons">
        <a href="{{ route('invoice', ['project_code' => $project_code, 'type' => 'IR', 'submission_version' => $submission_version]) }}" class="btn {{ $type == 'IR' ? 'btn-primary' : 'btn-outline-primary' }}">Internal Request (IR)</a>
        <a href="{{ route('invoice', ['project_code' => $project_code, 'type' => 'POR', 'submission_version' => $submission_version]) }}" class="btn {{ $type == 'POR' ? 'btn-primary' : 'btn-outline-primary' }}">Purchase Order Request (POR)</a>
    </div>

    <div class="invoicetitle d-flex align-items-center">
        @if (!empty($logo_base64))
            <img src="{{ $logo_base64 }}" style="width: 150px; height: 70px;" alt="Logo">
        @else
            <img src="https://placehold.co/150x70/cccccc/000000?text=Logo" style="width: 150px; height: 70px;" alt="Logo Placeholder">
        @endif

        <div style="margin-left: 160px; font-size: 20px; font-weight: bold;">
            {{ $type == 'IR' ? 'Internal Request' : 'Purchase Order Request' }}
        </div>

        <div class="d-block ms-auto">
            <div class="tier-box">Setup</div>
            <div class=""><div class="tier-box">Tier {{ $project->project_category }}</div></div>
            <div style="margin-top: 5px; text-align: right;"><h6 class="fw-bold">{{ $doc_number_part }}</h6></div>
        </div>
    </div>

    <!-- [FIX CHECKBOX] Tambahkan ID dan Logic Checked -->
    <div class="invoiceheader">
        <div class="invoiceleft">
            <div class="invoicee">
                <input type="checkbox" id="cb-new" {{ isset($custom_data['checkboxes']['new']) && $custom_data['checkboxes']['new'] ? 'checked' : '' }}>
                <label for="cb-new">New Location Set Up</label>
            </div>
            <div class="invoicee">
                <input type="checkbox" id="cb-existing" {{ isset($custom_data['checkboxes']['existing']) && $custom_data['checkboxes']['existing'] ? 'checked' : '' }}>
                <label for="cb-existing">Existing Location Set Up (Mandatory Approval BD)</label>
            </div>
            <div class="invoicee">
                <input type="checkbox" id="cb-repair" {{ isset($custom_data['checkboxes']['repair']) && $custom_data['checkboxes']['repair'] ? 'checked' : '' }}>
                <label for="cb-repair">Repair / Replacement Existing Location (BA Attachment)</label>
            </div><br>
            <div class="invoicee" style="display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 6px;">
                    <input type="checkbox" id="cb-location" {{ isset($custom_data['checkboxes']['location']) && $custom_data['checkboxes']['location'] ? 'checked' : '' }}>
                    <label for="cb-location">Location: {{ $project_name }}</label>
                </div>
                <div style="border: 3px solid #000; padding: 2px 8px; font-weight: bold;">{{ $project_code }}</div>
            </div>
        </div>
        <div class="invoiceright">
            <div>Submission Date : {{ $submission_date_title->format('d/m/Y') }}</div>
            <div>Expected Date {{ $type }} :</div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 d-flex justify-content-end">
            <h6 class="fw-bold d-flex gap-4">
                <span>Sistem: {{ ucfirst($project->sistem_operasional) }}</span>
                <span>Live: {{ \Carbon\Carbon::parse($project->target_live_project)->translatedFormat('d F Y') }}</span>
            </h6>
        </div>
    </div>

    <br>
    <table class="table table-bordered table-hover">
        <thead>
            <tr><th>No</th><th>Item</th><th>Specification</th><th>Qty</th><th>Unit</th><th>Notes</th></tr>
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

    <div class="d-flex justify-content-end align-items-center">
        <span id="save-status" class="me-3"></span>
        <button id="save-changes-btn" class="btn btn-success submitbutton mb-3">
            <i class="bi bi-save"></i> Simpan Perubahan (Spec & Notes)
        </button>
    </div>

    <div class="signature-controls">
        <label for="signer-count">Jumlah Penanda Tangan:</label>
        <select id="signer-count" class="form-select" style="width: auto;">
            <option value="1">1</option><option value="2">2</option><option value="3" selected>3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option>
        </select>
    </div>

    <div class="signature-container">
        <div class="signature-date-location">
            <input type="text" id="sign-city" placeholder="Jakarta" style="width: 100px;" value="{{ $custom_data['city'] ?? '' }}">,
            <input type="text" id="sign-date" placeholder="Jumat, 30 Juni 2025" style="width: 150px;" value="{{ $custom_data['date'] ?? '' }}">
        </div>
        <div class="signature-grid" id="signature-grid"></div>
    </div>

    <a id="btn-download-pdf" href="{{ route('invoice.pdf', ['project_code' => $project_code, 'type' => $type, 'submission_version' => $submission_version]) }}" class="submitbutton btn btn-primary mt-4">
        Download PDF
    </a>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- BAGIAN 1: LOGIC TANDA TANGAN (SIGNATURE) ---
            const signerCountSelect = document.getElementById('signer-count');
            const signatureGrid = document.getElementById('signature-grid');
            
            // Ambil tipe dokumen dari PHP
            const docType = @json($type); 

            // Data Default KHUSUS untuk IR (4 Orang)
            const irDefaults = [
                { label: 'Ordered by', name: 'Winda' },
                { label: 'Approved by', name: 'Harry Djohardin' },
                { label: 'Final Approved By', name: 'Arlanda Syofyan' },
                { label: 'Received By', name: 'Logistik' }
            ];

            // Fungsi Ambil Data Saat Ini 
            function getCurrentSignatureData() {
                const data = [];
                document.querySelectorAll('.signature-block').forEach(block => {
                    data.push({
                        label: block.querySelector('.signature-label').value,
                        name: block.querySelector('input[placeholder="Nama"]').value
                    });
                });
                return data;
            }

            // Fungsi Render ke HTML
            function renderSignatures(data) {
                signatureGrid.innerHTML = '';
                data.forEach(sig => {
                    const block = document.createElement('div');
                    block.className = 'signature-block';
                    block.innerHTML = `
                        <input type="text" class="signature-label" value="${sig.label || 'Mengetahui'}" />
                        <input type="text" placeholder="Nama" value="${sig.name || ''}" />
                    `;
                    signatureGrid.appendChild(block);
                });
            }

            // Event Listener Dropdown Jumlah
            signerCountSelect.addEventListener('change', function() {
                const newCount = parseInt(this.value, 10);
                
                // Jika tipe IR DAN user memilih 4, paksa reset ke Nama Default IR
                if (docType === 'IR' && newCount === 4) {
                    renderSignatures(irDefaults);
                    return; 
                }

                // Logic Smart State (Simpan nama yang sudah diketik)
                let currentData = getCurrentSignatureData();
                if (currentData.length < newCount) {
                    while (currentData.length < newCount) currentData.push({ label: 'Mengetahui', name: '' });
                } else if (currentData.length > newCount) {
                    currentData = currentData.slice(0, newCount);
                }
                renderSignatures(currentData);
            });

            // Inisialisasi Awal
            // Cek apakah ada data signature dari server (saat kembali dari download PDF)
            const serverSignatures = @json($custom_data['signatures'] ?? null);

            if (serverSignatures) {
                // Jika ada data dari server (habis download), pakai data itu
                signerCountSelect.value = serverSignatures.length;
                renderSignatures(serverSignatures);
            } else if (docType === 'IR') {
                // Default Baru IR
                signerCountSelect.value = 4;
                renderSignatures(irDefaults);
            } else {
                // Default Baru POR
                signerCountSelect.value = 3;
                renderSignatures(Array(3).fill({ label: 'Mengetahui', name: '' }));
            }


            // --- BAGIAN 2: LOGIC DOWNLOAD PDF (SANGAT PENTING UNTUK CHECKBOX) ---
            const downloadBtn = document.getElementById('btn-download-pdf');
            if(downloadBtn) {
                downloadBtn.addEventListener('click', function(e) {
                    e.preventDefault(); // Mencegah link langsung jalan
                    
                    // 1. Ambil Data Tanggal & Kota
                    const city = document.getElementById('sign-city').value;
                    const date = document.getElementById('sign-date').value;

                    // 2. Ambil Data Tanda Tangan yang sedang tampil
                    const signatures = getCurrentSignatureData();

                    // 3. [FIX UTAMA] Ambil Status Checkbox (True/False)
                    const checkboxes = {
                        new: document.getElementById('cb-new').checked,
                        existing: document.getElementById('cb-existing').checked,
                        repair: document.getElementById('cb-repair').checked,
                        location: document.getElementById('cb-location').checked
                    };

                    // 4. Gabung ke Payload JSON
                    const payload = { city, date, signatures, checkboxes };
                    
                    // 5. Encode dan Redirect
                    const encodedData = encodeURIComponent(JSON.stringify(payload));
                    
                    // Update URL href dengan data custom
                    const baseUrl = this.href.split('?')[0]; // Bersihkan query lama jika ada
                    // Ambil query params bawaan Laravel (project_code, type, version) dari href asli
                    const urlParams = new URLSearchParams(this.href.split('?')[1]);
                    urlParams.set('custom_data', encodedData);

                    window.location.href = `${baseUrl}?${urlParams.toString()}`;
                });
            }


            // --- BAGIAN 3: LOGIC SIMPAN SPEC & NOTES ---
            const saveBtn = document.getElementById('save-changes-btn');
            const saveStatus = document.getElementById('save-status');

            if (saveBtn) {
                saveBtn.addEventListener('click', function() {
                    const dataToSave = [];
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const saveBtnOriginalHtml = this.innerHTML;
                    
                    document.querySelectorAll('tbody tr').forEach(row => {
                        if (row.classList.contains('kantong-header')) return;
                        const nama = row.querySelector('td:nth-child(2)');
                        const spec = row.querySelector('td[data-field="specification"]');
                        const notes = row.querySelector('td[data-field="notes"]');
                        if (spec && notes && nama) {
                            dataToSave.push({ 
                                nama_item: nama.textContent.trim(), 
                                specification: spec.textContent.trim(), 
                                notes: notes.textContent.trim() 
                            });
                        }
                    });

                    if (dataToSave.length > 0) {
                        this.disabled = true;
                        this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menyimpan...';
                        
                        fetch('{{ route('invoice.update_items', ['project_code' => $project_code]) }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                            body: JSON.stringify(dataToSave)
                        })
                        .then(r => r.json())
                        .then(res => {
                            saveStatus.textContent = res.success ? 'Berhasil disimpan!' : 'Gagal: ' + res.message;
                            saveStatus.className = res.success ? 'badge bg-success me-3' : 'badge bg-danger me-3';
                        })
                        .catch(err => {
                            saveStatus.textContent = 'Error koneksi server.';
                            saveStatus.className = 'text-danger me-3';
                        })
                        .finally(() => {
                            this.disabled = false;
                            this.innerHTML = saveBtnOriginalHtml;
                            setTimeout(() => saveStatus.textContent = '', 3000);
                        });
                    }
                });
            }
        });
    </script>
</body>
</html>