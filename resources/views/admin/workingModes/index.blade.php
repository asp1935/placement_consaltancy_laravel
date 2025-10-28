@extends('admin.layout')

@section('page-title', 'Working Modes')

@section('content')
<!-- Header Section -->
<div class="mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Working Modes</h2>
    <p class="text-gray-600 mt-1">Manage working modes like Remote, On-site, Hybrid, etc.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Add/Edit Form -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden sticky top-6">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-4">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-plus-circle mr-2"></i>
                    <span id="formTitle">Add Working Mode</span>
                </h3>
            </div>

            <!-- Form Body -->
            <form id="workingModeForm" action="{{ route('admin.workingModes.store') }}" method="POST" class="p-6">
                @csrf
                <input type="hidden" id="formMethod" name="_method" value="POST">
                <input type="hidden" id="workingModeId" value="">

                <!-- Working Mode Name -->
                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-laptop-house mr-2 text-indigo-600"></i>Working Mode Name *
                    </label>
                    <input 
                        type="text" 
                        id="workingModeName"
                        name="name" 
                        required 
                        value="{{ old('name') }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" 
                        placeholder="e.g., Remote, On-site, Hybrid"
                        autofocus
                    >
                    @error('name')
                        <span class="text-red-500 text-sm mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Info Box -->
                <div class="mb-6 p-3 bg-indigo-50 border-l-4 border-indigo-500 rounded">
                    <p class="text-xs text-indigo-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Common modes:</strong> Remote, On-site, Hybrid, Work from Home, Work from Office, Flexible
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="space-y-2">
                    <button 
                        type="submit" 
                        class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white font-semibold px-6 py-3 rounded-lg transition transform hover:scale-105 shadow-md"
                    >
                        <i class="fas fa-save mr-2"></i>
                        <span id="submitButtonText">Add Working Mode</span>
                    </button>
                    
                    <button 
                        type="button"
                        id="cancelButton" 
                        onclick="resetForm()"
                        class="w-full bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition hidden"
                    >
                        <i class="fas fa-times mr-2"></i>Cancel Edit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Working Modes Table -->
    <div class="lg:col-span-2">
        <!-- Stats Card -->
        <div class="bg-white rounded-lg shadow p-6 mb-6 border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Working Modes</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $workingModes->total() }}</p>
                </div>
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-full flex items-center justify-center">
                    <i class="fas fa-laptop-house text-white text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-indigo-600 to-purple-600">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                <i class="fas fa-hashtag mr-2"></i>ID
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                <i class="fas fa-tag mr-2"></i>Working Mode Name
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                <i class="fas fa-briefcase mr-2"></i>Jobs Count
                            </th>
                            {{-- <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                                <i class="fas fa-calendar mr-2"></i>Created
                            </th> --}}
                            <th class="px-6 py-4 text-center text-xs font-semibold text-white uppercase tracking-wider">
                                <i class="fas fa-cog mr-2"></i>Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($workingModes as $id=> $workingMode)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $id+1 }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-lg flex items-center justify-center mr-3">
                                        <i class="fas fa-laptop-house text-white"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-gray-900">{{ $workingMode->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $workingMode->companyJobs->count() }}  Jobs
                                </span>
                            </td>
                            {{-- <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $workingMode->created_at->format('M d, Y') }}
                            </td> --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex items-center justify-center space-x-3">
                                    <button 
                                        onclick="editWorkingMode({{ $workingMode->id }}, '{{ $workingMode->name }}')" 
                                        class="text-blue-600 hover:text-blue-900 transition" 
                                        title="Edit">
                                        <i class="fas fa-edit text-lg"></i>
                                    </button>
                                    <form action="{{ route('admin.workingModes.destroy', $workingMode) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this working mode?');">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            class="text-red-600 hover:text-red-900 transition" 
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
                                    <i class="fas fa-laptop-house text-gray-300 text-6xl mb-4"></i>
                                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Working Modes Found</h3>
                                    <p class="text-gray-500">Add your first working mode using the form on the left</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($workingModes->hasPages())
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                {{ $workingModes->links() }}
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function editWorkingMode(id, name) {
    // Update form title and button
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-edit mr-2"></i>Edit Working Mode';
    document.getElementById('submitButtonText').textContent = 'Update Working Mode';
    
    // Show cancel button
    document.getElementById('cancelButton').classList.remove('hidden');
    
    // Set form values
    document.getElementById('workingModeName').value = name;
    document.getElementById('workingModeId').value = id;
    
    // Update form action and method
    document.getElementById('workingModeForm').action = '/admin/working-modes/' + id;
    document.getElementById('formMethod').value = 'PUT';
    
    // Scroll to form on mobile
    if (window.innerWidth < 1024) {
        document.getElementById('workingModeForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    // Focus on input
    document.getElementById('workingModeName').focus();
}

function resetForm() {
    // Reset form title and button
    document.getElementById('formTitle').innerHTML = '<i class="fas fa-plus-circle mr-2"></i>Add Working Mode';
    document.getElementById('submitButtonText').textContent = 'Add Working Mode';
    
    // Hide cancel button
    document.getElementById('cancelButton').classList.add('hidden');
    
    // Clear form values
    document.getElementById('workingModeName').value = '';
    document.getElementById('workingModeId').value = '';
    
    // Reset form action and method
    document.getElementById('workingModeForm').action = '{{ route("admin.workingModes.store") }}';
    document.getElementById('formMethod').value = 'POST';
    
    // Focus on input
    document.getElementById('workingModeName').focus();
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