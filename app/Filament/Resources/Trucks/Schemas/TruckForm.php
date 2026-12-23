<?php

namespace App\Filament\Resources\Trucks\Schemas;

use App\Enums\AirBagsConfig;
use App\Enums\TankShapes;
use App\Enums\TruckSuspensionTypes;
use App\Enums\TruckTypes;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class TruckForm
{
    private static function isRigid(mixed $truckType): bool
    {
        if ($truckType instanceof TruckTypes) {
            return $truckType === TruckTypes::RIGID;
        }

        return TruckTypes::tryFrom((string) $truckType) === TruckTypes::RIGID;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->schema([
                        Section::make('Truck Configuration')
                            ->description('Configure the truck and optional trailer information')
                            ->columns(3)
                            ->schema([
                                Select::make('truck_type')
                                    ->label('Truck Type')
                                    ->options(TruckTypes::class)
                                    ->required()
                                    ->live()
                                    ->afterStateUpdated(function (Set $set, mixed $state) {
                                        if (self::isRigid($state)) {
                                            $set('trailer_reg', null);
                                            $set('trailer_chassis_number', null);
                                        }
                                    }),
                                TextInput::make('horse_reg')
                                    ->label(fn (Get $get) => self::isRigid($get('truck_type')) ? 'Truck Registration' : 'Horse Registration')
                                    ->dehydrateStateUsing(fn (?string $state) => filled($state) ? trim($state) : null)
                                    ->rule(function (Get $get, ?Model $record) {
                                        $trailerReg = self::isRigid($get('truck_type'))
                                            ? null
                                            : (filled($get('trailer_reg')) ? trim((string) $get('trailer_reg')) : null);

                                        $rule = Rule::unique('trucks', 'horse_reg')
                                            ->ignore($record?->getKey());

                                        return $trailerReg === null
                                            ? $rule->whereNull('trailer_reg')
                                            : $rule->where('trailer_reg', $trailerReg);
                                    })
                                    ->validationMessages([
                                        'unique' => 'This truck / trailer registration combination already exists.',
                                    ])
                                    ->required(),
                                TextInput::make('trailer_reg')
                                    ->label('Trailer Registration')
                                    ->helperText('Optional — leave blank if trailer shares the horse registration')
                                    ->dehydrateStateUsing(fn (?string $state) => filled($state) ? trim($state) : null)
                                    ->hidden(fn (Get $get) => self::isRigid($get('truck_type')))
                                    ->default(null),
                                Select::make('tank_shape')
                                    ->options(TankShapes::class)
                                    ->default(null),
                                Select::make('truck_suspension_type')
                                    ->options(TruckSuspensionTypes::class)
                                    ->default(null)
                                    ->live(),
                                Select::make('air_bags')
                                    ->options(AirBagsConfig::class)
                                    ->default(null)
                                    ->visible(fn (Get $get) => ($get('truck_suspension_type') instanceof TruckSuspensionTypes
                                        ? $get('truck_suspension_type')
                                        : TruckSuspensionTypes::tryFrom((string) $get('truck_suspension_type'))) === TruckSuspensionTypes::AIR_BAGS),
                            ]),
                        Section::make('Truck Details')
                            ->description('Add truck data')
                            ->columns(3)
                            ->schema([
                                TextInput::make('make')->required()
                                    ->default(null),
                                TextInput::make('model')->required()
                                    ->default(null),
                                TextInput::make('year')
                                    ->numeric()
                                    ->default(null),
                                TextInput::make('horse_chassis_number')
                                    ->label(fn (Get $get) => self::isRigid($get('truck_type')) ? 'Chassis Number' : 'Horse Chassis Number')
                                    ->required()
                                    ->default(null),
                                TextInput::make('engine_number')->required()
                                    ->default(null),
                                TextInput::make('trailer_chassis_number')
                                    ->label('Trailer Chassis Number')
                                    ->dehydrateStateUsing(fn (?string $state) => filled($state) ? trim($state) : null)
                                    ->hidden(fn (Get $get) => self::isRigid($get('truck_type')))
                                    ->default(null),
                                TextInput::make('road_license_number')
                                    ->default(null),
                            ]),
                        Section::make('Owner Details')
                            ->description('Maintain Owner Information')
                            ->columns(3)
                            ->schema([
                                TextInput::make('owner_name')->required()
                                    ->default(null),
                                TextInput::make('owner_address')
                                    ->default(null),
                                TextInput::make('owner_phone')
                                    ->tel()
                                    ->default(null),
                                TextInput::make('owner_cell')
                                    ->default(null),
                                TextInput::make('owner_email')
                                    ->email()
                                    ->default(null),
                                TextInput::make('owner_contact_name')
                                    ->default(null),
                                TextInput::make('owner_contact_phone')
                                    ->tel()
                                    ->default(null),
                                TextInput::make('owner_driver_name')
                                    ->default(null),
                                TextInput::make('owner_driver_phone')
                                    ->tel()
                                    ->default(null),
                            ]),

                    ]),
            ]);
    }
}
