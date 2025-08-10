<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BloodInventoryResource\Pages;
use App\Models\BloodInventory;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Form;

class BloodInventoryResource extends Resource
{
    protected static ?string $model = BloodInventory::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // No form needed, as inventory is managed via donations and requests
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('blood_type')->sortable(),
                Tables\Columns\TextColumn::make('quantity')->suffix(' units')->sortable(),
                Tables\Columns\TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('blood_type')
                    ->options([
                        'A+' => 'A+',
                        'A-' => 'A-',
                        'B+' => 'B+',
                        'B-' => 'B-',
                        'AB+' => 'AB+',
                        'AB-' => 'AB-',
                        'O+' => 'O+',
                        'O-' => 'O-',
                    ]),
            ])
            ->actions([
                // No edit/delete actions, as inventory is managed automatically
            ])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBloodInventories::route('/'),
        ];
    }
}
