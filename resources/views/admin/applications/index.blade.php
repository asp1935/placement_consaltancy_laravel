@extends('admin.layout')

@section('page-title', 'Job Applications')

@section('content')
<!-- Header Section -->
<div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Job Applications</h2>
        <p class="text-gray-600 mt-1">View all student applications organized by jobs</p>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Total Applications</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Application::count() }}</p>
            </div>
            <i class="fas fa-file-alt text-blue-500 text-3xl"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Total Jobs</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\CompanyJob::has('applications')->count() }}</p>
            </div>
            <i class="fas fa-briefcase text-purple-500 text-3xl"></i>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">Total Students</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Application::distinct('student_id')->count() }}</p>
            </div>
            <i class="fas fa-users text-green-500 text-3xl"></i>
        </div>
    </div>
</div>

<!-- Search & Filter -->
<div class="bg-white rounded-lg shadow p-4 mb-6">
    <form method="GET" action="{{ route('admin.applications.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" name="search" placeholder="Search by student name or email..." value="{{ request('search') }}" 
               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
        
        <select name="job" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <option value="">All Jobs</option>
            @foreach(\App\Models\CompanyJob::has('applications')->get(['id', 'job_title']) as $job)
                <option value="{{ $job->id }}" {{ request('job') == $job->id ? 'selected' : '' }}>{{ $job->job_title }}</option>
            @endforeach
        </select>

        <div class="flex gap-2">
            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                <i class="fas fa-search mr-2"></i>Search
            </button>
            <a href="{{ route('admin.applications.index') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-800 px-4 py-2 rounded-lg transition">
                <i class="fas fa-redo"></i>
            </a>
        </div>
    </form>
</div>

<!-- Applications by Job -->
@foreach($jobsWithApplications as $job)
    <div class="bg-white rounded-lg shadow-lg mb-8 overflow-hidden">
        <!-- Job Header -->
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-xl font-bold text-white">{{ $job->job_title }}</h3>
                    <p class="text-blue-100 text-sm mt-1">
                        <i class="fas fa-building mr-1"></i>{{ $job->company_name }} | 
                        <i class="fas fa-map-marker-alt ml-2 mr-1"></i>{{ $job->location }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-4 py-2 bg-white bg-opacity-20 text-white rounded-lg font-semibold">
                        <i class="fas fa-users mr-2"></i>{{ $job->applications->count() }} Applications
                    </span>
                    <a href="{{ route('admin.applications.downloadJobPdf', $job->id) }}" 
                       class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition font-semibold"
                       title="Download all applications for this job as PDF">
                        <i class="fas fa-download mr-2"></i>Download PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            #
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Student Name
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Email
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Phone
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Education
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Experience
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Applied Date
                        </th>
                        <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($job->applications as $index => $application)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $index + 1 }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($application->student->name) }}&size=40&background=random" 
                                         class="w-10 h-10 rounded-full mr-3" alt="{{ $application->student->name }}">
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">{{ $application->student->name }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $application->student->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $application->student->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $application->student->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $application->student->education->degree ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $application->student->experience_years ?? 0 }} years</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-600">{{ $application->created_at->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $application->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.students.show', $application->student->id) }}" 
                                       class="text-blue-600 hover:text-blue-900 transition" 
                                       title="View Student Profile">
                                        <i class="fas fa-user text-lg"></i>
                                    </a>
                                    @if($application->student->resume)
                                        <a href="{{ asset('storage/' . $application->student->resume) }}" 
                                           target="_blank"
                                           class="text-red-600 hover:text-red-900 transition" 
                                           title="View Resume">
                                            <i class="fas fa-file-pdf text-lg"></i>
                                        </a>
                                    @endif
                                    <a href="{{ route('admin.applications.downloadSinglePdf', $application->id) }}" 
                                       class="text-green-600 hover:text-green-900 transition" 
                                       title="Download Application PDF">
                                        <i class="fas fa-download text-lg"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endforeach

@if($jobsWithApplications->isEmpty())
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">No Applications Found</h3>
        <p class="text-gray-600">No job applications to display</p>
    </div>
@endif
@endsection