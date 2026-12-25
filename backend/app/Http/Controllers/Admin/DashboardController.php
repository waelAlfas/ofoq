<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $stats = [
            'projects_total' => Project::count(),
            'projects_published' => Project::published()->count(),
            'services_total' => Service::count(),
        ];

        $latestProjects = Project::ordered()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'latestProjects'));
    }
}
