<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index(): string
    {
        return view('website/pages/home', [
            'title'       => 'VedicInsight | Premium Vedic Astrology Consultation',
            'description' => 'VedicInsight offers Vedic astrology consultations with a thoughtful, personalised approach. Discover, understand, transform.',
        ]);
    }
}
