<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Services\Landing\BerandaService;
use Livewire\Attributes\Computed;


new #[Layout('layouts::landing')] class extends Component {

    #[Computed]
    public function listSlider()
    {
        return app(BerandaService::class)->getSlider();
    }

    #[Computed]
    public function memahamiTentang()
    {
        return app(BerandaService::class)->getMemahamiTentang();
    }


};
