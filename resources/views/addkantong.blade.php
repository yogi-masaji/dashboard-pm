<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kantong Parkir</title>

    <!-- Bootstrap CSS -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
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
            max-width: 800px;
            margin: 2rem auto;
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

        .project-code-display {
            font-size: 1rem;
            font-weight: 500;
            color: #4a5568;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eef2f5;
        }

        .project-code-display span {
            font-weight: 600;
            font-family: monospace;
            color: #3b82f6;
            background-color: rgba(59, 130, 246, 0.1);
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
        }

        .kantong-list-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .kantong-item-row {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .kantong-item-row .form-control {
            border-radius: 8px;
            border-color: #d1d9e2;
            height: 44px;
            padding-left: 2.5rem;
        }

        .kantong-item-row .form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        .input-wrapper {
            position: relative;
            flex-grow: 1;
        }

        .input-wrapper .input-icon {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: #adb5bd;
            pointer-events: none;
        }

        .btn-remove-kantong {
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

        .btn-remove-kantong:hover {
            color: #ef4444;
            background-color: #fee2e2;
        }

        .btn-add-kantong {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: #eef2f5;
            border: none;
            color: #4a5568;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            margin-top: 1.5rem;
            transition: all 0.2s ease;
        }

        .btn-add-kantong:hover {
            background-color: #e2e8f0;
            color: #2c3e50;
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

    @extends('Layouts.app')
    @section('content')
        <div class="container-custom">
            <div class="page-header mb-4">
                <h1>Data Kantong Parkir</h1>
            </div>

            <main>
                <form class="form-card" action="{{ route('addkantong', ['project_code' => $project_code]) }}"
                    method="post">
                    @csrf

                    <div class="project-code-display">
                        <label class="form-label">Project Code: </label>
                        <span>{{ $project_code }}</span>
                        <input type="hidden" name="project_code" value="{{ $project_code }}">
                    </div>

                    <div id="kantong-list-container">
                        <!-- Initial Parking Area Input -->
                        <div class="kantong-item-row">
                            <div class="input-wrapper">
                                <i class="bi bi-p-square-fill input-icon"></i>
                                <input class="form-control" type="text" name="nama_kantong[]"
                                    placeholder="Nama Kantong Parkir (e.g., Lobby Utama)" required>
                            </div>
                            <button type="button" class="btn btn-remove-kantong" title="Remove">
                                <i class="bi bi-trash-fill fs-5"></i>
                            </button>
                        </div>
                    </div>

                    <div>
                        <button type="button" id="add-kantong-btn" class="btn btn-add-kantong">
                            <i class="bi bi-plus-circle-fill"></i> Add Kantong Parkir
                        </button>
                    </div>

                    <div class="d-flex justify-content-end mt-5">
                        <button class="btn btn-primary submit-button" type="submit">
                            <i class="bi bi-check-circle-fill me-2"></i>Submit
                        </button>
                    </div>
                </form>
            </main>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const container = document.getElementById('kantong-list-container');
                const addButton = document.getElementById('add-kantong-btn');

                // Function to create a new input row
                const createKantongRow = () => {
                    const newRow = document.createElement('div');
                    newRow.className = 'kantong-item-row';
                    newRow.innerHTML = `
                    <div class="input-wrapper">
                        <i class="bi bi-p-square-fill input-icon"></i>
                        <input class="form-control" type="text" name="nama_kantong[]" placeholder="Nama Kantong Parkir" required>
                    </div>
                    <button type="button" class="btn btn-remove-kantong" title="Remove">
                        <i class="bi bi-trash-fill fs-5"></i>
                    </button>
                `;
                    // Add the event listener to the new remove button right away
                    newRow.querySelector('.btn-remove-kantong').addEventListener('click', function() {
                        // Prevent removing the last item
                        if (container.children.length > 1) {
                            newRow.remove();
                        } else {
                            alert('You cannot remove the last parking area.');
                        }
                    });
                    return newRow;
                };

                // Add new row when the add button is clicked
                addButton.addEventListener('click', function() {
                    container.appendChild(createKantongRow());
                });

                // Attach event listener to the initial remove button
                container.querySelector('.btn-remove-kantong').addEventListener('click', function() {
                    if (container.children.length > 1) {
                        this.closest('.kantong-item-row').remove();
                    } else {
                        alert('You cannot remove the last parking area.');
                    }
                });
            });
        </script>
    @endsection
</body>
