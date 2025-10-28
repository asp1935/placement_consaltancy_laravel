<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\CompanyJob;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = CompanyJob::with(['applications.student.education']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('applications.student', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('job')) {
            $query->where('id', $request->job);
        }

        $jobsWithApplications = $query->has('applications')->latest()->get();

        return view('admin.applications.index', compact('jobsWithApplications'));
    }

    public function downloadJobPdf($jobId)
    {
        $job = CompanyJob::with(['applications.student.education'])->findOrFail($jobId);

        if ($job->applications->isEmpty()) {
            return redirect()->back()->with('error', 'No applications found for this job.');
        }

        $pdf = Pdf::loadView('admin.applications.job-pdf', compact('job'));

        $filename = str_replace(' ', '_', $job->job_title) . '_Applications.pdf';

        return $pdf->download($filename);
    }

    public function downloadSinglePdf($applicationId)
    {
        $application = Application::with(['student.education', 'companyJob'])->findOrFail($applicationId);

        $pdf = Pdf::loadView('admin.applications.single-pdf', compact('application'));

        $filename = str_replace(' ', '_', $application->student->name) . '_' .
                    str_replace(' ', '_', $application->companyJob->job_title) . '_Application.pdf';

        return $pdf->download($filename);
    }
}
