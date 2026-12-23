<?php

namespace App\Livewire;

use App\Enums\CalibrationStatus;
use App\Models\CalibrationCompartment;
use App\Models\CalibrationReading;
use App\Models\CalibrationReadingInterpolation;
use App\Services\InterpolationService;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CompartmentInterpolationsEditor extends Component
{
    public int $compartmentId;

    public ?int $editingId = null;

    public string $editingDip = '';

    protected function getCompartment(): CalibrationCompartment
    {
        return CalibrationCompartment::with('calibration')->findOrFail($this->compartmentId);
    }

    protected function canEdit(CalibrationCompartment $compartment): bool
    {
        return $compartment->calibration?->status === CalibrationStatus::in_progress;
    }

    public function startEdit(int $interpolationId): void
    {
        $compartment = $this->getCompartment();
        if (!$this->canEdit($compartment)) {
            return;
        }

        $row = CalibrationReadingInterpolation::where('id', $interpolationId)
            ->where('calibration_id', $compartment->calibration_id)
            ->where('compartment_number', $compartment->number)
            ->first();

        if (!$row) {
            return;
        }

        $this->editingId = $row->id;
        $this->editingDip = (string) (fmod((float) $row->dip_mm, 1.0) === 0.0
            ? (int) $row->dip_mm
            : (float) $row->dip_mm);
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->editingDip = '';
    }

    public function saveEdit(): void
    {
        $compartment = $this->getCompartment();
        if (!$this->canEdit($compartment) || !$this->editingId) {
            return;
        }

        if (!is_numeric($this->editingDip) || (float) $this->editingDip < 0) {
            Notification::make()
                ->title('Invalid Dip Value')
                ->body('Dip (mm) must be a valid non-negative number.')
                ->danger()
                ->send();
            return;
        }

        $dipFloat = round((float) $this->editingDip, 2);

        $row = CalibrationReadingInterpolation::where('id', $this->editingId)
            ->where('calibration_id', $compartment->calibration_id)
            ->where('compartment_number', $compartment->number)
            ->first();

        if (!$row) {
            $this->cancelEdit();
            return;
        }

        $isManual = filled($row->calibration_reading_id);

        DB::transaction(function () use ($row, $dipFloat, $isManual) {
            $row->dip_mm = $dipFloat;
            $row->run_by = auth()->id();
            $row->save();

            if ($isManual) {
                $reading = CalibrationReading::find($row->calibration_reading_id);
                if ($reading) {
                    $reading->update([
                        'dip_mm' => (int) round($dipFloat),
                    ]);
                }
            }
        });

        $volumeLabel = number_format((float) $row->volume, 0, '.', ' ');
        $this->cancelEdit();

        Notification::make()
            ->title('Dip Updated')
            ->body($isManual
                ? "Manual reading at {$volumeLabel} L updated to {$dipFloat} mm."
                : "Interpolated dip at {$volumeLabel} L overridden to {$dipFloat} mm.")
            ->success()
            ->send();
    }

    public function recalculateCompartment(): void
    {
        $compartment = $this->getCompartment();
        if (!$this->canEdit($compartment)) {
            return;
        }

        $this->cancelEdit();

        CalibrationReadingInterpolation::where('calibration_id', $compartment->calibration_id)
            ->where('compartment_number', $compartment->number)
            ->delete();

        (new InterpolationService())->processInterpolation(
            $compartment->calibration_id,
            $compartment->number
        );

        Notification::make()
            ->title('Compartment Recalculated')
            ->body("Compartment {$compartment->number} interpolations have been regenerated from manual readings.")
            ->success()
            ->send();
    }

    public function render()
    {
        $compartment = $this->getCompartment();
        $interpolations = CalibrationReadingInterpolation::with(['reading', 'runBy'])
            ->where('calibration_id', $compartment->calibration_id)
            ->where('compartment_number', $compartment->number)
            ->orderBy('volume')
            ->get();

        $manualCount = $compartment->readings()->count();
        $interpolatedCount = max(0, $interpolations->count() - $manualCount);

        return view('livewire.compartment-interpolations-editor', [
            'compartment' => $compartment,
            'interpolations' => $interpolations,
            'manualCount' => $manualCount,
            'interpolatedCount' => $interpolatedCount,
            'canEdit' => $this->canEdit($compartment),
        ]);
    }
}
