<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Hero extends Component
{
    public bool $transparentHeader = false;

    public string $badgeText = '';
    public string $title = '';
    public string $highlight = '';
    public string $description = '';

    // Opsiyonel görsel/tema ayarları
    public string $from = 'from-blue-900';
    public string $via  = 'via-gray-900';
    public string $to   = 'to-gray-900';

    public bool $showAnimatedBlobs = true;

    public function mount(
        bool $transparentHeader = false,
        string $badgeText = '',
        string $title = '',
        string $highlight = '',
        string $description = '',
        string $from = 'from-blue-900',
        string $via = 'via-gray-900',
        string $to = 'to-gray-900',
        bool $showAnimatedBlobs = true,
    ) {
        $this->transparentHeader = $transparentHeader;
        $this->badgeText = $badgeText;
        $this->title = $title;
        $this->highlight = $highlight;
        $this->description = $description;

        $this->from = $from;
        $this->via = $via;
        $this->to = $to;

        $this->showAnimatedBlobs = $showAnimatedBlobs;
    }

    public function render()
    {
        return view('livewire.components.hero');
    }
}
