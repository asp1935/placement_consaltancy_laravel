<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanHistory;
use App\Models\Student;
use App\Models\StudentPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    //

    public function index(Request $request)
    {
        $query = \App\Models\Student::query();

        // Search by name or email
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        //Filter by plan
        if ($request->filled('plan')) {
            $planId = $request->input('plan');
            $query->whereHas('studentPlans', function ($q) use ($planId) {
                $q->where('plan_id', $planId);
            });
        }

        $students = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.students.index', compact('students'));
    }

    public function show($id)
    {
        $student = Student::with('studentPlans.plan', 'applications.companyJob')->findOrFail($id);
        // dd($student);
        return view('admin.students.show', compact('student'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $student = Student::findOrFail($id);
        $student->status = $request->input('status');
        $student->save();

        return redirect()->back()->with('success', 'Student status updated successfully.');
    }


    public function assignPlan(Request $request, $studentId)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id',
        ]);

        try {
            DB::beginTransaction();

            $student = Student::findOrFail($studentId);
            $plan = Plan::findOrFail($request->plan_id);

            // 🔍 Check if student already has a plan (any status)
            $studentPlan = StudentPlan::where('student_id', $student->id)->first();

            if ($studentPlan) {
                // 🌀 UPDATE existing plan record
                $studentPlan->plan_id = $plan->id;
                $studentPlan->start_date = now();
                $studentPlan->end_date = now()->addDays($plan->duration_days);
                $studentPlan->status = 'active';
                $studentPlan->save();

                $action = 'renewed';
                $remarks = 'Existing plan updated successfully.';
            } else {
                // 🆕 Create only if student has no previous plan
                $studentPlan = new StudentPlan();
                $studentPlan->student_id = $student->id;
                $studentPlan->plan_id = $plan->id;
                $studentPlan->start_date = now();
                $studentPlan->end_date = now()->addDays($plan->duration_days);
                $studentPlan->status = 'active';
                $studentPlan->save();

                $action = 'assigned';
                $remarks = 'New plan assigned successfully.';
            }

            // 🧾 Log in plan history
            PlanHistory::create([
                'student_id' => $student->id,
                'plan_id' => $plan->id,
                'action' => $action,
                'remarks' => $remarks,
            ]);

            // 🧍 Update student status
            $student->status = 'active';
            $student->save();

            DB::commit();

            return redirect()->back()->with('success', "Plan {$action} successfully.");
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to assign/renew plan: ' . $e->getMessage());
        }
    }

}
