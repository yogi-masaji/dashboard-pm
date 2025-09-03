@php
$entryItems = [
"Barrier Gate GS001 Including Loop Detector",
"RFID Card Reader Entry",
"Button Manual Entry"
];

$exitItems = [
"Barrier Gate GS001 Including Loop Detector",
"RFID Card Reader Exit",
"Button Manual Exit"
];

$adminItems = [
"PC Server",
"Network Switch 8 Port"
];
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Add Item Project</title>
        <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
                integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
        @extends('Layouts.app')

        @section('content')
        <div class="homeheader">
                <h1 class="bolder">Item Project Data</h1>
        </div>

        <main>

                <form class="itemform" method="post" action="">
                        @csrf
                        <div class="topproject">
                                <p class="title-project">Project Code : {{ $project->project_code }}</p>
                                <input type="hidden" name="project_code" value="{{ $project->project_code }}" readonly>
                        </div>
                        <div class="item-form-content">
                                @foreach ($kantongList as $kantong)
                                <div class="itemkantongform">
                                        <div class="itemheader fw-bold">
                                                <label class="judulkantongitem">Access Requirements {{ $kantong->nama_kantong }}</label>
                                                <input type="hidden" name="nama_kantong[]" value="{{ $kantong->nama_kantong }}">
                                        </div>

                                        <div class="displayaccess">
                                                @if ($accessData->has($kantong->nama_kantong))
                                                @foreach ($accessData[$kantong->nama_kantong] as $access)
                                                <div class="tes">
                                                        Access {{ $access->jenis_kendaraan }}, Entry [{{ $access->entry_access }} Unit]
                                                        Exit
                                                        [{{ $access->exit_access }} Unit]
                                                </div>
                                                @endforeach
                                                @php
                                                $totalQuantityEntry = 0;
                                                $totalQuantityExit = 0;
                                                $noEntry = 1;
                                                $noExit = 1;
                                                $noRambu = 1;
                                                $noAdmin = 1;
                                                @endphp
                                                @foreach ($accessData[$kantong->nama_kantong] as $access)
                                                @php
                                                $totalQuantityEntry += $access->entry_access;
                                                $totalQuantityExit += $access->exit_access;
                                                @endphp
                                                @endforeach
                                                <div class="total">
                                                        Total Quantity (Entry): {{ $totalQuantityEntry }}
                                                        Total Quantity (Exit): {{ $totalQuantityExit }}
                                                </div>
                                                @else
                                                <p>Tidak ada Access Line</p>
                                                @endif
                                        </div>

                                        <div class="kantong-item mt-2">
                                                <div class="d-flex flex-column flex-md-row gap-3">

                                                        <!-- ENTRY CONTROL SYSTEM & HARDWARE -->
                                                        <div class="entry-access card p-3 flex-fill">
                                                                <label class="fw-bold mb-3">ENTRY CONTROL SYSTEM & HARDWARE</label>
                                                                <div id="entry-items-container">
                                                                        <!-- Daftar Item Entry -->
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto">
                                                                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()">
                                                                                                <i class="bi bi-trash3"></i>
                                                                                        </button>
                                                                                </div>
                                                                                <div class="col-auto"><span class="fw-semibold">{{ $noEntry++ }}.</span>
                                                                                </div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="Barrier Gate GS001 Including Loop Detector" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span class="fw-semibold">{{ $noEntry++ }}.</span>
                                                                                </div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="Dispenser Cashless with LCD Monitor" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span class="fw-semibold">{{ $noEntry++ }}.</span>
                                                                                </div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="Cpu Cashless / Industrial Mini PC + PCIO 4 Port" required>
                                                                                </div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="Thermal Printer EP-802 (Include Adaptor + Kabel Data)"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="UPS Manless 1200 va" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="Card Reader MSI Entry + Sam Brizzi (SAM disediakan oleh Smartpay)"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="IP Camera + Tiang PK + Housing for Face" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="IP Camera + Tiang PM + Housing for CCTV hardware Surveillance"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]" value="Booster"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="Speaker + Amply" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="Intercom PA 2 Kit + Adaptor" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]"
                                                                                                value="VLD Loop Detector for Double Loop (Optional Double Loop)"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_entry[{{ $loop->index }}][]" value="Canopy"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_entry[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityEntry }}" required></div>
                                                                        </div>
                                                                </div>
                                                                <button type="button"
                                                                        class="btn btn-primary btn-sm mt-2 align-self-start itembutton">+ New
                                                                        Item</button>
                                                        </div>

                                                        <!-- EXIT CONTROL SYSTEM & HARDWARE -->
                                                        <div class="exit-access card p-3 flex-fill">
                                                                <label class="fw-bold mb-3">EXIT CONTROL SYSTEM & HARDWARE</label>
                                                                <div id="exit-items-container">
                                                                        <!-- Daftar Item Exit -->
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="Barrier Gate GS001 Including Loop Detector" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="Dispenser Cashless with LCD Monitor" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="Cpu Cashless / Industrial Mini PC + PCIO 4 Port" required>
                                                                                </div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="Thermal Printer EP-802 (Include Adaptor + Kabel Data)"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="QR Barcode Scanner Honeywell" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="UPS Manless 1200 va" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="Card Reader STI Out" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="IP Camera + Tiang PK + Housing for Face" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="IP Camera + Tiang PM + Housing for CCTV hardware Surveillance"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="VLD Loop Detector for Double Loop (Optional Double Loop)"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]" value="Booster"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="Speaker + Amply"></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}"></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]"
                                                                                                value="Intercom PA 2 Kit + Adaptor" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_exit[{{ $loop->index }}][]" value="Canopy"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_exit[{{ $loop->index }}][]" min="0"
                                                                                                value="{{ $totalQuantityExit }}" required></div>
                                                                        </div>
                                                                </div>
                                                                <button type="button"
                                                                        class="btn btn-primary btn-sm mt-2 align-self-start itembutton">+ New
                                                                        Item</button>
                                                        </div>

                                                        <!-- ADMINISTRATION & SERVER -->
                                                        <div id="admin" class="admin card p-3 flex-fill">
                                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                                        <label class="fw-bold">ADMINISTRATION & SERVER</label>
                                                                        <button type="button" class="btn btn-outline-danger btn-sm"
                                                                                onclick="remove_admin_item()">Remove Section</button>
                                                                </div>
                                                                <div id="admin-items-container">
                                                                        <!-- Daftar Item Admin -->
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]" value="PC Server"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]" value="PC Admin"
                                                                                                required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="CPU Workstation for Remote Server" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Printer Admin Epson LX - 310" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="QR Barcode Scanner Honeywell" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Card Reader MSI Entry" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="UPS 2000 VA for Server" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="UPS 1200 VA for Admin" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="UPS 1200 VA for PC Remote Server" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="IP Camera Indoor for Hardware Surveillance" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="NVR 9 Channel" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Harddisk 4 TB" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value='LCD TV 32" + Bracket' required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Mouse Wireless for NVR" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Kabel HDMI 15 M" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Keyboard + Mouse Wireless for Remote Server" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Converter HFMI to VGA Male" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Fanvil X1 IP Phone" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                        <div class="row align-items-center g-2 mb-2">
                                                                                <div class="col-auto"><button type="button"
                                                                                                class="btn btn-outline-danger btn-sm"
                                                                                                onclick="this.closest('.row').remove()"><i
                                                                                                        class="bi bi-trash3"></i></button></div>
                                                                                <div class="col-auto"><span
                                                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                                                <div class="col"><input type="text"
                                                                                                class="form-control form-control-sm"
                                                                                                name="nama_item_admin[{{ $loop->index }}][]"
                                                                                                value="Yeaster S20 IP PBX" required></div>
                                                                                <div class="col-md-3"><input type="number"
                                                                                                class="form-control form-control-sm"
                                                                                                name="quantity_admin[{{ $loop->index }}][]" min="0"
                                                                                                value="1" required></div>
                                                                        </div>
                                                                </div>
                                                                <button type="button"
                                                                        class="btn btn-primary btn-sm mt-2 align-self-start itembutton">+ New
                                                                        Item</button>
                                                        </div>

                                                </div>
                                        </div>

                                </div>
                                <br>
                                @endforeach
                        </div>
                        <br>

                        <div class="rambu-access card p-3 flex-fill mt-3">
                                <label class="fw-bold mb-3">Rambu Parkir(*) + Lalu-Lintas + Estetika</label>
                                <div id="rambu-items-container">
                                        <!-- Daftar Item Rambu -->
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU TARIF IN/OUT (60x120) PLAT" required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU PARKIR PLAT (50x70) 1 MUKA + TIANG" required>
                                                </div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU PARKIR PLAT (50x70) 2 MUKA + TIANG" required>
                                                </div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU PARKIR GANTUNG PLAT (160x30) 1 MUKA RANTAI"
                                                                required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU PARKIR GANTUNG PLAT (80x30) 1 MUKA RANTAI"
                                                                required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU PARKIR GANTUNG PLAT (80x30) 2 MUKA RANTAI"
                                                                required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU DISCLAIMER (60x65) PLAT" required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="RAMBU BATAS KETINGGIAN (200x30) PLAT" required>
                                                </div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="SAFETY POLE TAPAK COR" required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="TRAFFIC CONE + STIKER" required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                        <div class="row align-items-center g-2 mb-2">
                                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button></div>
                                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                                <div class="col"><input type="text" class="form-control form-control-sm"
                                                                name="nama_item_rambu[]" value="TALI TAMBANG (1 ROL = 200 Meter)" required></div>
                                                <div class="col-md-3"><input type="number" class="form-control form-control-sm"
                                                                name="quantity_rambu[]" min="0" value="1" required></div>
                                        </div>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm mt-2 align-self-start itembutton">+ New
                                        Item</button>
                        </div>
                        <br>
                        <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">Submit</button>
                </form>
        </main>
        @endsection

        <script>
                document.addEventListener('DOMContentLoaded', function() {
                        document.querySelectorAll('.remove-item').forEach(button => {
                                button.addEventListener('click', function() {
                                        const itemDiv = this.closest('div');
                                        if (itemDiv) {
                                                itemDiv.remove();
                                        }
                                });
                        });

                        document.querySelectorAll('.entry-access .itembutton, .exit-access .itembutton, .admin .itembutton')
                                .forEach(button => {
                                        button.addEventListener('click', function(e) {
                                                e.preventDefault();
                                                const lastItem = this.previousElementSibling;
                                                const newItem = lastItem.cloneNode(true);

                                                newItem.querySelectorAll('input').forEach(input => {
                                                        input.value = '';
                                                });

                                                const removeButton = newItem.querySelector('.remove-item');
                                                removeButton.addEventListener('click', function() {
                                                        this.closest('div').remove();
                                                });

                                                this.parentNode.insertBefore(newItem, this);
                                        });
                                });

                        const rambuButton = document.querySelector('.rambu .itembutton');
                        if (rambuButton) {
                                rambuButton.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        const lastItem = this.previousElementSibling;
                                        const newItem = lastItem.cloneNode(true);

                                        newItem.querySelectorAll('input').forEach(input => {
                                                input.value = '';
                                        });

                                        const removeButton = newItem.querySelector('.remove-item');
                                        removeButton.addEventListener('click', function() {
                                                this.closest('div').remove();
                                        });
                                        f

                                        this.parentNode.insertBefore(newItem, this);
                                });
                        }
                });

                function remove_admin_item() {
                        let form =
                                document.getElementById("admin");
                        form.parentNode.removeChild(admin);
                }
        </script>
</body>

</html>