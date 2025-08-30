<?php

namespace App\Filament\Resources\Cosmetics\Schemas;

use Dom\Text;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Fieldset;

class CosmeticForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('Details')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2),
                            FileUpload::make('thumbnail')
                            ->image()
                            ->directory('cosmetics/thumbnails')
                            ->maxSize(2048)
                            ->required()
                            ->columnSpan(2),
                            TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('IDR')
                            ->columnSpan(2),
                            TextInput::make('stock')
                            ->required()
                            ->numeric()
                            ->prefix('Qtys')
                            ->columnSpan(2),
                    ]),
                FieldSet::make('Additional')
                    ->columns(1)
                    ->schema([
                        Repeater::make('benefits')
                        ->relationship('benefits')
                        ->schema([
                            TextInput::make('name')
                                ->label('Benefit')
                                ->required()
                                ->maxLength(255)
                                ->columnSpan(2),
                        ]),
                        Repeater::make('photos')
                        ->relationship('photos')
                        ->schema([
                            FileUpload::make('photo')
                                ->label('Photo')
                                ->image()
                                ->directory('cosmetics/photos')
                                ->required(),
                        ]),
                        Textarea::make('about')
                            ->label('About')
                            ->required()
                            ->maxLength(65535)
                            ->columnSpan(2),
                        Select::make('is_popular')
                            ->label('Popular')
                            ->options([
                                true => 'Popular',
                                false => 'Not Popular',
                            ])
                            ->default(0)
                            ->required()
                            ->columnSpan(2),
                        Select::make('category_id')
                            ->label('Category')
                            ->relationship('category', 'name')
                            ->required()
                            ->preload()
                            ->searchable()
                            ->columnSpan(2),
                        Select::make('brand_id')
                            ->label('Brand')
                            ->relationship('brand', 'name')
                            ->required()
                            ->preload()
                            ->searchable()
                            ->columnSpan(2),

                    ]),
            ]);
    }
}
