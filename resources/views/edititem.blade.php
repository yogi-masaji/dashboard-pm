<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item Project</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    @extends('Layouts.app')

    @section('content')
        <div class="homeheader">
            <h5 class="bolder">Edit Item Project Data</h5>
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
                                                    @php $noEntry = 1; @endphp
                                                    {{-- Loop through existing entry items from the database --}}
                                                    @if (isset($itemEntries[$kantong->nama_kantong]))
                                                        @foreach ($itemEntries[$kantong->nama_kantong] as $item)
                                                            <div class="row align-items-center g-2 mb-2">
                                                                <div class="col-auto"><button type="button"
                                                                        class="btn btn-outline-danger btn-sm"
                                                                        onclick="this.closest('.row').remove()"><i
                                                                            class="bi bi-trash3"></i></button></div>
                                                                <div class="col-auto"><span
                                                                        class="fw-semibold">{{ $noEntry++ }}.</span>
                                                                </div>
                                                                <div class="col"><input type="text"
                                                                        class="form-control form-control-sm"
                                                                        name="nama_item_entry[{{ $loop->parent->index }}][]"
                                                                        value="{{ $item->nama_item }}" required></div>
                                                                <div class="col-md-2"><input type="number"
                                                                        class="form-control form-control-sm"
                                                                        name="quantity_entry[{{ $loop->parent->index }}][]"
                                                                        min="1" value="{{ $item->quantity }}"
                                                                        required></div>
                                                                <div class="col-md-2">
                                                                    <select class="form-select form-select-sm"
                                                                        name="jenis_permintaan_entry[{{ $loop->parent->index }}][]">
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
                                                    @endif
                                                </div>
                                                <button type="button"
                                                    class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                                    data-name="nama_item_entry[{{ $loop->index }}][]"
                                                    data-quantity-name="quantity_entry[{{ $loop->index }}][]"
                                                    data-jenis-permintaan-name="jenis_permintaan_entry[{{ $loop->index }}][]">+
                                                    New
                                                    Item</button>
                                            </div>
                                        </div>

                                        <!-- EXIT CONTROL SYSTEM & HARDWARE -->
                                        <div class="col-md-6">
                                            <div class="exit-access card p-3 flex-fill h-100">
                                                <label class="fw-bold mb-3">EXIT CONTROL SYSTEM & HARDWARE</label>
                                                <div id="exit-items-container-{{ $loop->index }}">
                                                    @php $noExit = 1; @endphp
                                                    {{-- Loop through existing exit items from the database --}}
                                                    @if (isset($itemExits[$kantong->nama_kantong]))
                                                        @foreach ($itemExits[$kantong->nama_kantong] as $item)
                                                            <div class="row align-items-center g-2 mb-2">
                                                                <div class="col-auto"><button type="button"
                                                                        class="btn btn-outline-danger btn-sm"
                                                                        onclick="this.closest('.row').remove()"><i
                                                                            class="bi bi-trash3"></i></button></div>
                                                                <div class="col-auto"><span
                                                                        class="fw-semibold">{{ $noExit++ }}.</span>
                                                                </div>
                                                                <div class="col"><input type="text"
                                                                        class="form-control form-control-sm"
                                                                        name="nama_item_exit[{{ $loop->parent->index }}][]"
                                                                        value="{{ $item->nama_item }}" required></div>
                                                                <div class="col-md-2"><input type="number"
                                                                        class="form-control form-control-sm"
                                                                        name="quantity_exit[{{ $loop->parent->index }}][]"
                                                                        min="1" value="{{ $item->quantity }}"
                                                                        required></div>
                                                                <div class="col-md-2">
                                                                    <select class="form-select form-select-sm"
                                                                        name="jenis_permintaan_exit[{{ $loop->parent->index }}][]">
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
                                                    @endif
                                                </div>
                                                <button type="button"
                                                    class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                                    data-name="nama_item_exit[{{ $loop->index }}][]"
                                                    data-quantity-name="quantity_exit[{{ $loop->index }}][]"
                                                    data-jenis-permintaan-name="jenis_permintaan_exit[{{ $loop->index }}][]">+
                                                    New
                                                    Item</button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ADMINISTRATION & SERVER -->
                                    <div id="admin-{{ $loop->index }}" class="admin card p-3 flex-fill">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <label class="fw-bold">ADMINISTRATION & SERVER</label>
                                        </div>
                                        <div id="admin-items-container-{{ $loop->index }}">
                                            @php $noAdmin = 1; @endphp
                                            {{-- Loop through existing admin items from the database --}}
                                            @if (isset($itemAdmins[$kantong->nama_kantong]))
                                                @foreach ($itemAdmins[$kantong->nama_kantong] as $item)
                                                    <div class="row align-items-center g-2 mb-2">
                                                        <div class="col-auto"><button type="button"
                                                                class="btn btn-outline-danger btn-sm"
                                                                onclick="this.closest('.row').remove()"><i
                                                                    class="bi bi-trash3"></i></button></div>
                                                        <div class="col-auto"><span
                                                                class="fw-semibold">{{ $noAdmin++ }}.</span></div>
                                                        <div class="col"><input type="text"
                                                                class="form-control form-control-sm"
                                                                name="nama_item_admin[{{ $loop->parent->index }}][]"
                                                                value="{{ $item->nama_item }}" required></div>
                                                        <div class="col-md-2"><input type="number"
                                                                class="form-control form-control-sm"
                                                                name="quantity_admin[{{ $loop->parent->index }}][]"
                                                                min="1" value="{{ $item->quantity }}" required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select class="form-select form-select-sm"
                                                                name="jenis_permintaan_admin[{{ $loop->parent->index }}][]">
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
                                            @endif
                                        </div>
                                        <button type="button"
                                            class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                            data-name="nama_item_admin[{{ $loop->index }}][]"
                                            data-quantity-name="quantity_admin[{{ $loop->index }}][]"
                                            data-jenis-permintaan-name="jenis_permintaan_admin[{{ $loop->index }}][]">+
                                            New Item</button>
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
                        {{-- Loop through existing rambu items from the database --}}
                        @foreach ($itemRambus as $item)
                            <div class="row align-items-center g-2 mb-2">
                                <div class="col-auto"><button type="button" class="btn btn-outline-danger btn-sm"
                                        onclick="this.closest('.row').remove()"><i class="bi bi-trash3"></i></button>
                                </div>
                                <div class="col-auto"><span class="fw-semibold">{{ $noRambu++ }}.</span></div>
                                <div class="col"><input type="text" class="form-control form-control-sm"
                                        name="nama_item_rambu[]" value="{{ $item->nama_item }}" required></div>
                                <div class="col-md-2"><input type="number" class="form-control form-control-sm"
                                        name="quantity_rambu[]" min="1" value="{{ $item->quantity }}" required>
                                </div>
                                <div class="col-md-2">
                                    <select class="form-select form-select-sm" name="jenis_permintaan_rambu[]">
                                        <option value="IR" {{ $item->jenis_permintaan == 'IR' ? 'selected' : '' }}>IR
                                        </option>
                                        <option value="POR" {{ $item->jenis_permintaan == 'POR' ? 'selected' : '' }}>
                                            POR</option>
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                        data-name="nama_item_rambu[]" data-quantity-name="quantity_rambu[]"
                        data-jenis-permintaan-name="jenis_permintaan_rambu[]">+ New Item</button>
                </div>
                <br>
                <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">Update Items</button>
            </form>
        </main>


        <script>
            document.addEventListener('DOMContentLoaded', function() {
                document.querySelectorAll('.itembutton').forEach(button => {
                    button.addEventListener('click', function(e) {
                        e.preventDefault();
                        const itemsContainer = this.previousElementSibling;
                        if (!itemsContainer) {
                            console.error('Container for items not found.', this);
                            return;
                        }

                        const newRow = document.createElement('div');
                        newRow.className = 'row align-items-center g-2 mb-2';

                        // Get the last item number and add 1
                        const currentItemCount = itemsContainer.querySelectorAll('.row').length;
                        const newNumber = currentItemCount + 1;

                        // Get input names from the button's data attributes
                        const nameAttr = this.dataset.name;
                        const quantityNameAttr = this.dataset.quantityName;
                        const jenisPermintaanNameAttr = this.dataset.jenisPermintaanName;


                        if (!nameAttr || !quantityNameAttr || !jenisPermintaanNameAttr) {
                            console.error('Data attributes for input names not found.', this);
                            return;
                        }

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
                        <div class="col-md-2">
                             <select class="form-select form-select-sm" name="${jenisPermintaanNameAttr}">
                                <option value="IR">IR</option>
                                <option value="POR">POR</option>
                            </select>
                        </div>
                    `;
                        itemsContainer.appendChild(newRow);
                    });
                });
            });
        </script>
    </body>

    </html>
@endsection
