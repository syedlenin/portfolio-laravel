<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function index()
    {
        $skills = Skill::orderBy('category')->orderBy('sort_order')->get();
        return view('admin.skills.index', compact('skills'));
    }

    public function create()
    {
        return view('admin.skills.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'category'   => 'required|in:backend,frontend,database,devops,security,other',
            'percentage' => 'required|integer|min:0|max:100',
            'level'      => 'required|in:beginner,intermediate,advanced,expert',
        ]);

        Skill::create($request->only(['name','category','percentage','level','icon_class','description','sort_order']));
        return redirect()->route('admin.skills.index')->with('success', 'Skill added!');
    }

    public function edit(Skill $skill)
    {
        return view('admin.skills.form', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'category'   => 'required|in:backend,frontend,database,devops,security,other',
            'percentage' => 'required|integer|min:0|max:100',
        ]);

        $skill->update($request->only(['name','category','percentage','level','icon_class','description','sort_order']));
        return redirect()->route('admin.skills.index')->with('success', 'Skill updated!');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();
        return back()->with('success', 'Skill deleted!');
    }
}
