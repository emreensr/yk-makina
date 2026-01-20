<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Route;

class Footer extends Component
{
    public $isEn = false;

    public function mount()
    {
        $this->isEn = app()->getLocale() === 'en';
    }

    public function getHref(string $base): string
    {
        if ($this->isEn && Route::has($base . '.en')) {
            return route($base . '.en');
        }

        if (Route::has($base)) {
            return route($base);
        }

        return '/';
    }

    public function render()
    {
        return view('livewire.components.footer');
    }
}
