<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyJob;
use App\Models\Education;
use App\Models\JobCategory;
use App\Models\JobType;
use App\Models\WorkingMode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class JobController extends Controller
{
    //
    public function index()
    {
        $jobs = CompanyJob::with(['jobCategory', 'subJobCategory', 'jobType', 'workingMode'])->paginate(10);
        return view('admin.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $categories = JobCategory::all();
        $jobTypes = JobType::all();
        $workingModes = WorkingMode::all();
        $education = Education::all();
        return view('admin.jobs.create',compact('categories','jobTypes','workingModes','education'));
    }

   public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'company_name'       => 'required|string|max:255',
            'description'        => 'nullable|string',
            'education_ids'      => 'nullable|array',
            'openings'           => 'nullable|integer|min:0',
            'education_ids.*'    => 'exists:educations,id',
            'min_exp'            => 'nullable|integer|min:0',
            'max_exp'            => 'nullable|integer|gte:min_exp',
            'is_active'          => 'boolean',
            'working_mode_id'    => 'nullable|exists:working_modes,id',
            'job_type_id'        => 'nullable|exists:job_types,id',
            'job_category_id'    => 'nullable|exists:job_categories,id',
            'sub_job_category_id'=> 'nullable|exists:sub_job_categories,id',
            'location'           => 'nullable|string|max:255',
        ]);
        // dd($validated);

        try {
            DB::beginTransaction();

            $job = new CompanyJob();
            $job->job_title = $validated['title'];
            $job->company_name = $validated['company_name'];
            $job->description = $validated['description'] ?? null;
            $job->education_ids = $validated['education_ids'];
            $job->openings = $validated['openings'] ?? 0;
            $job->min_exp = $validated['min_exp'] ?? null;
            $job->max_exp = $validated['max_exp'] ?? null;
            $job->is_active = $validated['is_active'] ?? true;
            $job->working_mode_id = $validated['working_mode_id'] ?? null;
            $job->job_type_id = $validated['job_type_id'] ?? null;
            $job->job_category_id = $validated['job_category_id'] ?? null;
            $job->sub_job_category_id = $validated['sub_job_category_id'] ?? null;
            $job->location = $validated['location'] ?? null;

            $job->save();

            DB::commit();
            return redirect()
                ->route('admin.jobs.index')
                ->with('success', 'Job added successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Job creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withInput()->with('error', 'Something went wrong while saving the job.'. $e->getMessage());
        }
    }

    public function edit($id)
    {
        $job = CompanyJob::findOrFail($id);
        // $selectedEducationIds = $job->education_ids ? explode(',', $job->education_ids) : [];
        $categories = JobCategory::all();
        $jobTypes = JobType::all();
        $workingModes = WorkingMode::all();
        $education = Education::all();
        return view('admin.jobs.edit', compact('job', 'categories', 'jobTypes', 'workingModes', 'education'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'company_name'       => 'required|string|max:255',
            'description'        => 'nullable|string',
            'education_ids'      => 'nullable|array',
            'education_ids.*'    => 'exists:educations,id',
            'openings'           => 'nullable|integer|min:0',
            'min_exp'            => 'nullable|integer|min:0',
            'max_exp'            => 'nullable|integer|gte:min_exp',
            'is_active'          => 'boolean',
            'working_mode_id'    => 'nullable|exists:working_modes,id',
            'job_type_id'        => 'nullable|exists:job_types,id',
            'job_category_id'    => 'nullable|exists:job_categories,id',
            'sub_job_category_id'=> 'nullable|exists:sub_job_categories,id',
            'location'           => 'nullable|string|max:255',
        ]);
        $job = CompanyJob::findOrFail($id);

        try {
            DB::beginTransaction();

            $job->job_title = $validated['title'];
            $job->company_name = $validated['company_name'];
            $job->description = $validated['description'] ?? null;
            $job->education_ids = $validated['education_ids'];
            $job->openings = $validated['openings'] ?? 0;
            $job->min_exp = $validated['min_exp'] ?? null;
            $job->max_exp = $validated['max_exp'] ?? null;
            $job->is_active = $validated['is_active'] ?? true;
            $job->working_mode_id = $validated['working_mode_id'] ?? null;
            $job->job_type_id = $validated['job_type_id'] ?? null;
            $job->job_category_id = $validated['job_category_id'] ?? null;
            $job->sub_job_category_id = $validated['sub_job_category_id'] ?? null;
            $job->location = $validated['location'] ?? null;

            $job->save();

            DB::commit();
            return redirect()
                ->route('admin.jobs.index')
                ->with('success', 'Job updated successfully.');

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Job update failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return back()->withInput()->with('error', 'Something went wrong while updating the job.'. $e->getMessage());
        }   
    }
    public function destroy($id)
    {
        $job = CompanyJob::findOrFail($id);
        $job->delete();
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $job = CompanyJob::findOrFail($id);
        $job->is_active = !$job->is_active;
        $job->save();
        return redirect()->route('admin.jobs.show',$job)->with('success', 'Job status updated successfully.');
    }

    public function show($id)
    {
        $job = CompanyJob::with(['jobCategory', 'subJobCategory', 'jobType', 'workingMode',])->findOrFail($id);
        return view('admin.jobs.show', compact('job'));
    }

}   
