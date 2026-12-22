<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Exceptions\DecoderException;
use Intervention\Image\ImageManager;
use Throwable;

class UploadedImage
{
    public const RULE = 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120';

    public static function save(?UploadedFile $file, callable $saveRecord): mixed
    {
        // $saveRecord là hàm do controller truyền vào để lưu đường dẫn ảnh cùng dữ liệu.
        if (!$file) {
            return $saveRecord(null);
        }

        $source = $file->getRealPath();
        $size = @getimagesize($source);
        if (!$size) {
            throw ValidationException::withMessages(['image' => 'Chọn ảnh JPG, PNG hoặc WebP tối đa 25 triệu điểm ảnh.']);
        }

        $width = $size[0];
        $height = $size[1];
        $imageType = $size[2];
        $allowedTypes = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];

        if ($width * $height > 25_000_000 || !in_array($imageType, $allowedTypes, true)) {
            throw ValidationException::withMessages(['image' => 'Chọn ảnh JPG, PNG hoặc WebP tối đa 25 triệu điểm ảnh.']);
        }

        try {
            $manager = new ImageManager(new Driver());
            $original = $manager->read($source);
            $image = $original->toWebp(85);
        } catch (DecoderException) {
            throw ValidationException::withMessages(['image' => 'Ảnh không hợp lệ.']);
        }

        $filename = Str::uuid().'.webp';
        $target = storage_path('app/public/uploads/'.$filename);
        File::ensureDirectoryExists(dirname($target));

        try {
            $image->save($target);

            return $saveRecord('assets/uploads/'.$filename);
        } catch (Throwable $error) {
            // Nếu ghi vào MySQL thất bại, xóa tệp mới để tránh ảnh thừa.
            File::delete($target);

            throw $error;
        }
    }
}
