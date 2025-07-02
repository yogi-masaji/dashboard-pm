@extends('Layouts.app')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Register & User List</title>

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
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $user)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->role }}</td>
                                    <td>{{ $user->division }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="registrationModal"
            class="modal fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center p-4 hidden">
            <div class="bg-white rounded-xl shadow-2xl p-8 max-w-md w-full m-4">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-800">Register New User</h3>
                    <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600">&times;</button>
                </div>

                <form id="registrationForm" class="space-y-6">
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
                                <option value="Operation">Operation</option>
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


        <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            $(document).ready(function() {

                const table = $('#usersTable').DataTable({
                    responsive: true
                });

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });


                const modal = $('#registrationModal');
                const openModalBtn = $('#openModalBtn');
                const closeModalBtn = $('#closeModalBtn');
                const registrationForm = $('#registrationForm');
                const validationErrors = $('#validation-errors');

                openModalBtn.on('click', function() {

                    registrationForm[0].reset();
                    validationErrors.addClass('hidden').find('ul').empty();
                    modal.removeClass('hidden');
                });

                const closeModal = () => modal.addClass('hidden');
                closeModalBtn.on('click', closeModal);
                modal.on('click', function(e) {
                    if (e.target === this) {
                        closeModal();
                    }
                });


                registrationForm.on('submit', function(e) {
                    e.preventDefault();

                    const submitBtn = $('#submitBtn');
                    submitBtn.prop('disabled', true).text('Processing...');
                    validationErrors.addClass('hidden').find('ul').empty();

                    $.ajax({
                        url: '{{ url('register') }}',
                        method: 'POST',
                        data: $(this).serialize(),
                        success: function(response) {
                            closeModal();
                            table.row.add([
                                table.rows().count() + 1,
                                response.user.name,
                                response.user.email,
                                response.user.role,
                                response.user.division
                            ]).draw(false);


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


                @if (session('errors'))
                    modal.removeClass('hidden');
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
