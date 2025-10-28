<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class WebsiteController extends Controller
{
    //
    public function home()
    {
        return view('website.home');
    }

    public function jobs(Request $request)
    {
        $jobTypes = \App\Models\JobType::orderBy('name')->get();
        $categories = \App\Models\JobCategory::orderBy('name')->get();


        // Filtering logic
        $jobsQuery = \App\Models\CompanyJob::with(['jobType', 'workingMode', 'jobCategory', 'subJobCategory']);

        if ($request->filled('search')) {
            $jobsQuery->where(function ($q) use ($request) {
                $q->where('job_title', 'like', "%{$request->search}%")
                    ->orWhere('company_name', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('experience')) {
            switch ($request->experience) {
                case 'fresher':
                    $jobsQuery->where('min_exp', 0);
                    break;
                case 'junior':
                    $jobsQuery->whereBetween('min_exp', [1, 3]);
                    break;
                case 'mid':
                    $jobsQuery->whereBetween('min_exp', [3, 5]);
                    break;
                case 'senior':
                    $jobsQuery->where('min_exp', '>=', 5);
                    break;
            }
        }

        if ($request->filled('job_type')) {
            $jobsQuery->where('job_type_id', $request->job_type);
        }

        if ($request->filled('category')) {
            $jobsQuery->where('job_category_id', $request->category);
        }

        $jobs = $jobsQuery->latest()->paginate(10);

        $educationIds = $jobs->pluck('education_ids')->flatten()->unique();
        $educations = \App\Models\Education::whereIn('id', $educationIds)->get()->keyBy('id');

        foreach ($jobs as $job) {
            $job->educations = collect($job->education_ids)->map(fn($id) => $educations->get($id))->filter();
        }
        return view('website.jobs', compact('jobs', 'jobTypes', 'categories'));
    }

    public function about()
    {
        return view('website.about');
    }

    public function contact()
    {
        return view('website.contact');
    }

    public function sendMail(Request $request)
    {
        $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'phone' => 'required|string|max:10',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Send email logic here (using Mail facade or any other method)
        try {
            Mail::send('website.mail', [
                'name' => $request->firstname .' '. $request->lastname,
                'phone' => $request->phone,
                'email' => $request->email,
                'subject' => $request->subject,
                'messageContent' => $request->message,
            ], function ($message) use ($request) {
                $message->to('asp1935pawar@gmail.com')
                    // ->from('no-reply@yourdomain.com', 'Website Contact Form')
                    ->subject('New Contact Message from ' . $request->firstname . ' ' . $request->lastname)
                    ->replyTo($request->email, $request->firstname . ' ' . $request->lastname);
            });

            return back()->with('success', 'Your message has been sent successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'There was an error sending your message. Please try again later.' . $e->getMessage());
        }

    }
}

