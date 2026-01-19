<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Application;

class JobController extends Controller
{
    // Show all jobs on home page
    public function index()
    {
        $jobs = Job::all();
        return view('user.jobs', compact('jobs'));
    }

    // Apply for a job
    public function apply(Job $job)
    {
        $user = auth()->user();

        if (!$user) {
            return redirect()->route('user.login')->with('error', 'Please login first to apply.');
        }

        // Check if already applied
        $alreadyApplied = Application::where('user_id', $user->id)
            ->where('job_id', $job->id)
            ->first();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'You have already applied for this job.');
        }

        // Save application
        Application::create([
            'user_id' => $user->id,
            'job_id' => $job->id,
        ]);

        return redirect()->back()->with('success', 'Job application submitted successfully.');
    }
}
