<?php

namespace App\Filament\Resources\Calibrations\Pages;

use App\Filament\Resources\Calibrations\CalibrationResource;
use App\Filament\Resources\Calibrations\Schemas\CustomActions\ImportReadings;
use App\Models\CalibrationCompartment;
use App\Models\CalibrationReading;
use Filament\Actions\ViewAction;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use JetBrains\PhpStorm\NoReturn;

class CalibrationReadings extends Page
{
    use InteractsWithRecord, InteractsWithForms;

    protected static string $resource = CalibrationResource::class;

    protected string $view = 'filament.resources.calibrations.pages.calibration-readings';

    public string|int|null|Model $record;
    public array $data = [];

    /** @var array<int, string|int|float|null> */
    public array $heights = [];

    /** @var array<int, array<int|string, string|int|float|null>> */
    public array $dips = [];

    /** @var array<int, array{number: int, starting_volume: int, capacity: int, volumes: list<int>}> */
    public array $compartmentMeta = [];

    public int $activeCompartment = 1;

    #[NoReturn]
    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        $this->loadCompartmentState();
    }

    public function loadCompartmentState(): void
    {
        $this->record->refresh();
        $this->record->load(['compartments', 'readings', 'truck']);

        $this->heights = [];
        $this->dips = [];
        $this->compartmentMeta = [];

        $readingsByCompartment = $this->record->readings->groupBy('compartment_number');
        $compartments = $this->record->compartments->sortBy('number')->values();

        if ($compartments->isNotEmpty() && !$compartments->contains('number', $this->activeCompartment)) {
            $this->activeCompartment = (int) $compartments->first()->number;
        }

        foreach ($compartments as $compartment) {
            $compNo = (int) $compartment->number;
            $minVol = max(0, (int) round((float) $compartment->starting_volume));
            $maxVol = max($minVol, (int) round((float) $compartment->capacity));

            $volumes = [];
            if ($maxVol > 0) {
                $stepStart = $minVol > 0 ? $minVol : 100;
                for ($v = $stepStart; $v <= $maxVol; $v += 100) {
                    $volumes[] = $v;
                }
                if (empty($volumes) || end($volumes) !== $maxVol) {
                    $volumes[] = $maxVol;
                }
            }

            $existing = $readingsByCompartment->get($compNo, collect());
            $compDips = [];

            foreach ($existing as $reading) {
                $vol = (int) round((float) $reading->volume);
                $volumes[] = $vol;
                $compDips[(string) $vol] = $reading->dip_mm;
            }

            $volumes = array_values(array_unique($volumes));
            sort($volumes, SORT_NUMERIC);

            // Ensure every predefined volume key exists for clean Livewire binding
            foreach ($volumes as $vol) {
                $key = (string) $vol;
                if (!array_key_exists($key, $compDips)) {
                    $compDips[$key] = '';
                }
            }

            $this->heights[$compNo] = $compartment->height !== null
                ? (fmod((float) $compartment->height, 1.0) === 0.0 ? (int) $compartment->height : (float) $compartment->height)
                : '';
            $this->dips[$compNo] = $compDips;
            $this->compartmentMeta[$compNo] = [
                'number' => $compNo,
                'starting_volume' => $minVol,
                'capacity' => $maxVol,
                'volumes' => $volumes,
            ];
        }
    }

    public function addCustomVolume(int $compartmentNumber, $volume): void
    {
        if (!isset($this->compartmentMeta[$compartmentNumber])) {
            return;
        }

        $vol = (int) $volume;
        if ($vol <= 0) {
            Notification::make()
                ->title('Invalid Volume')
                ->body('Please enter a positive volume in litres.')
                ->warning()
                ->send();
            return;
        }

        $volumes = $this->compartmentMeta[$compartmentNumber]['volumes'];
        if (!in_array($vol, $volumes, true)) {
            $volumes[] = $vol;
            sort($volumes, SORT_NUMERIC);
            $this->compartmentMeta[$compartmentNumber]['volumes'] = $volumes;
            $this->dips[$compartmentNumber][(string) $vol] = '';
        }
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Calibration Header')->columns(3)
                    ->headerActions([
                        ViewAction::make()->color('primary'),
                        ImportReadings::make()
                            ->after(fn () => $this->loadCompartmentState()),
                    ])
                    ->schema([
                        TextEntry::make('truck_owner')->state($this->record->truck->owner_name)->label('Client'),
                        TextEntry::make('calibration_date')->state($this->record->calibration_date)->date()->label('Calibration Date'),
                        TextEntry::make('reg_numbers')->state($this->record->truck->reg_info)->label('Reg Numbers'),
                        TextEntry::make('technicians')->state($this->record->technicians_list)->label('Technicians'),
                        TextEntry::make('remarks')->state($this->record->meta['remarks'] ?? null)->label('Remarks'),
                    ]),
            ]);
    }

    public function saveReading(): void
    {
        // Validate numeric inputs before persisting
        foreach ($this->heights as $compNo => $height) {
            if (filled($height) && (!is_numeric($height) || (float) $height < 0)) {
                Notification::make()
                    ->title('Invalid Reference Height')
                    ->body("Compartment {$compNo} reference height must be a valid positive number.")
                    ->danger()
                    ->send();
                return;
            }
        }

        foreach ($this->dips as $compNo => $volMap) {
            foreach ($volMap as $vol => $dip) {
                if (filled($dip) && (!is_numeric($dip) || (float) $dip < 0)) {
                    Notification::make()
                        ->title('Invalid Dip Reading')
                        ->body("Compartment {$compNo} at {$vol} L must have a valid positive dip value.")
                        ->danger()
                        ->send();
                    return;
                }
            }
        }

        DB::transaction(function () {
            foreach ($this->heights as $compNo => $height) {
                CalibrationCompartment::where('calibration_id', $this->record->id)
                    ->where('number', (int) $compNo)
                    ->update([
                        'height' => filled($height) ? (float) $height : null,
                    ]);
            }

            foreach ($this->dips as $compNo => $volMap) {
                $compNo = (int) $compNo;
                $existingByVolume = CalibrationReading::where('calibration_id', $this->record->id)
                    ->where('compartment_number', $compNo)
                    ->get()
                    ->keyBy(fn ($r) => (int) round((float) $r->volume));

                $keptIds = [];

                foreach ($volMap as $vol => $dip) {
                    if (!filled($dip)) {
                        continue;
                    }

                    $volumeInt = (int) $vol;
                    $dipValue = (int) round((float) $dip);

                    if ($existingByVolume->has($volumeInt)) {
                        $reading = $existingByVolume->get($volumeInt);
                        if ((int) $reading->dip_mm !== $dipValue) {
                            $reading->update(['dip_mm' => $dipValue]);
                        }
                        $keptIds[] = $reading->id;
                    } else {
                        $reading = CalibrationReading::create([
                            'calibration_id' => $this->record->id,
                            'compartment_number' => $compNo,
                            'volume' => $volumeInt,
                            'dip_mm' => $dipValue,
                            'captured_by' => auth()->id(),
                        ]);
                        $keptIds[] = $reading->id;
                    }
                }

                $deleteQuery = CalibrationReading::where('calibration_id', $this->record->id)
                    ->where('compartment_number', $compNo);

                if (!empty($keptIds)) {
                    $deleteQuery->whereNotIn('id', $keptIds);
                }

                $deleteQuery->delete();
            }
        });

        $this->loadCompartmentState();

        Notification::make()
            ->title('Readings Saved Successfully')
            ->body('Reference heights and dip readings have been saved.')
            ->success()
            ->send();
    }
}
