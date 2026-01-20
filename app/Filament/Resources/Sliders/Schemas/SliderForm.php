<?php

namespace App\Filament\Resources\Sliders\Schemas;

use App\Filament\Resources\Sliders\SliderResource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Radio;

class SliderForm
{
    public static function configure(Schema $schema): Schema
{
    return $schema
        ->columns(12)
        ->components([
            // LEFT (8/12): Çok dilli içerik
            Tabs::make('Çok Dilli İçerik')
                ->tabs(self::getLocaleTabs())
                ->columnSpan([
                    'default' => 12,
                    'lg' => 8,
                ])
                ->persistTabInQueryString(), // opsiyonel: sekme hatırlasın

            Section::make('Görsel & Ayarlar')
                ->columnSpan([
                    'default' => 12,
                    'lg' => 4,
                ])
                ->extraAttributes([
                    'class' => 'lg:sticky lg:top-24',
                ])
                ->schema([
                    FileUpload::make('image')
                        ->label('Arka Plan Görseli')
                        ->disk('public')
                        ->directory('sliders')
                        ->visibility('public')
                        ->image()
                        ->required(),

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

                    TextInput::make('button_url')
                        ->label('Buton Linki')
                        ->placeholder('/hizmetler')
                        ->helperText('Örn: /iletisim, /hizmetler veya https://...')
                        ->maxLength(255),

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

        foreach (SliderResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)
                ->icon($locale === 'tr' ? 'heroicon-o-flag' : 'heroicon-o-globe-alt')
                ->schema([
                    TextInput::make("badge.{$locale}")
                        ->label('Üst Badge')
                        ->placeholder($locale === 'tr' ? 'PASLANMAZ ÇELİK İMALAT' : 'STAINLESS STEEL MANUFACTURING')
                        ->maxLength(255),

                    TextInput::make("title.{$locale}")
                        ->label('Başlık')
                        ->placeholder($locale === 'tr'
                            ? 'Kalite ve güvenilirlik odaklı üretim'
                            : 'Quality and reliability focused production')
                        ->required($locale === 'tr')
                        ->maxLength(255),

                    Textarea::make("subtitle.{$locale}")
                        ->label('Alt Başlık')
                        ->placeholder($locale === 'tr'
                            ? 'ISO standartlarında üretim • Yerinde keşif • Proje teslim garantisi'
                            : 'ISO standard production • On-site inspection • Project delivery guarantee')
                        ->rows(2)
                        ->maxLength(500),

                    TextInput::make("button_text.{$locale}")
                        ->label('Buton Metni')
                        ->placeholder($locale === 'tr' ? 'KEŞFET' : 'DISCOVER')
                        ->maxLength(50),
                ]);
        }

        return $tabs;
    }
}
