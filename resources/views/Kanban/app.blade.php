<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Project Management')</title>

    {{-- Style Umum --}}
    <link rel="stylesheet" href="{{ asset('css/kanban.css') }}">

    {{-- Style Spesifik per Halaman --}}
    @stack('styles')

    {{-- Style umum yang diambil dari kedua file untuk menghindari duplikasi --}}
    <style>
        .header-actions {
            display: flex;
            gap: 10px;
            align-items: center;
            padding-bottom: 10px;
        }

        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .dropdown-toggle .icon,
        .dropdown-menu a .icon {
            width: 16px;
            height: 16px;
            stroke-width: 2;
        }

        .dropdown-toggle .arrow {
            width: 12px;
            height: 12px;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: #ffffff;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.1);
            z-index: 10;
            border-radius: 6px;
            padding: 4px 0;
            right: 0;
            border: 1px solid var(--border-color, #dfe1e6);
        }

        .dropdown-menu a {
            color: var(--text-dark, #172b4d);
            padding: 8px 12px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
        }

        .dropdown-menu a:hover {
            background-color: #f1f1f1;
        }

        .dropdown.show .dropdown-menu {
            display: block;
        }

        .sidebar-toggle-btn {
            background: transparent;
            border: none;
            cursor: pointer;
            color: var(--text-dark, #172b4d);
            margin-right: 10px;
            padding: 5px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle-btn:hover {
            background-color: rgba(9, 30, 66, 0.04);
        }

        .top-navbar {
            display: flex;
            align-items: center;
        }

        .sidebar {
            transition: width 0.25s ease-in-out, padding 0.25s ease-in-out;
        }

        .app-container.sidebar-collapsed .sidebar {
            width: 0;
            padding-left: 0;
            padding-right: 0;
            overflow: hidden;
        }

        .navbar-title {
            margin-right: 10px;
        }
    </style>
</head>

<body>
    <div class="top-navbar">
        <button id="sidebar-toggle" class="sidebar-toggle-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                class="feather feather-menu">
                <line x1="3" y1="12" x2="21" y2="12"></line>
                <line x1="3" y1="6" x2="21" y2="6"></line>
                <line x1="3" y1="18" x2="21" y2="18"></line>
            </svg>
        </button>
        <h1 class="navbar-title">@yield('navbar-title')</h1>

        {{-- Dropdown Menu --}}
        <div class="dropdown" id="view-switcher-dropdown">
            <button class="btn btn-secondary dropdown-toggle">
                <span>Menu</span>
                <svg class="arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>

            <div class="dropdown-menu">
                <a href="{{ route('home') }}">
                    Dashboard
                </a>

                @if (in_array(auth()->user()->role, ['Admin', 'Manajer']))
                    <a href="{{ route('addproject') }}">
                        Add New Project
                    </a>
                @endif

                <a href="{{ route('projects') }}">
                    Projects
                </a>

                <a href="{{ route('kanban.view') }}">
                    Board/Timeline
                </a>

                <a href="{{ route('password.change') }}">
                    Change Password
                </a>

                @if (auth()->user()->role === 'Manajer')
                    <a href="{{ route('register') }}">
                        Register User
                    </a>
                @endif
            </div>
        </div>


    </div>

    <div class="app-container">
        {{-- Sidebar sekarang menjadi bagian dari layout utama --}}
        <div class="sidebar">
            <h2 class="sidebar-header">Boards</h2>
            <nav class="sidebar-nav" id="sidebar-nav">
                {{-- Tombol Create Board ada di sini, logikanya diatur oleh JavaScript di masing-masing halaman --}}
                <a href="#" class="sidebar-nav-item create-board">+ Create Board</a>
            </nav>
        </div>

        <div class="content-wrapper">
            {{-- Konten spesifik halaman akan dimasukkan di sini --}}
            @yield('content')
        </div>
    </div>

    {{-- Script spesifik per halaman --}}
    @stack('scripts')
</body>

</html>
