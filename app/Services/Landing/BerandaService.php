<?php

namespace App\Services\Landing;
use App\Models\MstKonten;

class BerandaService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }

    public function getSlider()
    {
        return MstKonten::getLandingSlider();
    }

    public function getMemahamiTentang()
    {
        return MstKonten::getLandingMemahamiTentang();
    }
}
