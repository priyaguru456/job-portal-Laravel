<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\Application;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJobs = Job::count();
        $totalUsers = User::count();
        $totalApplications = Application::count();

        return view('admin.dashboard', compact(
            'totalJobs',
            'totalUsers',
            'totalApplications'
        ));
    }
}
