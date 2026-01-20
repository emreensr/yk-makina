<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Illuminate\Support\Facades\Route;

class Header extends Component
{
    public $transparent = false;
    public $currentRoute = '';
    public $isEn = false;

    public function mount($transparent = false)
    {
        $this->transparent = $transparent;

        $name = request()->route()?->getName() ?? '';
        $this->currentRoute = $name ? explode('.', $name)[0] : '';

        $this->isEn = app()->getLocale() === 'en';
    }

    public function getHref(string $base): string
    {
        // EN ise ve base.en route'u varsa
        if ($this->isEn && Route::has($base . '.en')) {
            return route($base . '.en');
        }

        // TR route'u varsa
        if (Route::has($base)) {
            return route($base);
        }

        // Fallback
        return '/';
    }

    public function render()
    {
        return view('livewire.components.header');
    }
}
