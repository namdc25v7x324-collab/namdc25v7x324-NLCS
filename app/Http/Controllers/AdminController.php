<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use App\Support\OrderData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController
{
    public function dashboard(Request $request)
    {
        // Doanh thu chỉ tính những đơn đã giao.
        $revenue = DB::table('orders')
            ->where('status', 'delivered')
            ->sum('total');

        $recentOrders = DB::table('orders')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'fullname', 'total', 'status', 'created_at']);

        $summary = [
            'products' => DB::table('products')->count(),
            'orders' => DB::table('orders')->count(),
            'customers' => DB::table('users')->where('role', 'user')->count(),
            'revenue' => $revenue,
            'recent' => $recentOrders,
            'sales' => OrderData::categorySales(),
        ];

        if ($request->is('api/*')) {
            return $summary;
        }

        return view('admin.dashboard', $summary);
    }

    public function categorySales()
    {
        return OrderData::categorySales();
    }

    public function customers(Request $request)
    {
        $data = $request->validate(['search' => 'nullable|string|max:100']);
        $search = $data['search'] ?? '';

        // Đếm đơn theo mã khách để hiển thị cả những khách chưa mua lần nào.
        $orderCount = DB::table('orders')
            ->whereColumn('orders.user_id', 'users.id')
            ->selectRaw('COUNT(*)');

        $customers = DB::table('users')
            ->where('role', 'user')
            ->select('id', 'username', 'fullname', 'email', 'phone', 'address', 'created_at')
            ->selectSub($orderCount, 'orders_count')
            ->orderByDesc('id');

        if ($search !== '') {
            $pattern = '%'.$search.'%';
            $customers->where(function ($query) use ($pattern) {
                $query->where('fullname', 'like', $pattern)
                    ->orWhere('username', 'like', $pattern);
            });
        }

        $result = CatalogData::page($customers, $request, 20);

        if ($request->is('api/*')) {
            return $result;
        }

        return view('admin.customers', ['result' => $result]);
    }

    public function messages(Request $request)
    {
        $messages = DB::table('contact_messages')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        $subscribers = DB::table('subscribers')->orderByDesc('id');

        // Hai danh sách nằm trên cùng một màn hình nên có hai số trang riêng.
        $lists = [
            'messages' => CatalogData::page($messages, $request, 15),
            'subscribers' => CatalogData::page($subscribers, $request, 20, 'subscriber_page'),
        ];

        if ($request->is('api/*')) {
            return $lists;
        }

        return view('admin.messages', $lists);
    }

    public function readMessage(Request $request, int $id)
    {
        DB::table('contact_messages')->where('id', $id)->update(['is_read' => 1]);

        $message = 'Đã đánh dấu đã đọc.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.messages')->with('notice', $message);
    }

    public function deleteMessage(Request $request, int $id)
    {
        $deleted = DB::table('contact_messages')->where('id', $id)->delete();
        if (!$deleted) {
            abort(404, 'Không tìm thấy lời nhắn.');
        }

        $message = 'Đã xóa lời nhắn.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.messages')->with('notice', $message);
    }

    public function deleteSubscriber(Request $request, int $id)
    {
        $deleted = DB::table('subscribers')->where('id', $id)->delete();
        if (!$deleted) {
            abort(404, 'Không tìm thấy email.');
        }

        $message = 'Đã xóa email.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.messages')->with('notice', $message);
    }
}
