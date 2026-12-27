<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    private const CATEGORIES = [
        'laravel'       => 'Laravel',
        'php'           => 'PHP',
        'react'         => 'React',
        'vue'           => 'Vue.js',
        'ecommerce'     => 'E-Commerce',
        'hotel'         => 'Hotel Management',
        'erp'           => 'ERP',
        'cybersecurity' => 'Cyber Security',
        'others'        => 'Others',
    ];

    public function index(Request $request)
    {
        $query = Project::published()->with('images');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->byCategory($request->category);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $projects = $query->orderBy('is_featured', 'desc')
                          ->orderBy('sort_order')
                          ->orderBy('created_at', 'desc')
                          ->paginate(12)
                          ->withQueryString();

        // Live search swaps only the list, so return just that fragment.
        if ($request->ajax()) {
            return view('partials.project-list', compact('projects'));
        }

        // Only offer categories that actually contain a published project.
        $counts = Project::published()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categories = collect(self::CATEGORIES)
            ->filter(fn ($label, $key) => $counts->has($key))
            ->map(fn ($label, $key) => ['label' => $label, 'count' => $counts[$key]]);

        $totalCount = $counts->sum();

        return view('pages.projects', compact('projects', 'categories', 'totalCount'));
    }

    public function show(string $slug)
    {
        $project = Project::published()
            ->with(['images' => fn ($q) => $q->orderBy('sort_order')])
            ->where('slug', $slug)
            ->firstOrFail();

        $project->incrementViewCount();

        // Other published work, most relevant first.
        $relatedProjects = Project::published()
            ->where('id', '!=', $project->id)
            ->orderByRaw('category = ? desc', [$project->category])
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('pages.project-detail', compact('project', 'relatedProjects'));
    }
}
