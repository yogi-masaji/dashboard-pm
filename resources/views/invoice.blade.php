<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
            <div class="d-flex justify-content-end">
                <div style="background-color: #f0ec00; border: 2px solid black; padding: 5px; text-align: center;">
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
                    $allItems = $itemEntries->concat($itemExits)->concat($itemAdmins)->concat($itemAssets->flatten());
                    $first_item_of_version = $allItems->first();

                    if ($first_item_of_version) {
                        $submission_date = $first_item_of_version->created_at;
                    }
                    // Jika tidak ada item (aneh), akan pakai tanggal project sbg fallback
                }
            @endphp
            <div style="margin-top: 7px; text-align: right;">
                {{-- [PERBAIKAN] Tampilkan nomor lengkap dengan tanggal & versi yang benar --}}
                {{ $type }}.{{ $submission_date->format('Y.m.d') }}-{{ $project->id_por_ir }}-{{ str_pad($version_to_display, 2, '0', STR_PAD_LEFT) }}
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
            <div class="invoicee">
                <input type="checkbox">
                <label>Location: {{ $project_code }}</label>
            </div>
        </div>

        <div class="invoiceright">
            {{-- [PERBAIKAN] Gunakan tanggal submission yang sudah ditentukan --}}
            <div>Submission Date : {{ $submission_date->format('d/m/Y') }}</div>
            <div>Expected Date {{ $type }} :</div>
            <div>Status : [Priority]</div>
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
                $aggregatedItems = [];

                // Combine all item collections into one.
                // The concat() method merges collections.
                $allItems = $itemEntries->concat($itemExits)->concat($itemAdmins);

                // [MODIFIKASI] Tambahkan itemAssets ke $allItems
                // Pastikan $itemAssets ada dan merupakan collection (dikirim dari controller)
                if (isset($itemAssets) && $itemAssets instanceof \Illuminate\Support\Collection) {
                    // $itemAssets dikirim sebagai collection yang di-groupBy 'nama_kantong'.
                    // Kita perlu flatten() untuk mendapatkan semua itemnya saja.
                    $allItems = $allItems->concat($itemAssets->flatten());
                }

                foreach ($allItems as $item) {
                    $itemName = $item->nama_item;
                    $quantity = $item->quantity;

                    if (isset($aggregatedItems[$itemName])) {
                        // If the item name already exists in our aggregated list, add the quantity.
                        $aggregatedItems[$itemName]['quantity'] += $quantity;
                    } else {
                        // Otherwise, add the new item to our aggregated list.
                        $aggregatedItems[$itemName] = [
                            'nama_item' => $itemName,
                            'quantity' => $quantity,
                            'specification' => '', // Default value, as in original code
                            'unit' => '', // Default value, as in original code
                            'notes' => '', // Default value, as in original code
                        ];
                    }
                }
                $no = 1;
            @endphp

            {{-- Loop through the final aggregated list and display each item --}}
            @foreach ($aggregatedItems as $item)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $item['nama_item'] }}</td>
                    <td>{{ $item['specification'] }}</td>
                    <td>{{ $item['quantity'] }}</td>
                    <td>{{ $item['unit'] }}</td>
                    <td>{{ $item['notes'] }}</td>
                </tr>
            @endforeach
        </tbody>

    </table>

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
        });
    </script>
</body>

</html>
