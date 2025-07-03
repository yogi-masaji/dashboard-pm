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
            <h5 class="bolder">Item Project Data (Model: {{ $project->model_parkir }})</h5>
        </div>

        <main>
            <form class="itemform" method="post"
                action="{{ route('additem.store', ['project_code' => $project->project_code]) }}">
                @csrf
                <div class="topproject">
                    <p class="title-project">Project Code : {{ $project->project_code }}</p>
                    <input type="hidden" name="project_code" value="{{ $project->project_code }}">
                </div>

                {{-- [MODIFIED] Simplified item form, no longer looping through kantong --}}
                <div class="item-form-content">
                    <div class="itemkantongform">
                        <div class="kantong-item mt-2">
                            <div class="d-flex flex-column gap-3">
                                <div class="row g-3">
                                    <!-- ENTRY CONTROL SYSTEM & HARDWARE -->
                                    <div class="col-md-6">
                                        <div class="entry-access card p-3 flex-fill h-100">
                                            <label class="fw-bold mb-3">ENTRY CONTROL SYSTEM & HARDWARE</label>
                                            <div id="entry-items-container">
                                                @php $noEntry = 1; @endphp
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
                                                                name="nama_item_entry[]" value="{{ $item }}"
                                                                required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            {{-- Quantity is fixed to 1 and   --}}
                                                            <input type="number" class="form-control form-control-sm"
                                                                name="quantity_entry[]" min="1" value="1"
                                                                required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select class="form-select form-select-sm"
                                                                name="jenis_permintaan_entry[]">
                                                                <option value="IR">IR</option>
                                                                <option value="POR">POR</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button"
                                                class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                                data-container="entry-items-container" data-name="nama_item_entry[]"
                                                data-quantity-name="quantity_entry[]"
                                                data-jenis-permintaan-name="jenis_permintaan_entry[]">+
                                                New
                                                Item</button>
                                        </div>
                                    </div>

                                    <!-- EXIT CONTROL SYSTEM & HARDWARE -->
                                    <div class="col-md-6">
                                        <div class="exit-access card p-3 flex-fill h-100">
                                            <label class="fw-bold mb-3">EXIT CONTROL SYSTEM & HARDWARE</label>
                                            <div id="exit-items-container">
                                                @php $noExit = 1; @endphp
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
                                                                name="nama_item_exit[]" value="{{ $item }}"
                                                                required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            {{-- Quantity is fixed to 1 and   --}}
                                                            <input type="number" class="form-control form-control-sm"
                                                                name="quantity_exit[]" min="1" value="1"
                                                                required>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <select class="form-select form-select-sm"
                                                                name="jenis_permintaan_exit[]">
                                                                <option value="IR">IR</option>
                                                                <option value="POR">POR</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                            <button type="button"
                                                class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                                data-container="exit-items-container" data-name="nama_item_exit[]"
                                                data-quantity-name="quantity_exit[]"
                                                data-jenis-permintaan-name="jenis_permintaan_exit[]">+
                                                New
                                                Item</button>
                                        </div>
                                    </div>
                                </div>

                                <!-- ADMINISTRATION & SERVER -->
                                <div id="admin" class="admin card p-3 flex-fill">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <label class="fw-bold">ADMINISTRATION & SERVER</label>
                                    </div>
                                    <div id="admin-items-container">
                                        @php $noAdmin = 1; @endphp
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
                                                        name="nama_item_admin[]" value="{{ $item }}" required>
                                                </div>
                                                <div class="col-md-2">
                                                    {{-- Quantity is fixed to 1 and   --}}
                                                    <input type="number" class="form-control form-control-sm"
                                                        name="quantity_admin[]" min="1" value="1" required>
                                                </div>
                                                <div class="col-md-2">
                                                    <select class="form-select form-select-sm"
                                                        name="jenis_permintaan_admin[]">
                                                        <option value="IR">IR</option>
                                                        <option value="POR">POR</option>
                                                    </select>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-primary btn-sm mt-2 align-self-start itembutton"
                                        data-container="admin-items-container" data-name="nama_item_admin[]"
                                        data-quantity-name="quantity_admin[]"
                                        data-jenis-permintaan-name="jenis_permintaan_admin[]">+
                                        New
                                        Item</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <br>

                <!-- Bagian Rambu Dihapus -->

                <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">Submit</button>
            </form>
        </main>
    @endsection

    <script>
        // [MODIFIED] Updated javascript to work with the new simplified form structure
        document.addEventListener('DOMContentLoaded', function() {
            // Function to re-number rows in a container
            function renumberRows(container) {
                const rows = container.querySelectorAll('.row.align-items-center');
                rows.forEach((row, index) => {
                    const numberSpan = row.querySelector('.fw-semibold');
                    if (numberSpan) {
                        numberSpan.textContent = `${index + 1}.`;
                    }
                });
            }

            // Event delegation for adding new items
            document.querySelectorAll('.itembutton').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const containerId = this.dataset.container;
                    const itemsContainer = document.getElementById(containerId);
                    if (!itemsContainer) {
                        console.error('Container for items not found:', containerId);
                        return;
                    }

                    const newRow = document.createElement('div');
                    newRow.className = 'row align-items-center g-2 mb-2';

                    const nameAttr = this.dataset.name;
                    const quantityNameAttr = this.dataset.quantityName;
                    const jenisPermintaanNameAttr = this.dataset.jenisPermintaanName;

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
                            <input type="number" class="form-control form-control-sm" name="${quantityNameAttr}" min="1" value="1"   required>
                        </div>
                        <div class="col-md-2">
                             <select class="form-select form-select-sm" name="${jenisPermintaanNameAttr}">
                                <option value="IR" selected>IR</option>
                                <option value="POR">POR</option>
                            </select>
                        </div>
                    `;
                    itemsContainer.appendChild(newRow);
                    renumberRows(itemsContainer); // Renumber after adding
                });
            });

            // Event delegation for removing items
            document.body.addEventListener('click', function(e) {
                // Check if the clicked element is a remove button
                const removeButton = e.target.closest('.btn-outline-danger');
                if (removeButton) {
                    const rowToRemove = removeButton.closest('.row');
                    const container = rowToRemove.parentElement;
                    rowToRemove.remove();
                    renumberRows(container); // Renumber after removing
                }
            });
        });
    </script>
</body>

</html>
