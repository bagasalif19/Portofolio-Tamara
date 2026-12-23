<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Organization;
use App\Models\PortfolioMetric;
use App\Models\PortfolioSetting;
use App\Models\Project;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard overview.
     */
    public function index(): View
    {
        $stats = [
            'experiences' => Experience::count(),
            'projects' => Project::count(),
            'metrics' => PortfolioMetric::count(),
            'certifications' => Certification::count(),
            'organizations' => Organization::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
            'total_messages' => ContactMessage::count(),
        ];

        $setting = PortfolioSetting::first();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'setting', 'recentMessages'));
    }
}
