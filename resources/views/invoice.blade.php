<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
    <a href="/location/{{ $project->project_name }}" class="btn btn-secondary back">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

    <!-- [MODIFIED] Button Group to Switch Invoice Type -->
    <div class="text-center my-4 invoice-type-buttons">
        <a href="{{ route('invoice', ['project_code' => $project_code, 'type' => 'IR']) }}"
            class="btn {{ $type == 'IR' ? 'btn-primary' : 'btn-outline-primary' }}">
            Internal Request (IR)
        </a>
        <a href="{{ route('invoice', ['project_code' => $project_code, 'type' => 'POR']) }}"
            class="btn {{ $type == 'POR' ? 'btn-primary' : 'btn-outline-primary' }}">
            Purchase Order Request (POR)
        </a>
    </div>


    <div class="invoicetitle d-flex align-items-center">
        <img src="{{ asset('logocpp.jpg') }}" style="width: 150px; height: 70px;" alt="Logo"
            onerror="this.onerror=null;this.src='https://placehold.co/150x70/cccccc/000000?text=Logo';">

        <!-- [MODIFIED] Dynamic Title -->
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
            <!-- [MODIFIED] Dynamic Document Number Prefix -->
            <div style="margin-top: 7px; text-align: right;">{{ $type }}.{{ date('Y.m.d') }}-</div>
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
            <div>Submission Date : {{ date('d/m/Y') }}</div>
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
            @foreach ($kantongs as $kantong)
                @php
                    // Data sudah difilter di controller, jadi kita bisa langsung pakai
                    $Access = $accessData
                        ->where('nama_kantong', $kantong->nama_kantong)
                        ->where('project_code', $project_code);
                    $itemEntry = $itemEntries->where('nama_kantong', $kantong->nama_kantong);
                    $itemExit = $itemExits->where('nama_kantong', $kantong->nama_kantong);
                    $itemAdmin = $itemAdmins->where('nama_kantong', $kantong->nama_kantong);
                    $noEntry = 1;
                    $noExit = 1;
                    $noAdmin = 1;
                @endphp

                @if ($itemEntry->isNotEmpty())
                    <tr>
                        <td></td>
                        <td>Entry </td>
                        <td>{{ $kantong->nama_kantong }}</td>
                        <td></td>
                        <td></td>
                        <td>
                            @forelse ($Access as $access)
                                <div>
                                    Access: {{ $access->jenis_kendaraan }} <br>
                                    Entry: {{ $access->entry_access }} <br>
                                </div>
                                @if (!$loop->last)
                                    <hr
                                        style="margin-top: 0.5rem; margin-bottom: 0.5rem; border-top: 1px solid #dee2e6;">
                                @endif
                            @empty
                                <p class="text-muted">Tidak ada data akses yang tersedia.</p>
                            @endforelse
                        </td>
                    </tr>

                    @foreach ($itemEntry as $entry)
                        <tr>
                            <td>{{ $noEntry++ }}</td>
                            <td>{{ $entry->nama_item }}</td>
                            <td></td>
                            <td>{{ $entry->quantity }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                @endif

                @if ($itemExit->isNotEmpty())
                    <tr>
                        <td colspan="6" style="border: none; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Exit</td>
                        <td>{{ $kantong->nama_kantong }}</td>
                        <td></td>
                        <td></td>
                        <td>
                            @forelse ($Access as $access)
                                <div>
                                    Access: {{ $access->jenis_kendaraan }} <br>
                                    Exit: {{ $access->exit_access }}
                                </div>
                                @if (!$loop->last)
                                    <hr
                                        style="margin-top: 0.5rem; margin-bottom: 0.5rem; border-top: 1px solid #dee2e6;">
                                @endif
                            @empty
                                <p class="text-muted">Tidak ada data akses yang tersedia.</p>
                            @endforelse
                        </td>
                    </tr>

                    @foreach ($itemExit as $exit)
                        <tr>
                            <td>{{ $noExit++ }}</td>
                            <td>{{ $exit->nama_item }}</td>
                            <td></td>
                            <td>{{ $exit->quantity }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                @endif

                @if ($itemAdmin->isNotEmpty())
                    <tr>
                        <td colspan="6" style="border: none; height: 20px;"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>Admin</td>
                        <td>{{ $kantong->nama_kantong }}</td>
                        <td></td>
                        <td></td>
                        <td></td>
                    </tr>

                    @foreach ($itemAdmin as $admin)
                        <tr>
                            <td>{{ $noAdmin++ }}</td>
                            <td>{{ $admin->nama_item }}</td>
                            <td></td>
                            <td>{{ $admin->quantity }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                    @endforeach
                @endif
            @endforeach

            @if ($itemRambus->isNotEmpty())
                <tr>
                    <td colspan="6" style="border: none; height: 20px;"></td>
                </tr>
                <tr>
                    <td></td>
                    <td>Rambu</td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                @php
                    $noRambu = 1;
                @endphp
                @foreach ($itemRambus as $rambu)
                    <tr>
                        <td>{{ $noRambu++ }}</td>
                        <td>{{ $rambu->nama_item }}</td>
                        <td></td>
                        <td>{{ $rambu->quantity }}</td>
                        <td></td>
                        <td></td>
                    </tr>
                @endforeach
            @endif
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
                signatureGrid.innerHTML = '';

                if (count === 1) {
                    signatureGrid.style.justifyContent = 'center';
                } else if (count === 2) {
                    signatureGrid.style.justifyContent = 'space-around';
                } else {
                    signatureGrid.style.justifyContent = 'space-between';
                }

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

            signerCountSelect.addEventListener('change', function() {
                const count = parseInt(this.value, 10);
                generateSignatures(count);
            });

            generateSignatures(parseInt(signerCountSelect.value, 10));
        });
    </script>
</body>

</html>
