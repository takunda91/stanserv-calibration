<?php

namespace App\Filament\Resources\Calibrations\Pages;

use App\Enums\CalibrationStatus;
use App\Filament\Resources\Calibrations\CalibrationResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCalibration extends ViewRecord
{
    protected static string $resource = CalibrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->visible(fn($record) => in_array($record->status, [
                CalibrationStatus::pending,
                CalibrationStatus::in_progress,
            ], true)),
        ];
    }
}
