@extends('Layouts.app')

@section('content')
    {{-- CSS Kustom untuk Halaman Ini --}}
    <style>
        .form-card {
            max-width: 42rem;
            /* max-w-xl */
            margin-left: auto;
            margin-right: auto;
            background-color: #ffffff;
            /* bg-white */
            padding: 2rem;
            /* p-8 */
            border-radius: 0.5rem;
            /* rounded-lg */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            /* shadow-md */
        }

        .form-title {
            font-size: 1.5rem;
            /* text-2xl */
            font-weight: 700;
            /* font-bold */
            margin-bottom: 1.5rem;
            /* mb-6 */
            color: #1f2937;
            /* text-gray-800 */
            text-align: center;
            /* Judul di tengah */
        }

        /* --- ALERTS --- */
        .alert {
            padding: 1rem 1.25rem;
            /* px-4 py-3 */
            margin-bottom: 1rem;
            /* mb-4 */
            border-radius: 0.5rem;
            /* rounded */
            border-width: 1px;
            border-style: solid;
        }

        .alert-success {
            background-color: #d1fae5;
            /* bg-green-100 */
            border-color: #6ee7b7;
            /* border-green-400 */
            color: #065f46;
            /* text-green-700 */
        }

        .alert-success strong {
            font-weight: 700;
            /* font-bold */
        }

        /* --- FORM ELEMENTS --- */
        .form-group {
            margin-bottom: 1.5rem;
            /* mb-6 */
        }

        .form-label {
            display: block;
            color: #374151;
            /* text-gray-700 */
            font-size: 0.875rem;
            /* text-sm */
            font-weight: 600;
            /* font-semibold */
            margin-bottom: 0.5rem;
            /* mb-2 */
        }

        .form-input {
            display: block;
            width: 100%;
            /* w-full */
            padding: 0.75rem 1rem;
            /* py-3 px-4 */
            color: #1f2937;
            /* text-gray-700 */
            background-color: #f9fafb;
            /* bg-gray-50 */
            border: 1px solid #d1d5db;
            /* border-gray-300 */
            border-radius: 0.5rem;
            /* rounded-md */
            appearance: none;
            line-height: 1.25;
            /* leading-tight */
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: #164961;
            /* Warna border fokus kustom */
            box-shadow: 0 0 0 3px rgba(22, 73, 97, 0.3);
            /* Shadow fokus kustom */
        }

        .form-input.form-input-error {
            border-color: #ef4444;
            /* border-red-500 */
        }

        .form-error-message {
            color: #dc2626;
            /* text-red-500 */
            font-size: 0.875rem;
            /* text-xs */
            margin-top: 0.5rem;
            /* mt-2 */
        }

        /* --- FORM ACTIONS --- */
        .form-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            /* justify-end */
            margin-top: 1.5rem;
            /* mt-6 */
        }

        .btn {
            font-weight: 600;
            /* font-bold */
            padding: 0.75rem 1.5rem;
            /* py-2 px-4 */
            border-radius: 0.5rem;
            /* rounded */
            border: none;
            cursor: pointer;
            transition: background-color 0.2s ease-in-out, box-shadow 0.2s;
            font-size: 0.875rem;
            /* text-sm */
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(22, 73, 97, 0.4);
            /* Shadow fokus kustom */
        }

        .btn-primary {
            background-color: #164961;
            /* Warna kustom dari sidebar */
            color: #ffffff;
            /* text-white */
        }

        .btn-primary:hover {
            background-color: #11374a;
            /* Warna hover lebih gelap */
        }
    </style>
    {{-- Akhir CSS Kustom --}}

    {{-- Konten tidak perlu .container atau .mx-auto karena .content-area sudah ada padding --}}
    <div class="form-card">
        <h1 class="form-title">Change Password</h1>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                <strong>Success!</strong>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="new_password" class="form-label">New Password</label>
                <input type="password" name="new_password" id="new_password"
                    class="form-input @error('new_password') form-input-error @enderror" required>
                @error('new_password')
                    <p class="form-error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="new_password_confirmation" class="form-label">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" id="new_password_confirmation" class="form-input"
                    required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Update Password
                </button>
            </div>
        </form>
    </div>
@endsection
