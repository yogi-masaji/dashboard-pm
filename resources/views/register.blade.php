@extends('Layouts.app')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Register & User List</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />
        <script src="https://cdn.tailwindcss.com"></script>

        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
        <link rel="stylesheet" type="text/css"
            href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">

        <style>
            body {
                font-family: 'Inter', sans-serif;
            }

            select {
                -webkit-appearance: none;
                -moz-appearance: none;
                appearance: none;
                background-image: url('data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="none" stroke="%236b7280" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8l4 4 4-4"/></svg>');
                background-repeat: no-repeat;
                background-position: right 0.75rem center;
                background-size: 1.5em 1.5em;
                padding-right: 2.5rem;
            }

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                margin-bottom: 1rem;
                padding: 0.5rem;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 0.5em 1em;
                margin-left: 2px;
                border-radius: 0.375rem;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background-color: #171bff;
                color: white !important;
                border: 1px solid #4f46e5;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background-color: #171bff;
                border: 1px solid #6366f1;
                color: white !important;
            }

            table.dataTable {
                width: 100% !important;
            }

            .modal {
                transition: opacity 0.25s ease;
            }

            /* Perkecil ukuran font tabel dan modal */
            body {
                font-size: 0.95rem;
            }

            .dataTables_wrapper {
                font-size: 0.9rem;
            }

            .modal .text-2xl {
                font-size: 1.25rem;
                /* Ukuran title modal */
            }

            .modal input,
            .modal select,
            .modal button {
                font-size: 0.9rem;
                /* Ukuran form input */
                padding: 0.75rem 0.75rem;
                /* Padding form input */
            }

            .modal .py-3 {
                padding-top: 0.75rem;
                padding-bottom: 0.75rem;
            }

            /* Perkecil tombol di tabel */
            td .text-sm {
                font-size: 0.8rem;
                padding: 0.35rem 0.6rem;
            }
        </style>
    </head>

    <body class="bg-gray-100">

        <!-- MODIFIKASI: Perkecil padding container dan margin atas (py-12 -> py-8) -->
        <div class="min-h-screen container mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <!-- MODIFIKASI: Perkecil padding modal (p-10 -> p-8) -->
            <div class="w-full space-y-6 bg-white p-8 rounded-xl shadow-lg">
                <div class="flex justify-between items-center">
                    <!-- MODIFIKASI: Perkecil font title (text-3xl -> text-2xl) -->
                    <h2 class="text-2xl font-extrabold text-gray-900">User List</h2>
                    <button id="openModalBtn"
                        class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                clip-rule="evenodd" />
                        </svg>
                        Register User
                    </button>
                </div>

                <div class="w-full">
                    <table id="usersTable" class="display responsive nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Divisi</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $user)
                                <tr data-id="{{ $user->id }}">
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role }}</td>
                                    <td>{{ $user->division }}</td>
                                    <td class="space-x-2">
                                        <!-- MODIFIKASI: Ganti data-id, class, dan teks tombol -->
                                        <button data-id="{{ $user->id }}" data-name="{{ $user->name }}"
                                            data-email="{{ $user->email }}" data-role="{{ $user->role }}"
                                            data-division="{{ $user->division }}"
                                            class="openEditUserModalBtn text-sm bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-md">
                                            Edit
                                        </button>
                                        <button data-id="{{ $user->id }}"
                                            class="deleteUserBtn text-sm bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Registration Modal -->
        <!-- MODIFIKASI: Perkecil padding modal (p-8 -> p-6) dan max-w (max-w-md -> max-w-sm) -->
        <div id="registrationModal"
            class="modal fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-xl shadow-2xl p-6 max-w-sm w-full m-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-bold text-gray-800">Register New User</h3>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <form id="registrationForm" class="space-y-4"> <!-- MODIFIKASI: space-y-6 -> space-y-4 -->
                    @csrf <!-- TOKEN CSRF DITAMBAHKAN DI SINI -->
                    <div id="validation-errors"
                        class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                        role="alert">
                        <strong class="font-bold">Oops!</strong>
                        <ul class="mt-2 list-disc list-inside"></ul>
                    </div>

                    <div class="space-y-3"> <!-- MODIFIKASI: space-y-4 -> space-y-3 -->
                        <div>
                            <label for="name" class="sr-only">Name</label>
                            <input id="name" name="name" type="text" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Name">
                        </div>
                        <div>
                            <label for="email" class="sr-only">Email address</label>
                            <input id="email" name="email" type="email" autocomplete="email" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Email address">
                        </div>
                        <div>
                            <label for="password" class="sr-only">Password</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Password">
                        </div>
                        <div>
                            <label for="role" class="sr-only">Role</label>
                            <select id="role" name="role" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 bg-white text-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="" disabled selected>Select a Role</option>
                                <option value="Admin">Admin</option>
                                <option value="Manajer">Manajer</option>
                                <option value="Staff">Staff</option>
                                <option value="Operation">Operation</option> <!-- Typo 'konte' diperbaiki -->
                            </select>
                        </div>
                        <div>
                            <label for="division" class="sr-only">Divisi</label>
                            <select id="division" name="division" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 bg-white text-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="" disabled selected>Select a Division</option>
                                <option value="IT">IT</option>
                                <option value="Infrastructure">Infrastructure</option>
                                <option value="Design">Design</option>
                                <option value="Purchasing">Purchasing</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <button type="submit" id="submitBtn"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Submit Registration
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit User Modal -->
        <!-- MODIFIKASI: Seluruh modal ini diubah dari "Edit Password" menjadi "Edit User" -->
        <div id="editUserModal"
            class="modal fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-xl shadow-2xl p-6 max-w-sm w-full m-4">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-bold text-gray-800">Edit User</h3>
                    <button id="closeEditUserModalBtn" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <form id="editUserForm" class="space-y-4">
                    @csrf
                    <input type="hidden" id="edit_user_id" name="user_id">
                    <div id="edit-validation-errors"
                        class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                        role="alert">
                        <strong class="font-bold">Oops!</strong>
                        <ul class="mt-2 list-disc list-inside"></ul>
                    </div>

                    <div class="space-y-3">
                        <div>
                            <label for="edit_name" class="sr-only">Name</label>
                            <input id="edit_name" name="name" type="text" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Name">
                        </div>
                        <div>
                            <label for="edit_email" class="sr-only">Email address</label>
                            <input id="edit_email" name="email" type="email" autocomplete="email" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Email address">
                        </div>
                        <div>
                            <label for="edit_role" class="sr-only">Role</label>
                            <select id="edit_role" name="role" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 bg-white text-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="" disabled>Select a Role</option>
                                <option value="Admin">Admin</option>
                                <option value="Manajer">Manajer</option>
                                <option value="Staff">Staff</option>
                                <option value="Operation">Operation</option>
                            </select>
                        </div>
                        <div>
                            <label for="edit_division" class="sr-only">Divisi</label>
                            <select id="edit_division" name="division" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 bg-white text-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                                <option value="" disabled>Select a Division</option>
                                <option value="IT">IT</option>
                                <option value="Infrastructure">Infrastructure</option>
                                <option value="Design">Design</option>
                                <option value="Purchasing">Purchasing</option>
                            </select>
                        </div>
                        <div>
                            <label for="edit_password" class="sr-only">New Password</label>
                            <!-- MODIFIKASI: Password tidak lagi 'required' dan placeholder diubah -->
                            <input id="edit_password" name="password" type="password"
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="New Password (Leave blank to keep current)">
                        </div>
                        <div>
                            <label for="edit_password_confirmation" class="sr-only">Confirm New Password</label>
                            <input id="edit_password_confirmation" name="password_confirmation" type="password"
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Confirm New Password">
                        </div>
                    </div>
                    <div>
                        <button type="submit" id="updateUserBtn"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Update User
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function() {

                const table = $('#usersTable').DataTable({
                    responsive: true,
                    "columnDefs": [{
                        "targets": 5, // The 'Actions' column
                        "orderable": false,
                        "searchable": false
                    }]
                });

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // --- Registration Modal Logic ---
                const regModal = $('#registrationModal');
                const openModalBtn = $('#openModalBtn');
                const closeModalBtn = $('#closeModalBtn');
                const registrationForm = $('#registrationForm');
                const validationErrors = $('#validation-errors');

                openModalBtn.on('click', function() {
                    registrationForm[0].reset();
                    validationErrors.addClass('hidden').find('ul').empty();
                    regModal.removeClass('hidden');
                });

                const closeRegModal = () => regModal.addClass('hidden');
                closeModalBtn.on('click', closeRegModal);
                regModal.on('click', function(e) {
                    if ($(e.target).is(regModal)) {
                        closeRegModal();
                    }
                });

                registrationForm.on('submit', function(e) {
                    e.preventDefault();
                    const submitBtn = $('#submitBtn');
                    submitBtn.prop('disabled', true).text('Processing...');
                    validationErrors.addClass('hidden').find('ul').empty();

                    $.ajax({
                        url: '{{ route('register.store') }}',
                        method: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            closeRegModal();
                            // Data untuk baris baru
                            const newRowData = [
                                table.rows().count() + 1,
                                response.user.name,
                                response.user.email,
                                response.user.role,
                                response.user.division,
                                // Tombol-tombol actions
                                `<button data-id="${response.user.id}" data-name="${response.user.name}" data-email="${response.user.email}" data-role="${response.user.role}" data-division="${response.user.division}" class="openEditUserModalBtn text-sm bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-md">Edit</button>
                                 <button data-id="${response.user.id}" class="deleteUserBtn text-sm bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md">Delete</button>`
                            ];

                            // Tambahkan baris baru dan beri atribut data-id
                            const newRowNode = table.row.add(newRowData).draw(false).node();
                            $(newRowNode).attr('data-id', response.user.id);

                            // Atur class untuk kolom terakhir jika perlu (meskipun inline style di tombol sudah cukup)
                            $(newRowNode).find('td').last().addClass('space-x-2');


                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.success,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;
                                const errorList = validationErrors.find('ul');
                                $.each(errors, function(key, value) {
                                    errorList.append('<li>' + value[0] + '</li>');
                                });
                                validationErrors.removeClass('hidden');
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'An error occurred!',
                                    text: 'Please try again later.',
                                });
                            }
                        },
                        complete: function() {
                            submitBtn.prop('disabled', false).text('Submit Registration');
                        }
                    });
                });

                // --- MODIFIKASI: Edit User Modal Logic ---
                const editModal = $('#editUserModal');
                const closeEditModalBtn = $('#closeEditUserModalBtn');
                const editUserForm = $('#editUserForm');
                const editValidationErrors = $('#edit-validation-errors');
                let currentRow = null; // Simpan baris tabel yang sedang diedit

                $('#usersTable tbody').on('click', '.openEditUserModalBtn', function() {
                    const btn = $(this);
                    currentRow = btn.closest('tr'); // Simpan referensi baris

                    // Ambil data dari data attributes tombol
                    const userId = btn.data('id');
                    const name = btn.data('name');
                    const email = btn.data('email');
                    const role = btn.data('role');
                    const division = btn.data('division');

                    // Isi form modal
                    editUserForm[0].reset();
                    editValidationErrors.addClass('hidden').find('ul').empty();
                    $('#edit_user_id').val(userId);
                    $('#edit_name').val(name);
                    $('#edit_email').val(email);
                    $('#edit_role').val(role);
                    $('#edit_division').val(division);

                    editModal.removeClass('hidden');
                });

                const closeEditModal = () => {
                    editModal.addClass('hidden');
                    currentRow = null; // Hapus referensi baris saat modal ditutup
                };
                closeEditModalBtn.on('click', closeEditModal);
                editModal.on('click', function(e) {
                    if ($(e.target).is(editModal)) {
                        closeEditModal();
                    }
                });

                // --- MODIFIKASI: Edit User Form Submission ---
                editUserForm.on('submit', function(e) {
                    e.preventDefault();
                    const userId = $('#edit_user_id').val();
                    const updateBtn = $('#updateUserBtn');
                    updateBtn.prop('disabled', true).text('Updating...');
                    editValidationErrors.addClass('hidden').find('ul').empty();

                    // Ganti URL ke route 'users.update'
                    let url = "{{ route('users.update', ['user' => ':userId']) }}";
                    url = url.replace(':userId', userId);

                    let formData = $(this).serializeArray();
                    // Tambahkan _method: 'PUT'
                    formData.push({
                        name: '_method',
                        value: 'PUT'
                    });

                    // Hapus field password jika kosong
                    let passwordField = formData.find(item => item.name === 'password');
                    if (passwordField && passwordField.value === '') {
                        formData = formData.filter(item => item.name !== 'password' && item.name !==
                            'password_confirmation');
                    }


                    $.ajax({
                        url: url,
                        method: 'POST', // Method tetap POST, Laravel akan handle _method: 'PUT'
                        data: $.param(formData),
                        success: function(response) {
                            closeEditModal();

                            const user = response.user;

                            // --- START FIX ---
                            // 1. Buat HTML baru untuk tombol actions dengan data- attributes yang update
                            const newActionsHtml =
                                `<button data-id="${user.id}" data-name="${user.name}" data-email="${user.email}" data-role="${user.role}" data-division="${user.division}" class="openEditUserModalBtn text-sm bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-md">Edit</button>
                                 <button data-id="${user.id}" class="deleteUserBtn text-sm bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md">Delete</button>`;

                            // 2. Siapkan data array baru untuk baris
                            const newRowData = [
                                table.row(currentRow).data()[0], // Ambil nomor (index 0)
                                user.name,
                                user.email,
                                user.role,
                                user.division,
                                newActionsHtml // Gunakan HTML baru
                            ];

                            // 3. Update baris di DataTables dengan data baru dan gambar ulang
                            table.row(currentRow).data(newRowData).draw(false);
                            // --- END FIX ---


                            Swal.fire({
                                icon: 'success',
                                title: 'Success!',
                                text: response.success,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                const errors = xhr.responseJSON.errors;
                                const errorList = editValidationErrors.find('ul');
                                $.each(errors, function(key, value) {
                                    errorList.append('<li>' + value[0] + '</li>');
                                });
                                editValidationErrors.removeClass('hidden');
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'An error occurred!',
                                    text: 'Please try again later.',
                                });
                            }
                        },
                        complete: function() {
                            updateBtn.prop('disabled', false).text('Update User');
                        }
                    });
                });

                // --- Delete User Logic (Tidak berubah) ---
                $('#usersTable tbody').on('click', '.deleteUserBtn', function() {
                    const userId = $(this).data('id');
                    const row = $(this).closest('tr');

                    Swal.fire({
                        title: 'Are you sure?',
                        text: "You won't be able to revert this!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            let url = "{{ route('users.destroy', ['user' => ':userId']) }}";
                            url = url.replace(':userId', userId);

                            $.ajax({
                                url: url,
                                method: 'DELETE',
                                success: function(response) {
                                    table.row(row).remove().draw();
                                    Swal.fire(
                                        'Deleted!',
                                        response.success,
                                        'success'
                                    );
                                },
                                error: function(xhr) {
                                    let errorMessage =
                                        'Could not delete user. Please try again.';
                                    if (xhr.responseJSON && xhr.responseJSON.error) {
                                        errorMessage = xhr.responseJSON.error;
                                    }
                                    Swal.fire(
                                        'Error!',
                                        errorMessage,
                                        'error'
                                    );
                                }
                            });
                        }
                    });
                });


                @if (session('errors'))
                    regModal.removeClass('hidden');
                    const errorList = validationErrors.find('ul');
                    @foreach ($errors->all() as $error)
                        errorList.append('<li>{{ $error }}</li>');
                    @endforeach
                    validationErrors.removeClass('hidden');
                @endif
            });
        </script>
    </body>

    </html>
@endsection
