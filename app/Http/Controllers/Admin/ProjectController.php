<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('images');

        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $projects = $query->orderBy('sort_order')->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => null]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProject($request);
        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published', true);

        // Handle thumbnail
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $this->uploadImage($request->file('thumbnail'), 'projects/thumbnails');
        }

        // Handle JSON fields
        $validated['technologies'] = $this->parseJsonList($request->technologies);
        $validated['features']     = $this->parseJsonList($request->features);
        $validated['slug']         = Str::slug($validated['title']);

        $project = Project::create($validated);

        // Handle gallery images
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $this->uploadImage($image, 'projects/gallery');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'sort_order' => $index,
                    'is_primary' => $index === 0,
                ]);
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project created successfully!');
    }

    public function edit(Project $project)
    {
        $project->load('images');
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $this->validateProject($request, $project->id);
        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $this->uploadImage($request->file('thumbnail'), 'projects/thumbnails');
        }

        $validated['technologies'] = $this->parseJsonList($request->technologies);
        $validated['features']     = $this->parseJsonList($request->features);

        $project->update($validated);

        // Handle new gallery images
        if ($request->hasFile('gallery_images')) {
            $existing = $project->images()->count();
            foreach ($request->file('gallery_images') as $index => $image) {
                $path = $this->uploadImage($image, 'projects/gallery');
                ProjectImage::create([
                    'project_id' => $project->id,
                    'image_path' => $path,
                    'sort_order' => $existing + $index,
                    'is_primary' => false,
                ]);
            }
        }

        // Delete images marked for deletion
        if ($request->filled('delete_images')) {
            $toDelete = ProjectImage::whereIn('id', $request->delete_images)
                ->where('project_id', $project->id)
                ->get();

            foreach ($toDelete as $img) {
                Storage::disk('public')->delete($img->image_path);
                $img->delete();
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project updated successfully!');
    }

    public function destroy(Project $project)
    {
        // Delete thumbnail
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }

        // Delete gallery images
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Project deleted successfully!');
    }

    public function toggleFeatured(Project $project)
    {
        $project->update(['is_featured' => !$project->is_featured]);
        return back()->with('success', 'Project updated!');
    }

    public function togglePublished(Project $project)
    {
        $project->update(['is_published' => !$project->is_published]);
        return back()->with('success', 'Project updated!');
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    private function validateProject(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title'           => 'required|string|max:200',
            'short_description'=> 'required|string|max:500',
            'full_description'=> 'nullable|string',
            'category'        => 'required|string|in:laravel,php,react,vue,ecommerce,hotel,erp,cybersecurity,others',
            'thumbnail'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'live_demo_url'   => 'nullable|url',
            'github_url'      => 'nullable|url',
            'is_featured'     => 'nullable|boolean',
            'is_published'    => 'nullable|boolean',
            'sort_order'      => 'nullable|integer',
            'client_name'     => 'nullable|string|max:100',
            'completion_date' => 'nullable|date',
            'challenges'      => 'nullable|string',
            'solutions'       => 'nullable|string',
            'gallery_images.*'=> 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }

    private function uploadImage($file, string $folder): string
    {
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        return $file->storeAs($folder, $filename, 'public');
    }

    private function parseJsonList(?string $value): array
    {
        if (!$value) return [];
        // Accept newline-separated or comma-separated
        $items = preg_split('/[\n,]+/', $value);
        return array_values(array_filter(array_map('trim', $items)));
    }
}
