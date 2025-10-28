@extends('admin.layout')

@section('page-title', 'Job Details')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="text-sm">
            <ol class="list-none p-0 inline-flex">
                <li class="flex items-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-blue-600 hover:text-blue-800">
                        <i class="fas fa-home mr-2"></i>Dashboard
                    </a>
                    <i class="fas fa-chevron-right mx-2 text-gray-400"></i>
                </li>
                <li class="flex items-center">
                    <a href="{{ route('admin.jobs.index') }}" class="text-blue-600 hover:text-blue-800">
                        Jobs
                    </a>
                    <i class="fas fa-chevron-right mx-2 text-gray-400"></i>
                </li>
                <li class="flex items-center text-gray-600">
                    Job Details
                </li>
            </ol>
        </nav>
    </div>

    <!-- Header Section -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-white mb-2">{{ $job->job_title }}</h1>
                    <div class="flex flex-wrap items-center gap-4 text-blue-100">
                        <span class="flex items-center">
                            <i class="fas fa-building mr-2"></i>{{ $job->company_name }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-map-marker-alt mr-2"></i>{{ $job->location }}
                        </span>
                        <span class="flex items-center">
                            <i class="fas fa-clock mr-2"></i>{{ $job->created_at->format('M d, Y') }}
                        </span>
                        @if($job->is_active)
                            <span class="px-3 py-1 bg-green-500 text-white text-xs rounded-full flex items-center">
                                <i class="fas fa-check-circle mr-1"></i>Active
                            </span>
                        @else
                            <span class="px-3 py-1 bg-red-500 text-white text-xs rounded-full flex items-center">
                                <i class="fas fa-times-circle mr-1"></i>Inactive
                            </span>
                        @endif
                    </div>
                </div>
                <div class="mt-4 md:mt-0 flex space-x-3">
                    <a href="{{ route('admin.jobs.edit', $job) }}" class="bg-white text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-lg font-semibold transition flex items-center">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold transition flex items-center">
                            <i class="fas fa-trash mr-2"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Job Description -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                    <i class="fas fa-file-lines mr-2 text-blue-600"></i>Job Description
                </h2>
                <div class="prose max-w-none text-gray-700">
                    {!! nl2br(e($job->description)) !!}
                </div>
            </div>

            <!-- Requirements -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                    <i class="fas fa-clipboard-check mr-2 text-blue-600"></i>Requirements
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-user-tie text-blue-600 text-xl mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-600">Experience</p>
                            <p class="font-semibold text-gray-800">{{ $job->min_exp }} - {{ $job->max_exp }} years</p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-graduation-cap text-blue-600 text-xl mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-600">Education</p>
                            <p class="font-semibold text-gray-800">
                                @foreach($job->education as $edu)
                                    <span class="block">{{ $edu->degree }}</span>
                                @endforeach
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                        <i class="fas fa-user-tie text-blue-600 text-xl mr-3"></i>
                        <div>
                            <p class="text-sm text-gray-600">Experience</p>
                            <p class="font-semibold text-gray-800">{{ $job->openings ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Job Details Card -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-blue-600"></i>Job Details
                </h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-tag mr-2"></i>Category
                        </span>
                        <span class="font-semibold text-blue-600">{{ $job->jobCategory->name }}</span>
                    </div>
                    @if($job->subCategory)
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-folder-tree mr-2"></i>Sub Category
                        </span>
                        <span class="font-semibold text-blue-600">{{ $job->subCategory->name }}</span>
                    </div>
                    @endif
                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-briefcase mr-2"></i>Job Type
                        </span>
                        <span class="font-semibold text-green-600">{{ $job->jobType->name }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-laptop-house mr-2"></i>Working Mode
                        </span>
                        <span class="font-semibold text-purple-600">{{ $job->workingMode->name }}</span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                        <span class="text-gray-600 flex items-center">
                            <i class="fas fa-calendar mr-2"></i>Posted On
                        </span>
                        <span class="font-semibold text-yellow-600">{{ $job->created_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-bolt mr-2 text-yellow-600"></i>Quick Actions
                </h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.jobs.edit', $job) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg transition flex items-center justify-center">
                        <i class="fas fa-edit mr-2"></i>Edit Job
                    </a>
                    <form action="{{ route('admin.jobs.toggle-status',$job) }}" method="POST" class="w-full">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="w-full {{ $job->is_active ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-green-600 hover:bg-green-700' }} text-white py-2 px-4 rounded-lg transition flex items-center justify-center">
                            <i class="fas fa-toggle-{{ $job->is_active ? 'on' : 'off' }} mr-2"></i>
                            {{ $job->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                    <a href="{{ route('admin.jobs.index') }}" class="w-full bg-gray-600 hover:bg-gray-700 text-white py-2 px-4 rounded-lg transition flex items-center justify-center">
                        <i class="fas fa-arrow-left mr-2"></i>Back to Jobs
                    </a>
                </div>
            </div>

            <!-- Applications Stats -->
            {{-- <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-bar mr-2 text-green-600"></i>Applications
                </h3>
                <div class="text-center py-8">
                    <i class="fas fa-file-alt text-gray-300 text-5xl mb-4"></i>
                    <p class="text-gray-600 mb-2">No applications yet</p>
                    <p class="text-sm text-gray-500">Applications will appear here when students apply</p>
                </div>
            </div> --}}
        </div>
    </div>
</div>
@endsection