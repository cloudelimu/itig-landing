<?php

namespace App\Http\Controllers;

use App\Models\HeroSlide;
use App\Models\KeyFigure;
use App\Models\LeadershipMember;
use App\Models\Post;
use App\Models\Program;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $heroSlides = HeroSlide::query()->active()->get();
        $programs = Program::query()->visible()->get();
        $keyFigures = KeyFigure::query()->active()->get();

        $atelierWorks = Post::query()
            ->published()
            ->where('type', Post::TYPE_ATELIER_WORK)
            ->take(4)
            ->get();

        $recentPosts = Post::query()
            ->published()
            ->whereIn('type', [Post::TYPE_NEWS, Post::TYPE_EVENT])
            ->take(3)
            ->get();

        $director = LeadershipMember::query()
            ->active()
            ->where('is_director', true)
            ->first();

        return view('front.home', compact(
            'heroSlides',
            'programs',
            'keyFigures',
            'atelierWorks',
            'recentPosts',
            'director'
        ));
    }
}
