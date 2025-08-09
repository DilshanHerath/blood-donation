<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonorResource\Pages;
use App\Models\Donor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

class DonorResource extends Resource
{
    protected static ?string $model = Donor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Personal Information')
                    ->schema([
                        TextInput::make('full_name')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter full name'),
                        TextInput::make('nic')
                            ->label('NIC Number')
                            ->required()
                            ->unique(Donor::class, 'nic', ignoreRecord: true)
                            ->maxLength(20)
                            ->placeholder('Enter National ID number'),
                        DatePicker::make('dob')
                            ->label('Date of Birth')
                            ->required()
                            ->maxDate(now()->subYears(18)) // Ensure donor is at least 18
                            ->displayFormat('Y-m-d'),
                        TextInput::make('address')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter full address'),
                        TextInput::make('mail')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Enter email address'),
                        TextInput::make('phone_number')
                            ->label('Phone Number')
                            ->tel()
                            ->maxLength(15)
                            ->placeholder('Enter phone number'),
                        Select::make('gender')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                                'other' => 'Other',
                            ])
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Medical Information')
                    ->schema([
                        Select::make('health_status')
                            ->options([
                                'healthy' => 'Healthy',
                                'under_treatment' => 'Under Treatment',
                                'chronic_condition' => 'Chronic Condition',
                            ])
                            ->required(),
                        Select::make('blood_type')
                            ->options([
                                'A+' => 'A+',
                                'A-' => 'A-',
                                'B+' => 'B+',
                                'B-' => 'B-',
                                'AB+' => 'AB+',
                                'AB-' => 'AB-',
                                'O+' => 'O+',
                                'O-' => 'O-',
                            ])
                            ->required(),
                        TextInput::make('weight')
                            ->numeric()
                            ->required()
                            ->minValue(50) // Minimum weight for donation (in kg)
                            ->suffix('kg')
                            ->placeholder('Enter weight in kg'),
                        Select::make('donation_frequency')
                            ->options([
                                'first_time' => 'First Time',
                                'every_3_months' => 'Every 3 Months',
                                'every_6_months' => 'Every 6 Months',
                                'yearly' => 'Yearly',
                            ])
                            ->required()
                            ->reactive() // Make the field reactive to control last_donation_date
                            ->default('first_time'),
                        DatePicker::make('last_donation_date')
                            ->displayFormat('Y-m-d')
                            ->maxDate(now()) // Cannot be in the future
                            ->required(fn($get) => $get('donation_frequency') !== 'first_time')
                            ->disabled(fn($get) => $get('donation_frequency') === 'first_time')
                            ->dehydrated(fn($get) => $get('donation_frequency') !== 'first_time') // Clear value if first_time
                            ->helperText(fn($get) => $get('donation_frequency') === 'first_time' ? 'Not applicable for first-time donors' : 'Select the date of your last donation'),
                    ])
                    ->columns(2),

                Section::make('Additional Information')
                    ->schema([
                        TextInput::make('emergency_contact')
                            ->label('Emergency Contact')
                            ->tel()
                            ->maxLength(15)
                            ->placeholder('Enter emergency contact number'),
                        Textarea::make('notes')
                            ->label('Notes')
                            ->placeholder('Any additional information (e.g., allergies, medical history)')
                            ->rows(4),
                    ])
                    ->columns(1),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonors::route('/'),
            'create' => Pages\CreateDonor::route('/create'),
            'edit' => Pages\EditDonor::route('/{record}/edit'),
        ];
    }
}
