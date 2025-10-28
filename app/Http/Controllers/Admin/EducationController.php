<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    //
    public function index()
    {   
        $educations = \App\Models\Education::paginate(10);
        return view('admin.education.index', compact('educations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'degree' => 'required|unique:educations,degree',
        ]);

        $education = new \App\Models\Education();
        $education->degree = $request->degree;
        $education->save();

        return redirect()->route('admin.education.index')->with('success', 'Education created successfully.');
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'degree' => 'required|unique:educations,degree,'.$id,
        ]);

        $education = \App\Models\Education::findOrFail($id);
        $education->degree = $request->degree;
        $education->save();

        return redirect()->route('admin.education.index')->with('success', 'Education updated successfully.');
    }
    public function destroy($id)
    {
        $education = \App\Models\Education::findOrFail($id);
        $education->delete();
        return redirect()->route('admin.education.index')->with('success', 'Education deleted successfully.');
    }
}
