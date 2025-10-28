<!-- resources/views/admin/education/index.blade.php -->
@extends('admin.layout')

@section('page-title', 'Education Degrees')

@section('content')
    <!-- Header Section -->
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Education Degrees</h2>
        <p class="text-gray-600 mt-1">Manage educational qualifications like Bachelor's, Master's, PhD, etc.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Add/Edit Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden sticky top-6">
                <!-- Form Header -->
                <div class="bg-gradient-to-r from-pink-600 to-rose-600 px-6 py-4">
                    <h3 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i>
                        <span id="formTitle">Add Degree</span>
                    </h3>
                </div>

                <!-- Form Body -->
                <form id="educationForm" action="{{ route('admin.education.store') }}" method="POST" class="p-6">
                    @csrf
                    <input type="hidden" id="formMethod" name="_method" value="POST">
                    <input type="hidden" id="educationId" value="">

                    <!-- Degree Name -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-graduation-cap mr-2 text-pink-600"></i>Degree Name *
                        </label>
                        <input type="text" id="degreeName" name="degree" required value="{{ old('degree') }}"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-pink-500 focus:border-pink-500 transition"
                            placeholder="e.g., Bachelor's, Master's, PhD" autofocus>
                        @error('degree')
                            <span class="text-red-500 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </span>
                        @enderror
                    </div>

                    <!-- Info Box -->
                    <div class="mb-6 p-3 bg-pink-50 border-l-4 border-pink-500 rounded">
                        <p class="text-xs text-pink-800">
                            <i class="fas fa-info-circle mr-1"></i>
                            <strong>Common degrees:</strong> Bachelor's (B.Tech, BBA, BA), Master's (M.Tech, MBA, MA), PhD,
                            Diploma, 10th, 12th
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-2">
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-pink-600 to-rose-600 hover:from-pink-700 hover:to-rose-700 text-white font-semibold px-6 py-3 rounded-lg transition transform hover:scale-105 shadow-md">
                            <i class="fas fa-save mr-2"></i>
                            <span id="submitButtonText">Add Degree</span>
                        </button>

                        <button type="button" id="cancelButton" onclick="resetForm()"
                            class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition hidden">
                            <i class="fas fa-times mr-2"></i>Cancel Edit
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Education Table -->
        <div class="lg:col-span-2">
            <!-- Stats Card -->
            <div class="bg-white rounded-lg shadow p-6 mb-6 border-l-4 border-pink-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Degrees</p>
                        <p class="text-3xl font-bold text-gray-800">{{ $educations->total() }}</p>
                    </div>
                    <div
                        class="w-16 h-16 bg-gradient-to-br from-pink-500 to-rose-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-2xl"></i>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gradient-to-r from-pink-600 to-rose-600">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                    <i class="fas fa-hashtag mr-2"></i>ID
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                    <i class="fas fa-tag mr-2"></i>Degree Name
                                </th>
                                {{-- <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                    <i class="fas fa-briefcase mr-2"></i>Jobs Count
                                </th> --}}
                                {{-- <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                    <i class="fas fa-calendar mr-2"></i>Created
                                </th> --}}
                                <th class="px-6 py-4 text-center text-xs font-semibold text-white uppercase tracking-wider">
                                    <i class="fas fa-cog mr-2"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($educations as $id=>$degree)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="text-sm font-medium text-gray-900">{{ $id+1 }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div
                                                class="w-10 h-10 bg-gradient-to-br from-pink-500 to-rose-500 rounded-lg flex items-center justify-center mr-3">
                                                <i class="fas fa-graduation-cap text-white"></i>
                                            </div>
                                            <div>
                                                <div class="text-sm font-bold text-gray-900">{{ $degree->degree }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    {{-- <td class="px-6 py-4 whitespace-nowrap">
                                        <span
                                            class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                             {{ $degree->jobs->count() }} Jobs
                                        </span>
                                    </td> --}}
                                    {{-- <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $degree->created_at->format('M d, Y') }}
                                    </td> --}}
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                        <div class="flex items-center justify-center space-x-3">
                                            <button onclick="editEducation({{ $degree->id }}, '{{ $degree->degree }}')"
                                                class="text-blue-600 hover:text-blue-900 transition" title="Edit">
                                                <i class="fas fa-edit text-lg"></i>
                                            </button>
                                            <form action="{{ route('admin.education.destroy', $degree) }}" method="POST"
                                                class="inline"
                                                onsubmit="return confirm('Are you sure you want to delete this degree?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 transition"
                                                    title="Delete">
                                                    <i class="fas fa-trash text-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <i class="fas fa-graduation-cap text-gray-300 text-6xl mb-4"></i>
                                            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Degrees Found</h3>
                                            <p class="text-gray-500">Add your first degree using the form on the left</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($educations->hasPages())
                    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                        {{ $educations->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        function editEducation(id, degree) {
            // Update form title and button
            document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Degree';
            document.getElementById('submitButtonText').textContent = 'Update Degree';

            // Show cancel button
            document.getElementById('cancelButton').classList.remove('hidden');

            // Set form values
            document.getElementById('degreeName').value = degree;
            document.getElementById('educationId').value = id;

            // Update form action and method
            document.getElementById('educationForm').action = '/admin/education/' + id;
            document.getElementById('formMethod').value = 'PUT';

            // Scroll to form on mobile
            if (window.innerWidth < 1024) {
                document.getElementById('educationForm').scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }

            // Focus on input
            document.getElementById('degreeName').focus();
        }

        function resetForm() {
            // Reset form title and button
            document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus-circle mr-2"></i>Add Degree';
            document.getElementById('submitButtonText').textContent = 'Add Degree';

            // Hide cancel button
            document.getElementById('cancelButton').classList.add('hidden');

            // Clear form values
            document.getElementById('degreeName').value = '';
            document.getElementById('educationId').value = '';

            // Reset form action and method
            document.getElementById('educationForm').action = '{{ route('admin.education.store') }}';
            document.getElementById('formMethod').value = 'POST';

            // Focus on input
            document.getElementById('degreeName').focus();
        }

        // Auto-hide success/error messages after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.bg-green-100, .bg-red-100');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>
@endsection
