<?php

namespace App\Filament\Resources\Faqs\Schemas;

use App\Filament\Resources\Faqs\FaqResource;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                // LEFT: Q/A
                Tabs::make('Çok Dilli SSS')
                    ->tabs(self::getLocaleTabs())
                    ->columnSpan([
                        'default' => 12,
                        'lg' => 8,
                    ])
                    ->persistTabInQueryString(),

                // RIGHT: Settings
                Section::make()
                    ->heading(null)
                    ->description(null)
                    ->columnSpan([
                        'default' => 12,
                        'lg' => 4,
                    ])
                    ->extraAttributes(['class' => 'lg:sticky lg:top-24'])
                    ->schema([
                        Radio::make('is_active')
                            ->label('Durum')
                            ->options([
                                1 => 'Yayında',
                                0 => 'Pasif',
                            ])
                            ->default(1)
                            ->inline()
                            ->required()
                            ->columnSpanFull(),

                        TextInput::make('order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->helperText('Küçük değer önce gösterilir.'),
                    ])
                    ->columns(1),
            ]);
    }

    protected static function getLocaleTabs(): array
    {
        $tabs = [];

        foreach (FaqResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)
                ->icon($locale === 'tr' ? 'heroicon-o-flag' : 'heroicon-o-globe-alt')
                ->schema([
                    TextInput::make("question.{$locale}")
                        ->label('Soru')
                        ->required($locale === 'tr')
                        ->maxLength(255),

                    Textarea::make("answer.{$locale}")
                        ->label('Cevap')
                        ->required($locale === 'tr')
                        ->rows(6)
                        ->maxLength(2000),
                ]);
        }

        return $tabs;
    }
}
