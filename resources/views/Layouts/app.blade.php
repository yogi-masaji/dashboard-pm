<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CP | Project Management</title>
    <!-- Tailwind CSS for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons for menu items -->
    <script src="https://unpkg.com/lucide-react@0.395.0/dist/lucide-react.js"></script>
    <script src="https://unpkg.com/lucide-icons@0.395.0"></script>
    <!-- Google Fonts for a modern look -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css\styles.css') }}">
    <style>
        /* Use the Inter font family */
        body {
            font-family: 'Inter', sans-serif;
        }

        /* Style for the active navigation link */
        .sidebar-link.active {
            background-color: #164961;
            /* A deep indigo for the active state */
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
    <div class="flex h-screen bg-gray-900 ">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="w-64 flex-shrink-0 bg-gray-900 flex flex-col transition-all duration-300 ease-in-out">
            <!-- Sidebar Header -->
            <div class="flex items-center justify-center h-24 border-b border-gray-700">
                <img class="h-12" src="{{ asset('cpV1.png') }}" alt="Logo CP">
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
                <a href="/home"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">

                    Dashboard
                </a>
                @if (in_array(auth()->user()->role, ['Admin', 'Manajer']))
                    <a href="/add-project"
                        class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">

                        Add New Project
                    </a>
                @endif
                <a href="/projects"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                    Projects
                </a>

                {{-- <a href="/income-payment"
                    class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">

                    Rekap Income
                </a> --}}
                @if (auth()->user()->role === 'Manajer')
                    <a href="/register"
                        class="sidebar-link flex items-center px-4 py-3 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white transition-colors duration-200">
                        Register User
                    </a>
                @endif

            </nav>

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

                </button>
                <div class="font-bold text-lg text-gray-800">Your App</div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                {{-- This is where your page-specific content will be injected --}}
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Initialize Lucide icons


        // --- Interactive Sidebar Logic ---

        document.addEventListener('DOMContentLoaded', function() {
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            const currentPath = window.location.pathname;

            // 1. Set the active link based on the current URL
            sidebarLinks.forEach(link => {
                // Use getAttribute to get the raw href value
                const linkPath = link.getAttribute('href');

                // A simple check to see if the link's href matches the start of the current path
                // This handles both exact matches ("/home") and parent matches ("/projects" for "/projects/1")
                if (currentPath === linkPath || (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                    link.classList.add('active');
                }
            });

            // 2. Mobile sidebar toggle functionality
            const menuToggle = document.getElementById('menu-toggle');
            const sidebar = document.getElementById('sidebar');

            if (menuToggle && sidebar) {
                menuToggle.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                });

                // Initially hide sidebar on mobile
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.add('absolute'); // Make it overlay content on mobile
                    sidebar.classList.add('h-full');
                    sidebar.classList.add('z-50');
                } else {
                    sidebar.classList.remove('absolute', '-translate-x-full');
                }
            }

            // Adjust sidebar on window resize
            window.addEventListener('resize', () => {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('absolute', '-translate-x-full', 'h-full', 'z-50');
                } else {
                    sidebar.classList.remove('absolute', '-translate-x-full', 'h-full', 'z-50');
                }
            });
        });
    </script>
</body>

</html>
