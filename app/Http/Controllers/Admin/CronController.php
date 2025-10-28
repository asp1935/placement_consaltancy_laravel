<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CronController extends Controller
{
    //
    public function checkPlanExpirations()
    {
        $today = now()->toDateString();

        // Get all active plans that have expired
        $expiredPlans = \App\Models\StudentPlan::where('end_date', '<', $today)
            ->where('status', 'active')
            ->get();

        foreach ($expiredPlans as $studentPlan) {
            // Mark the plan as expired
            $studentPlan->status = 'expired';
            $studentPlan->save();

            // Also update the student's status
            $student = $studentPlan->student;
            if ($student) {
                $student->status = 'expired'; // or 'expired' — depending on your logic
                $student->save();
            }
        }

        return response()->json(['message' => 'Plan expirations checked and student statuses updated.']);
    }
}
