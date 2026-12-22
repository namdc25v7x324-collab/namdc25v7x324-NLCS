<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StoreController
{
    public function health(): array
    {
        DB::select('SELECT 1');

        return ['status' => 'ok'];
    }

    public function site(): array
    {
        $pages = DB::table('content_pages')
            ->where('is_published', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['slug', 'title']);

        return [
            'settings' => CatalogData::settings(),
            'pages' => $pages,
        ];
    }

    public function home(Request $request)
    {
        $banners = DB::table('banners')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $newProducts = DB::table('products')
            ->where('is_active', 1)
            ->where('is_new', 1)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $featured = DB::table('products')
            ->where('is_active', 1)
            ->where('is_featured', 1)
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        // Mỗi danh mục cần số sản phẩm đang bán và một ảnh đại diện.
        // Chọn mã nhỏ nhất trong nhóm rồi dùng mã đó để lấy ảnh sản phẩm.
        $categoryCounts = DB::table('products')
            ->where('is_active', 1)
            ->where('category', '<>', '')
            ->groupBy('category')
            ->selectRaw('category, MIN(id) AS first_id, COUNT(*) AS count');

        $categories = DB::table('products')
            ->joinSub($categoryCounts, 'groups', 'groups.first_id', '=', 'products.id')
            ->orderBy('products.category')
            ->get(['products.category', 'products.image', 'groups.count']);

        $home = [
            'banners' => $banners,
            'newProducts' => $newProducts,
            'featured' => $featured,
            'categories' => $categories,
        ];

        if ($request->is('api/*')) {
            return $home;
        }

        return view('store.home', $home);
    }

    public function products(Request $request)
    {
        // 1. Đọc các ô tìm kiếm trên trang /catalog.
        $data = $request->validate([
            'search' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'sort' => 'nullable|string',
            'min_price' => 'nullable|integer|min:0|max:999999999999',
            'max_price' => 'nullable|integer|min:0|max:999999999999',
        ], [], ['min_price' => 'giá từ', 'max_price' => 'giá đến']);

        if (isset($data['min_price'], $data['max_price']) && $data['min_price'] > $data['max_price']) {
            throw ValidationException::withMessages([
                'max_price' => 'Giá đến phải lớn hơn hoặc bằng giá từ.',
            ]);
        }
        $search = $data['search'] ?? '';
        $category = $data['category'] ?? '';
        $sort = $data['sort'] ?? 'newest';

        // 2. Bắt đầu từ sản phẩm đang bán. Mỗi bộ lọc được chọn thêm một điều kiện.
        $query = DB::table('products')->where('is_active', 1);

        if ($search !== '') {
            // Nhóm (tên HOẶC mô tả) để cả hai trường hợp đều phải thỏa is_active = 1.
            $pattern = '%'.$search.'%';
            $query->where(function ($products) use ($pattern) {
                $products->where('name', 'like', $pattern)
                    ->orWhere('description', 'like', $pattern);
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        // Cho phép chỉ nhập một mốc giá. Tính cả sản phẩm có giá bằng mốc.
        if (isset($data['min_price'])) {
            $query->where('price', '>=', $data['min_price']);
        }
        if (isset($data['max_price'])) {
            $query->where('price', '<=', $data['max_price']);
        }

        if ($request->query('new') === '1') {
            $query->where('is_new', 1);
        }

        if ($request->query('featured') === '1') {
            $query->where('is_featured', 1);
        }

        if ($request->query('stock') === '1') {
            $query->where('stock', '>', 0);
        }

        // 3. Khi hai sản phẩm cùng giá, tên hoặc ngày tạo, ưu tiên mã lớn hơn.
        if ($sort === 'price_asc') {
            $query->orderBy('price');
        } elseif ($sort === 'price_desc') {
            $query->orderByDesc('price');
        } elseif ($sort === 'name') {
            $query->orderBy('name');
        } else {
            $query->orderByDesc('created_at');
        }
        $query->orderByDesc('id');

        // 4. Lấy sản phẩm của trang hiện tại theo số lượng đã cấu hình.
        $settings = CatalogData::settings();
        $limit = (int) ($settings['per_page'] ?: 6);
        $limit = max(2, $limit);
        $limit = min(48, $limit);
        $result = CatalogData::page($query, $request, $limit);

        // Danh sách lựa chọn luôn có đủ danh mục, kể cả khi khách đang lọc một loại.
        $result['categories'] = DB::table('products')
            ->where('is_active', 1)
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        if ($request->is('api/*')) {
            return $result;
        }

        return view('store.catalog', ['result' => $result]);
    }

    public function product(Request $request, int $id)
    {
        $product = DB::table('products')
            ->where('is_active', 1)
            ->find($id);

        abort_unless($product, 404, 'Không tìm thấy sản phẩm.');

        $related = DB::table('products')
            ->where('is_active', 1)
            ->where('category', $product->category)
            ->where('id', '<>', $id)
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        $details = [
            'product' => $product,
            'related' => $related,
        ];

        if ($request->is('api/*')) {
            return $details;
        }

        return view('store.product', $details);
    }

    public function faqs(Request $request)
    {
        $faqs = DB::table('faqs')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'question', 'answer']);

        if ($request->is('api/*')) {
            return $faqs;
        }

        return view('store.faq', ['faqs' => $faqs]);
    }

    public function page(Request $request, string $slug)
    {
        $page = DB::table('content_pages')
            ->where('slug', $slug)
            ->where('is_published', 1)
            ->first(['slug', 'title', 'body']);
        abort_unless($page, 404, 'Không tìm thấy trang.');

        if ($request->is('api/*')) {
            return response()->json($page);
        }

        return view('store.page', ['page' => $page]);
    }

    public function contact(Request $request)
    {
        $lastContact = $request->session()->get('last_contact', 0);
        if (time() - $lastContact < 30) {
            abort(429, 'Vui lòng chờ 30 giây trước khi gửi tiếp.');
        }

        $data = $request->validate([
            'fullname' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'subject' => 'required|string|max:200',
            'message' => 'required|string|max:5000',
        ], [], ['fullname' => 'họ tên', 'subject' => 'tiêu đề', 'message' => 'lời nhắn']);

        DB::table('contact_messages')->insert($data);
        $request->session()->put('last_contact', time());

        $message = 'Đã gửi lời nhắn. Cửa hàng đã nhận được yêu cầu của bạn.';

        if ($request->is('api/*')) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->route('contact')->with('notice', $message);
    }

    public function subscribe(Request $request)
    {
        $data = $request->validate(['email' => 'required|email|max:150']);
        DB::table('subscribers')->insertOrIgnore($data);

        $message = 'Đã đăng ký email nhận tin.';

        if ($request->is('api/*')) {
            return response()->json(['message' => $message], 201);
        }

        return redirect()->route('home')->with('notice', $message);
    }
}
