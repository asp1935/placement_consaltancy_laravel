<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WorkingModeController extends Controller
{
    //
    public function index()
    {   
        $workingModes = \App\Models\WorkingMode::with('companyJobs')->paginate(10);
        return view('admin.workingModes.index', compact('workingModes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:working_modes,name',
        ]);

        $workingMode = new \App\Models\WorkingMode();
        $workingMode->name = $request->name;
        $workingMode->save();

        return redirect()->route('admin.workingModes.index')->with('success', 'Working Mode created successfully.');
    }
    public function update(Request $request, $id){
        $request->validate([
            'name' => 'required|unique:working_modes,name,'.$id,
        ]);

        $workingMode = \App\Models\WorkingMode::findOrFail($id);
        $workingMode->name = $request->name;
        $workingMode->save();

        return redirect()->route('admin.workingModes.index')->with('success', 'Working Mode updated successfully.');        

    }
    public function destroy($id)
    {
        $workingMode = \App\Models\WorkingMode::findOrFail($id);
        $workingMode->delete();

        return redirect()->route('admin.workingModes.index')->with('success', 'Working Mode deleted successfully.');
    }
}
