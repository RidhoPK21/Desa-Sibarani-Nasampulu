<?php

use Stevebauman\Purify\Facades\Purify;

if (! function_exists('cleanHtml')) {
    // bersihkan html dari editor (konten berita, deskripsi, dll) supaya aman dirender di blade dengan {!! !!}
    function cleanHtml(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        return Purify::clean($html);
    }
}

if (! function_exists('cleanText')) {
    // teks polos satu bidang: buang tag html dan spasi berlebih
    function cleanText(?string $text): ?string
    {
        if ($text === null) {
            return null;
        }
        $clean = trim(strip_tags($text));

        return $clean === '' ? null : $clean;
    }
}

if (! function_exists('formatRupiah')) {
    function formatRupiah(float|int|string|null $amount): string
    {
        return 'Rp '.number_format((float) ($amount ?? 0), 0, ',', '.');
    }
}
