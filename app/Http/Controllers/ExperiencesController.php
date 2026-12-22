<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ExperiencesController
{
    public function index(): View
    {
        $groups = [
            [
                'title' => 'Ocean adventures',
                'experiences' => ['Snorkelling', 'Jet ski', 'Sunset sailing'],
                'theme' => 'ocean',
            ],
            [
                'title' => 'Island hopping',
                'experiences' => ['Nusa Penida', 'Nusa Lembongan'],
                'theme' => 'island',
            ],
            [
                'title' => 'Jungle & waterfalls',
                'experiences' => ['Waterfalls', 'Bali swings', 'River rafting', 'ATV rides'],
                'theme' => 'jungle',
            ],
            [
                'title' => 'Volcano experiences',
                'experiences' => ['Mount Batur sunrise', 'Natural hot springs'],
                'theme' => 'volcano',
            ],
            [
                'title' => 'Nightlife',
                'experiences' => ['Canggu nights', 'DJ events'],
                'theme' => 'nightlife',
            ],
            [
                'title' => 'Beach clubs',
                'experiences' => ['Uluwatu', 'Seminyak', 'Canggu'],
                'theme' => 'beach',
            ],
            [
                'title' => 'Cultural experiences',
                'experiences' => ['Uluwatu Kecak dance', 'Temples', 'Ceremonies'],
                'theme' => 'culture',
            ],
            [
                'title' => 'Food & local life',
                'experiences' => ['Warung crawl', 'Markets', 'Cooking class', 'Spa & massage'],
                'theme' => 'food',
            ],
        ];

        return view('pages.experiences', compact('groups'));
    }
}
