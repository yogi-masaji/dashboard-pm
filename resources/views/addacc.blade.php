<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Access Kantong</title>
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

        .container-custom {
            max-width: 900px;
            margin: 2rem auto;
        }

        .page-header h1 {
            font-weight: 700;
            color: #2c3e50;
        }

        .project-code-header {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2c3e50;
            padding: 1.5rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
        }

        .project-code-header span {
            font-family: monospace;
            color: #3b82f6;
            background-color: rgba(59, 130, 246, 0.1);
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
        }

        .kantong-section-card {
            background-color: white;
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
            overflow: hidden;
            /* To contain the header background */
        }

        .kantong-section-header {
            background-color: #f8f9fa;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .kantong-section-header h4 {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            color: #495057;
        }

        .kantong-section-content {
            padding: 1.5rem;
        }

        .access-list-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .access-item-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr auto;
            gap: 1rem;
            align-items: center;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 0.85rem;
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
        }

        .input-wrapper .form-control,
        .input-wrapper .form-select {
            padding-left: 2.5rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        .btn-remove-access {
            background: none;
            border: none;
            color: #9ca3af;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-remove-access:hover {
            color: #ef4444;
            background-color: #fee2e2;
        }

        .btn-add-access {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #e9ecef;
            border: 1px solid #dee2e6;
            color: #495057;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            margin-top: 1rem;
            transition: all 0.2s ease;
        }

        .btn-add-access:hover {
            background-color: #dee2e6;
            color: #2c3e50;
        }

        .submit-button {
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            padding: 0.75rem 2rem;
            transition: all 0.3s ease;
            float: right;
        }

        .submit-button:hover {
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    @extends('Layouts.app')
    @section('content')
        <div class="container-custom">
            <div class="page-header mb-4">
                <h1>Data Access Kantong</h1>
            </div>

            <main>
                <form method="post" action="{{ route('addaccess.store', ['project_code' => $project_code]) }}">
                    @csrf

                    <div class="project-code-header">
                        <i class="bi bi-folder-fill me-2" style="color: #3b82f6;"></i>
                        Project Code: <span>{{ $project_code }}</span>
                        <input type="hidden" name="project_code" value="{{ $project_code }}">
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @foreach ($kantongNames as $index => $nama_kantong)
                        <div class="kantong-section-card">
                            <div class="kantong-section-header">
                                <h4>Kantong Parkir: {{ $nama_kantong }}</h4>
                            </div>
                            <div class="kantong-section-content">
                                <input type="hidden" name="kantong[{{ $index }}][nama]" value="{{ $nama_kantong }}">
                                <div class="access-list-container" data-kantong-index="{{ $index }}">
                                    <!-- Initial Access Item Row -->
                                    <div class="access-item-row">
                                        <div class="input-wrapper">
                                            <i class="bi bi-truck-front-fill input-icon"></i>
                                            <select class="form-select"
                                                name="kantong[{{ $index }}][access][0][jenis]" required>
                                                <option value="Car">Car</option>
                                                <option value="Motorbike">Motorbike</option>
                                                <option value="Loading">Loading</option>
                                                <option value="Fastlane">Fastlane</option>
                                            </select>
                                        </div>
                                        <div class="input-wrapper">
                                            <i class="bi bi-arrow-down-circle-fill input-icon"></i>
                                            <input class="form-control" type="number"
                                                name="kantong[{{ $index }}][access][0][entry]" placeholder="Entry"
                                                min="0" required>
                                        </div>
                                        <div class="input-wrapper">
                                            <i class="bi bi-arrow-up-circle-fill input-icon"></i>
                                            <input class="form-control" type="number"
                                                name="kantong[{{ $index }}][access][0][exit]" placeholder="Exit"
                                                min="0" required>
                                        </div>
                                        <button type="button" class="btn btn-remove-access" title="Remove Access"><i
                                                class="bi bi-x-lg"></i></button>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-add-access"><i class="bi bi-plus-lg"></i> Add
                                    Access</button>
                            </div>
                        </div>
                    @endforeach

                    <button type="submit" class="btn btn-primary submit-button">
                        <i class="bi bi-check-circle-fill me-2"></i>Submit All Data
                    </button>
                </form>
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Event delegation for adding new access rows
                document.addEventListener('click', function(e) {
                    if (e.target && e.target.classList.contains('btn-add-access')) {
                        const sectionContent = e.target.closest('.kantong-section-content');
                        const container = sectionContent.querySelector('.access-list-container');
                        const kantongIndex = container.getAttribute('data-kantong-index');
                        const accessCount = container.children.length; // New index for the access item

                        const newRow = document.createElement('div');
                        newRow.className = 'access-item-row';
                        newRow.innerHTML = `
                        <div class="input-wrapper">
                            <i class="bi bi-truck-front-fill input-icon"></i>
                            <select class="form-select" name="kantong[${kantongIndex}][access][${accessCount}][jenis]" required>
                                <option value="Car">Car</option>
                                <option value="Motorbike">Motorbike</option>
                                <option value="Box Truck">Box Truck</option>
                                <option value="Combo">Combo</option>
                            </select>
                        </div>
                        <div class="input-wrapper">
                            <i class="bi bi-arrow-down-circle-fill input-icon"></i>
                            <input class="form-control" type="number" name="kantong[${kantongIndex}][access][${accessCount}][entry]" placeholder="Entry" min="0" required>
                        </div>
                        <div class="input-wrapper">
                            <i class="bi bi-arrow-up-circle-fill input-icon"></i>
                            <input class="form-control" type="number" name="kantong[${kantongIndex}][access][${accessCount}][exit]" placeholder="Exit" min="0" required>
                        </div>
                        <button type="button" class="btn btn-remove-access" title="Remove Access"><i class="bi bi-x-lg"></i></button>
                    `;
                        container.appendChild(newRow);
                    }

                    // Event delegation for removing access rows
                    if (e.target && e.target.closest('.btn-remove-access')) {
                        const button = e.target.closest('.btn-remove-access');
                        const container = button.closest('.access-list-container');
                        if (container.children.length > 1) {
                            button.closest('.access-item-row').remove();
                        } else {
                            alert('You must have at least one access type per parking area.');
                        }
                    }
                });
            });
        </script>
    @endsection
