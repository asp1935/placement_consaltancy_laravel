@extends('admin.layout')

@section('page-title', 'Job Categories')

@section('content')
<!-- Header Section -->
<div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Job Categories</h2>
        <p class="text-gray-600 mt-1">Manage all job categories for the placement portal</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.subJobCategories.create') }}" class="bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white px-6 py-3 rounded-lg shadow-md transition transform hover:scale-105">
            <i class="fas fa-plus-circle mr-2"></i>Add Sub Category
        </a>
        <a href="{{ route('admin.jobCategories.create') }}" class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-lg shadow-md transition transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>Add New Category
        </a>
    </div>
</div>

<!-- Categories Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">       
            <thead class="bg-gradient-to-r from-blue-600 to-indigo-600">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                        <i class="fas fa-hashtag mr-2"></i>ID
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                        <i class="fas fa-tag mr-2"></i>Category Name
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-white uppercase tracking-wider">
                        <i class="fas fa-layer-group mr-2"></i>Subcategories
                    </th>

                    <th class="px-6 py-4 text-center text-xs font-semibold text-white uppercase tracking-wider">
                        <i class="fas fa-cog mr-2"></i>Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($categories as $id => $category)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-medium text-gray-900">{{ $id+1 }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-500 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-folder text-white"></i>
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-900">{{ $category->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($category->subJobCategories->count() > 0)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $category->subJobCategories->count() }} subcategories
                        </span>
                        @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                            No subcategories
                        </span>
                        @endif
                    </td>
                  
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-3">
                            @if($category->subJobCategories->count() > 0)
                            <button 
                                class="text-green-600 hover:text-green-900 transition toggle-subcategories" 
                                title="Show Subcategories"
                                data-category-id="{{ $category->id }}">
                                <i class="fas fa-list text-lg"></i>
                            </button>
                            @endif
                            <a href="{{ route('admin.jobCategories.edit', $category) }}" 
                               class="text-blue-600 hover:text-blue-900 transition" 
                               title="Edit">
                                <i class="fas fa-edit text-lg"></i>
                            </a>
                            <form action="{{ route('admin.jobCategories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-600 hover:text-red-900 transition" 
                                        title="Delete">
                                    <i class="fas fa-trash text-lg"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                
                <!-- Subcategories Row (Hidden by default) -->
                @if($category->subJobCategories->count() > 0)
                <tr id="subcategories-{{ $category->id }}" class="hidden bg-gray-50">
                    <td colspan="5" class="px-6 py-4">
                        <div class="ml-10">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="text-md font-semibold text-gray-700 flex items-center">
                                    <i class="fas fa-list-ul mr-2"></i>Subcategories of {{ $category->name }}
                                </h4>
                                <a href="{{ route('admin.subJobCategories.create') }}?category_id={{ $category->id }}" 
                                   class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition flex items-center">
                                    <i class="fas fa-plus-circle mr-2"></i>Add Subcategory
                                </a>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 bg-white rounded-lg shadow-sm">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Name
                                            </th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Parent Category
                                            </th>
                                           
                                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($category->subJobCategories as $subcategory)
                                        <tr class="hover:bg-gray-50 transition">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-gradient-to-br from-green-400 to-blue-400 rounded-lg flex items-center justify-center mr-3">
                                                        <i class="fas fa-folder-open text-white text-xs"></i>
                                                    </div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $subcategory->name }}</div>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                                {{ $category->name }}
                                            </td>
                                           
                                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm font-medium">
                                                <div class="flex items-center justify-center space-x-3">
                                                    <a href="{{ route('admin.subJobCategories.edit',$subcategory) }}" 
                                                       class="text-blue-600 hover:text-blue-900 transition" 
                                                       title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.subJobCategories.destroy', $subcategory) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this subcategory?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="text-red-600 hover:text-red-900 transition" 
                                                                title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-folder-open text-gray-300 text-6xl mb-4"></i>
                            <h3 class="text-xl font-semibold text-gray-700 mb-2">No Categories Found</h3>
                            <p class="text-gray-500 mb-4">Get started by creating your first job category</p>
                            <a href="" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                                <i class="fas fa-plus mr-2"></i>Add Category
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($categories->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        {{ $categories->links() }}
    </div>
    @endif
</div>

<!-- JavaScript for Toggle Functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.toggle-subcategories');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const categoryId = this.getAttribute('data-category-id');
            const subcategoryRow = document.getElementById(`subcategories-${categoryId}`);
            
            if (subcategoryRow.classList.contains('hidden')) {
                // Hide all other open subcategory rows
                document.querySelectorAll('[id^="subcategories-"]').forEach(row => {
                    if (!row.classList.contains('hidden') && row.id !== `subcategories-${categoryId}`) {
                        row.classList.add('hidden');
                        // Reset icon for other buttons
                        const otherButton = document.querySelector(`[data-category-id="${row.id.split('-')[1]}"] i`);
                        if (otherButton) {
                            otherButton.className = 'fas fa-list text-lg';
                        }
                    }
                });
                
                // Show the clicked one
                subcategoryRow.classList.remove('hidden');
                // Change icon
                this.querySelector('i').className = 'fas fa-chevron-up text-lg';
            } else {
                // Hide the clicked one
                subcategoryRow.classList.add('hidden');
                // Change icon back
                this.querySelector('i').className = 'fas fa-list text-lg';
            }
        });
    });
});
</script>

<style>
/* Smooth transition for showing/hiding subcategories */
[id^="subcategories-"] {
    transition: all 0.3s ease;
}
</style>
@endsection