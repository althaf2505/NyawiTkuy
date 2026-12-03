<?php

use Carbon\Carbon;

if (! function_exists('pt_locale')) {
    function pt_locale(): string
    {
        return app()->getLocale() === 'en' ? 'en' : 'id';
    }
}

if (! function_exists('pt_number')) {
    function pt_number(float|int|string|null $value, ?int $decimals = null): string
    {
        $num = (float) ($value ?? 0);
        $locale = pt_locale();
        $decSep = $locale === 'en' ? '.' : ',';
        $thouSep = $locale === 'en' ? ',' : '.';

        if ($decimals !== null) {
            return number_format($num, $decimals, $decSep, $thouSep);
        }

        $formatted = number_format($num, 2, $decSep, $thouSep);
        $formatted = rtrim($formatted, '0');

        return rtrim($formatted, $decSep);
    }
}

if (! function_exists('pt_money')) {
    function pt_money(float|int|string|null $value, string $currency = 'USD', ?string $unit = null): string
    {
        $num = (float) ($value ?? 0);
        $locale = pt_locale();
        $decSep = $locale === 'en' ? '.' : ',';
        $thouSep = $locale === 'en' ? ',' : '.';
        $amount = number_format($num, 2, $decSep, $thouSep);

        $base = trim($currency.' '.$amount);

        return $unit ? $base.' / '.$unit : $base;
    }
}

if (! function_exists('pt_date')) {
    function pt_date(DateTimeInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }

        $dt = $date instanceof DateTimeInterface ? Carbon::instance($date) : Carbon::parse($date);
        $monthsId = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $monthsEn = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun',
            7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec',
        ];

        $m = (int) $dt->format('n');
        $d = (int) $dt->format('j');
        $y = $dt->format('Y');

        if (pt_locale() === 'en') {
            return ($monthsEn[$m] ?? $dt->format('M'))." {$d}, {$y}";
        }

        return "{$d} ".($monthsId[$m] ?? $dt->format('M'))." {$y}";
    }
}

if (! function_exists('pt_datetime')) {
    function pt_datetime(DateTimeInterface|string|null $date): string
    {
        if (! $date) {
            return '-';
        }

        $dt = $date instanceof DateTimeInterface ? Carbon::instance($date) : Carbon::parse($date);

        return pt_date($dt).', '.$dt->format('H:i');
    }
}

if (! function_exists('pt_status')) {
    function pt_status(?string $status): string
    {
        $key = strtolower(trim((string) $status));
        if ($key === '') {
            return '-';
        }

        $transKey = "status.{$key}";
        $translated = __($transKey);

        return $translated === $transKey ? strtoupper($key) : $translated;
    }
}
