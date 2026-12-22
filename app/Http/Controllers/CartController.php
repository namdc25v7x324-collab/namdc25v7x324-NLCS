<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartController
{
    public function show(Request $request)
    {
        $savedCart = $request->session()->get('cart', []);
        $cart = $this->refresh($request, $savedCart);

        if ($request->is('api/*')) {
            return $cart;
        }

        return view('store.cart', ['cart' => $cart]);
    }

    public function count(Request $request)
    {
        $cart = $this->summary($request);

        return ['count' => $cart['count']];
    }

    public function summary(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        return $this->cartData($cart);
    }

    public function checkoutPage(Request $request)
    {
        $cart = $this->summary($request);
        if (empty($cart['items'])) {
            return redirect()->route('cart');
        }

        $quote = $request->session()->get('cart_quote');
        return view('store.checkout', compact('cart', 'quote'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'id' => 'required|integer|min:1|max:2147483647',
            'quantity' => 'sometimes|integer|min:1|max:1000000',
        ]);

        // 1. Lấy giá và tồn kho từ bảng products.
        $productId = (int) $data['id'];
        $product = DB::table('products')
            ->where('is_active', 1)
            ->where('stock', '>', 0)
            ->find($productId);

        if (!$product) {
            abort(409, 'Sản phẩm hiện không còn bán hoặc đã hết hàng.');
        }

        // 2. Mỗi mã sản phẩm chiếm một dòng. Mua thêm cùng loại chỉ tăng số lượng.
        $cart = $request->session()->get('cart', []);
        if (!isset($cart[$productId]) && count($cart) >= 100) {
            abort(400, 'Giỏ hàng chứa tối đa 100 sản phẩm khác nhau.');
        }

        $quantityInCart = $cart[$productId]['quantity'] ?? 0;
        $quantityToAdd = (int) ($data['quantity'] ?? 1);
        $quantity = $quantityInCart + $quantityToAdd;

        if ($quantity > $product->stock) {
            abort(409, "{$product->name} chỉ còn {$product->stock} sản phẩm. Giỏ đang có {$quantityInCart}, bạn muốn thêm {$quantityToAdd}. Vui lòng giảm số lượng.");
        }

        // 3. Lưu sản phẩm theo mã để lần sau có thể tìm lại bằng $cart[$productId].
        $cart[$productId] = (array) $product;
        $cart[$productId]['quantity'] = $quantity;
        $result = $this->refresh($request, $cart, true);

        if ($request->is('api/*')) {
            return $result;
        }

        return redirect()->route('cart')->with('notice', 'Đã cập nhật giỏ hàng.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'quantities' => 'present|array|max:100',
            'quantities.*' => 'required|integer|min:0|max:1000000',
        ]);

        // Biểu mẫu gửi số lượng mới của từng sản phẩm, ví dụ quantities[5] = 2.
        $cart = $request->session()->get('cart', []);
        foreach ($data['quantities'] as $id => $quantity) {
            if (!ctype_digit((string) $id) || $id < 1 || $id > 2147483647) {
                throw ValidationException::withMessages(['quantities' => 'Mã sản phẩm không hợp lệ.']);
            }

            if ((int) $quantity === 0) {
                unset($cart[$id]);
                continue;
            }

            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = (int) $quantity;
            }
        }

        // Chỉ lưu khi tất cả số lượng vừa nhập đều hợp lệ.
        $result = $this->refresh($request, $cart, true);

        if ($request->is('api/*')) {
            return $result;
        }

        return redirect()->route('cart')->with('notice', 'Đã lưu số lượng.');
    }

    public function remove(Request $request, int $id)
    {
        $cart = $request->session()->get('cart', []);
        unset($cart[$id]);

        $result = $this->refresh($request, $cart);

        if ($request->is('api/*')) {
            return $result;
        }

        return redirect()->route('cart')->with('notice', 'Đã xóa sản phẩm khỏi giỏ.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget(['cart', 'cart_quote']);

        if ($request->is('api/*')) {
            return $this->cartData([]);
        }

        return redirect()->route('cart')->with('notice', 'Đã làm trống giỏ hàng.');
    }

    private function refresh(Request $request, array $cart, bool $saving = false): array
    {
        // Đọc lại cả giỏ vì sản phẩm có thể đã bị ẩn, đổi giá hoặc hết hàng.
        $productIds = array_keys($cart);
        $products = DB::table('products')
            ->whereIn('id', $productIds)
            ->where('is_active', 1)
            ->where('stock', '>', 0)
            ->orderBy('id')
            ->get();

        $updated = [];
        $changed = $products->count() !== count($cart);
        if ($saving && $changed) {
            abort(409, 'Có sản phẩm đã hết hàng hoặc ngừng bán. Hãy kiểm tra lại giỏ hàng.');
        }

        foreach ($products as $product) {
            $oldItem = $cart[$product->id];
            $quantity = $oldItem['quantity'];

            if ($quantity > $product->stock) {
                if ($saving) {
                    abort(409, "{$product->name} chỉ còn {$product->stock} sản phẩm. Không thể cập nhật thành {$quantity}.");
                }
                // Khi mở lại giỏ sau khi người khác vừa mua, báo thay đổi trên trang giỏ hàng.
                $quantity = $product->stock;
                $changed = true;
            }

            if ($product->price != $oldItem['price']) {
                $changed = true;
            }

            $updated[$product->id] = (array) $product;
            $updated[$product->id]['quantity'] = $quantity;
        }

        if ($updated != $request->session()->get('cart', []) || !$request->session()->has('cart_quote')) {
            $request->session()->put('cart_quote', bin2hex(random_bytes(16)));
        }
        $request->session()->put('cart', $updated);

        return $this->cartData($updated, $changed);
    }

    private function cartData(array $cart, bool $changed = false): array
    {
        $count = 0;
        $total = 0;

        foreach ($cart as $item) {
            $lineTotal = $item['price'] * $item['quantity'];
            $total += $lineTotal;
            $count += $item['quantity'];
        }

        return [
            'items' => array_values($cart),
            'quote' => session('cart_quote'),
            'changed' => $changed,
            'count' => $count,
            'total' => $total,
        ];
    }
}
