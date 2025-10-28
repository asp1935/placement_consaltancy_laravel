@extends('admin.layout')

@section('page-title', 'Edit Job')

@section('content')
    <div class="max-w-5xl mx-auto">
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
                        Edit Job
                    </li>
                </ol>
            </nav>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-6">
                <h2 class="text-2xl font-bold text-white flex items-center">
                    <i class="fas fa-edit mr-3"></i>Edit Job: {{ $job->title }}
                </h2>
                <p class="text-blue-100 mt-1">Update the job posting details</p>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.jobs.update', $job) }}" method="POST" class="p-8">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i>Basic Information
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Job Title -->
                        <div class="">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-heading mr-2 text-blue-600"></i>Job Title *
                            </label>
                            <input type="text" name="title" required value="{{ old('title', $job->job_title) }}"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="e.g., Senior Software Engineer">
                            @error('title')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
                            <!-- Opnings -->

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user-tie mr-2 text-blue-600"></i>Openings (if available) *
                            </label>
                            <input type="number" name="openings" required min="0" step="1"
                                value="{{ old('openings', $job->openings) }}"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="10">
                            @error('openings')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Company Name -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-building mr-2 text-blue-600"></i>Company Name *
                            </label>
                            <input type="text" name="company_name" required
                                value="{{ old('company_name', $job->company_name) }}"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="e.g., Tech Solutions Ltd">
                            @error('company_name')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-map-marker-alt mr-2 text-blue-600"></i>Location *
                            </label>
                            <input type="text" name="location" required value="{{ old('location', $job->location) }}"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="e.g., Mumbai, Maharashtra">
                            @error('location')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Job Categories -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i class="fas fa-folder mr-2 text-blue-600"></i>Job Classification
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Job Category -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag mr-2 text-blue-600"></i>Job Category *
                            </label>
                            <select name="job_category_id" id="jobCategory" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                onchange="loadSubCategories(this.value)">
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}"
                                        {{ old('job_category_id', $job->job_category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('job_category_id')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Sub Category -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-folder-tree mr-2 text-blue-600"></i>Sub Category
                            </label>
                            <select name="sub_job_category_id" id="subCategory"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="">Select Sub Category</option>
                            </select>
                            @error('sub_job_category_id')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Job Type -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-briefcase mr-2 text-blue-600"></i>Job Type *
                            </label>
                            <select name="job_type_id" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="">Select Type</option>
                                @foreach ($jobTypes as $type)
                                    <option value="{{ $type->id }}"
                                        {{ old('job_type_id', $job->job_type_id) == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('job_type_id')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Working Mode -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-laptop-house mr-2 text-blue-600"></i>Working Mode *
                            </label>
                            <select name="working_mode_id" required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition">
                                <option value="">Select Mode</option>
                                @foreach ($workingModes as $mode)
                                    <option value="{{ $mode->id }}"
                                        {{ old('working_mode_id', $job->working_mode_id) == $mode->id ? 'selected' : '' }}>
                                        {{ $mode->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('working_mode_id')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Requirements -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i class="fas fa-clipboard-check mr-2 text-blue-600"></i>Requirements
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Experience -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user-tie mr-2 text-blue-600"></i>Minimum Experience (Years) *
                            </label>
                            <input type="number" name="min_exp" required min="0" step="0.5"
                                value="{{ old('min_exp', $job->min_exp) }}"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="0">
                            @error('min_exp')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-user-tie mr-2 text-blue-600"></i>Maximum Experience (Years) *
                            </label>
                            <input type="number" name="max_exp" required min="0" step="0.5"
                                value="{{ old('max_exp', $job->max_exp) }}"
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                placeholder="5">
                            @error('max_exp')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <!-- Education -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-graduation-cap mr-2 text-blue-600"></i>Required Education *
                            </label>
                            <select name="education_ids[]" multiple required
                                class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                size="5">
                                @foreach ($education as $edu)
                                    <option value="{{ $edu->id }}"
                                        {{ in_array($edu->id, old('education_ids', $job->education_ids)) ? 'selected' : '' }}>
                                        {{ $edu->degree }}
                                    </option>
                                @endforeach
                            </select>
                            @error('education_ids')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">
                                <i class="fas fa-info-circle mr-1"></i>Hold Ctrl (Windows) or Cmd (Mac) to select multiple
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Job Description -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center border-b pb-2">
                        <i class="fas fa-file-lines mr-2 text-blue-600"></i>Job Description
                    </h3>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-align-left mr-2 text-blue-600"></i>Description *
                        </label>
                        <textarea name="description" rows="8" required
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                            placeholder="Enter detailed job description, responsibilities, and requirements...">{{ old('description', $job->description) }}</textarea>
                        @error('description')
                            <span class="text-red-500 text-sm mt-1 flex items-center">
                                <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="mb-8">
                    <label
                        class="flex items-center cursor-pointer p-4 bg-gray-50 rounded-lg border-2 border-gray-200 hover:border-blue-500 transition">

                        <!-- 👇 hidden field ensures false is sent when unchecked -->
                        <input type="hidden" name="is_active" value="0">

                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $job->is_active) ? 'checked' : '' }}
                            class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500">

                        <span class="ml-3">
                            <span class="text-sm font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-toggle-on mr-2 text-green-500"></i>Active Job Posting
                            </span>
                            <span class="text-xs text-gray-500">Students can view and apply for this job</span>
                        </span>
                    </label>
                </div>


                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <button type="submit"
                        class="flex-1 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold px-6 py-3 rounded-lg transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-save mr-2"></i>Update Job
                    </button>
                    <a href="{{ route('admin.jobs.index') }}"
                        class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition text-center">
                        <i class="fas fa-times mr-2"></i>Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Load sub-categories based on selected category
        function loadSubCategories(categoryId) {
            const subCategorySelect = document.getElementById('subCategory');
            subCategorySelect.innerHTML = '<option value="">Loading...</option>';

            if (!categoryId) {
                subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
                return;
            }

            fetch(`/admin/job-categories/${categoryId}/sub-categories`)
                .then(response => response.json())
                .then(data => {
                    subCategorySelect.innerHTML = '<option value="">Select Sub Category</option>';
                    data.forEach(subCat => {
                        const option = document.createElement('option');
                        option.value = subCat.id;
                        option.textContent = subCat.name;
                        // Select the current sub category if it exists
                        if (subCat.id == {{ $job->sub_job_category_id ?? 'null' }}) {
                            option.selected = true;
                        }
                        subCategorySelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Error:', error);
                    subCategorySelect.innerHTML = '<option value="">Error loading sub-categories</option>';
                });
        }

        // Load sub-categories on page load if category is selected
        document.addEventListener('DOMContentLoaded', function() {
            const categorySelect = document.getElementById('jobCategory');
            if (categorySelect.value) {
                loadSubCategories(categorySelect.value);
            }
        });
    </script>
@endsection
