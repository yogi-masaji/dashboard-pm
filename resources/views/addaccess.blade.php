<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Access Quantity</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    @extends('Layouts.app')

    @section('content')
        <div class="homeheader">
            <h5 class="bolder">Jumlah Akses PM & PK untuk Proyek: {{ $project->project_name }}</h5>
        </div>

        <main>
            <form class="itemform" method="post"
                action="{{ route('project.storeaccess', ['project_code' => $project->project_code]) }}">
                @csrf
                <div class="topproject">
                    <p class="title-project">Project Code : {{ $project->project_code }}</p>
                </div>

                <div class="container-fluid mt-4">
                    <div class="row g-4">
                        <!-- Pintu Masuk (PM) -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header fw-bold text-primary">
                                    Access PM (Pintu Masuk)
                                </div>
                                <div class="card-body" id="pm-container">
                                    <!-- Initial Row -->
                                    <div class="row g-2 mb-2 align-items-center">
                                        <div class="col">
                                            <select class="form-select" name="pm_vehicle_type[]">
                                                <option value="Mobil" selected>Mobil</option>
                                                <option value="Motor">Motor</option>
                                                <option value="Loading">Loading</option>
                                                <option value="MIX">MIX</option>
                                                <option value="Fastlane">Fastlane</option>
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <input type="number" class="form-control" name="pm_quantity[]" value="1"
                                                min="1" required>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="removeRow(this)"><i class="bi bi-trash3"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0">
                                    <button type="button" class="btn btn-primary w-100" onclick="addRow('pm')">
                                        <i class="bi bi-plus-circle me-2"></i>Tambah Jenis Kendaraan
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Pintu Keluar (PK) -->
                        <div class="col-md-6">
                            <div class="card h-100">
                                <div class="card-header fw-bold text-danger">
                                    Access PK (Pintu Keluar)
                                </div>
                                <div class="card-body" id="pk-container">
                                    <!-- Initial Row -->
                                    <div class="row g-2 mb-2 align-items-center">
                                        <div class="col">
                                            <select class="form-select" name="pk_vehicle_type[]">
                                                <option value="Mobil" selected>Mobil</option>
                                                <option value="Motor">Motor</option>
                                                <option value="Loading">Loading</option>
                                                <option value="MIX">MIX</option>
                                                <option value="Fastlane">Fastlane</option>
                                            </select>
                                        </div>
                                        <div class="col-3">
                                            <input type="number" class="form-control" name="pk_quantity[]" value="1"
                                                min="1" required>
                                        </div>
                                        <div class="col-auto">
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="removeRow(this)"><i class="bi bi-trash3"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0">
                                    <button type="button" class="btn btn-danger w-100" onclick="addRow('pk')">
                                        <i class="bi bi-plus-circle me-2"></i>Tambah Jenis Kendaraan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4 me-4">
                    <button type="submit" class="submitbutton btn my-3">Submit <i
                            class="bi bi-arrow-right-circle-fill ms-2"></i></button>
                </div>
            </form>
        </main>

        <script>
            function addRow(type) {
                const container = document.getElementById(`${type}-container`);
                const newRow = document.createElement('div');
                newRow.className = 'row g-2 mb-2 align-items-center';

                let options = `
                    <option value="Mobil" selected>Mobil</option>
                                                <option value="Motor">Motor</option>
                                                <option value="Loading">Loading</option>
                                                <option value="MIX">MIX</option>
                                                <option value="Fastlane">Fastlane</option>
                `;


                newRow.innerHTML = `
                    <div class="col">
                        <select class="form-select" name="${type}_vehicle_type[]">
                            ${options}
                        </select>
                    </div>
                    <div class="col-3">
                        <input type="number" class="form-control" name="${type}_quantity[]" value="1" min="1" required>
                    </div>
                    <div class="col-auto">
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeRow(this)"><i class="bi bi-trash3"></i></button>
                    </div>
                `;
                container.appendChild(newRow);
            }

            function removeRow(button) {
                const row = button.closest('.row');
                // Prevent removing the last row
                if (row.parentElement.childElementCount > 1) {
                    row.remove();
                } else {
                    alert('Minimal harus ada satu baris.');
                }
            }
        </script>
    @endsection
</body>

</html>
