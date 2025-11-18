<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CP | Project Management</title>
    <!-- Tailwind CSS dihilangkan -->
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />

    <!-- Bootstrap Icons for fallback icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts for a modern look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        /* --- CSS RESET & DEFAULTS --- */
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            background-color: #f3f4f6;
            /* bg-gray-100 */
            height: 100vh;
            /* h-screen */
        }

        a {
            text-decoration: none !important;
            color: inherit;
        }

        /* --- MAIN LAYOUT --- */
        .main-container {
            display: flex;
            height: 100%;
            background-color: #f3f4f6;
            /* bg-gray-100 */
        }

        #sidebar {
            width: 16rem;
            /* w-64 */
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 50;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease-in-out;
            background-color: #111827;
            /* WARNA BARU: bg-gray-900 */
        }

        /* Kelas utilitas untuk JS */
        #sidebar.-translate-x-full {
            transform: translateX(-100%);
        }

        @media (min-width: 768px) {
            #sidebar {
                position: relative;
                transform: translateX(0);
            }

            #sidebar.-translate-x-full {
                transform: translateX(0);
            }
        }

        /* --- SIDEBAR HEADER --- */
        .sidebar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 6rem;
            /* h-24 */
            padding-left: 1.5rem;
            /* px-6 */
            padding-right: 1.5rem;
            /* px-6 */
            border-bottom: 1px solid #374151;
            /* border-gray-700 */
        }

        .sidebar-header img {
            height: 3rem;
            /* h-12 */
        }

        #sidebar-close {
            background: none;
            border: none;
            cursor: pointer;
            color: #9ca3af;
            /* text-gray-400 */
        }

        #sidebar-close:hover {
            color: #ffffff;
            /* hover:text-white */
        }

        #sidebar-close svg {
            width: 1.5rem;
            /* w-6 */
            height: 1.5rem;
            /* h-6 */
        }

        @media (min-width: 768px) {
            #sidebar-close {
                display: none;
                /* md:hidden */
            }
        }

        /* --- SIDEBAR USER INFO --- */
        .user-info {
            padding: 1rem;
            /* p-4 */
            text-align: center;
            border-bottom: 1px solid #374151;
            /* border-gray-700 */
        }

        .user-info .welcome-text {
            font-size: 0.875rem;
            /* text-sm */
            color: #9ca3af;
            /* text-gray-400 */
            margin-bottom: 0.25rem;
            /* mb-1 */
        }

        .user-info .username {
            font-weight: 600;
            /* font-semibold */
            font-size: 1.125rem;
            /* text-lg */
            color: #ffffff;
            /* text-white */
        }

        /* --- SIDEBAR NAVIGATION --- */
        .sidebar-nav {
            flex-grow: 1;
            padding: 1rem;
            /* p-4 */
            overflow-y: auto;
            /* Custom scrollbar */
        }

        .sidebar-nav-container {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            /* space-y-2 */
        }

        .nav-menu-title {
            padding-left: 1rem;
            /* px-4 */
            padding-right: 1rem;
            /* px-4 */
            font-size: 0.75rem;
            /* text-xs */
            font-weight: 600;
            /* font-semibold */
            text-transform: uppercase;
            color: #6b7280;
            /* text-gray-500 */
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            /* px-4 py-3 */
            border-radius: 0.5rem;
            /* rounded-lg */
            color: #d1d5db;
            /* text-gray-300 */
            transition: color 0.2s, background-color 0.2s;
        }

        .sidebar-link:hover {
            background-color: #374151;
            /* hover:bg-gray-700 */
            color: #ffffff;
            /* hover:text-white */
        }

        .sidebar-link i {
            margin-right: 0.75rem;
            /* mr-3 */
            width: 1.25rem;
            /* w-5 */
            text-align: center;
            font-size: 1.125rem;
            /* text-lg */
        }

        /* Style for the active navigation link */
        .sidebar-link.active {
            background-color: #164961;
            /* Warna kustom Anda */
            color: #ffffff;
            font-weight: 600;
        }

        .sidebar-link.active i {
            color: #ffffff;
        }

        /* Custom scrollbar for sidebar nav */
        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background-color: #4b5563;
            /* gray-600 */
            border-radius: 20px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background-color: transparent;
        }

        /* --- SIDEBAR FOOTER (LOGOUT) --- */
        .sidebar-footer {
            padding: 1rem;
            /* p-4 */
            border-top: 1px solid #374151;
            /* border-gray-700 */
        }

        .sidebar-footer .sidebar-link:hover {
            background-color: #dc2626;
            /* hover:bg-red-600 */
            color: #ffffff;
            /* hover:text-white */
        }

        /* --- MAIN CONTENT AREA --- */
        .main-content-wrapper {
            flex: 1 1 0%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* --- MOBILE HEADER --- */
        .mobile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #ffffff;
            padding: 1rem;
            /* p-4 */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            /* shadow-md */
        }

        @media (min-width: 768px) {
            .mobile-header {
                display: none;
                /* md:hidden */
            }
        }

        #menu-toggle {
            background: none;
            border: none;
            cursor: pointer;
            color: #374151;
            /* text-gray-800 */
        }

        #menu-toggle svg {
            width: 1.5rem;
            /* w-6 */
            height: 1.5rem;
            /* h-6 */
        }

        .mobile-header img {
            height: 2.5rem;
            /* h-10 */
        }

        .mobile-header .header-placeholder {
            width: 1.5rem;
            /* w-6 */
        }

        /* --- CONTENT AREA --- */
        .content-area {
            flex: 1 1 0%;
            overflow-x: hidden;
            overflow-y: auto;
            background-color: #f3f4f6;
            /* bg-gray-100 */
            padding: 1.5rem;
            /* p-6 */
        }

        /* --- SIDEBAR OVERLAY --- */
        #sidebar-overlay {
            position: fixed;
            top: 0;
            right: 0;
            bottom: 0;
            left: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 40;
        }

        /* Kelas utilitas untuk JS */
        #sidebar-overlay.hidden {
            display: none;
        }

        @media (min-width: 768px) {

            #sidebar-overlay,
            #sidebar-overlay.hidden {
                display: none !important;
                /* md:hidden */
            }
        }
    </style>
