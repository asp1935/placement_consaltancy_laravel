<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - {{ config('app.name') }}</title> 
    <link rel="icon" type="image/png" href="{{ asset('icon3.png') }}">

    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-gray-50">
    <!-- Navigation Bar -->
    <nav class="bg-gradient-to-r from-indigo-600 to-purple-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-white text-xl font-bold">Placement Portal</h1>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('student.dashboard') }}" class="text-white hover:text-indigo-200 transition">
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                    {{-- <a href="" class="text-white hover:text-indigo-200 transition">
                        <i class="fas fa-briefcase mr-2"></i>Browse Jobs
                    </a>
                    <a href="" class="text-white hover:text-indigo-200 transition">
                        <i class="fas fa-file-alt mr-2"></i>My Applications
                    </a> --}}
                    <a href="{{ route('student.profile') }}" class="text-white hover:text-indigo-200 transition">
                        <i class="fas fa-user mr-2"></i>Profile
                    </a>
                    <a href="" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                        class="text-white hover:text-red-300 transition">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                    <form id="logout-form" action="{{ route('student.logout') }}" method="POST" class="hidden">
                        @csrf
                    </form>
                </div>
                <div class="md:hidden flex items-center">
                    <button id="mobileMenuBtn" class="text-white">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden bg-indigo-700">
            <a href="{{ route('student.dashboard') }}" class="block px-4 py-3 text-white hover:bg-indigo-800">
                <i class="fas fa-home mr-2"></i>Dashboard
            </a>
            {{-- <a href="" class="block px-4 py-3 text-white hover:bg-indigo-800">
                <i class="fas fa-briefcase mr-2"></i>Browse Jobs
            </a>
            <a href="" class="block px-4 py-3 text-white hover:bg-indigo-800">
                <i class="fas fa-file-alt mr-2"></i>My Applications
            </a> --}}
            <a href="{{ route('student.profile') }}" class="block px-4 py-3 text-white hover:bg-indigo-800">
                <i class="fas fa-user mr-2"></i>Profile
            </a>
            <a href="" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();"
                class="block px-4 py-3 text-white hover:bg-red-600">
                <i class="fas fa-sign-out-alt mr-2"></i>Logout
            </a>
            <form id="logout-form-mobile" action="{{ route('student.logout') }}" method="POST" class="hidden">
                @csrf
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <p class="font-bold">Success!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <p class="font-bold">Error!</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Dream Job Placement. All rights reserved.</p>
                <p class="pt-0">Designed By <a href="http://www.jijausoftwares.in/">Jijau Softwares</a></p>

            </div>
        </div>
    </footer>

    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>

</html>
