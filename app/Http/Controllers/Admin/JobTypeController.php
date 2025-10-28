<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JobTypeController extends Controller
{
    //
    public function index()
    {   
        $jobTypes = \App\Models\JobType::with('companyJobs')->paginate(10);
        return view('admin.jobTypes.index', compact('jobTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:job_types,name',
        ]);

        $jobType = new \App\Models\JobType();
        $jobType->name = $request->name;
        $jobType->save();

        return redirect()->route('admin.jobTypes.index')->with('success', 'Job Type created successfully.');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:job_types,name,'.$id,
        ]);

        $jobType = \App\Models\JobType::findOrFail($id);
        $jobType->name = $request->name;
        $jobType->save();

        return redirect()->route('admin.jobTypes.index')->with('success', 'Job Type updated successfully.');
    }
    public function destroy($id)
    {
        $jobType = \App\Models\JobType::findOrFail($id);
        $jobType->delete();

        return redirect()->route('admin.jobTypes.index')->with('success', 'Job Type deleted successfully.');
    }

}
