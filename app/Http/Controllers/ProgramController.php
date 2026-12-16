<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::query()->visible()->get();

        return view('front.programs.index', compact('programs'));
    }

    public function show(string $slug): View
    {
        $program = Program::query()
            ->visible()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = $program->posts()
            ->published()
            ->take(3)
            ->get();

        $otherPrograms = Program::query()
            ->visible()
            ->where('id', '!=', $program->id)
            ->get();

        return view('front.programs.show', compact('program', 'relatedPosts', 'otherPrograms'));
    }
}
