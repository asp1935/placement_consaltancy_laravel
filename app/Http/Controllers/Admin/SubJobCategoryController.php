<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\JobCategory;
use App\Models\SubJobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SubJobCategoryController extends Controller
{
    //
     public function index()
    {
        $subCategories = SubJobCategory::with('jobCategory')
            ->latest()
            ->paginate(10);
        
        return view('admin.subJobCategories.index', compact('subCategories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = JobCategory::orderBy('name')->get();
        $selectedCategory = request('category_id');
        
        return view('admin.subJobCategories.create', compact('categories', 'selectedCategory'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'job_category_id' => 'required|exists:job_categories,id',
            'name' => 'required|string|max:255|unique:sub_job_categories,name,NULL,id,job_category_id,' . $request->job_category_id,
        ], [
            'job_category_id.required' => 'Please select a parent category.',
            'job_category_id.exists' => 'The selected parent category does not exist.',
            'name.required' => 'The subcategory name is required.',
            'name.unique' => 'A subcategory with this name already exists in the selected parent category.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            SubJobCategory::create($request->all());
            
            return redirect()->route('admin.jobCategories.index')
                ->with('success', 'Subcategory created successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error creating subcategory: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(SubJobCategory $subJobCategory)
    {
        $subJobCategory->load('jobCategory');
        return view('admin.subJobCategories.show', compact('subJobCategory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
     public function edit($id)
    {
        $subJobCategory = SubJobCategory::findOrFail($id);
        $categories=JobCategory::orderBy('name')->get();
        return view('admin.subJobCategories.edit', compact('subJobCategory','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $validator = Validator::make($request->all(), [
            'job_category_id' => 'required|exists:job_categories,id',
            'name' => 'required|string|max:255|unique:sub_job_categories,name,' .$id . ',id,job_category_id,' . $request->job_category_id,
        ], [
            'job_category_id.required' => 'Please select a parent category.',
            'job_category_id.exists' => 'The selected parent category does not exist.',
            'name.required' => 'The subcategory name is required.',
            'name.unique' => 'A subcategory with this name already exists in the selected parent category.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
           $subCategory = SubJobCategory::findOrFail($id);
        // Update the job category
        $subCategory->update([
            'job_category_id'=>$request->job_category_id,
            'name' => $request->name,
        ]); 
            
            return redirect()->route('admin.jobCategories.index')
                ->with('success', 'Subcategory updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating subcategory: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Find the job category
        $subCategory = SubJobCategory::findOrFail($id);
        // Delete the job category
        $subCategory->delete();
        // Redirect to the job categories list with a success message
        return redirect()->route('admin.jobCategories.index')->with('success', 'Sub category deleted successfully.');
    }   

    /**
     * Get subcategories by category ID (for AJAX requests)
     */
    public function getByCategory($categoryId)
    {
        $subCategories = SubJobCategory::where('job_category_id', $categoryId)
            ->orderBy('name')
            ->get();
            
        return response()->json($subCategories);
    }
}
