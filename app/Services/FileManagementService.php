<?php

namespace App\Services;

use App\Models\File;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Intervention\Image\ImageManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class FileManagementService
{
    public function __construct(public File $file) {}

    public function index($request, $id = null)
    {
        $page = $request->get('page', 1);
        $limit = $request->get('limit', 24);
        $offset = ($page - 1) * $limit;
        $s = $request->get('s');

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $showTrashed = $request->boolean('show_trashed', false);

        $query = $this->file->query()
            ->when(
                !empty($id),
                fn($q) => $q->where('parent_id', $id),
                fn($q) => !$showTrashed ? $q->whereNull('parent_id') : null
            )
            ->when($showTrashed, fn($q) => $q->onlyTrashed())
            ->when(!empty($s), fn($q) => $q->where('name', 'like', "%{$s}%"));

        // Áp dụng lọc / sort
        switch ($sortBy) {
            case 'name':
                $query->orderBy('name', $sortOrder);
                break;
            case 'uploaded_at':
                $query->orderBy('created_at', $sortOrder);
                break;
            case 'size':
                $query->orderBy('size', $sortOrder);
                break;
            default:
                $query->orderBy('created_at', $sortOrder);
                break;
        }

        return $query->skip($offset)->take($limit)->get();
    }

    public function uploadFiles(array $credentials)
    {
        // Kiểm tra thư mục cha (nếu có)
        $parent = null;
        if (!empty($credentials['parent_id'])) {
            $parent = $this->file->query()->find($credentials['parent_id']);
            if (!$parent || $parent->type !== 'folder') {
                return [
                    'success' => false,
                    'message' => 'Thư mục cha không hợp lệ',
                    'status' => Response::HTTP_BAD_REQUEST
                ];
            }
        }

        $manager = new ImageManager(['driver' => 'gd']);

        // Lấy đường dẫn storage
        $storageDir = 'uploads';
        if ($parent) {
            $folderPath = $this->getFolderPath($parent->id); // ví dụ: San-pham/Quan/He
            $storageDir .= '/' . $folderPath;
        }

        // Tạo folder vật lý nếu chưa có
        if (!Storage::disk('public')->exists($storageDir)) {
            Storage::disk('public')->makeDirectory($storageDir);
        }

        $uploadedFiles = [];

        DB::beginTransaction();
        try {
            foreach ($credentials['files'] as $file) {
                if ($file instanceof UploadedFile) {
                    $img = $manager->make($file->getRealPath());

                    // Lấy tên gốc không đuôi
                    $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $slugName = Str::slug($originalName);
                    $extension = 'webp';

                    // Sinh tên file duy nhất
                    $finalSlug = $slugName;
                    $filename = "$finalSlug.$extension";
                    $relativePath = $storageDir . '/' . $filename;

                    $counter = 1;
                    while (
                        $this->file->query()
                        ->where('name', $filename)
                        ->where('parent_id', $parent?->id)
                        ->exists()
                        ||
                        Storage::disk('public')->exists($relativePath)
                    ) {
                        $finalSlug = $slugName . " ($counter)";
                        $filename = "$finalSlug.$extension";
                        $relativePath = $storageDir . '/' . $filename;
                        $counter++;
                    }

                    // Lưu ảnh thành .webp vào storage
                    Storage::disk('public')->put($relativePath, $img->encode($extension, 90));

                    $uploadedFiles[] = [
                        'name'       => $originalName,
                        'path'       => $relativePath,
                        'type'       => 'file',
                        'mime_type'  => $file->getClientOriginalExtension(),
                        'alt_text'   => $originalName,
                        'size'       => $img->filesize(),
                        'width'      => $img->width(),
                        'height'     => $img->height(),
                        'parent_id'  => $parent?->id
                    ];
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            // Nếu lỗi thì xóa những file đã upload trước đó
            foreach ($uploadedFiles as $uploaded) {
                $this->removeFile($uploaded['path']);
            }
            throw $e;
        }

        return $uploadedFiles;
    }

    // --- Hàm helper lấy đường dẫn folder từ root → folder hiện tại ---
    private function getFolderPath($folderId)
    {
        $segments = [];
        $folder = $this->file->query()->find($folderId);

        while ($folder) {
            $segments[] = Str::slug($folder->name); // slug để tạo folder vật lý
            $folder = $folder->parent_id ? $this->file->query()->find($folder->parent_id) : null;
        }

        return implode('/', array_reverse($segments));
    }

    public function buildFullPath(?File $parent, string $slug): string
    {
        if (!$parent) {
            return 'uploads/' . $slug;
        }

        // Nếu parent đã có path thì chỉ cần nối
        if ($parent->path) {
            return $parent->path . '/' . $slug;
        }

        // Nếu parent chưa có path (thư mục cũ), thì build lại từ cây cha
        $segments = [$slug];
        $node = $parent;
        while ($node) {
            $segments[] = Str::slug($node->name);
            $node = $node->parent_id ? File::find($node->parent_id) : null;
        }

        return 'uploads/' . implode('/', array_reverse($segments));
    }

    /**
     * Tránh trùng tên trong cùng parent
     */
    public function getUniqueName(?int $parentId, string $baseName, ?int $exceptId = null): string
    {
        $name = $baseName;
        $i = 1;

        do {
            $query = File::query()->withTrashed()
                ->where('parent_id', $parentId)
                ->where('name', $name);
            if ($exceptId) $query->where('id', '!=', $exceptId);
            $exists = $query->exists();

            if ($exists) {
                $name = $baseName . " ($i)";
                $i++;
            }
        } while ($exists);

        return $name;
    }

    /**
     * Đổi tên vật lý (file hoặc folder)
     */
    public function renamePhysical(File $file, string $newName): string
    {
        $oldPath = $file->path;
        $newSlug = Str::slug($newName);

        if ($file->type === 'file') {
            $ext = pathinfo($oldPath, PATHINFO_EXTENSION);
            $newFileName = $newSlug . '.' . $ext;
            $newPath = dirname($oldPath) . '/' . $newFileName;

            if (Storage::exists($oldPath)) {
                Storage::move($oldPath, $newPath);
            }

            return $newPath;
        } else {
            $newPath = dirname($oldPath) . '/' . $newSlug;

            if (Storage::exists($oldPath)) {
                Storage::move($oldPath, $newPath);
            }

            // Cập nhật toàn bộ path con cháu trong DB
            DB::table('files')
                ->where('path', 'like', $oldPath . '/%')
                ->update([
                    'path' => DB::raw("REPLACE(path, '$oldPath', '$newPath')")
                ]);

            return $newPath;
        }
    }

    /**
     * Xử lý cây đệ quy: soft / force / restore
     */
    public function processTree(File $item, string $action): void
    {

        $descendants = $action === 'restore'
            ? $item->descendants()->onlyTrashed()->get()
            : $item->descendants()->withTrashed()->get();

        foreach ($descendants as $child) {
            $this->processSingle($child, $action);
        }

        $this->processSingle($item, $action);
    }

    public function processTreeForce(File $item): void
    {
        $descendants = $item->descendants()->withTrashed()->get();

        foreach ($descendants as $child) {
            $this->deletePhysical($child);
            $child->forceDelete();
        }

        $this->deletePhysical($item);
        $item->forceDelete();
    }

    private function processSingle(File $item, string $action): void
    {
        switch ($action) {
            case 'soft':
                $item->delete();
                break;
            case 'force':
                $this->deletePhysical($item);
                $item->forceDelete();
                break;
            case 'restore':
                if ($item->trashed()) {
                    $item->restore();
                }
                break;
        }
    }

    /**
     * Thêm file vào zip
     */
    public function addFileToZip(ZipArchive $zip, File $file, string $base = ''): void
    {
        if (Storage::exists($file->path)) {
            $ext = pathinfo($file->path, PATHINFO_EXTENSION);
            $safeName = Str::slug($file->name) . '.' . $ext;
            $zip->addFile(Storage::path($file->path), trim($base . '/' . $safeName, '/'));
        }
    }

    /**
     * Thêm folder + toàn bộ con cháu vào zip (đệ quy)
     */
    public function addFolderToZip(ZipArchive $zip, File $folder): void
    {
        $folderPath = rtrim($folder->path ?? '', '/');
        $baseFolderName = $folderPath !== '' ? basename($folderPath) : Str::slug($folder->name);

        $zip->addEmptyDir($baseFolderName);

        $descendants = $folder->descendants()->get();

        foreach ($descendants as $child) {
            $childPath = rtrim($child->path ?? '', '/');
            $relative = $folderPath !== ''
                ? Str::after($childPath, $folderPath . '/')
                : Str::slug($child->name);

            if ($child->type === 'file') {
                if (Storage::exists($child->path)) {
                    $zip->addFile(Storage::path($child->path), $baseFolderName . '/' . $relative);
                }
            } else {
                if ($relative) {
                    $zip->addEmptyDir($baseFolderName . '/' . $relative);
                }
            }
        }
    }

    /**
     * Xóa vật lý
     */
    public function deletePhysical(File $item): void
    {
        if ($item->type === 'file') {
            Storage::delete($item->path);
        } else {
            Storage::deleteDirectory($item->path);
        }
    }

    public function removeFile($path)
    {
        Storage::disk('public')->delete($path);
    }
}
