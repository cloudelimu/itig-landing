<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function legal(): View
    {
        return view('front.legal', [
            'pageTitle' => 'Mentions légales',
            'settingKey' => 'legal_mentions',
        ]);
    }

    public function privacy(): View
    {
        return view('front.legal', [
            'pageTitle' => 'Politique de confidentialité',
            'settingKey' => 'privacy_policy',
        ]);
    }
}
