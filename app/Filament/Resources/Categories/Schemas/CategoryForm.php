<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Resources\Categories\CategoryResource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                // LEFT: Çok dilli içerik
                Tabs::make('Kategori İçeriği')
                    ->tabs(self::getLocaleTabs())
                    ->columnSpan([
                        'default' => 12,
                        'lg' => 8,
                    ])
                    ->persistTabInQueryString(),

                // RIGHT: Ayarlar
                Section::make()
                    ->heading(null)
                    ->description(null)
                    ->columnSpan([
                        'default' => 12,
                        'lg' => 4,
                    ])
                    ->extraAttributes(['class' => 'lg:sticky lg:top-24'])
                    ->schema([
                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('URL için benzersiz olmalı. Örn: isi-transferi-ve-enerji')
                            ->required()
                            ->maxLength(180)
                            ->unique(ignoreRecord: true),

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

                        FileUpload::make('image')
                            ->label('Kategori Görseli')
                            ->disk('public')
                            ->directory('categories')
                            ->visibility('public')
                            ->image()
                            ->imageEditor()
                            ->helperText('Kategori kartındaki ana görsel.')
                            ->columnSpanFull(),
                    ])
                    ->columns(1),

                // FULL: Tikli Maddeler
                Section::make('Öne Çıkan Maddeler (Tikli Liste)')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('highlights')
                            ->label(null)
                            ->defaultItems(0)
                            ->schema([
                                Tabs::make('Madde')
                                    ->tabs(self::getHighlightTabs())
                                    ->columnSpanFull(),
                            ])
                            ->columns(1)
                            ->reorderable()
                            ->addActionLabel('Madde Ekle')
                            ->helperText('Kategori sayfasında görünen tikli maddeler. Örn: "Plakalı eşanjörler"'),
                    ]),
            ]);
    }

    protected static function getLocaleTabs(): array
    {
        $tabs = [];

        foreach (CategoryResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)
                ->icon($locale === 'tr' ? 'heroicon-o-flag' : 'heroicon-o-globe-alt')
                ->schema([
                    TextInput::make("title.{$locale}")
                        ->label('Kategori Başlığı')
                        ->required($locale === 'tr')
                        ->maxLength(180)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) use ($locale) {
                            // slug’ı TR başlıktan üretelim
                            if ($locale === 'tr' && filled($state)) {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    Textarea::make("summary.{$locale}")
                        ->label('Kısa Açıklama')
                        ->rows(3)
                        ->maxLength(600)
                        ->helperText('Kategori liste / header alanında görünen kısa metin.'),
                ]);
        }

        return $tabs;
    }

    protected static function getHighlightTabs(): array
    {
        $tabs = [];

        foreach (CategoryResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)
                ->icon($locale === 'tr' ? 'heroicon-o-flag' : 'heroicon-o-globe-alt')
                ->schema([
                    TextInput::make("{$locale}")
                        ->label('Metin')
                        ->required($locale === 'tr')
                        ->maxLength(120),
                ]);
        }

        return $tabs;
    }
}
