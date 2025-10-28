<!-- resources/views/admin/students/show.blade.php -->
@extends('admin.layout')

@section('page-title', 'Student Details - ' . $student->name)

@section('content')
    <!-- Header & Navigation -->
    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <a href="{{ route('admin.students.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-block">
                <i class="fas fa-arrow-left mr-2"></i>Back to Students
            </a>
            <h1 class="text-3xl font-bold text-gray-800">{{ $student->name }}</h1>
            <p class="text-gray-600 mt-1">ID: #{{ $student->id }}</p>
        </div>

        <div class="flex gap-3 w-full md:w-auto">
            {{-- <a href="{{ route('admin.students.edit', $student) }}" class="flex-1 md:flex-none bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition text-center">
            <i class="fas fa-edit mr-2"></i>Edit
        </a> --}}
            <button onclick="openStatusModal({{ $student->id }}, '{{ $student->status }}')"
                class="flex-1 md:flex-none bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg transition text-center">
                <i class="fas fa-sync mr-2"></i>Update Status
            </button>
        </div>
    </div>

    <!-- Stats Cards -->
    {{-- <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Applications</p>
                    <p class="text-3xl font-bold text-gray-800">{{ 0 }}</p>
                </div>
                <i class="fas fa-file-alt text-blue-500 text-3xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Pending</p>
                    <p class="text-3xl font-bold text-gray-800">{{ 0 }}</p>
                </div>
                <i class="fas fa-hourglass-half text-yellow-500 text-3xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Shortlisted</p>
                    <p class="text-3xl font-bold text-gray-800">{{ 0 }}</p>
                </div>
                <i class="fas fa-star text-purple-500 text-3xl"></i>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Accepted</p>
                    <p class="text-3xl font-bold text-gray-800">{{ 0 }}</p>
                </div>
                <i class="fas fa-check-circle text-green-500 text-3xl"></i>
            </div>
        </div>
    </div> --}}

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Profile Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Profile Card -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="h-24 bg-gradient-to-r from-purple-600 to-pink-600"></div>

                <div class="px-6 pb-6">
                    <!-- Avatar -->
                    <div class="flex justify-center -mt-12 mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&size=100&background=random"
                            class="w-24 h-24 rounded-full border-4 border-white shadow-lg" alt="{{ $student->name }}">
                    </div>

                    <!-- Status Badge -->
                    <div class="text-center mb-4">
                        @if ($student->status == 'active')
                            <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-800 font-semibold">
                                <i class="fas fa-check-circle mr-1"></i>Active
                            </span>
                        @elseif($student->status == 'new')
                            <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 font-semibold">
                                <i class="fas fa-star mr-1"></i>New
                            </span>
                        @elseif($student->status == 'expired')
                            <span class="px-3 py-1 text-xs rounded-full bg-orange-100 text-orange-800 font-semibold">
                                <i class="fas fa-exclamation mr-1"></i>Expired
                            </span>
                        @else
                            <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-800 font-semibold">
                                <i class="fas fa-pause-circle mr-1"></i>Inactive
                            </span>
                        @endif
                    </div>

                    <!-- Contact Details -->
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start">
                            <i class="fas fa-envelope w-5 text-purple-600 mt-1"></i>
                            <div class="ml-3">
                                <p class="text-gray-600 text-xs">Email</p>
                                <p class="text-gray-900 font-semibold break-all">{{ $student->email }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-phone w-5 text-purple-600 mt-1"></i>
                            <div class="ml-3">
                                <p class="text-gray-600 text-xs">Phone</p>
                                <p class="text-gray-900 font-semibold">{{ $student->phone ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-venus-mars w-5 text-purple-600 mt-1"></i>
                            <div class="ml-3">
                                <p class="text-gray-600 text-xs">Gender</p>
                                <p class="text-gray-900 font-semibold capitalize">{{ $student->gender ?? 'N/A' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <i class="fas fa-birthday-cake w-5 text-purple-600 mt-1"></i>
                            <div class="ml-3">
                                <p class="text-gray-600 text-xs">Date of Birth</p>
                                <p class="text-gray-900 font-semibold">
                                    {{ $student->dob ? $student->dob->format('M d, Y') : 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Address Card -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-map-marker-alt mr-2 text-purple-600"></i>Address
                </h3>

                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600 text-xs">Address</p>
                        <p class="text-gray-900">{{ $student->address ?? 'Not provided' }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-600 text-xs">City</p>
                            <p class="text-gray-900 font-semibold">{{ $student->city ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-xs">State</p>
                            <p class="text-gray-900 font-semibold">{{ $student->state ?? 'N/A' }}</p>
                        </div>
                    </div>

                    <div>
                        <p class="text-gray-600 text-xs">Country</p>
                        <p class="text-gray-900 font-semibold">{{ $student->country ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <!-- Plan Card -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4">
                    <h3 class="text-lg font-bold text-white flex items-center">
                        <i class="fas fa-crown mr-2"></i>Subscription Plan
                    </h3>
                </div>
                @php
                    $currentPlan = $student->studentPlans->first(); // or filter by status 'active'
                @endphp
                <div class="p-6">
                    @if ($currentPlan && $currentPlan->plan)
                        @php
                            $startDate = \Carbon\Carbon::parse($currentPlan->start_date);
                            $endDate = \Carbon\Carbon::parse($currentPlan->end_date);
                            $isExpired = $endDate->isPast();
                        @endphp
                        <div class="space-y-3 mb-4">
                            <div class="grid grid-cols-2 gap-4">

                                <div>
                                    <p class="text-gray-600 text-xs">Plan Name</p>
                                    <p class="text-lg font-bold text-gray-900">{{ $currentPlan->plan->name }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-xs">Status</p>
                                    <p class="font-semibold {{ $isExpired ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $isExpired ? 'Expired' : ucfirst($currentPlan->status) }}
                                    </p>
                                </div>
                            </div> 

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-600 text-xs">Price</p>
                                    <p class="font-semibold text-gray-900">
                                        ₹{{ number_format($currentPlan->plan->price) }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-xs">Duration</p>
                                    <p class="font-semibold text-gray-900">
                                        {{ $currentPlan->plan->duration_days }} days</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-gray-600 text-xs">Start Date</p>
                                    <p class="font-semibold text-gray-900">{{ $startDate->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <p class="text-gray-600 text-xs">Valid Until</p>
                                    <p class="font-semibold {{ $isExpired ? 'text-red-600' : 'text-green-600' }}">
                                        {{ $endDate->format('M d, Y') }}
                                        @if ($isExpired)
                                            <span class="text-xs">(Expired)</span>
                                        @endif
                                    </p>
                                </div>
                            </div>




                        </div>

                        <button onclick="openPlanModal({{ $student->id }}, '{{ $student->name }}')"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm font-semibold">
                            <i class="fas fa-sync mr-2"></i>Update Plan
                        </button>
                    @else
                        <div class="text-center py-6">
                            <i class="fas fa-crown text-gray-300 text-4xl mb-2"></i>
                            <p class="text-gray-600">No active plan</p>
                            <button onclick="openPlanModal({{ $student->id }}, '{{ $student->name }}')"
                                class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition text-sm font-semibold">
                                <i class="fas fa-plus mr-2"></i>Assign Plan
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Professional Info Card -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-briefcase mr-2 text-purple-600"></i>Professional
                </h3>

                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600 text-xs">Education</p>
                        <p class="text-gray-900 font-semibold">{{ $student->education->degree ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-xs">Preferred Category</p>
                        <p class="text-gray-900 font-semibold">{{ $student->jobCategory->name ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-600 text-xs">Experience</p>
                        <p class="text-gray-900 font-semibold">{{ $student->experience_years ?? 0 }} years</p>
                    </div>

                    @if ($student->resume)
                        <div>
                            <p class="text-gray-600 text-xs mb-2">Resume</p>
                            <a href="{{ asset('storage/' . $student->resume) }}" target="_blank"
                                class="inline-block bg-red-100 hover:bg-red-200 text-red-700 px-3 py-1 rounded text-xs font-semibold">
                                <i class="fas fa-file-pdf mr-1"></i>Download
                            </a>
                        </div>
                    @endif

                    @if ($student->skills)
                        <div>
                            <p class="text-gray-600 text-xs mb-2">Skills</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach ($student->skills as $skill)
                                    <span class="px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">
                                        {{ trim($skill) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Applications -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-file-alt mr-3"></i>Job Applications ({{ $student->applications->count() }})
                    </h3>
                </div>

                <!-- Applications List -->
                @if ($student->applications->count() > 0)
                <div class="divide-y divide-gray-200">
                    @foreach ($student->applications()->with('companyJob')->orderBy('created_at', 'desc')->get() as $application)
                        <div class="p-6 hover:bg-gray-50 transition">
                            <!-- Job Header -->
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex-1">
                                    <h4 class="text-lg font-bold text-gray-900">{{ $application->companyJob->job_title  ?? 'Job deleted'}}</h4>
                                    <p class="text-gray-600 text-sm">
                                        <i class="fas fa-building mr-1"></i>{{ $application->companyJob->company_name ?? "/"}}
                                    </p>
                                </div>
                                {{-- <span class="px-3 py-1 text-xs rounded-full font-semibold
                                    @if ($application->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($application->status == 'reviewed') bg-blue-100 text-blue-800
                                    @elseif($application->status == 'shortlisted') bg-purple-100 text-purple-800
                                    @elseif($application->status == 'accepted') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    {{ ucfirst($application->status) }}
                                </span> --}}
                            </div>

                            <!-- Job Details -->
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600 mb-4 p-3 bg-gray-50 rounded">
                                <div>
                                    <span class="block text-gray-500 text-xs">Location</span>
                                    <span class="font-semibold">{{ $application->companyJob->location }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs">Job Type</span>
                                    <span class="font-semibold">{{ $application->companyJob->jobType->name }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs">Experience</span>
                                    <span class="font-semibold">{{ $application->companyJob->min_exp }}-{{ $application->companyJob->max_exp }} yrs</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs">Applied On</span>
                                    <span class="font-semibold">{{ $application->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>

                            

                            <!-- Status Update -->
                            {{-- <div class="flex gap-2 items-center">
                                <form action="" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()" 
                                            class="px-3 py-1 text-xs border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 cursor-pointer">
                                        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                        <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlisted</option>
                                        <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </form>

                                <a href="" 
                                   class="text-blue-600 hover:text-blue-900 text-sm font-semibold">
                                    <i class="fas fa-eye mr-1"></i>View
                                </a>

                                <a href="" 
                                   class="text-red-600 hover:text-red-900 text-sm font-semibold">
                                    <i class="fas fa-download mr-1"></i>PDF
                                </a>
                            </div> --}}
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="p-12 text-center">
                    <i class="fas fa-inbox text-gray-300 text-6xl mb-4"></i>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">No Applications</h4>
                    <p class="text-gray-600">This student hasn't applied to any jobs yet</p>
                </div>
            @endif
            </div>
        </div>
    </div>

    <!-- Plan Modal -->
    <div id="planModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Assign Plan</h3>
                <button onclick="closePlanModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="planForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <p class="text-sm text-gray-600">Student: <strong id="planStudentName"></strong></p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-crown mr-2 text-yellow-600"></i>Select Plan
                    </label>
                    <select id="planSelect" name="plan_id" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Plan</option>
                        @foreach (\App\Models\Plan::where('is_active', true)->get() as $plan)
                            <option value="{{ $plan->id }}">
                                {{ $plan->name }} - ₹{{ number_format($plan->price) }} ({{ $plan->duration_days }}
                                days)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition font-semibold">
                        <i class="fas fa-check mr-2"></i>Assign Plan
                    </button>
                    <button type="button" onclick="closePlanModal()"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Status Modal -->
    <div id="statusModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Update Status</h3>
                <button onclick="closeStatusModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form  id="statusForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-sync mr-2 text-yellow-600"></i>Select Status
                    </label>
                    <select id="statusSelect" name="status" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        {{-- <option value="new">New</option> --}}
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        {{-- <option value="expired">Expired</option> --}}
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-3 rounded-lg transition font-semibold">
                        <i class="fas fa-save mr-2"></i>Update
                    </button>
                    <button type="button" onclick="closeStatusModal()"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPlanModal(studentId, studentName) {
            document.getElementById('planModal').classList.remove('hidden');
            document.getElementById('planStudentName').textContent = studentName;
            document.getElementById('planForm').action = `/admin/students/${studentId}/assign-plan`;
        }

        function closePlanModal() {
            document.getElementById('planModal').classList.add('hidden');
        }

        function openStatusModal(studentId, currentStatus) {
            document.getElementById('statusModal').classList.remove('hidden');
            document.getElementById('statusSelect').value = currentStatus;
            document.getElementById('statusForm').action = `/admin/students/${studentId}/update-status`;
        }

        function closeStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }

        // Close modals on outside click
        document.getElementById('planModal')?.addEventListener('click', function(e) {
            if (e.target === this) closePlanModal();
        });

        document.getElementById('statusModal')?.addEventListener('click', function(e) {
            if (e.target === this) closeStatusModal();
        });
    </script>
@endsection
