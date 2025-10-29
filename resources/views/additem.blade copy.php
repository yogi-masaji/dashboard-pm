<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item Project</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        xintegrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
{{-- Style untuk memastikan accordion yang 'show' terlihat --}}
<style>
    .accordion-item .accordion-collapse.collapse.show {
        visibility: visible;
    }
</style>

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

            <div class="item-form-content">
                <div class="itemkantongform">
                    {{-- Menggunakan Bootstrap Accordion --}}
                    <div class="accordion" id="itemAccordion">

                        <!-- MODIFIED: Conditionally render ENTRY section -->
                        @if ($total_pm > 0)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingEntry">
                                <button class="accordion-button text-primary fw-bold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseEntry" aria-expanded="true"
                                    aria-controls="collapseEntry">
                                    ENTRY CONTROL SYSTEM & HARDWARE
                                </button>
                            </h2>
                            {{-- Tambahkan class 'show' agar terbuka secara default --}}
                            <div id="collapseEntry" class="accordion-collapse collapse show"
                                aria-labelledby="headingEntry" data-bs-parent="#itemAccordion">
                                <div class="accordion-body">
                                    {{-- Konten Asli Entry --}}
                                    <div id="entry-items-container">
                                        @php $noEntry = 1; @endphp
                                        @foreach ($entryItems as $item)
                                        <div class="row align-items-center g-2 mb-2">
                                            <div class="col-auto"><button type="button"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="this.closest('.row').remove()"><i
                                                        class="bi bi-trash3"></i></button></div>
                                            <div class="col-auto"><span
                                                    class="fw-semibold">{{ $noEntry++ }}.</span>
                                            </div>
                                            <div class="col">
                                                <input type="text" class="form-control form-control-sm"
                                                    name="nama_item_entry[]" value="{{ $item }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control form-control-sm"
                                                    name="quantity_entry[]" min="1"
                                                    value="{{ $total_pm }}" required>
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
                                        data-container="entry-items-container" data-type="entry"
                                        data-default-quantity="{{ $total_pm }}">+ New Item</button>
                                    {{-- Akhir Konten Asli Entry --}}
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- MODIFIED: Conditionally render EXIT section -->
                        @if ($total_pk > 0)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingExit">
                                <button class="accordion-button collapsed fw-bold text-danger" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseExit" aria-expanded="false"
                                    aria-controls="collapseExit">
                                    EXIT CONTROL SYSTEM & HARDWARE
                                </button>
                            </h2>
                            <div id="collapseExit" class="accordion-collapse collapse" aria-labelledby="headingExit"
                                data-bs-parent="#itemAccordion">
                                <div class="accordion-body">
                                    {{-- Konten Asli Exit --}}
                                    <div id="exit-items-container">
                                        @php $noExit = 1; @endphp
                                        @foreach ($exitItems as $item)
                                        <div class="row align-items-center g-2 mb-2">
                                            <div class="col-auto"><button type="button"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="this.closest('.row').remove()"><i
                                                        class="bi bi-trash3"></i></button></div>
                                            <div class="col-auto"><span
                                                    class="fw-semibold">{{ $noExit++ }}.</span>
                                            </div>
                                            <div class="col">
                                                <input type="text" class="form-control form-control-sm"
                                                    name="nama_item_exit[]" value="{{ $item }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control form-control-sm"
                                                    name="quantity_exit[]" min="1"
                                                    value="{{ $total_pk }}" required>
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
                                        class="btn btn-danger btn-sm mt-2 align-self-start itembutton"
                                        data-container="exit-items-container" data-type="exit"
                                        data-default-quantity="{{ $total_pk }}">+ New Item</button>
                                    {{-- Akhir Konten Asli Exit --}}
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- ADMINISTRATION & SERVER (Not repeated) -->
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="headingAdmin">
                                <button class="accordion-button collapsed text-warning fw-bold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseAdmin" aria-expanded="false"
                                    aria-controls="collapseAdmin">
                                    ADMINISTRATION & SERVER
                                </button>
                            </h2>
                            <div id="collapseAdmin" class="accordion-collapse collapse"
                                aria-labelledby="headingAdmin" data-bs-parent="#itemAccordion">
                                <div class="accordion-body">
                                    {{-- Konten Asli Admin --}}
                                    <div id="admin-items-container">
                                        @php $noAdmin = 1; @endphp
                                        @foreach ($adminItems as $item)
                                        <div class="row align-items-center g-2 mb-2">
                                            <div class="col-auto"><button type="button"
                                                    class="btn btn-outline-danger btn-sm"
                                                    onclick="this.closest('.row').remove()"><i
                                                        class="bi bi-trash3"></i></button></div>
                                            <div class="col-auto"><span
                                                    class="fw-semibold">{{ $noAdmin++ }}.</span>
                                            </div>
                                            <div class="col">
                                                <input type="text" class="form-control form-control-sm"
                                                    name="nama_item_admin[]" value="{{ $item }}"
                                                    required>
                                            </div>
                                            <div class="col-md-2">
                                                <input type="number" class="form-control form-control-sm"
                                                    name="quantity_admin[]" min="1" value="1"
                                                    required>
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
                                    <button type="button"
                                        class="btn btn-secondary btn-sm mt-2 align-self-start itembutton"
                                        data-container="admin-items-container" data-type="admin"
                                        data-default-quantity="1">+
                                        New Item</button>
                                    {{-- Akhir Konten Asli Admin --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>

            <button type="submit" class="submitbutton btn my-3" style="margin-left: 10px;">Submit</button>
        </form>
    </main>
    @endsection

    {{-- Menambahkan Bootstrap JS Bundle (diperlukan untuk Accordion) --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        xintegrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function renumberRows(container) {
                if (!container) return; // Tambahkan penjagaan jika container tidak ditemukan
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

            // Lakukan penomoran ulang saat halaman pertama kali dimuat
            // untuk memastikan nomor yang ada dari database sudah benar
            renumberRows(document.getElementById('entry-items-container'));
            renumberRows(document.getElementById('exit-items-container'));
            renumberRows(document.getElementById('admin-items-container'));
        });
    </script>
</body>