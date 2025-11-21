<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Tom Select CSS for creatable dropdowns -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.css" rel="stylesheet">

    <!-- BARU: Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f4f7f9;
            font-family: 'Inter', sans-serif;
            color: #333;
        }

        .form-card {
            background-color: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            padding: 2rem;
        }

        .form-section-header {
            font-weight: 600;
            font-size: 1.1rem;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #eef2f5;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            color: #4a5568;
        }

        .input-group-icon {
            position: relative;
        }

        .input-group-icon .form-control,
        .input-group-icon .form-select,
        .input-group-icon .ts-control {
            /* Style for Tom-Select */
            padding-left: 2.5rem;
            border-radius: 8px;
            border-color: #d1d9e2;
            height: 44px;
        }

        /* BARU: Penyesuaian untuk Select2 */
        .input-group-icon .select2-container--bootstrap-5 .select2-selection {
            padding-left: 2.2rem;
            min-height: 44px;
            border-radius: 8px;
            border-color: #d1d9e2;
            padding-top: 5px;
        }

        .input-group-icon .select2-container--bootstrap-5.select2-container--focus .select2-selection,
        .input-group-icon .select2-container--bootstrap-5.select2-container--open .select2-selection {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        .input-group-icon .input-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            pointer-events: none;
            z-index: 3;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            border-color: #d1d9e2;
            height: 44px;
            box-shadow: none !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        /* Tom-Select focus style */
        .ts-control.focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        textarea.form-control {
            height: auto;
            padding-top: 0.75rem;
        }

        .submit-button {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 2rem;
            transition: all 0.3s ease;
        }

        .submit-button:hover {
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    {{-- Blade layout extension --}}
    @extends('Layouts.app')
    @section('content')
        <div class="container-custom">
            <div class="homeheader mb-4">
                <h4>Edit Project</h4>
            </div>

            <main>
                <form class="form-card" method="post" action="{{ route('projects.update', $project->project_code) }}">
                    @csrf
                    @method('PUT')

                    <!-- NEW: Error and Session Message Display -->
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4" role="alert">
                            <h5 class="alert-heading">Gagal Menyimpan!</h5>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger mb-4" role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                    <!-- END: Error Display -->

                    <!-- Section 1: Project Information -->
                    <h3 class="form-section-header">Project Information Details</h3>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="projectName" class="form-label">Nama Project</label>
                            <div class="input-group-icon">
                                <i class="bi bi-briefcase-fill input-icon"></i>
                                <input id="projectName" class="form-control" type="text" name="project_name"
                                    placeholder="nama project" value="{{ old('project_name', $project->project_name) }}"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="projectCode" class="form-label">Project Code</label>
                            <div class="input-group-icon">
                                <i class="bi bi-hash input-icon"></i>
                                <input id="projectCode" class="form-control" type="text" name="project_code"
                                    placeholder="Project code" value="{{ old('project_code', $project->project_code) }}"
                                    required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="perusahaan" class="form-label">Brand</label>
                            <div class="input-group-icon">
                                <i class="bi bi-building-fill input-icon"></i>
                                <select id="perusahaan" name="perusahaan" placeholder="Pilih atau buat brand..." required>
                                    <option value="PT. Centrepark Citra Corpora"
                                        {{ old('perusahaan', $project->perusahaan) == 'PT. Centrepark Citra Corpora' ? 'selected' : '' }}>
                                        PT. Centrepark Citra Corpora</option>
                                    <option value="Inovasi Parkir Mandiri"
                                        {{ old('perusahaan', $project->perusahaan) == 'Inovasi Parkir Mandiri' ? 'selected' : '' }}>
                                        Inovasi Parkir Mandiri</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="legal" class="form-label">Legal</label>
                            <div class="input-group-icon">
                                <i class="bi bi-building-fill input-icon"></i>
                                <select id="legal" name="legal" placeholder="Pilih atau buat legal..." required>
                                    <option value="PT. Centrepark Citra Corpora"
                                        {{ old('legal', $project->legal) == 'PT. Centrepark Citra Corpora' ? 'selected' : '' }}>
                                        PT. Centrepark Citra Corpora</option>
                                    <option value="Inovasi Parkir Mandiri"
                                        {{ old('legal', $project->legal) == 'Inovasi Parkir Mandiri' ? 'selected' : '' }}>
                                        Inovasi Parkir Mandiri</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="bidangUsaha" class="form-label">Bidang Usaha</label>
                            <div class="input-group-icon">
                                <i class="bi bi-pie-chart-fill input-icon"></i>
                                <select id="bidangUsaha" name="bidang_usaha" required>
                                    <option value="Mall"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Mall' ? 'selected' : '' }}>Mall
                                    </option>
                                    <option value="Office"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Office' ? 'selected' : '' }}>
                                        Office</option>
                                    <option value="Pelabuhan"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Pelabuhan' ? 'selected' : '' }}>
                                        Pelabuhan</option>
                                    <option value="Hotel"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Hotel' ? 'selected' : '' }}>
                                        Hotel</option>
                                    <option value="Apartemen"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Apartemen' ? 'selected' : '' }}>
                                        Apartemen</option>
                                    <option value="Bandara"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Bandara' ? 'selected' : '' }}>
                                        Bandara</option>
                                    <option value="Others"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Others' ? 'selected' : '' }}>
                                        Others</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat</label>
                        <div class="input-group-icon">
                            <i class="bi bi-geo-alt-fill input-icon" style="top: 1rem; transform: translateY(0);"></i>
                            <textarea id="alamat" class="form-control" name="alamat" rows="3" placeholder="Alamat Project" required>{{ old('alamat', $project->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="targetLive" class="form-label">Target Live Project</label>
                            <div class="input-group-icon">
                                <i class="bi bi-calendar-check-fill input-icon"></i>
                                <input id="targetLive" class="form-control" type="date" name="targetliveproject"
                                    value="{{ old('targetliveproject', $project->target_live_project) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="sistemOperasional" class="form-label">Sistem Operasional</label>
                            <div class="input-group-icon">
                                <i class="bi bi-gear-fill input-icon"></i>
                                <select id="sistemOperasional" name="sistem_operasional"
                                    placeholder="Pilih atau buat sistem..." required>
                                    <option value="ezitama"
                                        {{ old('sistem_operasional', $project->sistem_operasional) == 'ezitama' ? 'selected' : '' }}>
                                        Ezitama</option>
                                    <option value="parkee"
                                        {{ old('sistem_operasional', $project->sistem_operasional) == 'parkee' ? 'selected' : '' }}>
                                        Parkee</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="cashflow" class="form-label">Cashflow</label>
                            <div class="input-group-icon">
                                <i class="bi bi-tags-fill input-icon"></i>
                                <select id="cashflow" name="cashflow" placeholder="Pilih cashflow..." required>
                                    <option value="PT. Centrepark Citra Corpora"
                                        {{ old('cashflow', $project->cashflow) == 'PT. Centrepark Citra Corpora' ? 'selected' : '' }}>
                                        PT. Centrepark Citra Corpora</option>
                                    <option value="Inovasi Parkir Mandiri"
                                        {{ old('cashflow', $project->cashflow) == 'Inovasi Parkir Mandiri' ? 'selected' : '' }}>
                                        Inovasi Parkir Mandiri</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="jenisKerjasama" class="form-label">Jenis Kerjasama</label>
                            <div class="input-group-icon">
                                <i class="bi bi-people-fill input-icon"></i>
                                <input id="jenisKerjasama" class="form-control" type="text" name="jenis_kerjasama"
                                    placeholder="Jenis Kerjasama"
                                    value="{{ old('jenis_kerjasama', $project->jenis_kerjasama) }}" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="statusAsset" class="form-label">Status Asset</label>
                            <div class="input-group-icon">
                                <i class="bi bi-box-seam-fill input-icon"></i>
                                <input id="statusAsset" class="form-control" type="text" name="status_asset"
                                    placeholder="Status Asset" value="{{ old('status_asset', $project->status_asset) }}"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="projectCategory" class="form-label">Project Category</label>
                            <div class="input-group-icon">
                                <i class="bi bi-tags-fill input-icon"></i>
                                <select id="projectCategory" name="project_category" required>
                                    <option value="Silver"
                                        {{ old('project_category', $project->project_category) == 'Silver' ? 'selected' : '' }}>
                                        Silver</option>
                                    <option value="Gold"
                                        {{ old('project_category', $project->project_category) == 'Gold' ? 'selected' : '' }}>
                                        Gold</option>
                                    <option value="Diamond"
                                        {{ old('project_category', $project->project_category) == 'Diamond' ? 'selected' : '' }}>
                                        Diamond</option>
                                    <option value="Diamond B"
                                        {{ old('project_category', $project->project_category) == 'Diamond B' ? 'selected' : '' }}>
                                        Diamond B</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="ModelParkir" class="form-label">Model Parkir</label>
                            <div class="input-group-icon">
                                <i class="bi bi-tags-fill input-icon"></i>
                                <select class="form-select" id="ModelParkir" name="model_parkir" required>
                                    <option value="Semi Manless"
                                        {{ old('model_parkir', $project->model_parkir) == 'Semi Manless' ? 'selected' : '' }}>
                                        Semi Manless</option>
                                    <option value="Self Cashier"
                                        {{ old('model_parkir', $project->model_parkir) == 'Self Cashier' ? 'selected' : '' }}>
                                        Self Cashier</option>
                                    <option value="TITO"
                                        {{ old('model_parkir', $project->model_parkir) == 'TITO' ? 'selected' : '' }}>TITO
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="pic" class="form-label">PIC BD</label>
                            <div class="input-group-icon">
                                <i class="bi bi-person-fill input-icon"></i>
                                <input id="pic" class="form-control" type="text" name="pic"
                                    placeholder="PIC" value="{{ old('pic', $project->pic) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="picOps" class="form-label">PIC Ops</label>
                            <div class="input-group-icon">
                                <i class="bi bi-person-fill input-icon"></i>
                                <input id="picOps" class="form-control" type="text" name="pic_ops"
                                    placeholder="PIC Ops" value="{{ old('pic_ops', $project->pic_ops) }}" required>
                            </div>
                        </div>

                        <!-- ================== PERUBAHAN DI SINI ================== -->
                        <div class="col-md-4 form-group">
                            @php
                                // Cek divisi pembuat project dari database untuk menentukan LABEL
                                // Jika 'Infrastructure', label jadi PIC INFRA. Default: PIC IT.
                                $isInfraProject = ($project->created_by_division ?? '') === 'Infrastructure';
                                $labelPIC = $isInfraProject ? 'PIC INFRA (Max. 1 Orang)' : 'PIC IT (Max. 1 Orang)';
                            @endphp

                            <label for="picIT" class="form-label">{{ $labelPIC }}</label>

                            <div class="input-group-icon">
                                <i class="bi bi-person-fill input-icon"></i>

                                <select id="picIT" name="pic_it[]" class="form-select">
                                    @php
                                        // Pastikan pic_it adalah array
                                        $projectPicIt = (array) ($project->pic_it ?? []);
                                    @endphp

                                    <option value="">Pilih PIC...</option>

                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ in_array($user->id, old('pic_it', $projectPicIt)) ? 'selected' : '' }}>
                                            {{ $user->name }} - ({{ $user->role }} - {{ $user->division }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <!-- ================ AKHIR PERUBAHAN ================ -->

                    </div> <!-- Menutup div class="row" yang sebelumnya menampung PIC -->


                    <!-- BARU: Field untuk Helper (dipindah ke luar row) -->
                    <div class="form-group">
                        <label for="helpers" class="form-label">Helper (Max. 3 Orang)</label>
                        <div class="input-group-icon">
                            <i class="bi bi-people-fill input-icon"></i>
                            <select id="helpers" name="helpers[]" class="form-select" multiple="multiple">
                                {{-- Pastikan variable $users dikirim dari controller --}}
                                @php
                                    // Pastikan helpers adalah array, default ke array kosong jika null atau tidak ada.
                                    // TAMBAHKAN (array) untuk keamanan
                                    $projectHelpers = (array) ($project->helpers ?? []);
                                @endphp
                                @foreach ($users as $user)
                                    {{-- Gunakan old() untuk menjaga state saat validasi gagal, fallback ke data dari database --}}
                                    <option value="{{ $user->id }}"
                                        {{ in_array($user->id, old('helpers', $projectHelpers)) ? 'selected' : '' }}>
                                        {{ $user->name }} - ({{ $user->role }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes" class="form-label">Notes</label>
                                <div class="input-group-icon" style="position: relative; width: 100%;">
                                    <i class="bi bi-journal-text input-icon"
                                        style="position: absolute; left: 10px; top: 20px; font-size: 1.2rem; color: #6c757d;"></i>

                                    <textarea id="notes" class="form-control ps-5" name="notes" rows="8"
                                        style="height: 220px !important; font-size: 1rem; padding-top: 12px; resize: vertical;"
                                        placeholder="Tambahkan catatan untuk proyek ini...">{{ old('notes', $project->notes) }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="technology" class="form-label">Technology</label>
                                <div class="input-group-icon" style="position: relative; width: 100%;">
                                    <i class="bi bi-journal-text input-icon"
                                        style="position: absolute; left: 10px; top: 20px; font-size: 1.2rem; color: #6c757d;"></i>

                                    <textarea id="technology" class="form-control ps-5" name="technology" rows="8"
                                        style="height: 220px !important; font-size: 1rem; padding-top: 12px; resize: vertical;"
                                        placeholder="Tambahkan catatan untuk proyek ini...">{{ old('technology', $project->technology) }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end mt-4">
                        <button class="btn btn-primary submit-button" type="submit">
                            <i class="bi bi-save-fill me-2"></i>Update Project
                        </button>
                    </div>
                </form>
            </main>
        </div>
    @endsection

    <!-- BARU: jQuery (diperlukan untuk Select2) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- Tom Select JS for creatable dropdowns -->
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>

    <!-- BARU: Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Function to initialize TomSelect and set the value
            function initializeTomSelect(elementId, options, value) {
                const select = new TomSelect(elementId, options);
                // Set the initial value from the project data
                if (value) {
                    // If the value doesn't exist as an option, add it
                    if (!select.options[value]) {
                        select.addOption({
                            value: value,
                            text: value
                        });
                    }
                    select.setValue(value);
                }
            }

            const createOptions = {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            };

            // Initialize Creatable Selects
            initializeTomSelect('#perusahaan', createOptions, @json(old('perusahaan', $project->perusahaan)));
            initializeTomSelect('#legal', createOptions, @json(old('legal', $project->legal)));
            initializeTomSelect('#sistemOperasional', createOptions, @json(old('sistem_operasional', $project->sistem_operasional)));
            initializeTomSelect('#bidangUsaha', createOptions, @json(old('bidang_usaha', $project->bidang_usaha)));
            initializeTomSelect('#cashflow', createOptions, @json(old('cashflow', $project->cashflow)));

            // Initialize Standard Selects with search
            new TomSelect('#projectCategory', {});
            new TomSelect('#ModelParkir', {});
        });

        // BARU: Inisialisasi Select2 untuk Helper
        $(document).ready(function() {
            $('#helpers').select2({
                theme: "bootstrap-5",
                placeholder: 'Pilih maksimal 3 helper',
                maximumSelectionLength: 3,
                allowClear: true
            });

            // ================== TAMBAHKAN JS UNTUK PIC IT ==================
            $('#picIT').select2({
                theme: "bootstrap-5",
                placeholder: 'Pilih maksimal 1 PIC',
                maximumSelectionLength: 1, // Batas maksimal 1
                allowClear: true
            });
            // ================ AKHIR TAMBAHAN JS ================
        });
    </script>
</body>
