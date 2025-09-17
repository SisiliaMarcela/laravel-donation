<?php

namespace App\Filament\Resources\Payments\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PaymentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required(),
                Select::make('donation_id')
                    ->relationship('donation', 'title')
                    ->required(),
                TextInput::make('order_id')
                    ->required(),
                TextInput::make('status')
                    ->required(),
                TextInput::make('nominal')
                    ->required()
                    ->numeric(),
                TextInput::make('checkout_link')
                    ->required(),
            ]);
    }
}
