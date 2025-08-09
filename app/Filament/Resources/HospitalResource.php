<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HospitalResource\Pages;
use App\Models\Hospital;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Section;

class HospitalResource extends Resource
{
    protected static ?string $model = Hospital::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Hospital Information')
                    ->schema([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter hospital name'),
                        Textarea::make('address')
                            ->required()
                            ->rows(4)
                            ->placeholder('Enter full hospital address'),
                        TextInput::make('phone_number')
                            ->tel()
                            ->required()
                            ->maxLength(15)
                            ->placeholder('Enter contact phone number'),
                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter hospital email address'),
                        TextInput::make('contact_person')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter name of contact person'),
                        TextInput::make('license_number')
                            ->required()
                            ->unique(Hospital::class, 'license_number', ignoreRecord: true)
                            ->maxLength(50)
                            ->placeholder('Enter hospital license number'),
                    ])
                    ->columns(2), // Two-column layout for hospital info

                Section::make('Blood Bank Details')
                    ->schema([
                        TextInput::make('blood_bank_capacity')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->suffix('units')
                            ->placeholder('Enter blood bank capacity in units'),
                        Toggle::make('is_active')
                            ->label('Active for Blood Donation')
                            ->default(true)
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHospitals::route('/'),
            'create' => Pages\CreateHospital::route('/create'),
            'edit' => Pages\EditHospital::route('/{record}/edit'),
        ];
    }
}
