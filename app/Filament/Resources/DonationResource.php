<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonationResource\Pages;
use App\Models\BloodInventory;
use App\Models\Donation;
use App\Models\Donor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Fieldset;
use Filament\Notifications\Notification;

class DonationResource extends Resource
{
    protected static ?string $model = Donation::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Donation Details')
                    ->schema([
                        Fieldset::make('Donor or Hospital')
                            ->schema([
                                Select::make('donor_id')
                                    ->label('Donor')
                                    ->relationship('donor', 'full_name')
                                    ->nullable()
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, $get) {
                                        if ($state) {
                                            $set('hospital_id', null); // Clear hospital if donor is selected
                                            $donor = Donor::find($state);
                                            if ($donor) {
                                                $set('blood_type', $donor->blood_type); // Auto-fill blood type
                                            }
                                        }
                                    }),
                                Select::make('hospital_id')
                                    ->label('Hospital')
                                    ->relationship('hospital', 'name')
                                    ->nullable()
                                    ->reactive()
                                    ->disabled(fn($get) => !empty($get('donor_id'))) // Disable if donor is selected
                                    ->afterStateUpdated(function ($state, callable $set, $get) {
                                        if ($state) {
                                            $set('donor_id', null); // Clear donor if hospital is selected
                                        }
                                    }),
                            ])
                            ->columns(2)
                            ->rules([
                                fn($get) => function ($attribute, $value, $fail) use ($get) {
                                    if (empty($get('donor_id')) && empty($get('hospital_id'))) {
                                        $fail('Either a donor or a hospital must be selected.');
                                    }
                                },
                            ]),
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
                            ->required()
                            ->disabled(fn($get) => !empty($get('donor_id'))), // Disable if donor is selected
                        TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->default(1)
                            ->suffix('units')
                            ->placeholder('Enter quantity in units'),
                        DatePicker::make('donation_date')
                            ->required()
                            ->maxDate(now())
                            ->displayFormat('Y-m-d'),
                        Textarea::make('notes')
                            ->placeholder('Any additional notes about the donation')
                            ->rows(4),
                    ])
                    ->columns(2),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonations::route('/'),
            'create' => Pages\CreateDonation::route('/create'),
            'edit' => Pages\EditDonation::route('/{record}/edit'),
        ];
    }

    public static function afterCreate($record)
    {
        // Update BloodInventory
        $inventory = BloodInventory::firstOrCreate(
            ['blood_type' => $record->blood_type],
            ['quantity' => 0]
        );
        $inventory->increment('quantity', $record->quantity);

        // Update donor's last_donation_date
        if ($record->donor_id) {
            $donor = Donor::find($record->donor_id);
            $donor->update([
                'last_donation_date' => $record->donation_date,
                'donation_frequency' => $donor->donation_frequency === 'first_time' ? 'every_3_months' : $donor->donation_frequency,
            ]);
        }
    }
}
