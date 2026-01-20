<?php

namespace App\Livewire\Pages;

use Livewire\Component;
use App\Models\Slider;
use App\Models\Faq;
use Illuminate\Support\Facades\Storage;

class Home extends Component
{
    public array $slides = [];
    public array $faqItems = [];

    public function mount(): void
    {
        $records = Slider::query()
            ->where('is_active', true)
            ->orderBy('order')
            ->get();

        $this->slides = $records->map(function (Slider $s) {
            return [
                'title' => $s->trans('title') ?? '',
                'subtitle' => $s->trans('subtitle') ?? '',
                'badge' => $s->trans('badge') ?? '',
                'button_text' => $s->trans('button_text') ?? '',
                'button_url' => $s->button_url ?? '#',
                'image' => Storage::disk('public')->url($s->image),
            ];
        })->values()->all();

        $this->faqItems = Faq::query()
        ->where('is_active', true)
        ->orderBy('order')
        ->get()
        ->map(function (Faq $f) {
            return [
                'q' => $f->trans('question') ?? '',
                'a' => $f->trans('answer') ?? '',
            ];
        })
        ->values()
        ->all();
    }

    public function render()
    {
        return view('livewire.pages.home');
    }
}
