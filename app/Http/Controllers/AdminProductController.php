<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use App\Support\UploadedImage;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminProductController
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
        ]);
        $search = $data['search'] ?? '';

        $products = DB::table('products')
            ->where('name', 'like', '%'.$search.'%')
            ->orderByDesc('id');

        if (isset($data['category'])) {
            $products->where('category', $data['category']);
        }

        $result = CatalogData::page($products, $request, 15);

        if ($request->is('api/*')) {
            return $result;
        }

        $categories = DB::table('categories')->orderBy('name')->pluck('name');
        return view('admin.products', compact('result', 'categories'));
    }

    // Chỉ quản trị viên xem được bản xem trước của cả sản phẩm đã ẩn.
    public function preview(int $id)
    {
        $product = DB::table('products')->find($id);
        abort_unless($product, 404, 'Không tìm thấy sản phẩm.');

        return view('admin.product-preview', compact('product'));
    }

    public function form(?int $id = null)
    {
        $product = null;
        if ($id !== null) {
            $product = DB::table('products')->find($id);
            if (!$product) {
                abort(404, 'Không tìm thấy sản phẩm.');
            }
        }

        $categories = DB::table('categories')->orderBy('name')->pluck('name');
        return view('admin.product', compact('product', 'categories'));
    }

    public function save(Request $request, ?int $id = null)
    {
        $rules = [
            'name' => 'required|string|max:200',
            'description' => 'nullable|string|max:10000',
            'price' => 'required|integer|min:1|max:999999999999',
            'category' => 'required|string|max:100',
            'stock' => 'required|integer|min:0|max:1000000',
            'image' => UploadedImage::RULE,
        ];

        if ($id !== null) {
            $rules['original_stock'] = 'required|integer|min:0|max:2147483647';
        }

        $data = $request->validate($rules, ['category.required' => 'Vui lòng chọn danh mục.']);
        // Chỉ nhận đúng tên trong danh sách, kể cả khi gửi trực tiếp qua API.
        $category = DB::table('categories')->where('name', $data['category'])->value('name');
        if ($category !== $data['category']) {
            throw ValidationException::withMessages(['category' => 'Danh mục không tồn tại. Vui lòng chọn lại.']);
        }

        $values = [
            'name' => $data['name'],
            'description' => $data['description'] ?? '',
            'price' => $data['price'],
            'category' => $category,
            'stock' => $data['stock'],
            'is_active' => $request->boolean('is_active'),
            'is_new' => $request->boolean('is_new'),
            'is_featured' => $request->boolean('is_featured'),
        ];

        // Nếu lưu dữ liệu thất bại, UploadedImage sẽ xóa ảnh vừa tải lên.
        $file = $request->file('image');
        $savedId = UploadedImage::save($file, function ($image) use ($id, $data, $values) {
            if ($image) {
                $values['image'] = $image;
            }

            try {
                if ($id === null) {
                    return DB::table('products')->insertGetId($values);
                }

                $this->updateProduct($id, $values, (int) $data['original_stock']);
            } catch (QueryException $error) {
                // Một quản trị viên khác có thể vừa đổi tên hoặc xóa danh mục.
                if (($error->errorInfo[1] ?? null) === 1452) {
                    abort(409, 'Danh mục vừa thay đổi. Vui lòng chọn lại.');
                }
                throw $error;
            }

            return $id;
        });

        $message = 'Đã lưu sản phẩm.';

        if ($request->is('api/*')) {
            $response = ['id' => $savedId, 'message' => $message];
            if ($id === null) {
                return response()->json($response, 201);
            }

            return response()->json($response);
        }

        return redirect()->route('admin.products')->with('notice', $message);
    }

    private function updateProduct(int $id, array $values, int $originalStock): void
    {
        DB::transaction(function () use ($id, $values, $originalStock) {
            $product = DB::table('products')->lockForUpdate()->find($id);
            if (!$product) {
                abort(404, 'Không tìm thấy sản phẩm.');
            }

            // Có thể vừa có người mua hàng trong lúc quản trị viên đang mở biểu mẫu.
            if ((int) $product->stock !== $originalStock) {
                abort(409, 'Tồn kho vừa thay đổi. Hãy mở lại sản phẩm trước khi lưu.');
            }

            DB::table('products')->where('id', $id)->update($values);
        }, 3);
    }

    public function delete(Request $request, int $id)
    {
        try {
            $deleted = DB::table('products')->where('id', $id)->delete();
            abort_unless($deleted, 404, 'Không tìm thấy sản phẩm.');
        } catch (QueryException $error) {
            // MySQL báo lỗi 1451 khi order_details còn tham chiếu đến sản phẩm.
            $mysqlError = $error->errorInfo[1] ?? null;
            if ($mysqlError === 1451) {
                abort(409, 'Sản phẩm có trong đơn hàng. Hãy chỉnh sửa và ẩn sản phẩm.');
            }

            throw $error;
        }

        $message = 'Đã xóa sản phẩm.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.products')->with('notice', $message);
    }
}
