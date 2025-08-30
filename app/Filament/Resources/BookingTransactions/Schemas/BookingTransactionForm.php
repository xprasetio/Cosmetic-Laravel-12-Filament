<?php

namespace App\Filament\Resources\BookingTransactions\Schemas;

use App\Models\Cosmetic;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Wizard;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;

class BookingTransactionForm
{
    public static function updateTotals(Get $get, Set $set): void
    {
        $selectedCosmetics = collect($get('transactionDetails'))->filter(fn($item)
        => !empty($item['cosmetic_id']) && !empty($item['quantity']));

        $prices = Cosmetic::find($selectedCosmetics->pluck('cosmetic_id'))->pluck('price','id');

        $subtotal = $selectedCosmetics->reduce(function ($subtotal, $item) use ($prices) {
            return $subtotal + ($prices[$item['cosmetic_id']] * $item['quantity']);
        }, 0);

        $total_tax_amount = round($subtotal * 0.11);
        $total_amount = round($subtotal + $total_tax_amount);
        $total_quantity = $selectedCosmetics->sum('quantity');

        $set('sub_total_amount', number_format($subtotal,0,'.',''));
        $set('total_tax_amount', number_format($total_tax_amount,0,'.',''));
        $set('total_amount', number_format($total_amount,0,'.',''));
        $set('quantity', $total_quantity);
        
    }
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Product and Price')
                        ->description('Add product and set the price.')
                        ->completedIcon('heroicon-o-check-circle')
                        ->schema([
                            Grid::make(2)
                                ->schema([
                                    Repeater::make('transactionDetails')
                                        ->label('Items')
                                        ->relationship('transactionDetails')
                                        ->schema([
                                            Select::make('cosmetic_id')
                                                ->label('Select Product')
                                                ->relationship('cosmetic', 'name')
                                                ->searchable()
                                                ->preload()
                                                ->required()
                                                ->live()
                                                ->afterStateUpdated(function (callable $set, $state) {
                                                    $cosmetic = Cosmetic::find($state);
                                                    $set('price', $cosmetic ? $cosmetic->price : 0);
                                                }),
                                            TextInput::make('price')
                                                ->label('Price')
                                                ->required()
                                                ->numeric()
                                                ->readOnly()
                                                ->hint('Price will be filled automatically based on product selection'),
                                            TextInput::make('quantity')
                                                ->label('Quantity')
                                                ->required()
                                                ->integer()
                                                ->default(1),     
                                        ])
                                        ->live()
                                        ->afterStateUpdated(function(Get $get, Set $set) {
                                            self::updateTotals($get, $set);
                                        })
                                        ->minItems(1)
                                        ->columnSpan('full')
                                        ->label('Choose Product'),
                                 ]),
                            Grid::make(4)
                                ->schema([
                                    TextInput::make('quantity')
                                        ->label('Total Quantity')
                                        ->required()
                                        ->numeric()
                                        ->readOnly()
                                        ->default(1),
                                    TextInput::make('sub_total_amount')
                                        ->label('Sub Total Amount')    
                                        ->required()
                                        ->numeric()
                                        ->readOnly(),
                                    TextInput::make('total_amount')
                                        ->label('Total Amount')    
                                        ->required()
                                        ->numeric()
                                        ->readOnly(),
                                    TextInput::make('total_tax_amount')
                                        ->label('Total Tax (11%)')    
                                        ->required()
                                        ->numeric()
                                        ->readOnly(),
                            ]) 
                    ]),
                    Step::make('Customer Information')
                        ->description('Customer Information.')
                        ->completedIcon('heroicon-o-check-circle')
                        ->schema([
                            Grid::make(2)
                                ->schema([                                
                                    TextInput::make('name')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('phone')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('email')
                                        ->required()
                                        ->maxLength(255),
                            ])                        
                        ]),
                    Step::make('Delivery Information')
                        ->description('Delivery Information.')
                        ->completedIcon('heroicon-o-check-circle')
                        ->schema([
                            Grid::make(2)
                                ->schema([                                
                                    TextInput::make('city')
                                        ->required()
                                        ->maxLength(255),
                                    TextInput::make('post_code')
                                        ->required()
                                        ->maxLength(255),
                                    Textarea::make('address')
                                        ->required()
                                        ->maxLength(255),
                            ])                        
                        ]),  
                    Step::make('Payment Information')
                        ->description('Fill in the customer information.')
                        ->completedIcon('heroicon-o-check-circle')
                        ->schema([
                            Grid::make(3)
                                ->schema([                                
                                    TextInput::make('booking_trx_id')
                                        ->required()
                                        ->maxLength(255),
                                    ToggleButtons::make('is_paid')
                                        ->label('Apakah sudah dibayar?')
                                        ->boolean()
                                        ->grouped()
                                        ->required()
                                        ->icons([
                                            true => 'heroicon-s-check-circle',
                                            false => 'heroicon-s-x-circle',
                                        ]),
                                    FileUpload::make('proof')
                                        ->required()
                                        ->image()
                            ])                        
                        ]),      
                ])
                    ->columns(1)
                    ->columnSpanFull()
                    ->skippable()
            ]);
                    
            
    }
}
