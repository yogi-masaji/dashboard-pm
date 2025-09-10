<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item Project</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    @extends('Layouts.app')

    @section('content')
        <div class="homeheader">
            <h5 class="bolder">Edit Item Project Data (Model: {{ $project->model_parkir }})</h5>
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
                    <div class="itemkantongform">
                        <div class="d-flex flex-column gap-3">
                            <!-- ENTRY CONTROL SYSTEM & HARDWARE -->
                            <div class="entry-access card p-3 flex-fill h-100 mb-3">
                                <label class="fw-bold mb-3 text-primary">ENTRY CONTROL SYSTEM & HARDWARE</label>
                                <div id="entry-items-container">
                                    @php $noEntry = 1; @endphp
                                    {{-- Loop through existing entry items from the database --}}
                                    @foreach ($itemEntries as $item)
                                        <div class="row align-items-center g-2 mb-2">
                                            <div class="col-auto"><button type="button"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="this.closest('.row').remove()"><i
                                                        class="bi bi-trash3"></i></button></div>
                                            <div class="col-auto"><span class="fw-semibold">{{ $noEntry++ }}.</span>
                                            </div>
                                            <div class="col">
                                                <input type="text" class="form-control form-control-sm"
                                                    name="nama_item_entry[]" value="{{ $item->nama_item }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control form-control-sm"
                                                    name="quantity_entry[]" min="1" value="{{ $item->quantity }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2">
                                                <select class="form-select form-select-sm" name="jenis_permintaan_entry[]">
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
                                </div>
                                <button type="button" class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                    data-container="entry-items-container" data-type="entry"
                                    data-default-quantity="{{ $total_pm }}">+ New Item</button>
                            </div>

                            <!-- EXIT CONTROL SYSTEM & HARDWARE -->
                            <div class="exit-access card p-3 flex-fill h-100 mb-3">
                                <label class="fw-bold mb-3 text-danger">EXIT CONTROL SYSTEM & HARDWARE</label>
                                <div id="exit-items-container">
                                    @php $noExit = 1; @endphp
                                    {{-- Loop through existing exit items from the database --}}
                                    @foreach ($itemExits as $item)
                                        <div class="row align-items-center g-2 mb-2">
                                            <div class="col-auto"><button type="button"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="this.closest('.row').remove()"><i
                                                        class="bi bi-trash3"></i></button></div>
                                            <div class="col-auto"><span class="fw-semibold">{{ $noExit++ }}.</span>
                                            </div>
                                            <div class="col">
                                                <input type="text" class="form-control form-control-sm"
                                                    name="nama_item_exit[]" value="{{ $item->nama_item }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control form-control-sm"
                                                    name="quantity_exit[]" min="1" value="{{ $item->quantity }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2">
                                                <select class="form-select form-select-sm" name="jenis_permintaan_exit[]">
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
                                </div>
                                <button type="button" class="btn btn-danger btn-sm mt-2 align-self-start itembutton"
                                    data-container="exit-items-container" data-type="exit"
                                    data-default-quantity="{{ $total_pk }}">+ New Item</button>
                            </div>

                            <!-- ADMINISTRATION & SERVER -->
                            <div id="admin" class="admin card p-3 flex-fill">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <label class="fw-bold">ADMINISTRATION & SERVER</label>
                                </div>
                                <div id="admin-items-container">
                                    @php $noAdmin = 1; @endphp
                                    {{-- Loop through existing admin items from the database --}}
                                    @foreach ($itemAdmins as $item)
                                        <div class="row align-items-center g-2 mb-2">
                                            <div class="col-auto"><button type="button"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="this.closest('.row').remove()"><i
                                                        class="bi bi-trash3"></i></button></div>
                                            <div class="col-auto"><span class="fw-semibold">{{ $noAdmin++ }}.</span>
                                            </div>
                                            <div class="col">
                                                <input type="text" class="form-control form-control-sm"
                                                    name="nama_item_admin[]" value="{{ $item->nama_item }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control form-control-sm"
                                                    name="quantity_admin[]" min="1" value="{{ $item->quantity }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2">
                                                {{-- [FIXED] Corrected the name attribute to be consistent --}}
                                                <select class="form-select form-select-sm"
                                                    name="jenis_permintaan_admin[]">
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
                                </div>
                                <button type="button" class="btn btn-secondary btn-sm mt-2 align-self-start itembutton"
                                    data-container="admin-items-container" data-type="admin" data-default-quantity="1">+
                                    New Item</button>
                            </div>
                        </div>
                    </div>
                </div>
                <br>
                <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">Update Items</button>
            </form>
        </main>
    @endsection

    <script>
        // This script is identical to the one in additem.blade.php for consistency
        document.addEventListener('DOMContentLoaded', function() {
            function renumberRows(container) {
                const rows = container.querySelectorAll('.row.align-items-center');
                rows.forEach((row, index) => {
                    const numberSpan = row.querySelector('.fw-semibold');
                    if (numberSpan) {
                        numberSpan.textContent = `${index + 1}.`;
                    }
                });
            }

            document.querySelectorAll('.itembutton').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const containerId = this.dataset.container;
                    const itemsContainer = document.getElementById(containerId);
                    const itemType = this.dataset.type; // 'entry', 'exit', or 'admin'
                    const defaultQuantity = this.dataset.defaultQuantity; // Get default quantity

                    if (!itemsContainer) return;

                    const newRow = document.createElement('div');
                    newRow.className = 'row align-items-center g-2 mb-2';

                    // Simplified name attributes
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
                            </select>
                        </div>
                    `;
                    itemsContainer.appendChild(newRow);
                    renumberRows(itemsContainer);
                });
            });

            document.body.addEventListener('click', function(e) {
                const removeButton = e.target.closest('.btn-outline-danger');
                if (removeButton) {
                    const rowToRemove = removeButton.closest('.row');
                    const container = rowToRemove.parentElement;
                    rowToRemove.remove();
                    renumberRows(container);
                }
            });
        });
    </script>
</body>
