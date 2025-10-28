<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    //
    public function dashboard(Request $request)
    {
        $student = auth()->guard('student')->user();

        $student->load(['studentPlans.plan', 'applications']);

        $currentPlan = $student->studentPlans->sortByDesc('start_date')->first();
        $appliedJobIds = $student->applications->pluck('job_id')->toArray();

        $planExists = $currentPlan && $currentPlan->plan;
        $planActive = $planExists && $currentPlan->status === 'active' && $currentPlan->plan->is_active;
        $planExpired = $planExists && $currentPlan->end_date && \Carbon\Carbon::parse($currentPlan->end_date)->isPast();
        $accountInactive = $student->status !== 'active';

        $jobTypes = \App\Models\JobType::orderBy('name')->get();
        $workingModes = \App\Models\WorkingMode::orderBy('name')->get();
        $categories = \App\Models\JobCategory::orderBy('name')->get();

        // ✅ Filtering logic
        $jobsQuery = \App\Models\CompanyJob::with(['jobType', 'workingMode', 'jobCategory', 'subJobCategory']);

        if ($request->filled('search')) {
            $jobsQuery->where(function ($q) use ($request) {
                $q->where('job_title', 'like', "%{$request->search}%")
                    ->orWhere('company_name', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('experience')) {
            switch ($request->experience) {
                case 'fresher':
                    $jobsQuery->where('min_exp', 0);
                    break;
                case 'junior':
                    $jobsQuery->whereBetween('min_exp', [1, 3]);
                    break;
                case 'mid':
                    $jobsQuery->whereBetween('min_exp', [3, 5]);
                    break;
                case 'senior':
                    $jobsQuery->where('min_exp', '>=', 5);
                    break;
            }
        }

        if ($request->filled('job_type')) {
            $jobsQuery->where('job_type_id', $request->job_type);
        }

        if ($request->filled('category')) {
            $jobsQuery->where('job_category_id', $request->category);
        }

        $jobs = $jobsQuery->latest()->paginate(10);

        // ✅ Preload education data
        $educationIds = $jobs->pluck('education_ids')->flatten()->unique();
        $educations = \App\Models\Education::whereIn('id', $educationIds)->get()->keyBy('id');

        foreach ($jobs as $job) {
            $job->educations = collect($job->education_ids)->map(fn($id) => $educations->get($id))->filter();
        }

        $canApply = $planExists && $planActive && !$planExpired && !$accountInactive;

        return view('student.dashboard', compact(
            'student',
            'jobTypes',
            'workingModes',
            'categories',
            'jobs',
            'currentPlan',
            'planExists',
            'planActive',
            'planExpired',
            'accountInactive',
            'canApply',
            'appliedJobIds'
        ));
    }




    public function profile()
    {
        $student = auth()->guard('student')->user();
        $student->load(['studentPlans.plan']);

        $latestPlan = $student->studentPlans->sortByDesc('start_date')->first();

        $student->plan = $latestPlan?->plan;
        $student->plan_expiry = $latestPlan && $latestPlan->end_date
            ? Carbon::parse($latestPlan->end_date)
            : null;

        $student->applications_used = $student->applications()->count() ?? 0;

        return view('student.profile', compact('student'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $student = auth()->guard('student')->user();

        if (!\Hash::check($request->current_password, $student->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $student->password = \Hash::make($request->password);
        $student->save();

        return back()->with('success', 'Password updated successfully');
    }

    public function edit()
    {
        $student = auth()->guard('student')->user();
        $education = \App\Models\Education::all();
        $categories = \App\Models\JobCategory::all();
        $jobTypes = \App\Models\JobType::all();
        $workingModes = \App\Models\WorkingMode::all();
        return view('student.edit', compact('student', 'education', 'categories', 'jobTypes', 'workingModes'));
    }


    public function update(Request $request)
    {
        $student = auth()->guard('student')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|string|max:20|unique:students,phone,' . $student->id,
            'gender' => 'required|in:male,female,other',
            'dob' => 'required|date',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'education_id' => 'required|exists:educations,id',
            'job_category_id' => 'nullable|exists:job_categories,id',
            'experience_years' => 'nullable|numeric|min:0',
            'skills' => 'nullable|string',
            // 'resume' => 'nullable|file|mimes:pdf|max:2048', // optional
        ]);

        // Update student fields
        $student->name = $validated['name'];
        $student->email = $validated['email'];
        $student->phone = $validated['phone'];
        $student->gender = $validated['gender'];
        $student->dob = $validated['dob'];
        $student->address = $validated['address'];
        $student->city = $validated['city'];
        $student->state = $validated['state'];
        $student->country = $validated['country'];
        $student->education_id = $validated['education_id'];
        $student->job_category_id = $validated['job_category_id'];
        $student->experience_years = $validated['experience_years'] ?? 0;

        // Convert skills string to array or keep as string if needed
        $student->skills = $validated['skills'] ? array_map('trim', explode(',', $validated['skills'])) : [];

        // Optional: handle resume upload
        /*
        if ($request->hasFile('resume')) {
            $file = $request->file('resume');
            $filename = 'resume_'.$student->id.'.'.$file->getClientOriginalExtension();
            $file->storeAs('public/resumes', $filename);
            $student->resume = $filename;
        }
        */

        $student->save();

        return redirect()->route('student.profile')->with('success', 'Profile updated successfully!');
    }

    public function applyJob(Request $request, $jobId)
    {
        $student = auth()->guard('student')->user();
        $job = \App\Models\CompanyJob::findOrFail($jobId);

        // Check if student can apply
        $currentPlan = $student->studentPlans
            ->sortByDesc('start_date')
            ->first();

        $planExists = $currentPlan && $currentPlan->plan;
        $planActive = $planExists && $currentPlan->status === 'active' && $currentPlan->plan->is_active;
        $planExpired = $planExists && $currentPlan->end_date && \Carbon\Carbon::parse($currentPlan->end_date)->isPast();
        $accountInactive = $student->status !== 'active';

        if (!$planExists || !$planActive || $planExpired || $accountInactive) {
            return redirect()->back()->withErrors(['You are not eligible to apply for jobs. Please check your plan and account status.']);
        }

        // Check if already applied
        $existingApplication = \App\Models\Application::where('student_id', $student->id)
            ->where('job_id', $job->id)
            ->first();

        if ($existingApplication) {
            return redirect()->back()->with('error', 'You have already applied for this job.');
        }

        // Create application
        $application = new \App\Models\Application();
        $application->student_id = $student->id;
        $application->job_id = $job->id;
        $application->save();

        return redirect()->back()->with('success', 'Job application submitted successfully!');
    }
}
