{{-- @extends('admin.layout')

@section('page-title', 'Edit Subcategory')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Edit Subcategory</h2>
        <p class="text-gray-600 mt-2">Update subcategory information</p>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <form action="{{ route('admin.subJobCategories.update', $subJobCategory) }}" method="POST">
            @csrf
            @method('PUT')
            
            <!-- Parent Category -->
            <div class="mb-6">
                <label for="job_category_id" class="block text-sm font-medium text-gray-700 mb-2">
                    Parent Category <span class="text-red-500">*</span>
                </label>
                <select name="job_category_id" id="job_category_id" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                    <option value="">Select Parent Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" 
                            {{ $subJobCategory->job_category_id == $category->id ? 'selected' : (old('job_category_id') == $category->id ? 'selected' : '') }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('job_category_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Subcategory Name -->
            <div class="mb-6">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                    Subcategory Name <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name', $subJobCategory->name) }}" required
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                    placeholder="Enter subcategory name">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                <a href="{{ route('admin.subJobCategories.index') }}" 
                   class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white px-6 py-3 rounded-lg shadow-md transition transform hover:scale-105">
                    Update Subcategory
                </button>
            </div>
        </form>
    </div>
</div>
@endsection --}}



@extends('admin.layout')

@section('page-title', 'Edit Sub Category')

@section('content')
    <div class="max-w-2xl mx-auto">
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
                        <a href="{{ route('admin.jobCategories.index') }}" class="text-blue-600 hover:text-blue-800">
                            Job Categories
                        </a>
                        <i class="fas fa-chevron-right mx-2 text-gray-400"></i>
                    </li>
                    <li class="flex items-center text-gray-600">
                        Edit
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-orange-600 to-red-600 px-8 py-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-edit mr-3"></i>Edit Sub Category
                </h2>
                <p class="text-orange-100 mt-1">Update sub category information</p>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.subJobCategories.update', $subJobCategory) }}" method="POST" class="p-8">
                @csrf
                @method('PUT')

                <div class="mb-8">
                    <label for="job_category_id" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2 text-orange-600"></i>Parent Category <span class="text-red-500">*</span>
                    </label>
                    <select name="job_category_id" id="job_category_id" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                        <option value="">Select Parent Category</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ $subJobCategory->job_category_id == $category->id ? 'selected' : (old('job_category_id') == $category->id ? 'selected' : '') }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('job_category_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category Name -->

                <div class="mb-8">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2 text-orange-600"></i>Category Name *
                    </label>
                    <input type="text" name="name" required value="{{ old('name', $subJobCategory->name) }}"
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition text-lg"
                        placeholder="e.g., Software Development, Marketing, Finance" autofocus>
                    @error('name')
                        <span class="text-red-500 text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                    <p class="text-gray-500 text-sm mt-2">
                        <i class="fas fa-info-circle mr-1"></i>Enter a clear and descriptive category name
                    </p>
                </div>

                <!-- Warning Box (if category has jobs) -->
                {{-- @if ($jobCategory->jobs->count() > 0) --}}
                {{-- <div class="mb-8 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-500 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-800">
                            <strong>Notice:</strong> This category is currently associated with <strong>10</strong> job(s). Updating the name will affect all associated jobs.
                        </p>
                    </div>
                </div>
            </div> --}}
                {{-- @endif --}}

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white font-semibold px-6 py-3 rounded-lg transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-save mr-2"></i>Update Category
                    </button>
                    <a href="{{ route('admin.jobCategories.index') }}"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
