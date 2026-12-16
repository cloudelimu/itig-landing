<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Program;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function sitemap(): Response
    {
        $programs = Program::query()->visible()->get(['slug', 'updated_at']);
        $posts = Post::query()->published()->get(['slug', 'updated_at']);

        $staticUrls = [
            ['loc' => route('home'), 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['loc' => route('school'), 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => route('programs.index'), 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => route('posts.index'), 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => route('admissions.create'), 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['loc' => route('contact.create'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        $xml = view('seo.sitemap', [
            'staticUrls' => $staticUrls,
            'programs' => $programs,
            'posts' => $posts,
        ])->render();

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
