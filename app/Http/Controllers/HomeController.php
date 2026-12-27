<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProjects = Project::published()->featured()
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        // Fall back to the first published projects when none is marked featured.
        if ($featuredProjects->isEmpty()) {
            $featuredProjects = Project::published()->orderBy('sort_order')->limit(4)->get();
        }

        $skillsByCategory = Skill::groupedByCategory(Skill::featured());

        if ($skillsByCategory->isEmpty()) {
            $skillsByCategory = Skill::groupedByCategory();
        }

        $experiences = $this->experiences();

        return view('pages.home', compact('featuredProjects', 'skillsByCategory', 'experiences'));
    }

    public function about()
    {
        $experiences = $this->experiences();
        $educations  = $this->decodeSetting('education') ?: config('portfolio.education', []);
        $services    = Service::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.about', compact('experiences', 'educations', 'services'));
    }

    public function subscribeNewsletter(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'name'  => 'nullable|string|max:100',
        ]);

        $existing = Newsletter::where('email', $request->email)->first();

        if ($existing) {
            if ($existing->is_active) {
                return response()->json(['message' => 'You are already subscribed!'], 200);
            }
            $existing->update(['is_active' => true, 'confirmed_at' => now()]);
            return response()->json(['message' => 'Welcome back! You have been resubscribed.'], 200);
        }

        Newsletter::create([
            'email'        => $request->email,
            'name'         => $request->name,
            'is_active'    => true,
            'confirmed_at' => now(),
        ]);

        return response()->json(['message' => 'Successfully subscribed to the newsletter!'], 201);
    }

    /**
     * Experience entries: the `experiences` setting (JSON, editable from the
     * admin panel) wins, config/portfolio.php is the fallback.
     */
    private function experiences(): array
    {
        return $this->decodeSetting('experiences') ?: config('portfolio.experience', []);
    }

    private function decodeSetting(string $key): array
    {
        $value = SiteSetting::get($key, '[]');

        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode((string) $value, true);

        return is_array($decoded) ? $decoded : [];
    }
}
