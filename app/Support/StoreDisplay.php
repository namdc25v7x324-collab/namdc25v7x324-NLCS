<?php

namespace App\Support;

class StoreDisplay
{
    public const ORDER_STATUS = [
        'pending' => 'Chờ xử lý', 'confirmed' => 'Đã xác nhận',
        'delivered' => 'Đã giao', 'cancelled' => 'Đã hủy',
    ];

    public static function money(int|float|string $value): string
    {
        return number_format((float) $value, 0, ',', '.').' ₫';
    }

    public static function image(?string $path, ?string $category = null): string
    {
        if (preg_match('~^assets/(?:uploads|images)/[a-zA-Z0-9][a-zA-Z0-9._-]*\.(?:jpe?g|webp|png|svg)$~i', $path ?? '')) {
            return '/'.$path;
        }

        $category = mb_strtolower($category ?? '');
        if (str_contains($category, 'balo')) {
            return '/assets/images/backpack.svg';
        }
        if (str_contains($category, 'túi')) {
            return '/assets/images/duffel.svg';
        }

        return '/assets/images/suitcase.svg';
    }

    public static function link(?string $url): string
    {
        if (preg_match('~^https?://[^\s]+$~i', $url ?? '') || preg_match('~^#[\w-]+$~', $url ?? '')) {
            return $url;
        }
        if (preg_match('~^/(?![/\\\\])[^\s\\\\]*$~', $url ?? '') && !str_contains($url, '.php')) {
            return $url;
        }

        return route('catalog');
    }
}
