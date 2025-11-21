<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Project</title>

    <!-- Bootstrap CSS -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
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

        .page-header h1 {
            font-weight: 700;
            color: #2c3e50;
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
            /* TAMBAHAN: agar icon dan text align */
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
            /* Ensure icon is on top */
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
                <h4>Add New Project</h4>
            </div>


            <main>
                <form class="form-card" method="post" action="{{ route('addproject.store') }}">
                    @csrf

                    <!-- Section 1: Project Information -->
                    <h3 class="form-section-header">Project Information Details</h3>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="projectName" class="form-label">Nama Project</label>
                            <div class="input-group-icon">
                                <i class="bi bi-briefcase-fill input-icon"></i>
                                <input id="projectName" class="form-control" type="text" name="project_name"
                                    placeholder="nama project" value="{{ old('project_name') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="projectCode" class="form-label">Kode Lokasi</label>
                            <div class="input-group-icon">
                                <i class="bi bi-hash input-icon"></i>
                                <!-- MODIFIED: Menghapus 'required' dan mengubah placeholder -->
                                <input id="projectCode" class="form-control" type="text" name="project_code"
                                    value="{{ old('project_code') }}" placeholder="Kode Lokasi">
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
                                        {{ old('perusahaan') == 'PT. Centrepark Citra Corpora' ? 'selected' : '' }}>PT.
                                        Centrepark Citra Corpora</option>
                                    <option value="Inovasi Parkir Mandiri"
                                        {{ old('perusahaan') == 'Inovasi Parkir Mandiri' ? 'selected' : '' }}>Inovasi Parkir
                                        Mandiri</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="legal" class="form-label">Legal</label>
                            <div class="input-group-icon">
                                <i class="bi bi-building-fill input-icon"></i>
                                <select id="legal" name="legal" placeholder="Pilih atau buat legal..." required>
                                    <option value="PT. Centrepark Citra Corpora"
                                        {{ old('legal') == 'PT. Centrepark Citra Corpora' ? 'selected' : '' }}>PT.
                                        Centrepark Citra Corpora</option>
                                    <option value="Inovasi Parkir Mandiri"
                                        {{ old('legal') == 'Inovasi Parkir Mandiri' ? 'selected' : '' }}>Inovasi Parkir
                                        Mandiri</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="bidangUsaha" class="form-label">Bidang Usaha</label>
                            <div class="input-group-icon">
                                <i class="bi bi-pie-chart-fill input-icon"></i>
                                <!-- [MODIFIKASI] Mengganti opsi statis dengan perulangan dinamis -->
                                <select id="bidangUsaha" name="bidang_usaha" placeholder="Pilih atau buat bidang usaha..."
                                    required>
                                    @if (isset($bidangUsahaOptions) && $bidangUsahaOptions->count() > 0)
                                        @foreach ($bidangUsahaOptions as $usaha)
                                            <option value="{{ $usaha }}"
                                                {{ old('bidang_usaha', 'Mall') == $usaha ? 'selected' : '' }}>
                                                {{ $usaha }}
                                            </option>
                                        @endforeach
                                    @else
                                        <!-- Fallback jika $bidangUsahaOptions tidak ada -->
                                        <option value="Mall" selected>Mall</option>
                                        <option value="Office">Office</option>
                                        <option value="Pelabuhan">Pelabuhan</option>
                                        <option value="Hotel">Hotel</option>
                                        <option value="Apartemen">Apartemen</option>
                                        <option value="Bandara">Bandara</option>
                                        <option value="Others">Others</option>
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="alamat" class="form-label">Alamat</label>
                        <div class="input-group-icon">
                            <i class="bi bi-geo-alt-fill input-icon" style="top: 1rem; transform: translateY(0);"></i>
                            <textarea id="alamat" class="form-control" name="alamat" rows="3" placeholder="Alamat Project" required>{{ old('alamat') }}</textarea>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="targetLive" class="form-label">Target Live Project</label>
                            <div class="input-group-icon">
                                <i class="bi bi-calendar-check-fill input-icon"></i>
                                <input id="targetLive" class="form-control" type="date" name="targetliveproject"
                                    value="{{ old('targetliveproject') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="sistemOperasional" class="form-label">Sistem Operasional</label>
                            <div class="input-group-icon">
                                <i class="bi bi-gear-fill input-icon"></i>
                                <select id="sistemOperasional" name="sistem_operasional"
                                    placeholder="Pilih atau buat sistem..." required>
                                    <option value="ezitama"
                                        {{ old('sistem_operasional') == 'ezitama' ? 'selected' : '' }}>Ezitama</option>
                                    <option value="parkee" {{ old('sistem_operasional') == 'parkee' ? 'selected' : '' }}>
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
                                        {{ old('cashflow', 'PT. Centrepark Citra Corpora') == 'PT. Centrepark Citra Corpora' ? 'selected' : '' }}>
                                        PT. Centrepark Citra Corpora
                                    </option>
                                    <option value="Inovasi Parkir Mandiri"
                                        {{ old('cashflow') == 'Inovasi Parkir Mandiri' ? 'selected' : '' }}>Inovasi Parkir
                                        Mandiri</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="jenisKerjasama" class="form-label">Jenis Kerjasama</label>
                            <div class="input-group-icon">
                                <i class="bi bi-people-fill input-icon"></i>
                                <input id="jenisKerjasama" class="form-control" type="text" name="jenis_kerjasama"
                                    value="{{ old('jenis_kerjasama') }}" placeholder="Jenis Kerjasama" required>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="statusAsset" class="form-label">Status Asset</label>
                            <div class="input-group-icon">
                                <i class="bi bi-box-seam-fill input-icon"></i>
                                <input id="statusAsset" class="form-control" type="text" name="status_asset"
                                    value="{{ old('status_asset') }}" placeholder="Status Asset" required>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="projectCategory" class="form-label">Project Category</label>
                            <div class="input-group-icon">
                                <i class="bi bi-tags-fill input-icon"></i>
                                <select id="projectCategory" name="project_category" placeholder="Pilih kategori..."
                                    required>
                                    <option value="Silver"
                                        {{ old('project_category', 'Silver') == 'Silver' ? 'selected' : '' }}>Silver
                                    </option>
                                    <option value="Gold" {{ old('project_category') == 'Gold' ? 'selected' : '' }}>Gold
                                    </option>
                                    <option value="Diamond" {{ old('project_category') == 'Diamond' ? 'selected' : '' }}>
                                        Diamond</option>
                                    <option value="Diamond B"
                                        {{ old('project_category') == 'Diamond B' ? 'selected' : '' }}>Diamond B</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="ModelParkir" class="form-label">Model Parkir</label>
                            <div class="input-group-icon">
                                <i class="bi bi-tags-fill input-icon"></i>
                                <select class="form-select" id="ModelParkir" name="model_parkir" required>
                                    <option value="Semi Manless"
                                        {{ old('model_parkir', 'Semi Manless') == 'Semi Manless' ? 'selected' : '' }}>Semi
                                        Manless</option>
                                    <option value="Self Cashier"
                                        {{ old('model_parkir') == 'Self Cashier' ? 'selected' : '' }}>Self Cashier</option>
                                    <option value="TITO" {{ old('model_parkir') == 'TITO' ? 'selected' : '' }}>TITO
                                    </option>
                                    <option value="TOLL" {{ old('model_parkir') == 'TOLL' ? 'selected' : '' }}>TOLL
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
                                    value="{{ old('pic') }}" placeholder="PIC" required>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="picOps" class="form-label">PIC Ops</label>
                            <div class="input-group-icon">
                                <i class="bi bi-person-fill input-icon"></i>
                                <input id="picOps" class="form-control" type="text" name="pic_ops"
                                    value="{{ old('pic_ops') }}" placeholder="PIC Ops" required>
                            </div>
                        </div>

                        <!-- ================== PERUBAHAN DI SINI ================== -->
                        <div class="col-md-4 form-group">
                            @php
                                // Cek divisi user yang sedang login untuk menentukan LABEL
                                $isInfra = auth()->user()->division === 'Infrastructure';
                                $labelPIC = $isInfra ? 'PIC INFRA (Max. 1 Orang)' : 'PIC IT (Max. 1 Orang)';
                            @endphp

                            {{-- Label berubah dinamis --}}
                            <label for="picIT" class="form-label">{{ $labelPIC }}</label>

                            <div class="input-group-icon">
                                <i class="bi bi-person-fill input-icon"></i>

                                {{-- Name tetap 'pic_it[]' karena controller mengharapkan itu --}}
                                <select id="picIT" name="pic_it[]" class="form-select">
                                    <option value="">Pilih PIC...</option>
                                    @if (isset($users))
                                        @foreach ($users as $user)
                                            {{-- Auto-select user yang sedang login --}}
                                            <option value="{{ $user->id }}"
                                                {{ auth()->id() == $user->id ? 'selected' : '' }}>
                                                {{ $user->name }} - ({{ $user->role }} - {{ $user->division }})
                                            </option>
                                        @endforeach
                                    @endif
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
                                @if (isset($users))
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}"
                                            {{ is_array(old('helpers')) && in_array($user->id, old('helpers')) ? 'selected' : '' }}>
                                            {{ $user->name }} - ({{ $user->role }})
                                        </option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="notes" class="form-label">Notes</label>
                                <div class="input-group-icon" style="position: relative;">
                                    <i class="bi bi-journal-text input-icon"
                                        style="position: absolute; left: 10px; top: 20px; font-size: 1.2rem;"></i>

                                    <textarea id="notes" class="form-control ps-5" name="notes" rows="8"
                                        style="height: 200px; font-size: 1rem; resize: vertical;" placeholder="Notes">{{ old('notes') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="technology" class="form-label">Technology</label>
                                <div class="input-group-icon" style="position: relative;">
                                    <i class="bi bi-journal-text input-icon"
                                        style="position: absolute; left: 10px; top: 20px; font-size: 1.2rem;"></i>

                                    <textarea id="technology" class="form-control ps-5" name="technology" rows="8"
                                        style="height: 200px; font-size: 1rem; resize: vertical;" placeholder="Technology">{{ old('technology') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>



                    <!-- Submit Button -->
                    <div class="d-flex justify-content-end mt-4">
                        <button class="btn btn-primary submit-button" type="submit">
                            <i class="bi bi-plus-circle-fill me-2"></i>Create Project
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
        // Initialize TomSelect on the desired elements
        document.addEventListener('DOMContentLoaded', function() {
            // Creatable Selects
            new TomSelect('#perusahaan', {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
            new TomSelect('#legal', {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
            new TomSelect('#sistemOperasional', {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
            // [MODIFIKASI] Inisialisasi TomSelect untuk bidangUsaha
            new TomSelect('#bidangUsaha', {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });

            // Standard Selects with search
            new TomSelect('#cashflow', {
                create: true,
                sortField: {
                    field: "text",
                    direction: "asc"
                }
            });
            new TomSelect('#projectCategory', {});
            new TomSelect('#ModelParkir', {}); // Tambahkan ini

            // ================== PERBAIKAN DI SINI ==================
            // Pindahkan inisialisasi #picIT ke TomSelect agar konsisten
            new TomSelect('#picIT', {
                maxItems: 1, // Sama dengan 'maximumSelectionLength: 1' di Select2
                placeholder: 'Pilih maksimal 1 PIC IT'
                // TomSelect tidak memiliki 'allowClear' bawaan, tapi placeholder
                // dan 'maxItems: 1' sudah cukup jelas.
            });
            // ================ AKHIR PERBAIKAN ================
        });

        // BARU: Inisialisasi Select2 untuk Helper
        $(document).ready(function() {
            $('#helpers').select2({
                theme: "bootstrap-5",
                placeholder: 'Pilih maksimal 3 helper',
                maximumSelectionLength: 3,
                allowClear: true
            });

            // ================== HAPUS BLOK INI ==================
            // Blok JavaScript untuk #picIT dihapus dari sini karena sudah dipindah ke TomSelect
            // $('#picIT').select2({
            //     theme: "bootstrap-5",
            //     placeholder: 'Pilih maksimal 1 PIC IT',
            //     maximumSelectionLength: 1, // Batas maksimal 1
            //     allowClear: true
            // });
            // ================ AKHIR PENGHAPUSAN ================
        });
    </script>
</body>
