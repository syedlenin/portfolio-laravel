<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::orderBy('sort_order')->get();
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial()]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_name'     => 'required|string|max:100',
            'client_position' => 'nullable|string|max:100',
            'client_company'  => 'nullable|string|max:100',
            'client_avatar'   => 'nullable|image|max:1024',
            'content'         => 'required|string|max:1000',
            'rating'          => 'required|integer|min:1|max:5',
            'project_name'    => 'nullable|string|max:100',
            'is_featured'     => 'nullable|boolean',
            'is_published'    => 'nullable|boolean',
            'sort_order'      => 'nullable|integer',
        ]);

        if ($request->hasFile('client_avatar')) {
            $file = $request->file('client_avatar');
            $validated['client_avatar'] = $file->storeAs(
                'testimonials',
                Str::uuid() . '.' . $file->getClientOriginalExtension(),
                'public'
            );
        }

        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published', true);

        Testimonial::create($validated);
        return back()->with('success', 'Testimonial added!');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'client_name'     => 'required|string|max:100',
            'client_position' => 'nullable|string|max:100',
            'client_company'  => 'nullable|string|max:100',
            'client_avatar'   => 'nullable|image|max:1024',
            'content'         => 'required|string|max:1000',
            'rating'          => 'required|integer|min:1|max:5',
            'project_name'    => 'nullable|string|max:100',
            'is_featured'     => 'nullable|boolean',
            'is_published'    => 'nullable|boolean',
            'sort_order'      => 'nullable|integer',
        ]);

        if ($request->hasFile('client_avatar')) {
            if ($testimonial->client_avatar) {
                Storage::disk('public')->delete($testimonial->client_avatar);
            }
            $file = $request->file('client_avatar');
            $validated['client_avatar'] = $file->storeAs(
                'testimonials',
                Str::uuid() . '.' . $file->getClientOriginalExtension(),
                'public'
            );
        }

        $validated['is_featured']  = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published', true);

        $testimonial->update($validated);
        return back()->with('success', 'Testimonial updated!');
    }

    public function destroy(Testimonial $testimonial)
    {
        if ($testimonial->client_avatar) {
            Storage::disk('public')->delete($testimonial->client_avatar);
        }
        $testimonial->delete();
        return back()->with('success', 'Testimonial deleted!');
    }
}
