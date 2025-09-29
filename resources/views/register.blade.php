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
        </style>
    </head>

    <body class="bg-gray-100">

        <div class="min-h-screen container mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="w-full space-y-8 bg-white p-10 rounded-xl shadow-lg">
                <div class="flex justify-between items-center">
                    <h2 class="text-3xl font-extrabold text-gray-900">User List</h2>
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
                                        <button data-id="{{ $user->id }}"
                                            class="openEditModalBtn text-sm bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-md">
                                            Edit Password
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
        <div id="registrationModal"
            class="modal fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md w-full m-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Register New User</h3>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <form id="registrationForm" class="space-y-6">
                    @csrf <!-- TOKEN CSRF DITAMBAHKAN DI SINI -->
                    <div id="validation-errors"
                        class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                        role="alert">
                        <strong class="font-bold">Oops!</strong>
                        <ul class="mt-2 list-disc list-inside"></ul>
                    </div>

                    <div class="space-y-4">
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
                                <option value="Operation">Operation</konte>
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

        <!-- Edit Password Modal -->
        <div id="editPasswordModal"
            class="modal fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md w-full m-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Change Password</h3>
                    <button id="closeEditModalBtn" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <form id="editPasswordForm" class="space-y-6">
                    @csrf <!-- TOKEN CSRF DITAMBAHKAN DI SINI JUGA UNTUK KONSISTENSI -->
                    <input type="hidden" id="edit_user_id" name="user_id">
                    <div id="edit-validation-errors"
                        class="hidden bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                        role="alert">
                        <strong class="font-bold">Oops!</strong>
                        <ul class="mt-2 list-disc list-inside"></ul>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="edit_password" class="sr-only">New Password</label>
                            <input id="edit_password" name="password" type="password" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="New Password">
                        </div>
                        <div>
                            <label for="edit_password_confirmation" class="sr-only">Confirm New Password</label>
                            <input id="edit_password_confirmation" name="password_confirmation" type="password" required
                                class="appearance-none rounded-md relative block w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                                placeholder="Confirm New Password">
                        </div>
                    </div>
                    <div>
                        <button type="submit" id="updatePasswordBtn"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Update Password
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
                    // Add column definitions to make the last column not orderable/searchable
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
                        // --- MODIFIED: Using route() helper for registration URL ---
                        url: '{{ route('register.store') }}',
                        method: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            closeRegModal();
                            const newRowNode = table.row.add([
                                table.rows().count() + 1,
                                response.user.name,
                                response.user.email,
                                response.user.role,
                                response.user.division,
                                `<td class="space-x-2">
                                    <button data-id="${response.user.id}" class="openEditModalBtn text-sm bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded-md">Edit Password</button>
                                    <button data-id="${response.user.id}" class="deleteUserBtn text-sm bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md">Delete</button>
                                 </td>`
                            ]).draw(false).node();
                            $(newRowNode).find('td').last().find(
                                '.deleteUserBtn, .openEditModalBtn').closest('td').addClass(
                                'space-x-2');
                            $(newRowNode).attr('data-id', response.user.id);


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

                // --- Edit Password Modal Logic ---
                const editModal = $('#editPasswordModal');
                const closeEditModalBtn = $('#closeEditModalBtn');
                const editPasswordForm = $('#editPasswordForm');
                const editValidationErrors = $('#edit-validation-errors');

                // Use event delegation for dynamically added buttons
                $('#usersTable tbody').on('click', '.openEditModalBtn', function() {
                    const userId = $(this).data('id');
                    editPasswordForm[0].reset();
                    editValidationErrors.addClass('hidden').find('ul').empty();
                    $('#edit_user_id').val(userId);
                    editModal.removeClass('hidden');
                });

                const closeEditModal = () => editModal.addClass('hidden');
                closeEditModalBtn.on('click', closeEditModal);
                editModal.on('click', function(e) {
                    if ($(e.target).is(editModal)) {
                        closeEditModal();
                    }
                });

                editPasswordForm.on('submit', function(e) {
                    e.preventDefault();
                    const userId = $('#edit_user_id').val();
                    const updateBtn = $('#updatePasswordBtn');
                    updateBtn.prop('disabled', true).text('Updating...');
                    editValidationErrors.addClass('hidden').find('ul').empty();

                    // --- MODIFIED: Using route() helper for dynamic update URL ---
                    let url = "{{ route('users.updatePassword', ['user' => ':userId']) }}";
                    url = url.replace(':userId', userId);

                    $.ajax({
                        url: url,
                        method: 'POST', // Method harusnya PUT untuk update, namun form biasa tidak support.
                        // Laravel akan menghandlenya jika Anda menambahkan @method('PUT') di form
                        // Tapi karena ini AJAX, method POST di route sudah cukup.
                        data: $(this).serialize(),
                        success: function(response) {
                            closeEditModal();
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
                            updateBtn.prop('disabled', false).text('Update Password');
                        }
                    });
                });

                // --- Edit Password Form Submission ---
                editPasswordForm.on('submit', function(e) {
                    e.preventDefault();
                    const userId = $('#edit_user_id').val();
                    const updateBtn = $('#updatePasswordBtn');
                    updateBtn.prop('disabled', true).text('Updating...');
                    editValidationErrors.addClass('hidden').find('ul').empty();

                    let url = "{{ route('users.updatePassword', ['user' => ':userId']) }}";
                    url = url.replace(':userId', userId);

                    // Ambil data form
                    let formData = $(this).serializeArray();
                    // Tambahkan _method: 'PUT' ke data form
                    formData.push({
                        name: '_method',
                        value: 'PUT'
                    });

                    $.ajax({
                        url: url,
                        method: 'POST', // Tetap POST, karena _method akan di-handle Laravel
                        data: $.param(formData), // Serialize data yang sudah dimodifikasi
                        success: function(response) {
                            closeEditModal();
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
                            updateBtn.prop('disabled', false).text('Update Password');
                        }
                    });
                });


                // --- Delete User Logic ---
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
                            // --- MODIFIED: Using route() helper for dynamic delete URL ---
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
