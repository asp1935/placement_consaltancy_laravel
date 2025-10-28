<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    //
    public function showLoginForm()
    {
        $educations = \App\Models\Education::orderBy('degree')->get();

        return view('student.auth.login', compact('educations'));
    }

    public function login(Request $request)
    {
        // Validate the request
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Attempt to log the student in using the "student" guard
        if (auth()->guard('student')->attempt($credentials)) {
            // Regenerate session to prevent fixation attacks
            $request->session()->regenerate();

            // Redirect to intended page or student dashboard
            return redirect()->intended('/student/dashboard');
        }

        // If login fails, redirect back with an error message
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }


    public function showRegisterForm()
    {
        $educations = \App\Models\Education::orderBy('degree')->get();
        $jobCategories = \App\Models\JobCategory::orderBy('name')->get();
        $jobTypes = \App\Models\JobType::orderBy('name')->get();
        $workingModes = \App\Models\WorkingMode::orderBy('name')->get();
        return view('student.auth.register', compact('educations', 'jobCategories', 'jobTypes', 'workingModes'));
    }




    /**
     * Handle student registration
     */
    public function register(Request $request)
    {
        // Validate the request
        $validator = $this->validateRegistration($request);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Handle resume file upload
            // $resumePath = $this->handleResumeUpload($request);

            // Create student record
            // $student = $this->createStudent($request, $resumePath);
            $student = $this->createStudent($request);

            // Log the student in (optional)
            auth()->guard('student')->login($student);

            return redirect()->route('student.dashboard')
                ->with('success', 'Registration completed successfully! Welcome to the Placement Portal.');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Registration failed. Please try again.')
                ->withInput();
        }
    }

    /**
     * Validate registration data
     */
    private function validateRegistration(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:students',
            'phone' => 'required|string|max:10|unique:students',
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date|before:-16 years',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'country' => 'required|string|max:100',
            'education_id' => 'required|exists:educations,id',
            'job_category_id' => 'required|exists:job_categories,id',
            'experience_years' => 'required|integer|min:0|max:50',
            'skills' => 'required|string|max:1000',
            // 'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120', // 5MB max
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
            ],
            'terms' => 'required|accepted',
        ], [
            'name.required' => 'Full name is required.',
            'email.required' => 'Email address is required.',
            'email.unique' => 'This email is already registered.',
            'phone.required' => 'Phone number is required.',
            'phone.unique' => 'This phone number is already registered.',
            'dob.before' => 'You must be at least 16 years old to register.',
            'education_id.required' => 'Please select your highest education level.',
            'job_category_id.required' => 'Please select your preferred job category.',
            // 'resume.required' => 'Please upload your resume.',
            // 'resume.mimes' => 'Resume must be a PDF, DOC, or DOCX file.',
            // 'resume.max' => 'Resume file size must be less than 5MB.',
            'password.confirmed' => 'Password confirmation does not match.',
            'terms.required' => 'You must accept the terms and conditions.',
            'terms.accepted' => 'You must accept the terms and conditions.',
        ]);
    }

    /**
     * Handle resume file upload
     */
    // private function handleResumeUpload(Request $request)
    // {
    //     if ($request->hasFile('resume')) {
    //         $file = $request->file('resume');
    //         $fileName = 'resume_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

    //         // Store in resumes directory
    //         return $file->storeAs('resumes', $fileName, 'public');
    //     }

    //     return null;
    // }

    /**
     * Create student record
     */
    private function createStudent(Request $request)
    {
        return Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'gender' => $request->gender,
            'dob' => $request->dob,
            'address' => $request->address,
            'city' => $request->city,
            'state' => $request->state,
            'country' => $request->country,
            'education_id' => $request->education_id,
            'job_category_id' => $request->job_category_id,
            'experience_years' => $request->experience_years,
            'skills' => $request->skills,
            // 'resume_path' => $resumePath,
            'password' => Hash::make($request->password),
            'status' => 'new', // or 'pending' for admin approval
        ]);
    }

    public function logout(Request $request)
    {
        auth()->guard('student')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login')->with('success', 'Logged out successfully.');
    }


}
