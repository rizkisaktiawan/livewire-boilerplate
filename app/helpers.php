<?php

use Carbon\Carbon;

if (! function_exists('format_datetime')) {
    function format_datetime(mixed $date, string $format = 'd M Y, H:i'): ?string
    {
        if (empty($date)) {
            return null;
        }

        try {
            return Carbon::parse($date)->format($format);
        } catch (Throwable) {
            return (string) $date;
        }
    }
}

if (! function_exists('format_date')) {
    function format_date(mixed $date, string $format = 'd M Y'): ?string
    {
        return format_datetime($date, $format);
    }
}
