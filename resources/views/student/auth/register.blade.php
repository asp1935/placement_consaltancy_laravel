<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('icon3.png') }}">
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            ring: 2px;
        }

        .border-dashed:hover {
            border-color: #3b82f6;
        }

        .step {
            display: none;
        }

        .step.active {
            display: block;
        }

        .password-strength-meter {
            height: 5px;
            margin-top: 5px;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .password-strength-0 {
            width: 20%;
            background-color: #ef4444;
        }

        .password-strength-1 {
            width: 40%;
            background-color: #f59e0b;
        }

        .password-strength-2 {
            width: 60%;
            background-color: #eab308;
        }

        .password-strength-3 {
            width: 80%;
            background-color: #84cc16;
        }

        .password-strength-4 {
            width: 100%;
            background-color: #22c55e;
        }
    </style>
</head>

<body>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8 px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                <p class="font-bold">Success!</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                <p class="font-bold">Error!</p>
                <p>{{ session('error') }}</p>
            </div>
        @endif
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Student Registration</h1>
                <p class="text-gray-600">Create your account and start your career journey</p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-center">
                    <div class="flex items-center">
                        <div id="step1-indicator"
                            class="w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold">
                            1
                        </div>
                        <div class="ml-2 text-sm font-medium text-blue-600">Personal Info</div>
                    </div>
                    <div id="step1-2-connector" class="w-16 h-1 bg-blue-600 mx-2"></div>
                    <div class="flex items-center">
                        <div id="step2-indicator"
                            class="w-8 h-8 bg-blue-200 text-blue-600 rounded-full flex items-center justify-center font-bold">
                            2
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-500">Education & Skills</div>
                    </div>
                    <div id="step2-3-connector" class="w-16 h-1 bg-gray-300 mx-2"></div>
                    <div class="flex items-center">
                        <div id="step3-indicator"
                            class="w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-bold">
                            3
                        </div>
                        <div class="ml-2 text-sm font-medium text-gray-500">Account Setup</div>
                    </div>
                </div>
            </div>

            <!-- Registration Form -->
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
                <form action="{{ route('student.register.submit') }}" method="POST" enctype="multipart/form-data"
                    class="p-8" id="registration-form">
                    @csrf

                    <!-- Step 1: Personal Information -->
                    <div id="step1" class="step active">
                        <!-- Personal Information Section -->
                        <div class="mb-8">
                            <h3
                                class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b-2 border-blue-200 flex items-center">
                                <i class="fas fa-user-circle mr-3 text-blue-600"></i>Personal Information
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Full Name -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-user mr-2 text-blue-600"></i>Full Name *
                                    </label>
                                    <input type="text" name="name" required value="{{ old('name') }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('name') border-red-500 @enderror"
                                        placeholder="Enter your full name">
                                    @error('name')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-envelope mr-2 text-blue-600"></i>Email Address *
                                    </label>
                                    <input type="email" name="email" required value="{{ old('email') }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('email') border-red-500 @enderror"
                                        placeholder="your.email@example.com">
                                    @error('email')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-phone mr-2 text-blue-600"></i>Phone Number *
                                    </label>
                                    <input type="tel" name="phone" required value="{{ old('phone') }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('phone') border-red-500 @enderror"
                                        placeholder="9876543210" maxlength="10">
                                    @error('phone')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Gender -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-venus-mars mr-2 text-blue-600"></i>Gender *
                                    </label>
                                    <select name="gender" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('gender') border-red-500 @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male
                                        </option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female
                                        </option>
                                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other
                                        </option>
                                    </select>
                                    @error('gender')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Date of Birth -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-calendar-alt mr-2 text-blue-600"></i>Date of Birth *
                                    </label>
                                    <input type="date" name="dob" required value="{{ old('dob') }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('dob') border-red-500 @enderror"
                                        max="{{ date('Y-m-d', strtotime('-16 years')) }}">
                                    @error('dob')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Address Information -->
                        <div class="mb-8">
                            <h3
                                class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b-2 border-blue-200 flex items-center">
                                <i class="fas fa-map-marker-alt mr-3 text-blue-600"></i>Address Information
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Address -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-home mr-2 text-blue-600"></i>Full Address *
                                    </label>
                                    <textarea name="address" rows="3" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('address') border-red-500 @enderror"
                                        placeholder="Enter your complete address">{{ old('address') }}</textarea>
                                    @error('address')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- City -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-city mr-2 text-blue-600"></i>City *
                                    </label>
                                    <input type="text" name="city" required value="{{ old('city') }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('city') border-red-500 @enderror"
                                        placeholder="Enter your city">
                                    @error('city')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- State -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-map mr-2 text-blue-600"></i>State *
                                    </label>
                                    <input type="text" name="state" required value="{{ old('state') }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('state') border-red-500 @enderror"
                                        placeholder="Enter your state">
                                    @error('state')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Country -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-globe mr-2 text-blue-600"></i>Country *
                                    </label>
                                    <input type="text" name="country" required
                                        value="{{ old('country', 'India') }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('country') border-red-500 @enderror"
                                        placeholder="Enter your country">
                                    @error('country')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="button" id="next-to-step2"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg transition">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Education & Skills -->
                    <div id="step2" class="step">
                        <!-- Education & Skills -->
                        <div class="mb-8">
                            <h3
                                class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b-2 border-blue-200 flex items-center">
                                <i class="fas fa-graduation-cap mr-3 text-blue-600"></i>Education & Skills
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Education -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-university mr-2 text-blue-600"></i>Highest Education *
                                    </label>
                                    <select name="education_id" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('education_id') border-red-500 @enderror">
                                        <option value="">Select Education</option>
                                        @foreach ($educations as $education)
                                            <option value="{{ $education->id }}"
                                                {{ old('education_id') == $education->id ? 'selected' : '' }}>
                                                {{ $education->degree }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('education_id')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Job Category Interest -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-briefcase mr-2 text-blue-600"></i>Job Category Interest *
                                    </label>
                                    <select name="job_category_id" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('job_category_id') border-red-500 @enderror">
                                        <option value="">Select Preferred Category</option>
                                        @foreach ($jobCategories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ old('job_category_id') == $category->id ? 'selected' : '' }}>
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

                                <!-- Experience Years -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-user-tie mr-2 text-blue-600"></i>Experience (Years) *
                                    </label>
                                    <input type="number" name="experience_years" required min="0"
                                        max="50" value="{{ old('experience_years', 0) }}"
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('experience_years') border-red-500 @enderror">
                                    @error('experience_years')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Skills -->
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-tools mr-2 text-blue-600"></i>Skills *
                                    </label>
                                    <textarea name="skills" rows="3" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('skills') border-red-500 @enderror"
                                        placeholder="List your skills (e.g., JavaScript, Python, Communication, Teamwork...)">{{ old('skills') }}</textarea>
                                    @error('skills')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                    <p class="text-xs text-gray-500 mt-1">
                                        <i class="fas fa-info-circle mr-1"></i>Separate skills with commas
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Resume Upload -->
                        {{-- <div class="mb-8">
                            <h3
                                class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b-2 border-blue-200 flex items-center">
                                <i class="fas fa-file-pdf mr-3 text-blue-600"></i>Resume Upload
                            </h3>

                            <div id="upload-area"
                                class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-blue-500 transition">
                                <input type="file" name="resume" id="resume" class="hidden"
                                    accept=".pdf,.doc,.docx" onchange="updateFileName(this)">
                                <label for="resume" class="cursor-pointer">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                    <p class="text-lg font-semibold text-gray-700">Upload Your Resume</p>
                                    <p class="text-sm text-gray-500 mt-1">Supported formats: PDF, DOC, DOCX (Max: 5MB)
                                    </p>
                                    <button type="button"
                                        class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition">
                                        <i class="fas fa-upload mr-2"></i>Choose File
                                    </button>
                                </label>
                                <div id="fileName" class="mt-3 text-sm text-green-600 font-medium hidden">
                                    <i class="fas fa-check-circle mr-1"></i><span></span>
                                </div>
                                @error('resume')
                                    <span class="text-red-500 text-sm mt-1 flex items-center justify-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div> --}}

                        <div class="flex justify-between">
                            <button type="button" id="back-to-step1"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition">
                                <i class="fas fa-arrow-left mr-2"></i>Back
                            </button>
                            <button type="button" id="next-to-step3"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-lg transition">
                                Next <i class="fas fa-arrow-right ml-2"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Account Setup -->
                    <div id="step3" class="step">
                        <!-- Account Setup -->
                        <div class="mb-8">
                            <h3
                                class="text-xl font-bold text-gray-800 mb-6 pb-2 border-b-2 border-blue-200 flex items-center">
                                <i class="fas fa-lock mr-3 text-blue-600"></i>Account Setup
                            </h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Password -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-key mr-2 text-blue-600"></i>Password *
                                    </label>
                                    <input type="password" name="password" id="password" required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('password') border-red-500 @enderror"
                                        placeholder="Create a strong password">
                                    <div id="password-strength" class="password-strength-meter password-strength-0">
                                    </div>
                                    <div id="password-feedback" class="text-xs mt-1"></div>
                                    @error('password')
                                        <span class="text-red-500 text-sm mt-1 flex items-center">
                                            <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                        </span>
                                    @enderror
                                </div>

                                <!-- Confirm Password -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-key mr-2 text-blue-600"></i>Confirm Password *
                                    </label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        required
                                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition"
                                        placeholder="Confirm your password">
                                    <div id="password-match" class="text-xs mt-1"></div>
                                </div>
                            </div>

                            <!-- ✅ Show Password Checkbox -->
                            <div class="mt-4 flex items-center">
                                <input type="checkbox" id="show-password"
                                    class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                                <label for="show-password"
                                    class="ml-2 text-sm text-gray-700 cursor-pointer select-none">
                                    Show password
                                </label>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-8">
                            <label class="flex items-start cursor-pointer">
                                <input type="checkbox" name="terms" required
                                    class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 mt-1">
                                <span class="ml-3 text-sm text-gray-700">
                                    I agree to the
                                    <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Terms of
                                        Service</a>
                                    and
                                    <a href="#" class="text-blue-600 hover:text-blue-800 font-medium">Privacy
                                        Policy</a>.
                                    I confirm that all information provided is accurate.
                                </span>
                            </label>
                            @error('terms')
                                <span class="text-red-500 text-sm mt-1 flex items-center">
                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                </span>
                            @enderror
                        </div>

                        <div class="flex justify-between">
                            <button type="button" id="back-to-step2"
                                class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold px-6 py-3 rounded-lg transition">
                                <i class="fas fa-arrow-left mr-2"></i>Back
                            </button>
                            <button type="submit"
                                class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold px-8 py-3 rounded-lg transition transform hover:scale-105 shadow-lg">
                                <i class="fas fa-user-plus mr-2"></i>Create Account
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Login Link -->
            <div class="text-center mt-6">
                <p class="text-gray-600">
                    Already have an account?
                    <a href="{{ route('student.login') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        Sign In here
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        // Multi-step form functionality
        let currentStep = 1;
        const totalSteps = 3;

        function showStep(step) {
            // Hide all steps
            document.querySelectorAll('.step').forEach(el => {
                el.classList.remove('active');
            });

            // Show current step
            document.getElementById(`step${step}`).classList.add('active');

            // Update progress indicator
            updateProgressIndicator(step);
        }

        function updateProgressIndicator(step) {
            // Reset all indicators
            document.getElementById('step1-indicator').className =
                'w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-bold';
            document.getElementById('step2-indicator').className =
                'w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-bold';
            document.getElementById('step3-indicator').className =
                'w-8 h-8 bg-gray-300 text-gray-500 rounded-full flex items-center justify-center font-bold';
            document.getElementById('step1-2-connector').className = 'w-16 h-1 bg-gray-300 mx-2';
            document.getElementById('step2-3-connector').className = 'w-16 h-1 bg-gray-300 mx-2';

            // Update based on current step
            if (step >= 1) {
                document.getElementById('step1-indicator').className =
                    'w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold';
            }
            if (step >= 2) {
                document.getElementById('step2-indicator').className =
                    'w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold';
                document.getElementById('step1-2-connector').className = 'w-16 h-1 bg-blue-600 mx-2';
            }
            if (step >= 3) {
                document.getElementById('step3-indicator').className =
                    'w-8 h-8 bg-blue-600 text-white rounded-full flex items-center justify-center font-bold';
                document.getElementById('step2-3-connector').className = 'w-16 h-1 bg-blue-600 mx-2';
            }
        }

        // Navigation event listeners
        document.getElementById('next-to-step2').addEventListener('click', function() {
            currentStep = 2;
            showStep(currentStep);
        });

        document.getElementById('next-to-step3').addEventListener('click', function() {
            currentStep = 3;
            showStep(currentStep);
        });

        document.getElementById('back-to-step1').addEventListener('click', function() {
            currentStep = 1;
            showStep(currentStep);
        });

        document.getElementById('back-to-step2').addEventListener('click', function() {
            currentStep = 2;
            showStep(currentStep);
        });

        // File upload functionality
        function updateFileName(input) {
            const fileNameDiv = document.getElementById('fileName');
            const fileNameSpan = fileNameDiv.querySelector('span');
            const uploadArea = document.getElementById('upload-area');

            if (input.files.length > 0) {
                fileNameSpan.textContent = input.files[0].name;
                fileNameDiv.classList.remove('hidden');
                uploadArea.classList.add('border-green-500', 'bg-green-50');
                uploadArea.classList.remove('border-gray-300');
            } else {
                fileNameDiv.classList.add('hidden');
                uploadArea.classList.remove('border-green-500', 'bg-green-50');
                uploadArea.classList.add('border-gray-300');
            }
        }

        // Add click event to the button to trigger file input
        document.querySelector('button[type="button"]').addEventListener('click', function() {
            document.getElementById('resume').click();
        });

        document.getElementById('show-password').addEventListener('change', function() {
            const password = document.getElementById('password');
            const confirm = document.getElementById('password_confirmation');
            const type = this.checked ? 'text' : 'password';
            password.type = type;
            confirm.type = type;
        });

        // Password strength indicator
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const strength = calculatePasswordStrength(password);
            const strengthMeter = document.getElementById('password-strength');
            const feedback = document.getElementById('password-feedback');

            // Update strength meter
            strengthMeter.className = `password-strength-meter password-strength-${strength}`;

            // Update feedback text
            let feedbackText = '';
            let feedbackColor = 'text-red-500';

            if (strength === 0) {
                feedbackText = 'Very weak';
            } else if (strength === 1) {
                feedbackText = 'Weak';
            } else if (strength === 2) {
                feedbackText = 'Fair';
                feedbackColor = 'text-yellow-500';
            } else if (strength === 3) {
                feedbackText = 'Good';
                feedbackColor = 'text-green-500';
            } else {
                feedbackText = 'Strong';
                feedbackColor = 'text-green-600';
            }

            feedback.textContent = feedbackText;
            feedback.className = `text-xs mt-1 ${feedbackColor}`;

            // Check password match
            checkPasswordMatch();
        });

        // Password confirmation check
        document.getElementById('password_confirmation').addEventListener('input', checkPasswordMatch);

        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            const matchIndicator = document.getElementById('password-match');

            if (confirmPassword === '') {
                matchIndicator.textContent = '';
                return;
            }

            if (password === confirmPassword) {
                matchIndicator.textContent = 'Passwords match';
                matchIndicator.className = 'text-xs mt-1 text-green-600';
            } else {
                matchIndicator.textContent = 'Passwords do not match';
                matchIndicator.className = 'text-xs mt-1 text-red-500';
            }
        }

        function calculatePasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/\d/)) strength++;
            if (password.match(/[^a-zA-Z\d]/)) strength++;
            return strength;
        }

        // Initialize the form
        showStep(currentStep);
    </script>
</body>

</html>
