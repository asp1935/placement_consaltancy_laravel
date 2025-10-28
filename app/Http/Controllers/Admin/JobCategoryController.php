<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class JobCategoryController extends Controller
{
    //
    public function index()
    {
        $categories = \App\Models\JobCategory::with('subJobCategories')->paginate(10);
        return view('admin.jobCategories.index',compact('categories'));
    }
    public function create()
    {
        return view('admin.jobCategories.create');
    }
    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255|unique:job_categories,name',
        ]);

        // Create a new job category
        \App\Models\JobCategory::create([
            'name' => $request->name,
        ]);

        // Redirect to the job categories list with a success message
        return redirect()->route('admin.jobCategories.index')->with('success', 'Job category created successfully.');
    }
    public function edit($id)
    {
        $jobCategory = \App\Models\JobCategory::findOrFail($id);
        return view('admin.jobCategories.edit', compact('jobCategory'));
    }
    public function update(Request $request, $id)
    {
        // Validate the request
        $request->validate([
            'name' => 'required|string|max:255|unique:job_categories,name,' . $id,
        ]); 
        // Find the job category
        $jobCategory = \App\Models\JobCategory::findOrFail($id);
        // Update the job category
        $jobCategory->update([
            'name' => $request->name,
        ]); 
        // Redirect to the job categories list with a success message
        return redirect()->route('admin.jobCategories.index')->with('success', 'Job category updated successfully.');
    }
    public function destroy($id)
    {
        // Find the job category
        $jobCategory = \App\Models\JobCategory::findOrFail($id);
        // Delete the job category
        $jobCategory->delete();
        // Redirect to the job categories list with a success message
        return redirect()->route('admin.jobCategories.index')->with('success', 'Job category deleted successfully.');
    }   

}
