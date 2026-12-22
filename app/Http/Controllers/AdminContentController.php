<?php

namespace App\Http\Controllers;

use App\Support\CatalogData;
use App\Support\UploadedImage;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminContentController
{
    private const CONTENT = [
        'banners' => [
            'table' => 'banners',
            'title' => 'Banner trang chủ',
        ],
        'pages' => [
            'table' => 'content_pages',
            'title' => 'Trang thông tin',
        ],
        'faqs' => [
            'table' => 'faqs',
            'title' => 'Câu hỏi thường gặp',
        ],
    ];

    public function settings(Request $request)
    {
        $settings = CatalogData::settings();

        if ($request->is('api/*')) {
            return $settings;
        }

        return view('admin.settings', ['settings' => $settings]);
    }

    public function content(string $resource, ?int $id = null)
    {
        $config = self::CONTENT[$resource];
        $items = $this->list($config['table']);

        // Không có mã thì mở biểu mẫu thêm mới. Có mã thì điền nội dung cần sửa.
        $item = null;
        if ($id !== null) {
            $item = $items->firstWhere('id', $id);
            if (!$item) {
                abort(404, 'Không tìm thấy nội dung.');
            }
        }

        return view('admin.content', [
            'resource' => $resource,
            'title' => $config['title'],
            'items' => $items,
            'item' => $item,
        ]);
    }

    public function saveSettings(Request $request)
    {
        // Chỉ nhận các mục đã khai báo trong config/store.php. Ảnh đi qua bước tải tệp riêng.
        $rules = [];
        foreach (config('store') as $key => $defaultValue) {
            if ($key !== 'about_image') {
                $rules[$key] = 'nullable|string|max:4000';
            }
        }

        $rules['site_name'] = 'sometimes|required|string|max:4000';
        $rules['per_page'] = 'sometimes|required|integer|min:2|max:48';
        $rules['email'] = 'nullable|email:rfc|max:150';
        $rules['image'] = UploadedImage::RULE;

        $values = $request->validate($rules);
        unset($values['image']);

        $file = $request->file('image');
        UploadedImage::save($file, function ($image) use ($values) {
            if ($image) {
                $values['about_image'] = $image;
            }

            $this->updateSettings($values);
        });

        $message = 'Đã lưu thiết lập.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.settings')->with('notice', $message);
    }

    private function updateSettings(array $values): void
    {
        DB::transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                // Mỗi thiết lập là một dòng. Nếu khóa đã có, chỉ đổi giá trị.
                $row = [
                    'setting_key' => $key,
                    'setting_value' => (string) $value,
                ];

                DB::table('settings')->upsert($row, ['setting_key'], ['setting_value']);
            }
        }, 3);
    }

    public function banners()
    {
        return response()->json($this->list('banners'));
    }

    public function pages()
    {
        return response()->json($this->list('content_pages'));
    }

    public function faqs()
    {
        return response()->json($this->list('faqs'));
    }

    public function saveBanner(Request $request, ?int $id = null)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'eyebrow' => 'nullable|string|max:150',
            'body' => 'nullable|string|max:5000',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|between:-1000000,1000000',
            'image' => UploadedImage::RULE,
        ]);
        $values = $data;
        unset($values['image']);
        $values['sort_order'] = $data['sort_order'] ?? 0;
        $values['is_active'] = $request->boolean('is_active');

        return UploadedImage::save($request->file('image'), function ($image) use ($request, $id, $values) {
            if ($image) {
                $values['image'] = $image;
            }

            return $this->save($request, 'banners', $values, $id);
        });
    }

    public function savePage(Request $request, ?int $id = null)
    {
        $values = $request->validate([
            'slug' => ['required', 'string', 'max:100', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'title' => 'required|string|max:200',
            'body' => 'required|string|max:20000',
            'sort_order' => 'nullable|integer|between:-1000000,1000000',
        ]);
        $values['sort_order'] = $values['sort_order'] ?? 0;
        $values['is_published'] = $request->boolean('is_published');

        try {
            return $this->save($request, 'pages', $values, $id);
        } catch (QueryException $error) {
            $mysqlError = $error->errorInfo[1] ?? null;
            if ($mysqlError === 1062) {
                abort(409, 'Đường dẫn đã được dùng.');
            }

            throw $error;
        }
    }

    public function saveFaq(Request $request, ?int $id = null)
    {
        $values = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:5000',
            'sort_order' => 'nullable|integer|between:-1000000,1000000',
        ]);
        $values['sort_order'] = $values['sort_order'] ?? 0;
        $values['is_active'] = $request->boolean('is_active');

        return $this->save($request, 'faqs', $values, $id);
    }

    public function deleteBanner(Request $request, int $id)
    {
        return $this->delete($request, 'banners', $id);
    }

    public function deletePage(Request $request, int $id)
    {
        return $this->delete($request, 'pages', $id);
    }

    public function deleteFaq(Request $request, int $id)
    {
        return $this->delete($request, 'faqs', $id);
    }

    private function list(string $table)
    {
        return DB::table($table)->orderBy('sort_order')->orderBy('id')->get();
    }

    private function save(Request $request, string $resource, array $values, ?int $id)
    {
        $table = self::CONTENT[$resource]['table'];
        if ($id === null) {
            $id = DB::table($table)->insertGetId($values);
            $statusCode = 201;
        } else {
            $row = DB::table($table)->where('id', $id);
            $updated = $row->update($values);

            // MySQL cũng trả 0 khi lưu lại nội dung cũ, nên cần kiểm tra dòng còn tồn tại.
            if (!$updated && !$row->exists()) {
                abort(404, 'Không tìm thấy nội dung.');
            }
            $statusCode = 200;
        }

        $message = 'Đã lưu nội dung.';

        if ($request->is('api/*')) {
            return response()->json(['id' => $id, 'message' => $message], $statusCode);
        }

        return redirect()->route('admin.content', $resource)->with('notice', $message);
    }

    private function delete(Request $request, string $resource, int $id)
    {
        $table = self::CONTENT[$resource]['table'];
        $deleted = DB::table($table)->where('id', $id)->delete();
        if (!$deleted) {
            abort(404, 'Không tìm thấy nội dung.');
        }

        $message = 'Đã xóa nội dung.';

        if ($request->is('api/*')) {
            return ['message' => $message];
        }

        return redirect()->route('admin.content', $resource)->with('notice', $message);
    }
}
