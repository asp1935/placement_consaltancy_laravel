@extends('admin.layout')

@section('page-title', 'Subscription Plans')

@section('content')
    <!-- Header Section -->
    <div class="mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h2 class="text-3xl font-bold text-gray-800">Subscription Plans</h2>
            <p class="text-gray-600 mt-1">Manage student subscription plans and pricing</p>
        </div>
        <a href="{{ route('admin.plans.create') }}"
            class="bg-gradient-to-r from-yellow-500 to-orange-500 hover:from-yellow-600 hover:to-orange-600 text-white px-6 py-3 rounded-lg shadow-md transition transform hover:scale-105">
            <i class="fas fa-plus mr-2"></i>Add New Plan
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Plans</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $plans->total() }}</p>
                </div>
                <i class="fas fa-crown text-yellow-500 text-3xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Active Plans</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Plan::where('is_active', true)->count() }}
                    </p>
                </div>
                <i class="fas fa-check-circle text-green-500 text-3xl"></i>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Subscribers</p>
                    <p class="text-2xl font-bold text-gray-800">{{ \App\Models\StudentPlan::whereNotNull('plan_id')->count() }}</p>
                </div>
                <i class="fas fa-users text-blue-500 text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Plans Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($plans as $plan)
            <div
                class="bg-white rounded-lg shadow-lg overflow-hidden border-2 {{ $plan->is_active ? 'border-green-500' : 'border-gray-300' }} hover:shadow-xl transition flex flex-col h-[550px]">
                <!-- Plan Header -->
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 px-6 py-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-2xl font-bold text-white">{{ $plan->name }}</h3>
                            <p class="text-yellow-100 text-sm mt-1">{{ $plan->duration_days }} Days</p>
                        </div>
                        @if ($plan->is_active)
                            <span class="px-2 py-1 bg-green-500 text-white text-xs rounded-full">Active</span>
                        @else
                            <span class="px-2 py-1 bg-red-500 text-white text-xs rounded-full">Inactive</span>
                        @endif
                    </div>
                </div>

                <!-- Plan Body -->
                <div class="flex flex-col justify-between flex-grow p-6">
                    <div class="flex-grow flex flex-col">
                        <!-- Price -->
                        <div class="text-center mb-4 pb-4 border-b border-gray-200">
                            <span class="text-4xl font-bold text-gray-800">₹{{ number_format($plan->price) }}</span>
                            <span class="text-gray-600">/{{ $plan->duration_days }} days</span>
                        </div>

                        <!-- Features -->
                        <div class="mb-4 flex-grow flex flex-col">
                            <h4 class="font-semibold text-gray-700 mb-2 flex items-center">
                                <i class="fas fa-list-check mr-2 text-yellow-500"></i>Features
                            </h4>
                            <div class="space-y-2 overflow-y-auto pr-2" style="max-height: 150px;">
                                @if ($plan->features)
                                    @foreach (explode(',', $plan->features) as $feature)
                                        <div class="flex items-start text-sm text-gray-600">
                                            <i class="fas fa-check text-green-500 mr-2 mt-1"></i>
                                            <span>{{ trim($feature) }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-sm text-gray-500 italic">No features listed</p>
                                @endif
                            </div>
                        </div>

                        <!-- Subscribers -->
                        <div class="mb-4 p-3 bg-blue-50 rounded-lg">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-700">Subscribers:</span>
                                <span class="font-bold text-blue-600">{{ $plan->studentPlans->count() }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2 mt-auto pt-4 border-t border-gray-100">
                        <a href="{{ route('admin.plans.edit', $plan) }}"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center px-4 py-2 rounded-lg transition">
                            <i class="fas fa-edit mr-1"></i>Edit
                        </a>
                        <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" class="flex-1"
                            onsubmit="return confirm('Are you sure? This will affect subscribers.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                                <i class="fas fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <i class="fas fa-crown text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">No Plans Found</h3>
                    <p class="text-gray-600 mb-4">Create your first subscription plan to get started</p>
                    <a href="{{ route('admin.plans.create') }}"
                        class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-3 rounded-lg transition">
                        <i class="fas fa-plus mr-2"></i>Add Plan
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($plans->hasPages())
        <div class="mt-6">
            {{ $plans->links() }}
        </div>
    @endif
@endsection