</head>

<body>
    <!-- Main container -->
    <div class="main-container">
        <!-- Sidebar -->
        <!-- Kelas utilitas Tailwind (-translate-x-full) disimpan untuk JS, tapi didefinisikan di CSS -->
        <aside id="sidebar" class="-translate-x-full">

            <!-- Sidebar Header -->
            <div class="sidebar-header">
                <img src="{{ asset('cpV1.png') }}" alt="Logo CP">
                <!-- Mobile Close Button -->
                <button id="sidebar-close">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- User Info -->
            <div class="user-info">
                <div class="welcome-text">Welcome</div>
                <div class="username">
                    {{-- Check if user is authenticated before accessing name --}}
                    @if (Auth::check())
                        {{ Auth::user()->name }}
                    @else
                        Guest User
                    @endif
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="sidebar-nav">
                <div class="sidebar-nav-container">
                    <span class="nav-menu-title">Menu</span>
                    <a href="{{ route('home') }}" class="sidebar-link">
                        <i class="bi bi-grid-1x2-fill"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('project.existing') }}" class="sidebar-link">
                        <i class="bi bi-file-post"></i>
                        Project Existing
                    </a>
                    @if (in_array(auth()->user()->role, ['Admin', 'Manajer']))
                        <a href="{{ route('addproject') }}" class="sidebar-link">
                            <i class="bi bi-plus-circle-fill"></i>
                            Add New Project
                        </a>
                    @endif
                    <a href="{{ route('projects') }}" class="sidebar-link">
                        <i class="bi bi-folder-fill"></i>
                        Projects
                    </a>
                    <a href="{{ route('kanban.view') }}" class="sidebar-link">
                        <i class="bi bi-kanban-fill"></i>
                        Board/Timeline
                    </a>
                    <a href="{{ route('password.change') }}" class="sidebar-link">
                        <i class="bi bi-key-fill"></i>
                        Change Password
                    </a>
                    @if (auth()->user()->role === 'Manajer')
                        <a href="{{ route('register') }}" class="sidebar-link">
                            <i class="bi bi-person-plus-fill"></i>
                            Register User
                        </a>
                    @endif
                </div>
            </nav>

            <!-- Logout Button -->
            <div class="sidebar-footer">
                <a href="{{ route('logout') }}" class="sidebar-link">
                    <i class="bi bi-box-arrow-right"></i>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content & Mobile Header -->
        <div class="main-content-wrapper">
            <!-- Mobile Header -->
            <header class="mobile-header">
                <button id="menu-toggle">
                    <!-- Hamburger Icon -->
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <img src="{{ asset('logo-real.png') }}" alt="Logo CP">
                <!-- Placeholder for right-side items -->
                <div class="header-placeholder"></div>
            </header>

            <!-- Content Area -->
            <main class="content-area">
                {{-- This is where your page-specific content will be injected --}}
                @yield('content')
            </main>
        </div>

        <!-- Sidebar Overlay -->
        <!-- Kelas utilitas Tailwind (hidden) disimpan untuk JS, tapi didefinisikan di CSS -->
        <div id="sidebar-overlay" class="hidden"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menu-toggle');
            const sidebarClose = document.getElementById('sidebar-close');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            const currentUrl = window.location.href;
            const homeUrl = '{{ route('home') }}'; // Dapatkan URL home

            // --- Function to toggle sidebar visibility ---
            const toggleSidebar = () => {
                // Kelas-kelas ini sekarang didefinisikan di CSS
                sidebar.classList.toggle('-translate-x-full');
                sidebarOverlay.classList.toggle('hidden');
            };

            // --- Event Listeners ---
            if (menuToggle) {
                menuToggle.addEventListener('click', toggleSidebar);
            }

            if (sidebarClose) {
                sidebarClose.addEventListener('click', toggleSidebar);
            }

            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', toggleSidebar);
            }

            // --- Set active link based on current URL ---
            sidebarLinks.forEach(link => {
                const linkPath = link.href;

                // Logika active link disempurnakan
                // 1. Cocokkan jika URL saat ini sama persis dengan link
                // 2. ATAU jika link bukan 'home' DAN URL saat ini dimulai dengan link tsb
                if (currentUrl === linkPath) {
                    link.classList.add('active');
                } else if (linkPath !== homeUrl && currentUrl.startsWith(linkPath)) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>

</html>
