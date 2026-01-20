<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Filament\Resources\Products\ProductResource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                // LEFT: Çok dilli içerik
                Tabs::make('Ürün İçeriği')
                    ->tabs(self::getLocaleTabs())
                    ->columnSpan(['default' => 12, 'lg' => 8])
                    ->persistTabInQueryString(),

                // RIGHT: Ayarlar
                Section::make()
                    ->heading(null)
                    ->description(null)
                    ->columnSpan(['default' => 12, 'lg' => 4])
                    ->extraAttributes(['class' => 'lg:sticky lg:top-24'])
                    ->schema([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'title->tr')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('slug')
                            ->label('Slug')
                            ->helperText('URL için benzersiz olmalı. Örn: dikey-depolama-tanklari')
                            ->required()
                            ->maxLength(180)
                            ->unique(ignoreRecord: true),

                        Toggle::make('is_featured')
                            ->label('Öne Çıkan Ürün')
                            ->default(false)
                            ->inline(false),

                        Toggle::make('is_active')
                            ->label('Yayında')
                            ->default(true)
                            ->inline(false),

                        TextInput::make('order')
                            ->label('Sıralama')
                            ->numeric()
                            ->default(0)
                            ->minValue(0),
                    ])
                    ->columns(1),

                // ALT: Detay bileşenleri
                Section::make('Galeri')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('images')
                            ->relationship('images')
                            ->orderColumn('order')
                            ->reorderable()
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Görsel')
                                    ->disk('public')
                                    ->directory('products')
                                    ->visibility('public')
                                    ->image()
                                    ->required()
                                    ->columnSpanFull(),

                                Toggle::make('is_cover')
                                    ->label('Kapak')
                                    ->inline(false)
                                    ->helperText('Kapak görselini 1 tane seçmen önerilir.'),

                                Tabs::make('Alt Metin')
                                    ->tabs(self::getAltTabs())
                                    ->columnSpanFull(),
                            ])
                            ->columns(1)
                            ->defaultItems(0),
                    ]),

                Section::make('Özellikler (Tikli Liste)')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('features')
                            ->relationship('features')
                            ->orderColumn('order')
                            ->reorderable()
                            ->schema([
                                Tabs::make('Özellik')
                                    ->tabs(self::getFeatureTabs())
                                    ->columnSpanFull(),
                            ])
                            ->defaultItems(0),
                    ]),

                Section::make('Teknik Özellikler')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('specs')
                            ->relationship('specs')
                            ->orderColumn('order')
                            ->reorderable()
                            ->schema([
                                Tabs::make('Label/Value')
                                    ->tabs(self::getSpecTabs())
                                    ->columnSpanFull(),
                            ])
                            ->defaultItems(0),
                    ]),

                Section::make('Uygulama Alanları (Chip)')
                    ->columnSpanFull()
                    ->collapsible()
                    ->schema([
                        Repeater::make('applicationAreas')
                            ->relationship('applicationAreas')
                            ->orderColumn('order')
                            ->reorderable()
                            ->schema([
                                Tabs::make('Uygulama Alanı')
                                    ->tabs(self::getAppAreaTabs())
                                    ->columnSpanFull(),
                            ])
                            ->defaultItems(0),
                    ]),
            ]);
    }

    protected static function getLocaleTabs(): array
    {
        $tabs = [];

        foreach (ProductResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)
                ->icon($locale === 'tr' ? 'heroicon-o-flag' : 'heroicon-o-globe-alt')
                ->schema([
                    TextInput::make("title.{$locale}")
                        ->label('Ürün Adı')
                        ->required($locale === 'tr')
                        ->maxLength(180)
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) use ($locale) {
                            // slug’ı TR başlıktan üretelim (senin %99 senaryon)
                            if ($locale === 'tr' && filled($state)) {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    TextInput::make("subtitle.{$locale}")
                        ->label('Kısa Açıklama')
                        ->maxLength(255),

                    Textarea::make("description.{$locale}")
                        ->label('Detay Açıklama')
                        ->rows(6)
                        ->maxLength(6000),
                ]);
        }

        return $tabs;
    }

    protected static function getAltTabs(): array
    {
        $tabs = [];
        foreach (ProductResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)->schema([
                TextInput::make("alt.{$locale}")
                    ->label('Alt Metin')
                    ->maxLength(255),
            ]);
        }
        return $tabs;
    }

    protected static function getFeatureTabs(): array
    {
        $tabs = [];
        foreach (ProductResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)->schema([
                TextInput::make("text.{$locale}")
                    ->label('Özellik')
                    ->required($locale === 'tr')
                    ->maxLength(255),
            ]);
        }
        return $tabs;
    }

    protected static function getSpecTabs(): array
    {
        $tabs = [];
        foreach (ProductResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)->schema([
                TextInput::make("label.{$locale}")
                    ->label('Başlık')
                    ->required($locale === 'tr')
                    ->maxLength(100),

                TextInput::make("value.{$locale}")
                    ->label('Değer')
                    ->required($locale === 'tr')
                    ->maxLength(255),
            ]);
        }
        return $tabs;
    }

    protected static function getAppAreaTabs(): array
    {
        $tabs = [];
        foreach (ProductResource::getLocales() as $locale => $label) {
            $tabs[] = Tab::make($label)->schema([
                TextInput::make("title.{$locale}")
                    ->label('Uygulama Alanı')
                    ->required($locale === 'tr')
                    ->maxLength(80),
            ]);
        }
        return $tabs;
    }
}
