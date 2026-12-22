<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminCategoryController
{
    public function index(Request $request, ?int $id = null)
    {
        // Đếm cả hàng ẩn. Danh mục chưa có sản phẩm vẫn cần xuất hiện trong quản trị.
        $categories = DB::table('categories')
            ->leftJoin('products', 'products.category', '=', 'categories.name')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('categories.name')
            ->get(['categories.id', 'categories.name', DB::raw('COUNT(products.id) as product_count')]);

        if ($request->is('api/*')) {
            return $categories;
        }

        $editing = $id === null ? null : $categories->firstWhere('id', $id);
        abort_if($id !== null && !$editing, 404, 'Không tìm thấy danh mục.');

        return view('admin.categories', compact('categories', 'editing'));
    }

    public function save(Request $request, ?int $id = null)
    {
        $data = $request->validate(['name' => 'required|string|max:100'], [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'name.string' => 'Tên danh mục phải là văn bản.',
            'name.max' => 'Tên danh mục không được vượt quá 100 ký tự.',
        ]);
        $name = preg_replace('/\s+/u', ' ', $data['name']);
        $name = trim($name);
        if ($name === '') {
            throw ValidationException::withMessages(['name' => 'Vui lòng nhập tên danh mục.']);
        }

        $creating = $id === null;
        try {
            if ($creating) {
                $id = DB::table('categories')->insertGetId(['name' => $name]);
                $message = 'Đã thêm danh mục “'.$name.'”.';
            } else {
                $category = DB::table('categories')->find($id);
                abort_unless($category, 404, 'Không tìm thấy danh mục.');

                // ON UPDATE CASCADE đổi tên trên sản phẩm. Đơn cũ giữ tên tại thời điểm mua.
                DB::table('categories')->where('id', $id)->update(['name' => $name]);
                $message = 'Đã lưu danh mục “'.$name.'”.';
            }
        } catch (QueryException $error) {
            if (($error->errorInfo[1] ?? null) === 1062) {
                throw ValidationException::withMessages(['name' => 'Tên danh mục này đã tồn tại.']);
            }
            throw $error;
        }

        if ($request->is('api/*')) {
            return response()->json(compact('id', 'name', 'message'), $creating ? 201 : 200);
        }

        return redirect()->route('admin.categories')->with('notice', $message);
    }

    public function delete(Request $request, int $id)
    {
        try {
            $deleted = DB::table('categories')->where('id', $id)->delete();
            abort_unless($deleted, 404, 'Không tìm thấy danh mục.');
        } catch (QueryException $error) {
            if (($error->errorInfo[1] ?? null) === 1451) {
                abort(409, 'Danh mục còn sản phẩm. Hãy chuyển sản phẩm sang danh mục khác trước khi xóa.');
            }
            throw $error;
        }

        $message = 'Đã xóa danh mục.';
        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.categories')->with('notice', $message);
    }
}
