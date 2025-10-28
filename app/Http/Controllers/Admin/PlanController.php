<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    //
    public function index()
    {
        $plans = \App\Models\Plan::with('studentPlans')->paginate(10);
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:plans,name',
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'is_active' => 'required|boolean',
            'features' => 'nullable|string',
        ]);

        $plan = new \App\Models\Plan();
        $plan->name = $request->name;
        $plan->price = $request->price;
        $plan->duration_days = $request->duration_days;
        $plan->features = $request->features;
        $plan->is_active = $request->has('is_active') ? true : false;
        $plan->save();

        return redirect()->route('admin.plans.index')->with('success', 'Plan created successfully.');
    }

    public function edit($id)
    {
        $plan = \App\Models\Plan::findOrFail($id);
        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:plans,name,' . $id,
            'price' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',

        ]);

        $plan = \App\Models\Plan::findOrFail($id);
        $plan->name = $request->name;
        $plan->price = $request->price;
        $plan->duration_days = $request->duration_days;
        $plan->features = $request->features;
        $plan->is_active = $request->has('is_active') ? true : false;
        $plan->save();

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated successfully.');
    }

    public function destroy($id)
    {
        $plan = \App\Models\Plan::findOrFail($id);
        $plan->delete();
        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted successfully.');
    }



}
