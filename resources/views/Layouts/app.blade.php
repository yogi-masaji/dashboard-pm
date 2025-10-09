<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CP | Project Management</title>
    <!-- Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="icon" type="image/x-icon" href="{{ asset('logo-cp-ico.png') }}" />

    <!-- Bootstrap Icons for fallback icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts for a modern look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <style>
        /* Use the Inter font family */
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Style for the active navigation link */
        .sidebar-link.active {
            background-color: #164961;
            color: #ffffff;
            font-weight: 600;
        }

        .sidebar-link.active svg {
            stroke: #ffffff;
        }

        a {
            text-decoration: none !important;
        }
    </style>
</head>

<body class="bg-gray-100">
    <!-- Main container -->
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="w-64 -translate-x-full fixed inset-y-0 left-0 z-50 bg-gray-900 flex flex-col transition-transform duration-300 ease-in-out md:relative md:translate-x-0">

            <!-- Sidebar Header -->
            <div class="flex items-center justify-between h-24 px-6 border-b border-gray-700">
                <img class="h-12" src="{{ asset('cpV1.png') }}" alt="Logo CP">
                <!-- Mobile Close Button -->
                <button id="sidebar-close" class="md:hidden text-gray-400 hover:text-white">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- User Info -->
            <div class="p-4 text-center border-b border-gray-700">
                <div class="text-sm text-gray-400 mb-1">Welcome</div>
                <div class="font-semibold text-lg text-white">
                    {{-- Check if user is authenticated before accessing name --}}
                    @if (Auth::check())
                        {{ Auth::user()->name }}
                    @else
                        Guest User
                    @endif
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-grow p-4 space-y-2">
                <span class="px-4 text-xs font-semibold uppercase text-gray-500">Menu</span>
                <a href="{{ route('home') }}"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                    Dashboard
                </a>
                @if (in_array(auth()->user()->role, ['Admin', 'Manajer']))
                    <a href="{{ route('addproject') }}"
                        class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                        Add New Project
                    </a>
                @endif
                <a href="{{ route('projects') }}"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                    Projects
                </a>
                <a href="{{ route('kanban.view') }}"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                    Board/Timeline
                </a>
                <a href="{{ route('password.change') }}"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                    Change Password
                </a>
                @if (auth()->user()->role === 'Manajer')
                    <a href="{{ route('register') }}"
                        class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                        Register User
                    </a>
                @endif
            </nav>

            <!-- Logout Button -->
            <div class="p-4 border-t border-gray-700">
                <a href="{{ route('logout') }}"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-red-600 hover:text-white transition-colors duration-200">
                    <i class="bi bi-box-arrow-right mr-3"></i>
                    Logout
                </a>
            </div>
        </aside>

        <!-- Main Content & Mobile Header -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Mobile Header -->
            <header class="md:hidden flex justify-between items-center bg-white p-4 shadow-md">
                <button id="menu-toggle" class="text-gray-800 focus:outline-none">
                    <!-- Hamburger Icon -->
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <img class="h-10" src="{{ asset('logo-real.png') }}" alt="Logo CP">
                <!-- Placeholder for right-side items -->
                <div class="w-6"></div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                {{-- This is where your page-specific content will be injected --}}
                @yield('content')
            </main>
        </div>

        <!-- Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menu-toggle');
            const sidebarClose = document.getElementById('sidebar-close');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            const currentPath = window.location.pathname;

            // --- Function to toggle sidebar visibility ---
            const toggleSidebar = () => {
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
                const linkPath = link.getAttribute('href');
                if (currentPath === linkPath || (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>

</html>
