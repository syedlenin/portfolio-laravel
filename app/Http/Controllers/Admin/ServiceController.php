<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('services'));
    }

   public function create()
{
    return view('admin.services.form');
}

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
        ]);

        $data = $request->only(['title', 'description', 'icon', 'features', 'price_range', 'sort_order']);
        $data['is_active'] = $request->boolean('is_active');
        // Keep is_published in sync with is_active so the public site (which
        // filters on is_published) reflects the admin's active/inactive toggle.
        $data['is_published'] = $data['is_active'];

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $data = $request->only(['title', 'description', 'icon', 'features', 'price_range', 'sort_order']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_published'] = $data['is_active'];

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success', 'Service deleted.');
    }
}
