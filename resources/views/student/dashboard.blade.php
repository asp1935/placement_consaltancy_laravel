<!-- resources/views/student/dashboard.blade.php -->
@extends('student.layout')

@section('content')
    <!-- Welcome Section -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg p-8 text-white">
            <h1 class="text-4xl font-bold mb-2">Welcome back, {{ Auth::guard('student')->user()->name }}! 👋</h1>
            <p class="text-indigo-100">Explore job opportunities tailored for you</p>
        </div>
    </div>

    <!-- Plan Status Alert -->
    @if (!$planExists)
        <!-- No Plan Assigned -->
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-6 mb-6 rounded-lg">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl mr-4 mt-1"></i>
                <div>
                    <h3 class="font-bold text-yellow-800 text-lg mb-1">No Active Plan</h3>
                    <p class="text-yellow-700 mb-4">You can view job listings, but you need a subscription plan to apply for
                        jobs.</p>
                    <a href="#"
                        class="inline-block bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg transition">
                        <i class="fas fa-crown mr-2"></i>Subscribe to Plan
                    </a>
                </div>
            </div>
        </div>
    @elseif($planExpired)
        <!-- Plan Expired -->
        @php
            $endDate = \Carbon\Carbon::parse($currentPlan->end_date);
            $startDate = \Carbon\Carbon::parse($currentPlan->start_date);
        @endphp
        <div class="bg-red-50 border-l-4 border-red-400 p-6 mb-6 rounded-lg">
            <div class="flex items-start">
                <i class="fas fa-times-circle text-red-600 text-2xl mr-4 mt-1"></i>
                <div>
                    <h3 class="font-bold text-red-800 text-lg mb-1">Plan Expired</h3>
                    <p class="text-red-700 mb-4">
                        Your {{ $currentPlan->plan->name }} plan expired on {{ $endDate->format('M d, Y') }}.
                        You can view jobs but cannot apply. Renew to continue applying.
                    </p>
                    {{-- <a href="#"
                        class="inline-block bg-red-600 hover:bg-red-700 text-white px-6 py-2 rounded-lg transition">
                        <i class="fas fa-sync mr-2"></i>Renew Plan
                    </a> --}}
                    <p class="text-gray-500 text-sm mt-1">
                        Start Date: {{ $startDate->format('M d, Y') }}
                    </p>
                </div>
            </div>
        </div>
    @elseif(!$planActive || $accountInactive)
        <!-- Plan Disabled by Admin -->
        @php
            $endDate = \Carbon\Carbon::parse($currentPlan->end_date);
            $startDate = \Carbon\Carbon::parse($currentPlan->start_date);
        @endphp
        <div class="bg-gray-50 border-l-4 border-gray-400 p-6 mb-6 rounded-lg">
            <div class="flex items-start">
                <i class="fas fa-lock text-gray-600 text-2xl mr-4 mt-1"></i>
                <div>
                    <h3 class="font-bold text-gray-800 text-lg mb-1">Plan Disabled</h3>
                    <p class="text-gray-700 mb-4">
                        Your {{ $currentPlan->plan->name }} plan is currently inactive
                        {{ $accountInactive ? 'because your account is inactive.' : 'by admin.' }}
                        You can view jobs but cannot apply.
                    </p>
                    <p class="text-gray-500 text-sm">
                        Start Date: {{ $startDate->format('M d, Y') }} | Valid Until: {{ $endDate->format('M d, Y') }}
                    </p>
                </div>
            </div>
        </div>
    @else
        <!-- Active Plan -->
        @php
            $endDate = \Carbon\Carbon::parse($currentPlan->end_date);
            $startDate = \Carbon\Carbon::parse($currentPlan->start_date);
        @endphp
        <div class="bg-green-50 border-l-4 border-green-400 p-6 mb-6 rounded-lg">
            <div class="flex items-start justify-between">
                <div>
                    <h3 class="font-bold text-green-800 text-lg mb-1">Active Plan: {{ $currentPlan->plan->name }}</h3>
                    <p class="text-green-700 mb-1">
                        Start Date: <strong>{{ $startDate->format('M d, Y') }}</strong> |
                        Valid Until: <strong>{{ $endDate->format('M d, Y') }}</strong>
                    </p>
                    {{-- <p class="text-green-700">
                        Applications Remaining:
                        <strong>{{ $currentPlan->plan->job_applications_limit - $student->applications_used }}</strong>
                    </p> --}}
                </div>
                <i class="fas fa-check-circle text-green-600 text-3xl"></i>
            </div>
        </div>
    @endif


    <!-- Search & Filter Section -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-filter mr-2 text-indigo-600"></i>Filter Jobs
        </h2>

        <form method="GET" action="{{ route('student.dashboard') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Search -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-search mr-1"></i>Search
                </label>
                <input type="text" name="search" placeholder="Job title, company..." value="{{ request('search') }}"
                    class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
            </div>

            <!-- Experience Level -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-user-tie mr-1"></i>Experience
                </label>
                <select name="experience"
                    class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <option value="">All Levels</option>
                    <option value="fresher" {{ request('experience') == 'fresher' ? 'selected' : '' }}>Fresher (0 yrs)
                    </option>
                    <option value="junior" {{ request('experience') == 'junior' ? 'selected' : '' }}>Junior (1-3 yrs)
                    </option>
                    <option value="mid" {{ request('experience') == 'mid' ? 'selected' : '' }}>Mid-Level (3-5 yrs)
                    </option>
                    <option value="senior" {{ request('experience') == 'senior' ? 'selected' : '' }}>Senior (5+ yrs)
                    </option>
                </select>
            </div>

            <!-- Job Type -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-briefcase mr-1"></i>Job Type
                </label>
                <select name="job_type"
                    class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <option value="">All Types</option>
                    @foreach ($jobTypes as $type)
                        <option value="{{ $type->id }}" {{ request('job_type') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Job Category -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    <i class="fas fa-folder mr-1"></i>Category
                </label>
                <select name="category"
                    class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search Button -->
            <div class="flex items-end">
                <button type="submit"
                    class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-2 rounded-lg transition transform hover:scale-105">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </div>
        </form>
    </div>

    <!-- Jobs List Section -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">
            <i class="fas fa-briefcase mr-2 text-indigo-600"></i>Job Listings
        </h2>

        @if ($jobs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($jobs as $job)
                    <!-- Job Card with Updated Features -->
                    <div
                        class="bg-white rounded-lg shadow-lg border border-gray-100 overflow-hidden hover:shadow-xl transition flex flex-col h-[500px]">
                        <!-- Job Header -->
                        <div class="bg-gradient-to-r from-indigo-500 to-purple-500 px-6 py-4">
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h3 class="text-lg font-bold text-white mb-1">{{ $job->job_title }}</h3>
                                    <p class="text-indigo-100 text-sm">{{ $job->company_name }}</p>
                                </div>

                                <!-- Posted Time Badge -->
                                <div class="text-right">
                                    @php
                                        $postedTime = $job->created_at->diffForHumans();
                                        $isNew = $job->created_at->diffInDays(now()) <= 1;
                                    @endphp

                                    @if ($isNew)
                                        <span
                                            class="px-2 py-1 bg-red-500 text-white text-xs rounded-full font-bold inline-block mb-1">
                                            <i class="fas fa-bolt mr-1"></i>NEW
                                        </span>
                                    @endif
                                    <div class="text-indigo-100 text-xs">
                                        Posted {{ $postedTime }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Job Content -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <!-- Top Content -->
                            <div class="space-y-3">
                                <div class="flex items-center text-gray-600 text-sm">
                                    <i class="fas fa-map-marker-alt w-5 text-indigo-600"></i>
                                    <span class="ml-2">{{ $job->location }}</span>
                                </div>

                                <div class="flex items-center text-gray-600 text-sm">
                                    <i class="fas fa-clock w-5 text-indigo-600"></i>
                                    <span class="ml-2">{{ $job->jobType->name }}</span>
                                </div>

                                <div class="flex items-center text-gray-600 text-sm">
                                    <i class="fas fa-user-tie w-5 text-indigo-600"></i>
                                    <span class="ml-2">{{ $job->min_exp }}-{{ $job->max_exp }} years</span>
                                </div>

                                <div class="flex items-start text-gray-600 text-sm">
                                    <i class="fas fa-tag w-5 text-indigo-600 mt-1"></i>
                                    <span class="ml-2 line-clamp-2">{{ $job->jobCategory->name }}</span>
                                </div>

                                <!-- Opening Status -->
                                @php
                                    $openings = $job->openings ?? 0;
                                @endphp

                                @if ($openings > 0)
                                    <div
                                        class="flex items-center text-sm p-2 bg-green-50 rounded-lg border border-green-200">
                                        <i class="fas fa-check-circle text-green-600 w-5"></i>
                                        <span class="ml-2 text-green-700 font-medium">
                                            <strong>{{ $openings }}</strong> opening(s) available
                                        </span>
                                    </div>
                                @endif

                                <!-- Description Preview -->
                                <p class="text-gray-700 text-sm line-clamp-3">
                                    {{ $job->description }}
                                </p>

                                <!-- Badges -->
                                <div class="flex gap-2 flex-wrap">
                                    <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs rounded-full font-medium">
                                        {{ $job->jobType->name ?? 'N/A' }}
                                    </span>
                                    @if ($job->subJobCategory)
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full font-medium">
                                            {{ $job->subJobCategory->name }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Action Buttons at Bottom -->
                            <div class="flex gap-3 mt-4">
                                <!-- View Button -->
                                <button onclick='openJobViewModal(@json($job))'
                                    class="flex-1 text-center bg-indigo-100 hover:bg-indigo-200 text-indigo-800 px-4 py-2 rounded-lg transition text-sm font-semibold">
                                    <i class="fas fa-eye mr-1"></i>View
                                </button>

                                <!-- Apply Button -->
                                @if (in_array($job->id, $appliedJobIds))
                                    <!-- Already Applied -->
                                    <button type="button" disabled
                                        class="flex-1 bg-green-200 text-green-800 px-4 py-2 rounded-lg text-sm font-semibold cursor-not-allowed">
                                        <i class="fas fa-check mr-1"></i>Already Applied
                                    </button>
                                @elseif (!$canApply)
                                    <!-- Cannot Apply (plan inactive/expired) -->
                                    <button type="button" disabled
                                        title="
@if (!$planExists) Subscribe to a plan to apply
@elseif ($planExpired)
    Renew your plan to apply
@elseif (!$planActive || $accountInactive)
    Your plan or account is inactive @endif
"
                                        class="flex-1 bg-gray-300 text-gray-500 cursor-not-allowed px-4 py-2 rounded-lg text-sm font-semibold">
                                        <i class="fas fa-lock mr-1"></i>Apply
                                    </button>
                                @else
                                    <!-- Can Apply -->
                                    <button onclick="openApplyModal({{ $job->id }}, '{{ $job->job_title }}')"
                                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg transition text-sm font-semibold">
                                        <i class="fas fa-paper-plane mr-1"></i>Apply
                                    </button>
                                @endif
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if ($jobs->hasPages())
                <div class="mt-8">
                    {{ $jobs->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-lg shadow-lg p-12 text-center">
                <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">No Jobs Found</h3>
                <p class="text-gray-600 mb-4">Try adjusting your filters to find more opportunities</p>
                <a href="{{ route('student.dashboard') }}"
                    class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg transition">
                    <i class="fas fa-redo mr-2"></i>Reset Filters
                </a>
            </div>
        @endif
    </div>

    <!-- Apply Modal -->
    <div id="applyModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-lg w-full p-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-paper-plane mr-2 text-indigo-600"></i>Apply for Job
                </h3>
                <button onclick="closeApplyModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="applyForm" method="POST">
                @csrf

                <div class="mb-4">
                    <p class="text-gray-700 mb-3">
                        <strong>Job:</strong> <span id="modalJobTitle"></span>
                    </p>
                </div>

                <div class="mb-6">
                    <label class="flex items-start gap-3">
                        <input type="checkbox" name="confirm_profile" required
                            class="mt-1 w-5 h-5 text-indigo-600 border-gray-300 rounded focus:ring-2 focus:ring-indigo-500">
                        <span class="text-gray-700 text-sm">
                            I confirm that my profile information is correct and valid. I understand that providing
                            inaccurate information may affect my application.
                        </span>
                    </label>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                        <i class="fas fa-send mr-2"></i>Submit Application
                    </button>
                    <button type="button" onclick="closeApplyModal()"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </button>
                </div>
            </form>

        </div>
    </div>
    <!-- Job Details View Modal -->
    <div id="jobViewModal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50 overflow-y-auto">
        <div class="bg-white rounded-lg max-w-2xl w-full p-0 my-8">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-8 py-6 flex justify-between items-start">
                <div>
                    <h2 class="text-2xl font-bold text-white" id="viewJobTitle"></h2>
                    <p class="text-indigo-100 text-sm mt-1" id="viewCompanyName"></p>
                </div>
                <button onclick="closeJobViewModal()" class="text-white hover:text-indigo-200 transition">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="p-8 max-h-96 overflow-y-auto">
                <!-- Top Info Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 p-4 bg-gray-50 rounded-lg">
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">Location</p>
                        <p class="text-gray-900 font-bold" id="viewLocation"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">Job Type</p>
                        <p class="text-gray-900 font-bold" id="viewJobType"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">Experience</p>
                        <p class="text-gray-900 font-bold" id="viewExperience"></p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-600 font-semibold uppercase">Category</p>
                        <p class="text-gray-900 font-bold" id="viewCategory"></p>
                    </div>
                </div>

                <!-- Posted Info -->
                <div class="mb-4 p-3 bg-blue-50 rounded-lg border border-blue-200">
                    <p class="text-sm text-blue-800">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span id="viewPostedInfo"></span>
                    </p>
                </div>

                <!-- Opening Status -->
                <div id="viewOpeningStatus" class="mb-6"></div>

                <!-- Job Description -->
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-align-left mr-2 text-indigo-600"></i>Job Description
                    </h3>
                    <div class="bg-gray-50 p-4 rounded-lg text-gray-700 text-sm leading-relaxed whitespace-pre-wrap"
                        id="viewDescription">
                    </div>
                </div>

                <!-- Requirements -->
                <div id="viewRequirementsSection" class="mb-6 hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-3 flex items-center">
                        <i class="fas fa-list-check mr-2 text-indigo-600"></i>Requirements
                    </h3>
                    <div class="bg-gray-50 p-4 rounded-lg text-gray-700 text-sm leading-relaxed whitespace-pre-wrap"
                        id="viewRequirements">
                    </div>
                </div>

                <!-- Key Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <div>
                        <h4 class="font-bold text-gray-800 mb-2">
                            <i class="fas fa-graduation-cap mr-2 text-indigo-600"></i>Education
                        </h4>
                        <div id="viewEducation" class="space-y-1"></div>
                    </div>

                    <div>
                        <h4 class="font-bold text-gray-800 mb-2">
                            <i class="fas fa-laptop-house mr-2 text-indigo-600"></i>Working Mode
                        </h4>
                        <p class="text-gray-700" id="viewWorkingMode"></p>
                    </div>
                </div>

                <!-- Company Info -->
                <div class="p-4 bg-indigo-50 rounded-lg border border-indigo-200 mb-6">
                    <h4 class="font-bold text-gray-800 mb-2">
                        <i class="fas fa-building mr-2 text-indigo-600"></i>Company Information
                    </h4>
                    <p class="text-gray-700" id="viewCompanyInfo"></p>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="bg-gray-50 px-8 py-4 border-t flex gap-3">
                <button id="viewApplyBtn" onclick="switchToApplyModal()"
                    class="flex-1 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                    <i class="fas fa-paper-plane mr-2"></i>Apply Now
                </button>
                <button onclick="closeJobViewModal()"
                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition">
                    <i class="fas fa-times mr-2"></i>Close
                </button>
            </div>
        </div>
    </div>


    <script>
        function openJobViewModal(jobData) {
            document.getElementById('jobViewModal').classList.remove('hidden');

            // Set basic info
            document.getElementById('viewJobTitle').textContent = jobData.job_title;
            document.getElementById('viewCompanyName').textContent = jobData.company_name;
            document.getElementById('viewLocation').textContent = jobData.location;
            document.getElementById('viewJobType').textContent = jobData.job_type.name;
            document.getElementById('viewExperience').textContent = jobData.min_exp + '-' + jobData.max_exp + ' years';
            document.getElementById('viewCategory').textContent = jobData.job_category.name;

            // Posted info
            const postedTime = new Date(jobData.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            const postedAgo = jobData.postedAgo || 'Recently';
            document.getElementById('viewPostedInfo').textContent = `Posted on ${postedTime} (${postedAgo})`;

            // Opening status
            const openingHtml = jobData.openings > 0 &&
                `<div class="flex items-center text-sm p-3 bg-green-50 rounded-lg border border-green-200">
                    <i class="fas fa-check-circle text-green-600 w-5"></i>
                    <span class="ml-2 text-green-700 font-medium">
                        <strong>${jobData.openings}</strong> opening(s) available
                    </span>
                </div>`;
            document.getElementById('viewOpeningStatus').innerHTML = openingHtml;

            // Description
            document.getElementById('viewDescription').textContent = jobData.description;

            // Requirements
            if (jobData.requirements) {
                document.getElementById('viewRequirementsSection').classList.remove('hidden');
                document.getElementById('viewRequirements').textContent = jobData.requirements;
            } else {
                document.getElementById('viewRequirementsSection').classList.add('hidden');
            }

            // Education
            const educationHtml = jobData.educations && jobData.educations.length > 0 ?
                jobData.educations.map(e => `<p class="text-gray-700">• ${e.degree}</p>`).join('') :
                '<p class="text-gray-600 italic">Not specified</p>';
            document.getElementById('viewEducation').innerHTML = educationHtml;

            // Working Mode
            document.getElementById('viewWorkingMode').textContent = jobData.working_mode ? jobData.working_mode.name :
                'Not specified';

            // Company info
            document.getElementById('viewCompanyInfo').textContent = jobData.company_name + ' | ' + jobData.location;

            // Update apply button
            document.getElementById('viewApplyBtn').onclick = function() {
                switchToApplyModal(jobData);
            };
        }

        function closeJobViewModal() {
            document.getElementById('jobViewModal').classList.add('hidden');
        }

        function openApplyModal(jobId, jobTitle) {
            // Fetch job data and open view modal first, or directly open apply
            document.getElementById('applyModal').classList.remove('hidden');
            document.getElementById('modalJobTitle').textContent = jobTitle;
            document.getElementById('applyForm').action = `/student/jobs/${jobId}/apply`;
        }

        function switchToApplyModal(jobData) {
            closeJobViewModal();
            document.getElementById('applyModal').classList.remove('hidden');
            document.getElementById('modalJobTitle').textContent = jobData.job_title;
            document.getElementById('applyForm').action = `/student/jobs/${jobData.id}/apply`;
        }

        function closeApplyModal() {
            document.getElementById('applyModal').classList.add('hidden');
            document.getElementById('applyForm').reset();
        }

        // Close modal on outside click
        document.getElementById('jobViewModal').addEventListener('click', function(e) {
            if (e.target === this) closeJobViewModal();
        });

        document.getElementById('applyModal').addEventListener('click', function(e) {
            if (e.target === this) closeApplyModal();
        });
    </script>

@endsection
