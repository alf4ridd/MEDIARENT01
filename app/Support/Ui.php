<?php

namespace App\Support;

use Illuminate\Support\Str;

class Ui
{
    public static function initials(?string $name): string
    {
        return Str::of($name ?? '?')->explode(' ')->filter()->take(2)
            ->map(fn ($w) => Str::upper(Str::substr($w, 0, 1)))->implode('');
    }

    public static function kategoriIcon(string $kategori): string
    {
        return match (true) {
            str_contains($kategori, 'Kamera') => 'camera',
            str_contains($kategori, 'Proyektor') => 'projector',
            str_contains($kategori, 'audio') => 'headphones',
            default => 'plug',
        };
    }
}