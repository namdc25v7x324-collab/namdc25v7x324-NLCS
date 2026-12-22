<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use App\Support\OrderData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController
{
    // Bên trái là trạng thái hiện tại, bên phải là các lựa chọn được phép lưu.
    public const TRANSITIONS = [
        'pending' => ['pending', 'confirmed', 'cancelled'],
        'confirmed' => ['confirmed', 'delivered', 'cancelled'],
        'delivered' => ['delivered'],
        'cancelled' => ['cancelled'],
    ];

    public function index(Request $request)
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:100',
            'status' => 'nullable|string|max:20',
        ]);
        $search = $data['search'] ?? '';
        $status = $data['status'] ?? '';

        $orders = DB::table('orders');
        if ($search !== '') {
            $pattern = '%'.$search.'%';
            $orders->where(function ($query) use ($pattern) {
                $query->where('fullname', 'like', $pattern)
                    ->orWhere('phone', 'like', $pattern);
            });
        }

        if (isset(self::TRANSITIONS[$status])) {
            $orders->where('status', $status);
        }

        $orders->orderByDesc('created_at')->orderByDesc('id');
        $result = CatalogData::page($orders, $request, 15);

        if ($request->is('api/*')) {
            return $result;
        }

        return view('admin.orders', ['result' => $result]);
    }

    public function show(Request $request, int $id)
    {
        // LEFT JOIN vẫn lấy được đơn của khách chưa đăng nhập.
        $order = DB::table('orders')
            ->leftJoin('users', 'orders.user_id', '=', 'users.id')
            ->where('orders.id', $id)
            ->first(['orders.*', 'users.username']);

        abort_unless($order, 404, 'Không tìm thấy đơn hàng.');
        $order->lines = OrderData::lines([$id]);

        if ($request->is('api/*')) {
            return response()->json($order);
        }

        return view('admin.order', [
            'order' => $order,
            'statuses' => self::TRANSITIONS[$order->status] ?? [],
        ]);
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate(['status' => 'required|string|max:20']);
        $newStatus = $data['status'];

        DB::transaction(function () use ($id, $newStatus) {
            $order = DB::table('orders')->lockForUpdate()->find($id);
            if (!$order) {
                abort(404, 'Không tìm thấy đơn hàng.');
            }

            $currentStatus = $order->status;
            $allowedStatuses = self::TRANSITIONS[$currentStatus] ?? [];
            if (!in_array($newStatus, $allowedStatuses, true)) {
                abort(409, 'Trạng thái không được phép chuyển.');
            }

            // Nếu bấm hủy lần nữa, dừng tại đây để không cộng kho hai lần.
            if ($newStatus === $currentStatus) {
                return;
            }

            // Đơn thanh toán thất bại chưa từng trừ kho nên không cần hoàn hàng.
            if ($newStatus === 'cancelled' && $order->payment_status !== 'failed') {
                $lines = DB::table('order_details')
                    ->where('order_id', $id)
                    ->orderBy('product_id')
                    ->get();

                foreach ($lines as $line) {
                    DB::table('products')
                        ->where('id', $line->product_id)
                        ->increment('stock', $line->quantity);
                }
            }

            DB::table('orders')->where('id', $id)->update(['status' => $newStatus]);
        }, 3);

        $message = 'Đã cập nhật trạng thái đơn hàng.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.orders.show', $id)->with('notice', $message);
    }
}
