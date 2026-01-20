<?php

namespace App\Livewire\Components;

use Livewire\Component;

class LanguageSwitcher extends Component
{
    public $currentLocale;
    public $availableLocales = [
        'tr' => 'Türkçe',
        'en' => 'English'
    ];

    public function mount()
    {
        $this->currentLocale = app()->getLocale();
    }

    public function render()
    {
        return view('livewire.components.language-switcher');
    }
}
