<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
        .input-group-icon .form-select {
            padding-left: 2.5rem;
        }

        .input-group-icon .input-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            pointer-events: none;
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
                                    readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="perusahaan" class="form-label">Brand</label>
                            <div class="input-group-icon">
                                <i class="bi bi-building-fill input-icon"></i>
                                <input id="perusahaan" class="form-control" type="text" name="perusahaan"
                                    placeholder="Brand" value="{{ old('perusahaan', $project->perusahaan) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="legal" class="form-label">Legal</label>
                            <div class="input-group-icon">
                                <i class="bi bi-building-fill input-icon"></i>
                                <input id="legal" class="form-control" type="text" name="legal" placeholder="Legal"
                                    value="{{ old('legal', $project->legal) }}" required>
                            </div>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="bidangUsaha" class="form-label">Bidang Usaha</label>
                            <div class="input-group-icon">
                                <i class="bi bi-pie-chart-fill input-icon"></i>
                                <select class="form-select" id="bidangUsaha" name="bidang_usaha" required>
                                    <option value="Mall"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Mall' ? 'selected' : '' }}>Mall
                                    </option>
                                    <option value="Office"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Office' ? 'selected' : '' }}>
                                        Office</option>
                                    <option value="Pelabuhan"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Pelabuhan' ? 'selected' : '' }}>
                                        Pelabuhan</option>
                                    <option value="Retail"
                                        {{ old('bidang_usaha', $project->bidang_usaha) == 'Retail' ? 'selected' : '' }}>
                                        Retail</option>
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
                                <input id="sistemOperasional" class="form-control" type="text"
                                    name="sistem_operasional" placeholder="Sistem Operasional"
                                    value="{{ old('sistem_operasional', $project->sistem_operasional) }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="cashflow" class="form-label">Cashflow</label>
                            <div class="input-group-icon">
                                <i class="bi bi-cash-stack input-icon"></i>
                                <input id="cashflow" class="form-control" type="text" name="cashflow"
                                    placeholder="Cashflow" value="{{ old('cashflow', $project->cashflow) }}" required>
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
                        <div class="col-md-6 form-group">
                            <label for="statusAsset" class="form-label">Status Asset</label>
                            <div class="input-group-icon">
                                <i class="bi bi-box-seam-fill input-icon"></i>
                                <input id="statusAsset" class="form-control" type="text" name="status_asset"
                                    placeholder="Status Asset" value="{{ old('status_asset', $project->status_asset) }}"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="projectCategory" class="form-label">Project Category</label>
                            <div class="input-group-icon">
                                <i class="bi bi-tags-fill input-icon"></i>
                                <select class="form-select" id="projectCategory" name="project_category" required>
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
                        <div class="col-md-4 form-group">
                            <label for="picIT" class="form-label">PIC IT</label>
                            <div class="input-group-icon">
                                <i class="bi bi-person-fill input-icon"></i>
                                <input id="picIT" class="form-control" type="text" name="pic_it"
                                    placeholder="PIC IT" value="{{ old('pic_it', $project->pic_it) }}" required>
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
</body>
