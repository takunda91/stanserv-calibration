<?php

namespace App\Filament\Resources\Calibrations\Tables;

use App\Enums\CalibrationStatus;
use App\Filament\Resources\Calibrations\Pages\CalibrationReadings;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\FontWeight;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CalibrationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns(self::calibrationList())
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make()->visible(fn($record) => in_array($record->status, [
                        CalibrationStatus::pending,
                        CalibrationStatus::in_progress,
                    ], true)),
                    ViewAction::make(),
                    RestoreAction::make(),
                    self::startCalibrationAction(),
                    self::readingsViewAction(),
                    self::cancelCalibration(),
                    self::completeCalibration()
                ])->icon(Heroicon::EllipsisHorizontal)
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }

    /**
     * @return Action
     */
    public static function startCalibrationAction(): Action
    {
        return Action::make('Start Calibration')
            ->color('primary')
            ->icon(Heroicon::OutlinedClipboardDocumentList)
            ->visible(fn($record) => $record->status === CalibrationStatus::pending)
            ->requiresConfirmation()
            ->action(function ($record) {
                if ($record->compartments->count() === 0) {
                    Notification::make()
                        ->title('Calibration Error')
                        ->color('danger')
                        ->body('You must have at least one compartment')->danger()->send();
                    return;
                }

                $record->status = CalibrationStatus::in_progress;
                $record->save();
                Notification::make()->title('Calibration Started')->success()->send();
            });
    }

    /**
     * @return Action
     */
    public static function readingsViewAction(): Action
    {
        return Action::make('readings')
            ->label('Readings')
            ->visible(fn($record) => $record->status === CalibrationStatus::in_progress)
            ->color('info')->icon(Heroicon::OutlinedClipboardDocumentList)
            ->url(fn($record) => CalibrationReadings::getUrl(['record' => $record]));
    }

    private static function cancelCalibration(): Action
    {
        return Action::make('Cancel Calibration')
            ->color('danger')
            ->icon(Heroicon::OutlinedXMark)->visible(fn($record) => $record->status === CalibrationStatus::pending)
            ->requiresConfirmation()
            ->schema([
                TextInput::make('abort_reason')
            ])
            ->action(function ($record, array $data) {
               $record->aborted_reason = $data['abort_reason'];
               $record->abort_by = auth()->id();
               $record->abort_date = now();
               $record->status = CalibrationStatus::aborted;
               $record->save();

               Notification::make('Calibration Cancelled')
                   ->body("Calibration has been cancelled successfully.")
                   ->success()->send();
            });
    }

    private static function completeCalibration(): Action
    {
        $technicianOptions = function (): array {
            $techs = User::whereHas('roles', fn($q) => $q->where('name', 'technician'))
                ->pluck('name', 'id')
                ->toArray();

            return !empty($techs) ? $techs : User::pluck('name', 'id')->toArray();
        };

        return Action::make('Complete Calibration')
            ->color('success')
            ->icon(Heroicon::OutlinedDocumentCheck)
            ->visible(fn($record) => $record->status === CalibrationStatus::in_progress && $record->up_to_date)
            ->requiresConfirmation()
            ->schema([
                TextInput::make('coupling_height_before')
                    ->label('Coupling Height Before (Fore)')
                    ->numeric()
                    ->suffix('mm')
                    ->default(fn($record) => $record->coupling_height_before),
                TextInput::make('coupling_height_after')
                    ->label('Coupling Height After (Aft)')
                    ->numeric()
                    ->suffix('mm')
                    ->default(fn($record) => $record->coupling_height_after),
                Select::make('sign_off_list.vehicle_checked_by')
                    ->label('Vehicle Checked by')
                    ->preload()
                    ->searchable()
                    ->options($technicianOptions),
                Select::make('sign_off_list.calibrated_by')
                    ->label('Calibrated By (Dipping)')
                    ->preload()
                    ->searchable()
                    ->options($technicianOptions),
                Select::make('sign_off_list.meter_controlled_by')
                    ->preload()
                    ->searchable()
                    ->options($technicianOptions),
                Select::make('sign_off_list.sticker_put_by')
                    ->preload()
                    ->searchable()
                    ->options($technicianOptions),
            ])
            ->action(function ($record, array $data) {
                $record->coupling_height_before = filled($data['coupling_height_before'] ?? null)
                    ? $data['coupling_height_before']
                    : $record->coupling_height_before;
                $record->coupling_height_after = filled($data['coupling_height_after'] ?? null)
                    ? $data['coupling_height_after']
                    : $record->coupling_height_after;
                $record->sign_off_list = $data['sign_off_list'];
                $record->complete_by = auth()->id();
                $record->complete_date = now();
                $record->status = CalibrationStatus::completed;
                $record->save();

                Notification::make('Calibration Completed')
                    ->body("Calibration has been completed successfully.")
                    ->success()->send();
            });
    }

    /**
     * @return array
     */
    public static function calibrationList(): array
    {
        return [
            TextColumn::make('calibration_number')->weight(FontWeight::Bold)->searchable()->sortable(),
            TextColumn::make('truck.reg_info')
                ->label('Truck Details')
                ->description(fn($record) => $record->truck?->owner_name)
                ->searchable(query: function (Builder $query, string $search): Builder {
                    return $query->whereHas('truck', function (Builder $truckQuery) use ($search) {
                        $truckQuery
                            ->where('horse_reg', 'like', "%{$search}%")
                            ->orWhere('trailer_reg', 'like', "%{$search}%")
                            ->orWhere('owner_name', 'like', "%{$search}%");
                    });
                })
                ->sortable(query: function (Builder $query, string $direction): Builder {
                    return $query->orderBy(
                        \App\Models\Truck::select('owner_name')
                            ->whereColumn('trucks.id', 'calibrations.truck_id')
                            ->limit(1),
                        $direction
                    );
                }),
            TextColumn::make('technicians_list')
                ->label('Technicians')
                ->searchable(query: function (Builder $query, string $search): Builder {
                    return $query->where('meta', 'like', "%{$search}%");
                }),
            TextColumn::make('calibration_date')->date()->searchable()->sortable(),
            TextColumn::make('calibrate_using')->label('Calibration Type')->searchable()->sortable(),
            TextColumn::make('status')->color(fn($state) => $state->color())
                ->formatStateUsing(fn($state) => $state->label())
                ->searchable()->sortable(),
            TextColumn::make('compartments_count')
                ->counts('compartments')
                ->label('Comparts')
                ->sortable(),
            IconColumn::make('up_to_date')->label('Interpolated')->boolean()
        ];
    }
}
