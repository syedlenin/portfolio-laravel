<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $value) {
            if (!is_string($key) || !preg_match('/^[a-z0-9_]+$/i', $key)) {
                continue;
            }

            if ($request->hasFile($key)) {
                $request->validate([
                    $key => 'file|mimes:jpg,jpeg,png,gif,webp,svg,pdf,ico|max:5120',
                ]);

                $file = $request->file($key);
                $ext  = strtolower($file->extension() ?: $file->guessExtension() ?: 'bin');
                $path = $file->storeAs('settings', Str::uuid() . '.' . $ext, 'public');

                // Delete old file
                $old = SiteSetting::get($key);
                if ($old && !str_starts_with($old, 'http')) {
                    Storage::disk('public')->delete($old);
                }

                SiteSetting::set($key, $path);
            } else {
                SiteSetting::set($key, is_array($value) ? json_encode($value) : $value);
            }
        }

        SiteSetting::clearCache();

        return back()->with('success', 'Settings saved successfully!');
    }
}
