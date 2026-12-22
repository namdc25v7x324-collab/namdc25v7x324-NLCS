<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

// Lệnh này chỉ đọc, không tạo hay nạp lại dữ liệu.
Artisan::command('shop:check', function () {
    $tables = ['users', 'categories', 'products', 'orders', 'order_details', 'settings',
               'banners', 'content_pages', 'faqs', 'contact_messages', 'subscribers'];
    foreach ($tables as $table) {
        $this->line($table.' = '.DB::table($table)->count());
    }
    $revenue = DB::table('orders')->where('status', 'delivered')->sum('total');
    $this->line('Doanh thu đã giao = '.number_format($revenue, 0, ',', '.').' đồng');
})->purpose('Đếm dữ liệu hiện có và tính doanh thu đã giao');

// Đối chiếu số tiền đã chốt với từng dòng hàng. Chỉ đọc dữ liệu.
Artisan::command('shop:verify', function () {
    $orders = DB::table('orders')->orderBy('id')->get();
    $errors = 0;
    foreach ($orders as $order) {
        $lines = DB::table('order_details')->where('order_id', $order->id)->get();
        $total = 0;
        foreach ($lines as $line) {
            $total += $line->quantity * $line->price;
        }
        if ($lines->isEmpty() || $total != $order->total) {
            $this->error('Sai chi tiết đơn #'.$order->id);
            $errors++;
        }
    }

    $groups = App\Support\OrderData::categorySales();
    $delivered = DB::table('orders')->where('status', 'delivered')->sum('total');
    if ($groups->sum('revenue') != $delivered) {
        $this->error('Tổng doanh thu các nhóm lệch với tổng đơn đã giao.');
        $errors++;
    }

    $this->line('Số đơn đối chiếu = '.$orders->count().'. Số sai lệch = '.$errors);
    return $errors === 0 ? 0 : 1;
})->purpose('Kiểm tra tổng đơn và doanh thu theo nhóm');
