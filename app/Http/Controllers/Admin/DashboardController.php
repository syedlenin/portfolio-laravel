<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Newsletter;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'projects'       => Project::count(),
            'published'      => Project::published()->count(),
            'featured'       => Project::featured()->count(),
            'total_views'    => Project::sum('view_count'),
            'skills'         => Skill::count(),
            'services'       => Service::count(),
            'testimonials'   => Testimonial::count(),
            'messages'       => ContactMessage::count(),
            'unread_messages'=> ContactMessage::unread()->count(),
            'blog_posts'     => BlogPost::count(),
            'subscribers'    => Newsletter::active()->count(),
        ];

        $recentMessages = ContactMessage::latest()->limit(5)->get();
        $recentProjects = Project::latest()->limit(5)->get();
        $topProjects    = Project::orderBy('view_count', 'desc')->limit(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recentMessages', 'recentProjects', 'topProjects'));
    }
}
