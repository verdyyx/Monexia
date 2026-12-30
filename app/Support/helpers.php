<?php

use Illuminate\Support\Carbon;

if (! function_exists('rupiah')) {
    /**
     * Format nominal angka ke format Rupiah Indonesia: Rp 1.000.000
     */
    function rupiah(float|int|string|null $amount, bool $withSymbol = true): string
    {
        $value = (float) ($amount ?? 0);
        $prefix = $value < 0 ? '-' : '';
        $formatted = number_format(abs($value), 0, ',', '.');

        return $withSymbol ? $prefix . 'Rp ' . $formatted : $prefix . $formatted;
    }
}

if (! function_exists('format_tanggal_id')) {
    /**
     * Format tanggal ke bahasa Indonesia ringkas, mis. 25 Des 2026
     */
    function format_tanggal_id(Carbon|string|null $date, string $format = 'd M Y'): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::parse($date)->locale('id')->translatedFormat($format);
    }
}

if (! function_exists('month_name_id')) {
    /**
     * Nama bulan dalam bahasa Indonesia (1-12).
     */
    function month_name_id(int $month): string
    {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        return $months[$month] ?? '';
    }
}
