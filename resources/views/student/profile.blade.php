@extends('student.layout')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2">My Profile</h1>
            <p class="text-gray-600">Manage your personal and professional information</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Profile Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden sticky top-6">
                    <!-- Header -->
                    <div class="h-24 bg-gradient-to-r from-indigo-600 to-purple-600"></div>

                    <!-- Profile Info -->
                    <div class="px-6 pb-6">
                        <!-- Avatar -->
                        <div class="flex justify-center -mt-12 mb-4">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&size=100&background=random"
                                class="w-24 h-24 rounded-full border-4 border-white shadow-lg" alt="{{ $student->name }}">
                        </div>

                        <!-- Name -->
                        <h2 class="text-xl font-bold text-gray-800 text-center mb-1">{{ $student->name }}</h2>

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

                        <!-- Contact Info -->
                        <div class="space-y-3 text-sm mb-6">
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-envelope w-5 text-indigo-600"></i>
                                <span class="ml-2 truncate">{{ $student->email }}</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-phone w-5 text-indigo-600"></i>
                                <span class="ml-2">{{ $student->phone ?? 'Not provided' }}</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-birthday-cake w-5 text-indigo-600"></i>
                                <span
                                    class="ml-2">{{ $student->dob ? $student->dob->format('M d, Y') : 'Not provided' }}</span>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <i class="fas fa-venus-mars w-5 text-indigo-600"></i>
                                <span class="ml-2 capitalize">{{ $student->gender ?? 'Not provided' }}</span>
                            </div>
                        </div>

                        <!-- Edit Button -->
                        <a href="{{ route('student.editProfile') }}"
                            class="block w-full
                            text-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition
                            font-semibold mb-3">
                            <i class="fas fa-edit mr-2"></i>Edit Profile
                        </a>

                        <!-- Change Password Button -->
                        <button onclick="openPasswordModal()"
                            class="block w-full text-center bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg transition font-semibold">
                            <i class="fas fa-lock mr-2"></i>Change Password
                        </button>
                    </div>
                </div>

                <!-- Quick Stats -->
                {{-- <div class="bg-white rounded-lg shadow-lg p-6 mt-6">
                    <h3 class="font-bold text-gray-800 mb-4">Quick Stats</h3>

                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-gray-600">Applications</span>
                                <span class="text-lg font-bold text-indigo-600">0</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-gray-600">Shortlisted</span>
                                <span class="text-lg font-bold text-purple-600">0</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-gray-600">Accepted</span>
                                <span class="text-lg font-bold text-green-600">0</span>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-gray-600">Plan Status</span>
                                @if ($student->plan)
                                    <span class="text-lg font-bold text-blue-600">{{ $student->plan->name }}</span>
                                @else
                                    <span class="text-lg font-bold text-gray-400">None</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

            <!-- Profile Content -->
            <div class="lg:col-span-3 space-y-6">
                <!-- Personal Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-3">
                        <i class="fas fa-user mr-2 text-indigo-600"></i>Personal Information
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Full Name</label>
                            <p class="text-gray-900 font-semibold">{{ $student->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Email Address</label>
                            <p class="text-gray-900 font-semibold">{{ $student->email }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Phone Number</label>
                            <p class="text-gray-900 font-semibold">{{ $student->phone ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Gender</label>
                            <p class="text-gray-900 font-semibold capitalize">{{ $student->gender ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Date of Birth</label>
                            <p class="text-gray-900 font-semibold">
                                {{ $student->dob ? $student->dob->format('M d, Y') : 'Not provided' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Address Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-3">
                        <i class="fas fa-map-marker-alt mr-2 text-indigo-600"></i>Address Information
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-600 mb-1">Address</label>
                            <p class="text-gray-900 font-semibold">{{ $student->address ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">City</label>
                            <p class="text-gray-900 font-semibold">{{ $student->city ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">State</label>
                            <p class="text-gray-900 font-semibold">{{ $student->state ?? 'Not provided' }}</p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-600 mb-1">Country</label>
                            <p class="text-gray-900 font-semibold">{{ $student->country ?? 'Not provided' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Professional Information -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-3">
                        <i class="fas fa-briefcase mr-2 text-indigo-600"></i>Professional Information
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Education</label>
                            <p class="text-gray-900 font-semibold">{{ $student->education->degree ?? 'Not provided' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Preferred Category</label>
                            <p class="text-gray-900 font-semibold">{{ $student->jobCategory->name ?? 'Not selected' }}</p>
                        </div>

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Experience (Years)</label>
                            <p class="text-gray-900 font-semibold">{{ $student->experience_years ?? 0 }} years</p>
                        </div>

                        {{-- <div>
                            <label class="block text-sm text-gray-600 mb-1">Resume</label>
                            @if ($student->resume)
                                <a href="{{ asset('storage/' . $student->resume) }}" target="_blank"
                                    class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                    <i class="fas fa-file-pdf mr-1"></i>Download Resume
                                </a>
                            @else
                                <p class="text-gray-600">Not uploaded</p>
                            @endif
                        </div> --}}

                        <div class="md:col-span-2">
                            <label class="block text-sm text-gray-600 mb-1">Skills</label>
                            @if (!empty($student->skills) && count($student->skills) > 0)
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($student->skills as $skill)
                                        <span
                                            class="px-3 py-1 bg-indigo-100 text-indigo-800 text-xs rounded-full font-medium">
                                            {{ trim($skill) }}
                                        </span>
                                    @endforeach
                                </div>
                                {{-- <p class="text-xs text-gray-500 mt-2">
                                    Total: {{ count($student->skills) }} skill{{ count($student->skills) > 1 ? 's' : '' }}
                                </p> --}}
                            @else
                                <p class="text-gray-600">No skills added</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Subscription Plan -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center border-b pb-3">
                        <i class="fas fa-crown mr-2 text-yellow-600"></i>Subscription Plan
                    </h2>

                    @if ($student->plan)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Current Plan</label>
                                <p class="text-gray-900 font-semibold text-lg">{{ $student->plan->name }}</p>
                            </div>

                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Plan Price</label>
                                <p class="text-gray-900 font-semibold text-lg">₹{{ number_format($student->plan->price) }}
                                </p>
                            </div>

                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Valid Until</label>
                                @if ($student->plan_expiry)
                                    <p class="text-gray-900 font-semibold">{{ $student->plan_expiry->format('M d, Y') }}
                                    </p>
                                    @if ($student->plan_expiry < now())
                                        <span class="text-xs text-red-600 mt-1">Expired</span>
                                    @else
                                        <span
                                            class="text-xs text-green-600 mt-1">{{ $student->plan_expiry->diffForHumans() }}</span>
                                    @endif
                                @else
                                    <p class="text-gray-600">Not set</p>
                                @endif
                            </div>

                            {{-- <div>
                                <label class="block text-sm text-gray-600 mb-1">Applications Used</label>
                                <p class="text-gray-900 font-semibold">
                                    {{ $student->applications_used }} / {{ $student->plan->job_applications_limit }}
                                </p>
                            </div> --}}
                        </div>

                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
                            <p class="text-sm text-blue-800 mb-3">{{ $student->plan->features }}</p>
                        </div>

                        {{-- <a href="" onclick="return confirmPlanRenewal()"
                            class="block mt-4 text-center bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-lg transition font-semibold">
                            <i class="fas fa-sync mr-2"></i>Renew Plan
                        </a> --}}
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-crown text-gray-300 text-6xl mb-4"></i>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">No Active Plan</h3>
                            <p class="text-gray-600 mb-4">Subscribe to a plan to start applying for jobs</p>
                            <a href=""
                                class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg transition font-semibold">
                                <i class="fas fa-crown mr-2"></i>Choose Plan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div id="passwordModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-2xl font-bold text-gray-800">
                    <i class="fas fa-lock mr-2 text-indigo-600"></i>Change Password
                </h3>
                <button onclick="closePasswordModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                    <ul class="text-red-600 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded-lg text-green-600">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('student.updatePassword') }}" method="POST" id="passwordForm">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Current Password *</label>
                    <input type="password" name="current_password" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @error('current_password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">New Password *</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password *</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-lg transition font-semibold">
                        <i class="fas fa-check mr-2"></i>Update
                    </button>
                    <button type="button" onclick="closePasswordModal()"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 px-6 py-3 rounded-lg transition">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPasswordModal() {
            document.getElementById('passwordModal').classList.remove('hidden');
            // Clear form when opening modal
            document.getElementById('passwordForm').reset();
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').classList.add('hidden');
        }

        function confirmPlanRenewal() {
            return confirm('Are you sure you want to renew your subscription plan?');
        }

        // Close modal when clicking outside
        document.getElementById('passwordModal').addEventListener('click', function(e) {
            if (e.target === this) closePasswordModal();
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closePasswordModal();
        });

        // Form submission with loading state
        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;

            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Updating...';
            submitBtn.disabled = true;

            // Form will submit normally
        });
    </script>
@endsection
