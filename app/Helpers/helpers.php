<?php

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Intervention\Image\ImageManager;

if (!function_exists('uploadImages')) {
    function uploadImages(
        array $images,
        bool $resize = false,
        int $width = 150,
        int $height = 150,
        int $quality = 80
    ) {
        $paths = [];
        $manager = new ImageManager(['driver' => 'gd']);
        $storagePath = storage_path('app/public/');

        if (!file_exists($storagePath)) {
            mkdir($storagePath, 0777, true);
        }

        foreach ($images as $key => $image) {
            if ($image instanceof UploadedFile) {
                try {
                    $img = $manager->make($image->getRealPath());

                    if ($resize) {
                        $img->resize($width, $height, function ($constraint) {
                            $constraint->aspectRatio();
                            $constraint->upsize();
                        });
                    }

                    // Chuẩn hóa tên
                    $originalName = pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
                    $slugName = Str::slug($originalName);
                    $extension = 'webp';

                    $finalSlug = $slugName;
                    $filename = "$finalSlug.$extension";
                    $relativePath = $filename;

                    $counter = 1;
                    // Kiểm tra xem file đã tồn tại trong database hoặc storage
                    while (
                        // Media::where('name', $filename)->exists() ||
                        Storage::disk('public')->exists($relativePath)
                    ) {
                        $finalSlug = "$slugName ($counter)";
                        $filename = "$finalSlug.$extension";
                        $relativePath = $filename;
                        $counter++;
                    }

                    // Lưu file
                    Storage::disk('public')->put($relativePath, $img->encode($extension, $quality));

                    $paths[$key] = [
                        'name' => $filename,
                        'path' => $relativePath,
                        'format' => $extension,
                        'size' => $img->filesize(), // dùng ảnh nén
                        'width' => $img->width(),
                        'height' => $img->height(),
                    ];
                } catch (\Throwable $e) {
                    // Xoá ảnh đã lưu nếu có lỗi
                    foreach ($paths as $uploaded) {
                        Storage::disk('public')->delete($uploaded['path']);
                    }
                    throw $e;
                }
            }
        }

        return $paths;
    }
}
