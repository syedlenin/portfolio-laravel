<?php

namespace App\Http\Controllers;

use App\Models\Skill;

class SkillController extends Controller
{
    public function index()
    {
        $skillsByCategory = Skill::groupedByCategory();

        return view('pages.skills', compact('skillsByCategory'));
    }
}
