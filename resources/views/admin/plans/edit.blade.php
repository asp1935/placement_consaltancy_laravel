@extends('admin.layout')

@section('page-title', 'Edit Subscription Plan')

@section('content')
<div class="max-w-3xl mx-auto">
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
                    <a href="{{ route('admin.plans.index') }}" class="text-blue-600 hover:text-blue-800">
                        Plans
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
                <i class="fas fa-edit mr-3"></i>Edit Subscription Plan
            </h2>
            <p class="text-orange-100 mt-1">Update plan details</p>
        </div>

        <!-- Form -->
        <form action="{{ route('admin.plans.update', $plan) }}" method="POST" class="p-8">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Plan Name -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-tag mr-2 text-orange-600"></i>Plan Name *
                    </label>
                    <input 
                        type="text" 
                        name="name" 
                        required 
                        value="{{ old('name', $plan->name) }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" 
                        placeholder="e.g., Basic, Premium, Enterprise"
                    >
                    @error('name')
                        <span class="text-red-500 text-sm mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-rupee-sign mr-2 text-orange-600"></i>Price (₹) *
                    </label>
                    <input 
                        type="number" 
                        name="price" 
                        required 
                        step="0.01"
                        min="0"
                        value="{{ old('price', $plan->price) }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" 
                        placeholder="999.00"
                    >
                    @error('price')
                        <span class="text-red-500 text-sm mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Duration -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-calendar-days mr-2 text-orange-600"></i>Duration (Days) *
                    </label>
                    <input 
                        type="number" 
                        name="duration_days" 
                        required 
                        min="1"
                        value="{{ old('duration_days', $plan->duration_days) }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" 
                        placeholder="30"
                    >
                    @error('duration_days')
                        <span class="text-red-500 text-sm mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Features -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-list-check mr-2 text-orange-600"></i>Features
                    </label>
                    <textarea 
                        name="features" 
                        rows="5" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition" 
                        placeholder="Enter features separated by commas"
                    >{{ old('features', $plan->features) }}</textarea>
                    @error('features')
                        <span class="text-red-500 text-sm mt-1 flex items-center">
                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="flex items-center cursor-pointer p-4 bg-gray-50 rounded-lg border-2 border-gray-200 hover:border-orange-500 transition">
                        <input 
                            type="checkbox" 
                            name="is_active" 
                            value="1" 
                            {{ old('is_active', $plan->is_active) ? 'checked' : '' }} 
                            class="w-5 h-5 text-orange-600 border-gray-300 rounded focus:ring-orange-500"
                        >
                        <span class="ml-3">
                            <span class="text-sm font-semibold text-gray-700 flex items-center">
                                <i class="fas fa-toggle-on mr-2 text-green-500"></i>Active Plan
                            </span>
                            <span class="text-xs text-gray-500">Enable this plan for students to subscribe</span>
                        </span>
                    </label>
                </div>
            </div>

            <!-- Warning Box -->
            {{-- @if(10 > 0)
            <div class="mt-6 p-4 bg-yellow-50 border-l-4 border-yellow-500 rounded">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-800">
                            <strong>Notice:</strong> This plan currently has <strong>{{10 }}</strong> active subscriber(s). Changes will not affect existing subscriptions.
                        </p>
                    </div>
                </div>
            </div>
            @endif --}}

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 mt-8">
                <button 
                    type="submit" 
                    class="flex-1 bg-gradient-to-r from-orange-600 to-red-600 hover:from-orange-700 hover:to-red-700 text-white font-semibold px-6 py-3 rounded-lg transition transform hover:scale-105 shadow-lg"
                >
                    <i class="fas fa-save mr-2"></i>Update Plan
                </button>
                <a 
                    href="{{ route('admin.plans.index') }}" 
                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold px-6 py-3 rounded-lg transition text-center"
                >
                    <i class="fas fa-times mr-2"></i>Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection