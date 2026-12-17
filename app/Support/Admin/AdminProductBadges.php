<?php

namespace App\Support\Admin;

final class AdminProductBadges
{
    /** @return array<string, string> value => label */
    public static function options(): array
    {
        return [
            '' => 'Tanpa Label',
            'Best Seller' => 'Best Seller',
            'Baru' => 'Baru',
            'Promo' => 'Promo',
            'Terbatas' => 'Terbatas',
        ];
    }

    public static function normalize(?string $badge): ?string
    {
        $badge = $badge ?? '';

        return $badge === '' ? null : $badge;
    }
}