<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use App\Support\OrderData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController
{
    // Cột total lưu tối đa 12 chữ số, đơn vị là đồng.
    private const MAX_TOTAL = 999_999_999_999;

    public function checkout(Request $request)
    {
        // 1. Đọc thông tin nhận hàng từ biểu mẫu và lấy giỏ từ phiên của khách.
        $data = $request->validate([
            'fullname' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:20', 'regex:/^[+0-9 ()-]{7,20}$/'],
            'address' => 'required|string|max:1000',
            'note' => 'nullable|string|max:1000',
        ]);
        $quote = $request->input('quote');
        if ($quote && $quote === $request->session()->get('last_order_quote')) {
            return $this->resultRedirect($request);
        }
        if (!$request->is('api/*') || $request->has('quote')) {
            if (!$quote || $quote !== $request->session()->get('cart_quote')) {
                abort(409, 'Giỏ hàng đã thay đổi. Vui lòng kiểm tra lại trước khi đặt.');
            }
        }
        $note = $data['note'] ?? '';
        $userId = $request->user()->id;
        $items = $request->session()->get('cart', []);

        if (empty($items)) {
            abort(400, 'Giỏ hàng trống.');
        }

        // 2. Dự án mô phỏng thanh toán bằng nội dung ghi chú.
        $status = 'pending';
        $paymentStatus = 'success';
        $lowercaseNote = mb_strtolower($note);
        if ($lowercaseNote === 'thất bại' || $lowercaseNote === 'that bai') {
            $status = 'cancelled';
            $paymentStatus = 'failed';
        }

        // Các đơn cùng khóa sản phẩm theo thứ tự mã tăng dần để giảm nguy cơ chờ khóa lẫn nhau.
        ksort($items, SORT_NUMERIC);

        // Nếu một bước ghi bị lỗi, Laravel hoàn tác cả đơn, chi tiết và thay đổi tồn kho.
        $order = DB::transaction(function () use ($items, $data, $note, $userId, $status, $paymentStatus) {
            $lines = [];
            $total = 0;

            // 3. Kiểm tra lại giá và tồn kho ngay trước khi tạo đơn.
            foreach ($items as $item) {
                $quantity = $item['quantity'];
                $product = DB::table('products')->lockForUpdate()->find($item['id']);

                if (!$product || !$product->is_active) {
                    abort(409, 'Sản phẩm đã ngừng bán. Hãy kiểm tra lại giỏ hàng.');
                }
                if ($quantity > $product->stock) {
                    abort(409, "{$product->name} chỉ còn {$product->stock} sản phẩm. Bạn đang đặt {$quantity}. Vui lòng kiểm tra lại giỏ hàng.");
                }

                $price = (int) $product->price;
                if ((int) $item['price'] !== $price) {
                    abort(409, 'Giá vừa thay đổi. Hãy quay lại giỏ để xác nhận giá mới.');
                }

                $lineTotal = $price * $quantity;
                $total += $lineTotal;
                if ($price < 1 || $total > self::MAX_TOTAL) {
                    abort(400, 'Tổng tiền vượt giới hạn 999.999.999.999 ₫.');
                }

                // Lưu tên, danh mục và giá lúc mua để lần sửa sản phẩm sau không đổi đơn cũ.
                $lines[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'product_name' => $product->name,
                    'product_category' => $product->category ?? '',
                ];
            }

            // 4. Một lần đặt hàng tạo một dòng orders. Mã mới là khóa ngoại của các dòng chi tiết.
            $orderId = DB::table('orders')->insertGetId([
                'user_id' => $userId,
                'fullname' => $data['fullname'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'note' => $note,
                'total' => $total,
                'status' => $status,
                'payment_status' => $paymentStatus,
            ]);

            // 5. Mỗi loại sản phẩm tạo một dòng order_details. Chỉ trừ kho khi thanh toán thành công.
            foreach ($lines as $line) {
                $line['order_id'] = $orderId;
                DB::table('order_details')->insert($line);

                if ($paymentStatus === 'success') {
                    DB::table('products')
                        ->where('id', $line['product_id'])
                        ->decrement('stock', $line['quantity']);
                }
            }

            return [
                'id' => $orderId,
                'total' => $total,
                'status' => $status,
                'payment_status' => $paymentStatus,
                'note' => $note,
            ];
        }, 3);

        // 6. Giữ giỏ khi thanh toán thất bại để khách có thể thử lại.
        if ($paymentStatus === 'success') {
            $request->session()->forget(['cart', 'cart_quote']);
        }
        $request->session()->put('last_order_id', $order['id']);
        $request->session()->put('last_order_quote', $quote);
        if ($paymentStatus === 'failed') {
            $request->session()->put('cart_quote', bin2hex(random_bytes(16)));
        }

        if ($request->is('api/*')) {
            return response()->json($order, 201);
        }

        return redirect()->route('checkout.result', $order['id']);
    }

    private function resultRedirect(Request $request)
    {
        $id = $request->session()->get('last_order_id');
        if ($request->is('api/*')) {
            return $this->result($request, $id);
        }
        return redirect()->route('checkout.result', $id);
    }

    public function result(Request $request, int $id)
    {
        $lastOrderId = $request->session()->get('last_order_id');
        if ($id !== $lastOrderId) {
            abort(404, 'Không tìm thấy kết quả đơn hàng.');
        }

        $order = DB::table('orders')->find($id, ['id', 'status', 'payment_status', 'note', 'total']);
        abort_unless($order, 404, 'Không tìm thấy đơn hàng.');

        if ($request->is('api/*')) {
            return response()->json($order);
        }

        return view('store.result', ['order' => $order]);
    }

    public function history(Request $request)
    {
        $orders = DB::table('orders')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        $result = CatalogData::page($orders, $request, 10);

        // Đọc chi tiết của cả trang một lần rồi ghép từng nhóm vào đúng đơn.
        $orderIds = $result['items']->pluck('id')->all();
        $linesByOrder = OrderData::lines($orderIds)->groupBy('order_id');
        foreach ($result['items'] as $order) {
            $order->lines = $linesByOrder->get($order->id, []);
        }

        if ($request->is('api/*')) {
            return $result;
        }

        return view('account.orders', ['result' => $result]);
    }
}
