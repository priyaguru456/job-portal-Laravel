<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // All jobs
        $allJobs = Job::latest()->get();

        // Jobs the user applied for
        $appliedJobs = $user->applications()->with('job')->get()->pluck('job');

        return view('user.dashboard', compact('allJobs', 'appliedJobs'));
    }
}
