<?php

declare(strict_types=1);

namespace App\Helpers;

use Carbon\Carbon;

class DateHelper
{
    /**
     * Format a date into ISO 8601 string or standard format
     *
     * @param mixed $date
     * @return string|null
     */
    public static function formatDate(mixed $date): ?string
    {
        if ($date === null) {
            return null;
        }

        if ($date instanceof Carbon) {
            return $date->toIso8601String();
        }

        if (is_string($date)) {
            return Carbon::parse($date)->toIso8601String();
        }

        return (string) $date;
    }
}
