<?php

namespace App\Enums;

enum CertificateDipNotes: string
{
    case MARKED_POSITION = 'ALL DIP HEIGHT READINGS MUST BE TAKEN AT ALL TIMES FROM THE MARKED POSITION ON EACH MANHOLE.';
    case OFFICIAL_DIPPING_POINTS = 'ALL DIP HEIGHT READINGS MUST BE TAKEN AT ALL TIMES FROM THE OFFICIAL DIPPING POINTS MOUNTED INSIDE EACH MANHOLE.';
    case MARKED_POSITION_AIRBAGS_FULL = 'ALL DIP HEIGHT READINGS MUST BE TAKEN AT ALL TIMES FROM THE MARKED POSITION ON EACH MANHOLE, WITH AIRBAGS ON THE HORSE COMPLETELY FULL.';
    case OFFICIAL_DIPPING_POINTS_AIRBAGS_FULL = 'ALL DIP HEIGHT READINGS MUST BE TAKEN AT ALL TIMES FROM THE OFFICIAL DIPPING POINTS, WITH AIRBAGS ON THE HORSE COMPLETELY FULL.';

    public function label(): string
    {
        return match ($this) {
            self::MARKED_POSITION => 'Marked Position on Each Manhole',
            self::OFFICIAL_DIPPING_POINTS => 'Official Dipping Points Mounted Inside Each Manhole',
            self::MARKED_POSITION_AIRBAGS_FULL => 'Marked Position on Each Manhole — Airbags Completely Full',
            self::OFFICIAL_DIPPING_POINTS_AIRBAGS_FULL => 'Official Dipping Points — Airbags Completely Full',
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
