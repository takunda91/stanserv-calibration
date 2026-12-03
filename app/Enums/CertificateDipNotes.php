<?php

namespace App\Enums;

enum CertificateDipNotes: string
{
    case AIRBAGS_EMPTY = 'ALL DIP HEIGHT READINGS MUST BE TAKEN FROM THE MARKED POSITION OF EACH MANHOLE, WITH AIRBAGS ON THE HORSE COMPLETELY EMPTY.';
    case LEVEL_GROUND = 'ALL DIP HEIGHT READINGS MUST BE TAKEN FROM THE MARKED POSITION OF EACH MANHOLE ON LEVEL GROUND.';
    case AIRBAGS_EMPTY_COMPARTMENT_CAUTION = 'ALL DIP HEIGHT READINGS MUST BE TAKEN FROM THE MARKED POSITION OF EACH MANHOLE, WITH AIRBAGS ON THE HORSE COMPLETELY EMPTY. (EXTRA CAUTION WHEN CHECKING REFERENCE HEIGHT ON COMPARTMENT 4)';

    public function label(): string
    {
        return match ($this) {
            self::AIRBAGS_EMPTY => 'Standard — Airbags on Horse Completely Empty',
            self::LEVEL_GROUND => 'Standard — Level Ground (Springs / Non-Airbag)',
            self::AIRBAGS_EMPTY_COMPARTMENT_CAUTION => 'Airbags Empty + Extra Caution on Compartment 4',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }
}
