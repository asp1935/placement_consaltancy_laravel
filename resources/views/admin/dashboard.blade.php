@extends('admin.layout')

@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Message -->
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Welcome back, {{ Auth::guard('web')->user()->name }}!</h2>
    <p class="text-gray-600 mt-2">Here's an overview of the placement portal activities</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Jobs Card -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm mb-1 font-medium">Total Jobs</p>
                <h3 class="text-4xl font-bold">{{ \App\Models\CompanyJob::count() }}</h3>
                <p class="text-blue-100 text-xs mt-2">All job postings</p>
            </div>
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-briefcase text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Active Jobs Card -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm mb-1 font-medium">Active Jobs</p>
                <h3 class="text-4xl font-bold">{{ \App\Models\CompanyJob::where('is_active', true)->count() }}</h3>
                <p class="text-green-100 text-xs mt-2">Currently accepting applications</p>
            </div>
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-check-circle text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Students Card -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm mb-1 font-medium">Total Students</p>
                <h3 class="text-4xl font-bold">{{ \App\Models\Student::count() }}</h3>
                <p class="text-purple-100 text-xs mt-2">Registered candidates</p>
            </div>
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Applications Card -->
    <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-orange-100 text-sm mb-1 font-medium">Applications</p>
                <h3 class="text-4xl font-bold">{{ \App\Models\Application::count() }}</h3>
                <p class="text-orange-100 text-xs mt-2">Total submissions</p>
            </div>
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                <i class="fas fa-file-alt text-3xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Additional Stats Row -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Pending Applications -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">New Registrations</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ \App\Models\Student::where('status', 'new')->count() }}</h4>
            </div>
            <i class="fas fa-clock text-yellow-500 text-3xl"></i>
        </div>
    </div>

    <!-- Active Students -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Active Students</p>
                <h4 class="text-2xl font-bold text-gray-800">{{ \App\Models\Student::where('status', 'active')->count() }}</h4>
            </div>
            <i class="fas fa-user-check text-green-500 text-3xl"></i>
        </div>
    </div>

    <!-- Job Categories -->
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm mb-1">Plan Expired</p>
                {{-- <h4 class="text-2xl font-bold text-gray-800">{{ \App\Models\JobCategory::count() }}</h4> --}}
                <h4 class="text-2xl font-bold text-gray-800">{{ \App\Models\Student::where('status', 'expired')->count() }}</h4>

            </div>
            <i class="fas fa-calendar-xmark text-red-600 text-3xl"></i>
        </div>
    </div>
</div>

<!-- Two Column Layout -->
{{-- <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Applications -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <h3 class="text-xl font-bold text-white flex items-center">
                <i class="fas fa-file-alt mr-3"></i>Recent Applications
            </h3>
        </div>
         <div class="p-6">
            <div class="space-y-4">
                @forelse(\App\Models\Application::with(['student', 'companyJob'])->latest()->take(5)->get() as $app)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center space-x-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($app->student->name) }}&size=48&background=random" 
                                 class="w-12 h-12 rounded-full border-2 border-white shadow" 
                                 alt="{{ $app->student->name }}">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $app->student->name }}</p>
                                <p class="text-gray-600 text-sm">{{ Str::limit($app->job->title, 30) }}</p>
                                <p class="text-gray-500 text-xs mt-1">{{ $app->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs rounded-full font-medium
                            @if($app->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($app->status == 'accepted') bg-green-100 text-green-800
                            @elseif($app->status == 'rejected') bg-red-100 text-red-800
                            @else bg-blue-100 text-blue-800 @endif">
                            {{ ucfirst($app->status) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2"></i>
                        <p>No applications yet</p>
                    </div>
                @endforelse
            </div>
            @if(\App\Models\Application::count() > 5)
                <div class="mt-4 text-center">
                    <a href="{{ route('admin.applications.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        View All Applications <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            @endif
        </div> 
    </div>

    <!-- Recent Students -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
            <h3 class="text-xl font-bold text-white flex items-center">
                <i class="fas fa-user-graduate mr-3"></i>Recent Registrations
            </h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @forelse(\App\Models\Student::latest()->take(5)->get() as $student)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center space-x-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&size=48&background=random" 
                                 class="w-12 h-12 rounded-full border-2 border-white shadow" 
                                 alt="{{ $student->name }}">
                            <div>
                                <p class="font-semibold text-gray-800">{{ $student->name }}</p>
                                <p class="text-gray-600 text-sm">{{ $student->email }}</p>
                                <p class="text-gray-500 text-xs mt-1">
                                    <i class="fas fa-calendar mr-1"></i>{{ $student->created_at->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs rounded-full font-medium {{ $student->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $student->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-users text-4xl mb-2"></i>
                        <p>No students registered yet</p>
                    </div>
                @endforelse
            </div>
            @if(\App\Models\Student::count() > 5)
                <div class="mt-4 text-center">
                    <a href="{{ route('admin.students.index') }}" class="text-purple-600 hover:text-purple-800 font-semibold">
                        View All Students <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            @endif
        </div> 
    </div>
</div> --}}

<!-- Quick Actions -->
<div class="mt-8 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg shadow-lg p-6">
    <h3 class="text-xl font-bold text-white mb-6">
        <i class="fas fa-bolt mr-2"></i>Quick Actions
    </h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('admin.jobs.create') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-lg p-4 text-center transition">
            <i class="fas fa-plus-circle text-3xl mb-2"></i>
            <p class="text-sm font-semibold">Add New Job</p>
        </a>
        <a href="{{ route('admin.jobCategories.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-lg p-4 text-center transition">
            <i class="fas fa-folder-plus text-3xl mb-2"></i>
            <p class="text-sm font-semibold">Add Category</p>
        </a>
        <a href="{{ route('admin.students.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-lg p-4 text-center transition">
            <i class="fas fa-users text-3xl mb-2"></i>
            <p class="text-sm font-semibold">Manage Students</p>
        </a>
        <a href="{{ route('admin.applications.index') }}" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white rounded-lg p-4 text-center transition">
            <i class="fas fa-clipboard-list text-3xl mb-2"></i>
            <p class="text-sm font-semibold">View Applications</p>
        </a>
    </div>
</div>
@endsection