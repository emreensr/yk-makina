<?php

namespace App\Filament\Resources\Sliders;

use App\Filament\Resources\Sliders\Pages;
use App\Filament\Resources\Sliders\Schemas\SliderForm;
use App\Filament\Resources\Sliders\Tables\SlidersTable;
use App\Models\Slider;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    // Filament 4: type uyumu için string|BackedEnum|null kullan
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-photo';

    // Filament 4: type uyumu için string|UnitEnum|null kullan
    protected static string|UnitEnum|null $navigationGroup = 'İçerik Yönetimi';

    protected static ?string $modelLabel = 'Slider';
    protected static ?string $pluralModelLabel = 'Sliderlar';

    protected static ?int $navigationSort = 1;

    public static function getLocales(): array
    {
        return [
            'tr' => 'Türkçe',
            'en' => 'English',
        ];
    }

    public static function form(Schema $schema): Schema
    {
        return SliderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SlidersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}
