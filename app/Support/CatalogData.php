<?php

namespace App\Support;

use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogData
{
    public static function settings(): array
    {
        // Bắt đầu với giá trị mặc định. Thiết lập đã lưu trong MySQL được ưu tiên.
        $settings = config('store');
        $savedSettings = DB::table('settings')->get();

        foreach ($savedSettings as $setting) {
            $settings[$setting->setting_key] = $setting->setting_value;
        }

        return $settings;
    }

    public static function page(Builder $query, Request $request, int $limit, string $key = 'page'): array
    {
        $request->validate([$key => 'sometimes|integer|min:1|max:1000000000']);

        // Ví dụ có 8 sản phẩm và mỗi trang hiển thị 6 sản phẩm thì cần 2 trang.
        $total = $query->getCountForPagination();
        $pages = (int) ceil($total / $limit);
        if ($pages < 1) {
            $pages = 1;
        }

        $page = $request->integer($key, 1);
        if ($page > $pages) {
            $page = $pages;
        }

        $items = $query->forPage($page, $limit)->get();

        return [
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
        ];
    }
}
