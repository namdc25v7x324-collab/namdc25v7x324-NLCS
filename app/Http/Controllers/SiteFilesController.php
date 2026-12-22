<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class SiteFilesController
{
    public function upload(string $name)
    {
        $types = [
            'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
            'webp' => 'image/webp',
        ];
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        abort_unless(isset($types[$extension]), 404);
        $path = storage_path('app/public/uploads/'.$name);
        abort_unless(File::isFile($path), 404);

        return response()->file($path, [
            'Content-Type' => $types[$extension],
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
