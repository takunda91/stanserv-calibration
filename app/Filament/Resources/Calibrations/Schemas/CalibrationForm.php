<?php

namespace App\Filament\Resources\Calibrations\Schemas;

use App\Enums\CalibrateUsing;
use App\Enums\CalibrationStatus;
use App\Enums\CertificateDipNotes;
use App\Models\Calibration;
use App\Models\Truck;
use App\Models\User;
use Closure;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

class CalibrationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make('Calibration Header')
                        ->columns(3)
                        ->schema([
                            Select::make('truck_id')
                                ->relationship(
                                    'truck',
                                    modifyQueryUsing: fn(Builder $query, ?Model $record) => $query->where(function (Builder $q) use ($record) {
                                        $q->notInCalibration();
                                        if ($record?->truck_id) {
                                            $q->orWhere('trucks.id', $record->truck_id);
                                        }
                                    })
                                )
                                ->getOptionLabelFromRecordUsing(fn($record) => "$record->owner_name ($record->reg_info)")
                                ->disabled(fn(?Model $record) => $record?->status === CalibrationStatus::in_progress)
                                ->dehydrated()
                                ->preload()
                                ->required(),
                            TextInput::make('calibration_number')
                                ->helperText('Will be used as certificate  number')
                                ->default(Calibration::generateCalibrationNumber())
                                ->unique(ignoreRecord: true)->required(),
                            Select::make('calibrate_using')
                                ->options(CalibrateUsing::class)
                                ->required(),
                            DatePicker::make('calibration_date'),
                            TextInput::make('coupling_height_before')
                                ->label('Coupling Height Before (Fore)')
                                ->numeric()
                                ->suffix('mm'),
                            TextInput::make('coupling_height_after')
                                ->label('Coupling Height After (Aft)')
                                ->numeric()
                                ->suffix('mm'),
                            TextInput::make('number_of_compartments')->numeric()
                                ->minValue(1)
                                ->live()
                                ->required()
                                ->disabled(fn(?Model $record) => $record?->status === CalibrationStatus::in_progress)
                                ->dehydrated(false)
                                ->afterStateHydrated(function (Get $get, Set $set, $state, ?Model $record = null) {
                                    $count = $record ? $record->compartments()->count() : 1;
                                    if (is_null($state) || $state === '') {
                                        $set('number_of_compartments', $count);
                                    }
                                }),
                            TagsInput::make('meta.technicians')
                                ->label('Technicians')
                                ->placeholder('Type technician name and press Enter')
                                ->suggestions(function () {
                                    $techs = User::whereHas('roles', fn(Builder $q) => $q->where('name', 'technician'))
                                        ->pluck('name')
                                        ->toArray();

                                    return !empty($techs) ? $techs : User::pluck('name')->toArray();
                                })
                                ->formatStateUsing(fn($state) => collect($state ?? [])
                                    ->map(fn($item) => is_numeric($item) ? (User::find($item)?->name ?? (string) $item) : $item)
                                    ->filter()
                                    ->values()
                                    ->toArray())
                                ->helperText('Enter or select all technicians who handled this calibration')
                                ->columnSpan(2),
                            Select::make('meta.certificate_note_preset')
                                ->label('Certificate Dip-Reading Note Preset')
                                ->options(CertificateDipNotes::options())
                                ->placeholder('Choose a preset message...')
                                ->dehydrated(false)
                                ->live()
                                ->afterStateUpdated(function (Set $set, ?string $state) {
                                    if (filled($state)) {
                                        $set('meta.certificate_note', $state);
                                    }
                                })
                                ->columnSpanFull(),
                            Textarea::make('meta.certificate_note')
                                ->label('Certificate Dip-Reading Note (Editable Override)')
                                ->default(CertificateDipNotes::MARKED_POSITION->value)
                                ->rows(2)
                                ->helperText('Select a preset above or edit/override the exact message printed on the certificate.')
                                ->columnSpanFull(),
                            Textarea::make('meta.remarks')->label('Remarks')->columnSpanFull(),
                        ]),
                    Step::make('Compartments')
                        ->columns()->schema([
                            Repeater::make('compartments')
                                ->relationship()
                                ->dehydrated(false)
                                ->label('Compartments')
                                ->maxItems(fn(Get $get) => $get('number_of_compartments'))
                                ->minItems(fn(Get $get) => $get('number_of_compartments'))
                                ->addable(fn(?Model $record) => $record?->status !== CalibrationStatus::in_progress)
                                ->deletable(fn(?Model $record) => $record?->status !== CalibrationStatus::in_progress)
                                ->reorderable(fn(?Model $record) => $record?->status !== CalibrationStatus::in_progress)
                                ->schema([
                                    TextInput::make('number')
                                        ->numeric()
                                        ->readOnly() // Make it a read-only display
                                        ->label('Compartment Number'),
                                    TextInput::make('starting_volume')
                                        ->numeric()
                                        ->default(100)
                                        ->required()
                                        ->label('Minimum Volume'),
                                    TextInput::make('capacity')
                                        ->numeric()
                                        ->required()
                                        ->label('Maximum Capacity'),
                                    TextInput::make('height')
                                        ->numeric()
                                        ->suffix('mm')
                                        ->label('Reference Height'),
                                ])->itemLabel("Compartment")
                                ->afterStateHydrated(function (Repeater $component, Set $set) {
                                    $state = $component->getState();
                                    if ($state) {
                                        $keys = array_keys($state);
                                        foreach ($keys as $index => $key) {
                                            $set("compartments.{$key}.number", $index + 1);
                                        }
                                    }
                                })

                                // This runs after any action (add, delete, reorder)
                                ->afterStateUpdated(function (Repeater $component, Set $set) {
                                    $state = $component->getState();
                                    if ($state) {
                                        $keys = array_keys($state);
                                        foreach ($keys as $index => $key) {
                                            $set("compartments.{$key}.number", $index + 1);
                                        }
                                    }
                                })->columnSpan(2)
                                ->columns(4)
                                ->live()
                        ]),
                ])->columnSpanFull()
                    ->submitAction(new HtmlString(Blade::render(<<<BLADE
                                    <x-filament::button
                                        type="submit"
                                        size="sm"
                                    >
                                        Submit
                                    </x-filament::button>
                                BLADE
                    )))
            ]);
    }
}
