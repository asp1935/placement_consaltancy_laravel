@extends('admin.layout')

@section('page-title', 'Manage Students')

@section('content')
    <!-- Header Section -->
    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">All Students</h2>
            <p class="text-gray-600 mt-1">Manage student profiles and subscriptions</p>
        </div>
        {{-- <a href=""
            class="bg-gradient-to-r from-purple-600 to-pink-600 hover:from-purple-700 hover:to-pink-700 text-white px-6 py-3 rounded-lg shadow-md transition transform hover:scale-105">
            <i class="fas fa-user-plus mr-2"></i>Add New Student
        </a> --}}
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Students</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $students->total() }}</p>
                </div>
                <i class="fas fa-users text-purple-500 text-3xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Active</p>
                    <p class="text-2xl font-bold text-gray-800">
                        {{ \App\Models\Student::where('status', 'active')->count() }}</p>
                </div>
                <i class="fas fa-user-check text-green-500 text-3xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">New</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Student::where('status', 'new')->count() }}
                    </p>
                </div>
                <i class="fas fa-user-plus text-yellow-500 text-3xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">With Plans</p>
                    <p class="text-2xl font-bold text-gray-800">0
                    </p>
                </div>
                <i class="fas fa-crown text-blue-500 text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" action="" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" placeholder="Search by name or email..." value="{{ request('search') }}"
                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                <option value="">All Status</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>New</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>Expired</option>
            </select>
            <select name="plan" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                <option value="">All Plans</option>
                @foreach (\App\Models\Plan::all() as $p)
                    <option value="{{ $p->id }}" {{ request('plan') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg transition">
                <i class="fas fa-search mr-2"></i>Search
            </button>
        </form>
    </div>

    <!-- Students Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-purple-600 to-pink-600">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase">Student</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase">Contact</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase">Education</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase">Experience</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase">Plan</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase">Status</th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-white uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($students as $student)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=random"
                                        class="w-10 h-10 rounded-full mr-3" alt="{{ $student->name }}">
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">{{ $student->name }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $student->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $student->email }}</div>
                                <div class="text-xs text-gray-500">{{ $student->phone ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->education->degree ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $student->experience_years ?? 0 }} years</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($student->currentPlan)
                                    <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">
                                        {{ $student->currentPlan->plan->name }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-500">No Plan</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($student->status == 'active')
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                @elseif($student->status == 'new')
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">New</span>
                                @elseif($student->status == 'expired')
                                    <span
                                        class="px-2 py-1 text-xs rounded-full bg-orange-100 text-orange-800">Expired</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('admin.students.show', $student) }}"
                                        class="text-blue-600 hover:text-blue-900" title="View">
                                        <i class="fas fa-eye text-lg"></i>
                                    </a>
                                    {{-- <a href="" class="text-green-600 hover:text-green-900" title="Edit">
                                        <i class="fas fa-edit text-lg"></i>
                                    </a> --}}
                                    <button
                                        onclick="openPlanModal({{ $student->id }}, '{{ $student->name }}', {{ $student->plan_id ?? 'null' }})"
                                        class="text-purple-600 hover:text-purple-900" title="Assign Plan">
                                        <i class="fas fa-crown text-lg"></i>
                                    </button>
                                    <button onclick="openPasswordModal({{ $student->id }}, '{{ $student->name }}')"
                                        class="text-orange-600 hover:text-orange-900" title="Update Password">
                                        <i class="fas fa-key text-lg"></i>
                                    </button>
                                    <form action="" method="POST" class="inline"
                                        onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                            <i class="fas fa-trash text-lg"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <i class="fas fa-users text-gray-300 text-6xl mb-4"></i>
                                <h3 class="text-xl font-semibold text-gray-700 mb-2">No Students Found</h3>
                                <p class="text-gray-500">Add your first student to get started</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="bg-gray-50 px-6 py-4">
                {{ $students->links() }}
            </div>
        @endif
    </div>

    <!-- Plan Assignment Modal -->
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
                    <p class="text-sm text-gray-600 mb-2">Student: <strong id="studentName"></strong></p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-crown mr-2 text-purple-600"></i>Select Plan
                    </label>
                    <select id="planSelect" name="plan_id" required
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500">
                        <option value="">Select Plan</option>
                        @foreach (\App\Models\Plan::where('is_active', true)->get() as $plan)
                            <option value="{{ $plan->id }}">{{ $plan->name }} - ₹{{ $plan->price }}
                                ({{ $plan->duration_days }} days)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg transition">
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

    <!-- Password Update Modal -->
    <div id="passwordModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-lg max-w-md w-full p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Update Password</h3>
                <button onclick="closePasswordModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <form id="passwordForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-2">Student: <strong id="passwordStudentName"></strong></p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-orange-600"></i>New Password
                    </label>
                    <div class="relative">
                        <input type="password" id="newPassword" name="password" required minlength="6"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500"
                            placeholder="Enter new password">
                        <button type="button" onclick="togglePassword('newPassword', 'toggleIconNew')"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                            <i id="toggleIconNew" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1 new-password-error">Minimum 6 characters</p>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-lock mr-2 text-orange-600"></i>Confirm Password
                    </label>
                    <div class="relative">
                        <input type="password" id="confirmPassword" name="password_confirmation" required minlength="6"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500"
                            placeholder="Confirm new password">
                        <button type="button" onclick="togglePassword('confirmPassword', 'toggleIconConfirm')"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700">
                            <i id="toggleIconConfirm" class="fas fa-eye"></i>
                        </button>
                    </div>
                    <p class="text-xs text-red-500 mt-1 confirm-password-error"></p>

                </div>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg transition">
                        <i class="fas fa-check mr-2"></i>Update Password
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
        function openPlanModal(studentId, studentName, currentPlanId) {
            document.getElementById('planModal').classList.remove('hidden');
            document.getElementById('studentName').textContent = studentName;
            document.getElementById('planForm').action = `/admin/students/${studentId}/assign-plan`;
            document.getElementById('planSelect').value = currentPlanId || '';
        }

        function closePlanModal() {
            document.getElementById('planModal').classList.add('hidden');
        }

        function openPasswordModal(studentId, studentName) {
            document.getElementById('passwordModal').classList.remove('hidden');
            document.getElementById('passwordStudentName').textContent = studentName;
            document.getElementById('passwordForm').action = `/admin/students/${studentId}/update-password`;
            document.getElementById('newPassword').value = '';
            document.getElementById('confirmPassword').value = '';
            clearPasswordErrors();
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').classList.add('hidden');
            clearPasswordErrors();
        }

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }

        function clearPasswordErrors() {
            document.querySelector('.new-password-error').textContent = '';
            document.querySelector('.confirm-password-error').textContent = '';
            document.getElementById('newPassword').classList.remove('border-red-500');
            document.getElementById('confirmPassword').classList.remove('border-red-500');
            document.getElementById('newPassword').classList.add('border-gray-300');
            document.getElementById('confirmPassword').classList.add('border-gray-300');
        }

        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            clearPasswordErrors();

            const newPassword = document.getElementById('newPassword');
            const confirmPassword = document.getElementById('confirmPassword');
            const newError = document.querySelector('.new-password-error');
            const confirmError = document.querySelector('.confirm-password-error');

            let valid = true;

            if (newPassword.value.trim().length < 6) {
                newError.textContent = 'Password must be at least 6 characters long.';
                newPassword.classList.replace('border-gray-300', 'border-red-500');
                valid = false;
            }

            if (newPassword.value.trim() !== confirmPassword.value.trim()) {
                confirmError.textContent = 'Passwords do not match.';
                confirmPassword.classList.replace('border-gray-300', 'border-red-500');
                valid = false;
            }

            if (!valid) e.preventDefault();
        });

        document.getElementById('passwordModal').addEventListener('click', function(e) {
            if (e.target === this) closePasswordModal();
        });
        // Close modals when clicking outside
        document.getElementById('planModal').addEventListener('click', function(e) {
            if (e.target === this) closePlanModal();
        });

        // document.getElementById('passwordModal').addEventListener('click', function(e) {
        //     if (e.target === this) closePasswordModal();
        // });
    </script>
@endsection
