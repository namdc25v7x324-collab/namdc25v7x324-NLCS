<?php

namespace App\Support;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderData
{
    // Dùng danh mục và đơn giá khi bán, kể cả khi sản phẩm đã đổi nhóm.
    public static function categorySales(): Collection
    {
        return DB::table('order_details as d')
            ->join('orders as o', 'o.id', '=', 'd.order_id')
            ->where('o.status', 'delivered')
            ->selectRaw('d.product_category AS category')
            ->selectRaw('SUM(d.quantity) AS units')
            ->selectRaw('SUM(d.quantity * d.price) AS revenue')
            ->groupBy('d.product_category')
            ->orderByDesc('revenue')
            ->get();
    }

    public static function lines(array $orderIds): Collection
    {
        // COALESCE ưu tiên dữ liệu lúc mua. Chỉ lấy thông tin hiện tại nếu đơn cũ thiếu dữ liệu.
        return DB::table('order_details')
            ->leftJoin('products', 'products.id', '=', 'order_details.product_id')
            ->whereIn('order_details.order_id', $orderIds)
            ->select(
                'order_details.id',
                'order_details.order_id',
                'order_details.product_id',
                'order_details.quantity',
                'order_details.price'
            )
            ->selectRaw('COALESCE(order_details.product_name, products.name) as product_name')
            ->selectRaw('COALESCE(order_details.product_category, products.category) as product_category')
            ->orderBy('order_details.id')
            ->get();
    }
}
