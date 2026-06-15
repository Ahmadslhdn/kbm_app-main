<?php

namespace App\Helpers;

use Carbon\Carbon;

class HariHelper
{
    public static function hariIni(): string
    {
        return match (Carbon::now()->dayOfWeek) {
            Carbon::MONDAY => 'Senin',
            Carbon::TUESDAY => 'Selasa',
            Carbon::WEDNESDAY => 'Rabu',
            Carbon::THURSDAY => 'Kamis',
            Carbon::FRIDAY => 'Jumat',
            Carbon::SATURDAY => 'Sabtu',
            default => 'Minggu',
        };
    }
}
