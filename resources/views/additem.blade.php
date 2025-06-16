@php
    $entryItems = [
        'Barrier Gate GS001 Including Loop Detector',
        'Dispenser Cashless with LCD Monitor',
        'Cpu Cashless / Industrial Mini PC + PCIO 4 Port',
        'Thermal Printer EP-802 (Include Adaptor + Kabel Data)',
        'UPS Manless 1200 va',
        'Card Reader MSI Entry + Sam Brizzi (SAM disediakan oleh Smartpay)',
        'IP Camera + Tiang PK + Housing for Face',
        'IP Camera + Tiang PM + Housing for CCTV hardware Surveillance',
        'Booster',
        'Speaker + Amply',
        'Intercom PA 2 Kit + Adaptor',
        'VLD Loop Detector for Double Loop (Optional Double Loop)',
        'Canopy',
    ];

    $exitItems = [
        'Barrier Gate GS001 Including Loop Detector',
        'Dispenser Cashless with LCD Monitor',
        'Cpu Cashless / Industrial Mini PC + PCIO 4 Port',
        'Thermal Printer EP-802 (Include Adaptor + Kabel Data)',
        'QR Barcode Scanner Honeywell',
        'UPS Manless 1200 va',
        'Card Reader STI Out',
        'IP Camera + Tiang PK + Housing for Face',
        'IP Camera + Tiang PM + Housing for CCTV hardware Surveillance',
        'VLD Loop Detector for Double Loop (Optional Double Loop)',
        'Booster',
        'Speaker + Amply',
        'Intercom PA 2 Kit + Adaptor',
        'Canopy',
    ];

    $adminItems = [
        'PC Server',
        'PC Admin',
        'CPU Workstation for Remote Server',
        'Printer Admin Epson LX - 310',
        'QR Barcode Scanner Honeywell',
        'Card Reader MSI Entry',
        'UPS 2000 VA for Server',
        'UPS 1200 VA for Admin',
        'UPS 1200 VA for PC Remote Server',
        'IP Camera Indoor for Hardware Surveillance',
        'NVR 9 Channel',
        'Harddisk 4 TB',
        'LCD TV 32" + Bracket',
        'Mouse Wireless for NVR',
        'Kabel HDMI 15 M',
        'Keyboard + Mouse Wireless for Remote Server',
        'Converter HFMI to VGA Male',
        'Fanvil X1 IP Phone',
        'Yeaster S20 IP PBX',
    ];

    $rambuItems = [
        'RAMBU TARIF IN/OUT (60x120) PLAT',
        'RAMBU PARKIR PLAT (50x70) 1 MUKA + TIANG',
        'RAMBU PARKIR PLAT (50x70) 2 MUKA + TIANG',
        'RAMBU PARKIR GANTUNG PLAT (160x30) 1 MUKA RANTAI',
        'RAMBU PARKIR GANTUNG PLAT (80x30) 1 MUKA RANTAI',
        'RAMBU PARKIR GANTUNG PLAT (80x30) 2 MUKA RANTAI',
        'RAMBU DISCLAIMER (60x65) PLAT',
        'RAMBU BATAS KETINGGIAN (200x30) PLAT',
        'SAFETY POLE TAPAK COR',
        'TRAFFIC CONE + STIKER',
        'TALI TAMBANG (1 ROL = 200 Meter)',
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
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    @extends('Layouts.app')

    @section('content')
        <div class="homeheader">
            <h5 class="bolder">Item Project Data</h5>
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
                                        // Kalkulasi total kuantitas
                                        $totalQuantityEntry = $accessData[$kantong->nama_kantong]->sum('entry_access');
                                        $totalQuantityExit = $accessData[$kantong->nama_kantong]->sum('exit_access');

                                        // Inisialisasi nomor urut
                                        $noEntry = 1;
                                        $noExit = 1;
                                        $noAdmin = 1;
                                    @endphp
                                    <div class="total">
                                        Total Quantity (Entry): {{ $totalQuantityEntry }}
                                        Total Quantity (Exit): {{ $totalQuantityExit }}
                                    </div>
                                @else
                                    <p>Tidak ada Access Line</p>
                                @endif
                            </div>

                            <div class="kantong-item mt-2">
                                <div class="d-flex flex-column gap-3">
                                    <div class="row g-3">
                                        <!-- ENTRY CONTROL SYSTEM & HARDWARE -->
                                        <div class="col-md-6">
                                            <div class="entry-access card p-3 flex-fill h-100">
                                                <label class="fw-bold mb-3">ENTRY CONTROL SYSTEM & HARDWARE</label>
                                                <div id="entry-items-container-{{ $loop->index }}">
                                                    {{-- Loop melalui array item entri --}}
                                                    @foreach ($entryItems as $item)
                                                        <div class="row align-items-center g-2 mb-2">
                                                            <div class="col-auto"><button type="button"
                                                                    class="btn btn-outline-danger btn-sm"
                                                                    onclick="this.closest('.row').remove()"><i
                                                                        class="bi bi-trash3"></i></button></div>
                                                            <div class="col-auto"><span
                                                                    class="fw-semibold">{{ $noEntry++ }}.</span></div>
                                                            <div class="col">
                                                                <input type="text" class="form-control form-control-sm"
                                                                    name="nama_item_entry[{{ $loop->parent->index }}][]"
                                                                    value="{{ $item }}" required>
                                                            </div>
                                                            <div class="col-md-2">

                                                                <input type="number" class="form-control form-control-sm"
                                                                    name="quantity_entry[{{ $loop->parent->index }}][]"
                                                                    min="1" value="{{ $totalQuantityEntry }}"
                                                                    required>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button"
                                                    class="btn btn-primary btn-sm mt-2 align-self-start itembutton">+ New
                                                    Item</button>
                                            </div>
                                        </div>

                                        <!-- EXIT CONTROL SYSTEM & HARDWARE -->
                                        <div class="col-md-6">
                                            <div class="exit-access card p-3 flex-fill h-100">
                                                <label class="fw-bold mb-3">EXIT CONTROL SYSTEM & HARDWARE</label>
                                                <div id="exit-items-container-{{ $loop->index }}">
                                                    {{-- Loop melalui array item exit --}}
                                                    @foreach ($exitItems as $item)
                                                        <div class="row align-items-center g-2 mb-2">
                                                            <div class="col-auto"><button type="button"
                                                                    class="btn btn-outline-danger btn-sm"
                                                                    onclick="this.closest('.row').remove()"><i
                                                                        class="bi bi-trash3"></i></button></div>
                                                            <div class="col-auto"><span
                                                                    class="fw-semibold">{{ $noExit++ }}.</span></div>
                                                            <div class="col">
                                                                <input type="text" class="form-control form-control-sm"
                                                                    name="nama_item_exit[{{ $loop->parent->index }}][]"
                                                                    value="{{ $item }}" required>
                                                            </div>
                                                            <div class="col-md-2">
                                                                <input type="number" class="form-control form-control-sm"
                                                                    name="quantity_exit[{{ $loop->parent->index }}][]"
                                                                    min="1" value="{{ $totalQuantityExit }}"
                                                                    required>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button"
                                                    class="btn btn-primary btn-sm mt-2 align-self-start itembutton">+ New
                                                    Item</button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ADMINISTRATION & SERVER -->
                                    <div id="admin-{{ $loop->index }}" class="admin card p-3 flex-fill">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <label class="fw-bold">ADMINISTRATION & SERVER</label>
                                            <button type="button" class="btn btn-outline-danger btn-sm"
                                                onclick="this.closest('.admin').remove()">Remove</button>
                                        </div>
                                        <div id="admin-items-container-{{ $loop->index }}">
                                            {{-- Loop melalui array item admin --}}
                                            @foreach ($adminItems as $item)
                                                <div class="row align-items-center g-2 mb-2">
                                                    <div class="col-auto"><button type="button"
                                                            class="btn btn-outline-danger btn-sm"
                                                            onclick="this.closest('.row').remove()"><i
                                                                class="bi bi-trash3"></i></button></div>
                                                    <div class="col-auto"><span
                                                            class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                    <div class="col">
                                                        <input type="text" class="form-control form-control-sm"
                                                            name="nama_item_admin[{{ $loop->parent->index }}][]"
                                                            value="{{ $item }}" required>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input type="number" class="form-control form-control-sm"
                                                            name="quantity_admin[{{ $loop->parent->index }}][]"
                                                            min="1" value="1" required>
                                                    </div>
                                                </div>
                                            @endforeach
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
                        @php $noRambu = 1; @endphp
                        {{-- Loop melalui array item rambu --}}
                        @foreach ($rambuItems as $item)
                            <div class="row align-items-center g-2 mb-2">
                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                        onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button>
                                </div>
                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                <div class="col"><input type="text" class="form-control form-control-sm"
                                        name="nama_item_rambu[]" value="{{ $item }}" required></div>
                                <div class="col-md-2"><input type="number" class="form-control form-control-sm"
                                        name="quantity_rambu[]" min="1" value="1" required></div>
                            </div>
                        @endforeach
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
        // Menunggu hingga seluruh dokumen HTML dimuat sebelum menjalankan JavaScript
        document.addEventListener('DOMContentLoaded', function() {

            // Memberikan event listener ke semua tombol dengan kelas '.itembutton'
            document.querySelectorAll('.itembutton').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault(); // Mencegah perilaku default tombol

                    // Elemen kontainer untuk item adalah elemen persis sebelum tombol ini
                    const itemsContainer = this.previousElementSibling;
                    if (!itemsContainer) {
                        console.error('Container untuk item tidak ditemukan.', this);
                        return;
                    }

                    // Buat elemen baris baru secara langsung, lebih aman daripada cloning
                    const newRow = document.createElement('div');
                    newRow.className = 'row align-items-center g-2 mb-2';

                    // Dapatkan nomor item terakhir dan tambahkan 1
                    const currentItemCount = itemsContainer.querySelectorAll('.row').length;
                    const newNumber = currentItemCount + 1;

                    // Dapatkan nama input array dari item pertama di kontainer
                    const firstInput = itemsContainer.querySelector('input[type="text"]');
                    const nameAttr = firstInput ? firstInput.getAttribute('name') :
                        'new_item[]'; // fallback

                    const firstQuantityInput = itemsContainer.querySelector('input[type="number"]');
                    const quantityNameAttr = firstQuantityInput ? firstQuantityInput.getAttribute(
                        'name') : 'new_quantity[]';


                    newRow.innerHTML = `
                        <div class="col-auto">
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="this.closest('.row').remove()">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                        <div class="col-auto">
                            <span class="fw-semibold">${newNumber}.</span>
                        </div>
                        <div class="col">
                            <input type="text" class="form-control form-control-sm" name="${nameAttr}" value="" required>
                        </div>
                        <div class="col-md-2">
                            <input type="number" class="form-control form-control-sm" name="${quantityNameAttr}" min="1" value="1" required>
                        </div>
                    `;

                    // Tambahkan baris baru ke dalam kontainer
                    itemsContainer.appendChild(newRow);
                });
            });
        });
    </script>
</body>

</html>
