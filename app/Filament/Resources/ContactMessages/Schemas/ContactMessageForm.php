<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\DateTimePicker;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(12)
            ->components([
                // LEFT: Message (read-only)
                Section::make()
                    ->heading(null)
                    ->description(null)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Ad Soyad')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('email')
                            ->label('E-posta')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('phone')
                            ->label('Telefon')
                            ->disabled()
                            ->dehydrated(false),

                        TextInput::make('subject')
                            ->label('Konu')
                            ->disabled()
                            ->dehydrated(false),

                        Textarea::make('message')
                            ->label('Mesaj')
                            ->rows(10)
                            ->disabled()
                            ->dehydrated(false)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
