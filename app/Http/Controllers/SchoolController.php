<?php

namespace App\Http\Controllers;

use App\Models\KeyFigure;
use App\Models\LeadershipMember;
use Illuminate\View\View;

class SchoolController extends Controller
{
    public function __invoke(): View
    {
        $keyFigures = KeyFigure::query()->active()->get();
        $leadership = LeadershipMember::query()->active()->get();

        return view('front.school', compact('keyFigures', 'leadership'));
    }
}
