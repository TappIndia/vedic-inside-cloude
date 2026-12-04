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
            'aboutArtwork'    => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcT8yHpqITkSR-2RDHq6t4DX0x-Xoo8TIW3VF3-F2Swdnw&s',
            'aboutBackground' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSY8KKn3zdsc1Xu-d9q8pLmyCkVAI7mfpGw7PdYvCyPGw&s=10',
        ]);
    }
}
