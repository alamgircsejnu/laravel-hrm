<?php

namespace App\Http\Controllers;

use App\Http\Requests\Skill\SkillStoreRequest;
use App\Models\Skill;

class SkillController extends Controller
{

    public function index()
    {
        $skills = Skill::orderBy('name')->get();

        return view('skills.index', compact('skills'));
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(SkillStoreRequest $request)
    {
        Skill::create($request->validated());

        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill created successfully.');
    }

    public function destroy(Skill $skill)
    {
        $skill->employees()->detach();

        $skill->delete();

        return redirect()
            ->route('skills.index')
            ->with('success', 'Skill deleted successfully.');
    }

}
