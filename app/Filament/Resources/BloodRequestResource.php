<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BloodRequestResource\Pages;
use App\Models\BloodInventory;
use App\Models\BloodRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;
use Filament\Notifications\Notification;

class BloodRequestResource extends Resource
{
    protected static ?string $model = BloodRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Request Details')
                    ->schema([
                        Select::make('hospital_id')
                            ->label('Hospital')
                            ->relationship('hospital', 'name')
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
                        TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->suffix('units')
                            ->placeholder('Enter quantity in units'),
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'approved' => 'Approved',
                                'fulfilled' => 'Fulfilled',
                                'rejected' => 'Rejected',
                            ])
                            ->default('pending')
                            ->required(),
                        DatePicker::make('request_date')
                            ->required()
                            ->maxDate(now())
                            ->displayFormat('Y-m-d'),
                        Textarea::make('notes')
                            ->placeholder('Any additional notes about the request')
                            ->rows(4),
                    ])
                    ->columns(2),
            ])
            ->stateValidated(function ($state) {
                if ($state['status'] === 'fulfilled') {
                    $inventory = BloodInventory::where('blood_type', $state['blood_type'])->first();
                    if (!$inventory || $inventory->quantity < $state['quantity']) {
                        Notification::make()
                            ->title('Insufficient Inventory')
                            ->body('Not enough ' . $state['blood_type'] . ' blood in inventory.')
                            ->danger()
                            ->send();
                        return false;
                    }
                }
                return true;
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBloodRequests::route('/'),
            'create' => Pages\CreateBloodRequest::route('/create'),
            'edit' => Pages\EditBloodRequest::route('/{record}/edit'),
        ];
    }

    public static function afterUpdate($record)
    {
        if ($record->status === 'fulfilled') {
            $inventory = BloodInventory::where('blood_type', $record->blood_type)->first();
            if ($inventory) {
                $inventory->decrement('quantity', $record->quantity);
            }
        }
    }
}
