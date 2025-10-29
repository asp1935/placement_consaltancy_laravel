<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('icon3.png') }}">

    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            transition: transform 0.3s ease;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }
        }

        .dropdown-content {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .dropdown-content.active {
            max-height: 500px;
        }

        .dropdown-arrow {
            transition: transform 0.3s ease;
        }

        .dropdown-arrow.rotated {
            transform: rotate(180deg);
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="sidebar fixed md:static inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white shadow-xl overflow-y-auto">
            <div class="flex items-center justify-between p-6 border-b border-blue-700">
                <h2 class="text-2xl font-bold">Admin Panel</h2>
                <button id="closeSidebar" class="md:hidden text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <nav class="mt-6">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
                    <i class="fas fa-home mr-3"></i> Dashboard
                </a>

                <!-- Masters Dropdown -->
                <div class="masters-dropdown">
                    <button onclick="toggleDropdown('masters')"
                        class="flex items-center justify-between w-full px-6 py-3 hover:bg-blue-700 transition">
                        <span class="flex items-center">
                            <i class="fas fa-database mr-3"></i> Masters
                        </span>
                        <i class="fas fa-chevron-down dropdown-arrow" id="masters-arrow"></i>
                    </button>
                    <div id="masters-dropdown" class="dropdown-content bg-blue-800">
                        <a href="{{ route('admin.jobCategories.index') }}"
                            class="flex items-center px-6 py-2 pl-12 hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-folder mr-3 text-xs"></i> Job Categories
                        </a>
                        <a href="{{ route('admin.jobTypes.index') }}"
                            class="flex items-center px-6 py-2 pl-12 hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-briefcase mr-3 text-xs"></i> Job Types
                        </a>
                        <a href="{{ route('admin.workingModes.index') }}"
                            class="flex items-center px-6 py-2 pl-12 hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-laptop-house mr-3 text-xs"></i> Working Modes
                        </a>
                        <a href="{{ route('admin.education.index') }}"
                            class="flex items-center px-6 py-2 pl-12 hover:bg-blue-700 transition text-sm">
                            <i class="fas fa-graduation-cap mr-3 text-xs"></i> Education
                        </a>
                    </div>
                </div>

                <!-- Manage Jobs -->
                <div class="border-t border-blue-700 mt-2 pt-2">
                    <a href="{{ route('admin.jobs.index') }}"
                        class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
                        <i class="fas fa-briefcase mr-3"></i> Manage Jobs
                    </a>
                </div>

                <!-- Manage Students -->
                <a href="{{ route('admin.students.index') }}"
                    class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
                    <i class="fas fa-users mr-3"></i> Manage Students
                </a>

                <!-- Applications -->
                <a href="{{ route('admin.applications.index') }}"
                    class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
                    <i class="fas fa-file-alt mr-3"></i> Applications
                </a>

                <!-- Plans -->
                <div class="border-t border-blue-700 mt-2 pt-2">
                    <a href="{{ route('admin.plans.index') }}"
                        class="flex items-center px-6 py-3 hover:bg-blue-700 transition">
                        <i class="fas fa-crown mr-3"></i> Plans
                    </a>
                </div>

                <!-- Logout -->
                <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                    class="flex items-center px-6 py-3 hover:bg-red-600 transition mt-4 border-t border-blue-700 pt-4">
                    <i class="fas fa-sign-out-alt mr-3"></i> Logout
                </a>
                <form id="logout-form" action="" method="POST" class="hidden">
                    @csrf
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-md">
                <div class="flex items-center justify-between px-6 py-4">
                    <button id="menuBtn" class="md:hidden text-gray-700">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                    <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700 hidden sm:block">Welcome,
                            {{ Auth::guard('web')->user()->name }}</span>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('web')->user()->name) }}&background=3b82f6&color=fff"
                            class="w-10 h-10 rounded-full" alt="Admin">
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const menuBtn = document.getElementById('menuBtn');
        const closeSidebar = document.getElementById('closeSidebar');

        menuBtn.addEventListener('click', () => {
            sidebar.classList.add('active');
        });

        closeSidebar.addEventListener('click', () => {
            sidebar.classList.remove('active');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 768 && !sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                sidebar.classList.remove('active');
            }
        });

        // Dropdown toggle function
        function toggleDropdown(dropdownName) {
            const dropdown = document.getElementById(dropdownName + '-dropdown');
            const arrow = document.getElementById(dropdownName + '-arrow');

            dropdown.classList.toggle('active');
            arrow.classList.toggle('rotated');
        }

        // Auto-open dropdown if current page is in dropdown
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            const mastersLinks = [
                'jobCategories',
                'jobTypes',
                'workingModes',
                'education'
            ];

            // Check if current page is in masters
            const isInMasters = mastersLinks.some(link => currentPath.includes(link));

            if (isInMasters) {
                const mastersDropdown = document.getElementById('masters-dropdown');
                const mastersArrow = document.getElementById('masters-arrow');

                if (mastersDropdown) {
                    mastersDropdown.classList.add('active');
                }
                if (mastersArrow) {
                    mastersArrow.classList.add('rotated');
                }
            }
        });
    </script>
</body>

</html>
