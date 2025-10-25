<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Services\FileManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use ZipArchive;
use Illuminate\Support\Facades\Http;

class FileManagementController extends Controller
{

    public function __construct(public FileManagementService $fileManagementService) {}

    public function index(Request $request, $id = null)
    {
        if ($request->ajax()) {
            $files = $this->fileManagementService->index($request, $id);

            return response()->json([
                'files' => $files
            ]);
        }

        return view('file-management');
    }

    public function uploadFromLocal(Request $request)
    {
        $credentials = $request->validate([
            'files'     => 'required|array|max:20|min:1',
            'files.*'   => 'required|file|mimes:jpg,jpeg,png,webp|max:2048',
            'parent_id' => 'nullable|exists:files,id'
        ]);

        $uploadedFiles = $this->fileManagementService->uploadFiles($credentials);

        DB::beginTransaction();
        try {
            foreach ($uploadedFiles as $uploadedFile) {
                File::create($uploadedFile);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            foreach ($uploadedFiles as $uploadedFile) {
                $this->fileManagementService->removeFile($uploadedFile['path']);
            }
            throw $e;
        }

        return response()->json([
            'message' => 'Upload thành công',
        ], Response::HTTP_CREATED);
    }

    public function downloadFromUrls(Request $request)
    {
        $request->validate([
            'urls' => ['required', 'array', 'max:10'],
            'urls.*' => ['required', 'url'],
            'parent_id' => ['nullable', 'integer', 'exists:files,id']
        ]);

        $urls = $request->input('urls', []);
        $saved = [];
        $errors = [];

        foreach ($urls as $url) {
            try {
                // HEAD để kiểm tra metadata
                $head = Http::head($url);
                if ($head->failed()) {
                    throw new \Exception('Không thể truy cập URL');
                }

                $contentType = $head->header('Content-Type');
                $contentLength = $head->header('Content-Length');

                if (!str_starts_with($contentType, 'image/')) {
                    throw new \Exception('Không phải là ảnh');
                }

                if ($contentLength && $contentLength > 2 * 1024 * 1024) {
                    throw new \Exception('Kích thước ảnh vượt quá 2MB');
                }

                // Lấy tên và đuôi file gốc từ URL
                $pathInfo = pathinfo(parse_url($url, PHP_URL_PATH));
                $name = $pathInfo['filename'] ?? 'image';
                $extension = strtolower($pathInfo['extension'] ?? '');

                if (!$extension) {
                    // fallback nếu URL không có đuôi
                    $extension = match ($contentType) {
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp',
                        'image/gif'  => 'gif',
                        default => 'jpg',
                    };
                }

                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
                    throw new \Exception('Định dạng không hỗ trợ');
                }

                // Tạo tên file duy nhất, tránh trùng
                $originalFilename = $name . '.' . $extension;
                $filename = $originalFilename;
                $i = 1;
                while (Storage::exists('uploads/' . $filename)) {
                    $filename = $name . "($i)." . $extension;
                    $i++;
                }

                $path = 'uploads/' . $filename;

                // Tải ảnh về
                $response = Http::get($url);
                if ($response->failed()) {
                    throw new \Exception('Không thể tải ảnh');
                }

                $content = $response->body();
                if (strlen($content) > 2 * 1024 * 1024) {
                    throw new \Exception('Kích thước ảnh sau tải vượt quá 2MB');
                }

                // Lưu binary vào storage
                Storage::put($path, $content);

                $saved[] = [
                    'original_url' => $url,
                    'stored_path' => $path,
                    'name' => $name,
                    'filename' => $filename,
                    'extension' => $extension,
                ];
            } catch (\Throwable $e) {
                $errors[] = [
                    'url' => $url,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return response()->json([
            'status' => empty($errors),
            'saved' => $saved,
            'errors' => $errors,
        ]);
    }

    public function addNewFolder(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required|max:255',
            'parent_id' => 'nullable|exists:files,id'
        ]);

        $parentId = $credentials['parent_id'] ?? null;
        $baseName = trim($credentials['name']);
        $name = $baseName;

        $parent = $parentId ? File::find($parentId) : null;

        // ⚡ Tránh trùng tên trong cùng parent
        $i = 1;
        while (File::query()->withTrashed()->where('parent_id', $parentId)->where('name', $name)->exists()) {
            $name = $baseName . " ($i)";
            $i++;
        }

        // ⚡ Tạo slug và path đầy đủ
        $slug = Str::slug($name);
        $path = $this->fileManagementService->buildFullPath($parent, $slug);

        // ⚡ Tạo thư mục vật lý
        if (!Storage::exists($path)) {
            Storage::makeDirectory($path);
        }

        // ⚡ Lưu DB
        $folder = File::create([
            'name' => $name,
            'type' => 'folder',
            'parent_id' => $parentId,
            'path' => $path,
        ]);

        return response()->json([
            'message' => 'Tạo folder thành công',
            'folder' => $folder
        ], Response::HTTP_CREATED);
    }

    public function handleRename(Request $request)
    {
        $items = $request->input('items', []);

        DB::beginTransaction();

        try {
            foreach ($items as $id => $data) {
                $file = File::find($id);
                if (!$file) continue;

                $newName = trim($data['name'] ?? '');
                if (!$newName) continue;

                // Tránh trùng tên
                $newName = $this->fileManagementService->getUniqueName($file->parent_id, $newName, $file->id);

                // Nếu đổi cả file vật lý → cập nhật path
                if (!empty($data['rename_physical_file']) && $data['rename_physical_file'] === 'on') {
                    $newPath = $this->fileManagementService->renamePhysical($file, $newName);
                    $file->path = $newPath; // <── Gán vào path
                }

                // Gán tên mới
                $file->name = $newName;
                $file->save();
            }

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Rename thành công!']);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function handleDonwload(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['message' => 'Không có mục nào được chọn.'], 400);
        }

        $items = File::query()->withTrashed()->whereIn('id', $ids)->get();
        if ($items->isEmpty()) {
            return response()->json(['message' => 'Không tìm thấy mục nào.'], 404);
        }

        // Nếu chỉ có 1 file → tải thẳng
        if ($items->count() === 1 && $items[0]->type === 'file') {
            $file = $items[0];
            if (!Storage::exists($file->path)) {
                return response()->json(['message' => 'File không tồn tại.'], 404);
            }

            return Storage::download($file->path, basename($file->path));
        }

        // Có folder hoặc nhiều file → gom thành zip
        $zipFileName = 'download-' . date('Y-m-d-H-i-s') . '.zip';
        $zipPath = storage_path('app/tmp/' . $zipFileName);

        if (!file_exists(storage_path('app/tmp'))) {
            mkdir(storage_path('app/tmp'), 0777, true);
        }

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($items as $item) {
                if ($item->type === 'file') {
                    $this->fileManagementService->addFileToZip($zip, $item);
                } else {
                    $this->fileManagementService->addFolderToZip($zip, $item);
                }
            }

            $zip->close();
        }

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    public function handleAltText(Request $request)
    {
        $items = $request->items ?? [];

        DB::beginTransaction();
        try {
            foreach ($items as $id => $item) {
                if (!$file = File::query()->find($id)) return response()->json(['message' => 'File không tồn tại.', Response::HTTP_NOT_FOUND]);

                $file->update(['alt_text' => $item['alt_text']]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['message' => 'Có lỗi xảy ra. Vui lòng thử lại sau.', Response::HTTP_INTERNAL_SERVER_ERROR]);
        }

        return response()->json(['message' => 'Lưu thay đổi thành công.', Response::HTTP_OK]);
    }

    public function handleMoveOrRestore(Request $request)
    {
        $ids = $request->input('ids', []);
        $action = $request->input('action', 'soft'); // 'soft', 'force', 'restore'

        if (empty($ids)) {
            return response()->json(['message' => 'No items selected'], 400);
        }

        $items = File::withTrashed()->whereIn('id', $ids)->get();

        DB::beginTransaction();
        try {
            foreach ($items as $item) {
                // Lấy toàn bộ descendants
                $descendants = ($action === 'restore')
                    ? $item->descendants()->withTrashed()->get()
                    : $item->descendants()->get();

                foreach ($descendants as $child) {
                    switch ($action) {
                        case 'soft':
                            $child->delete();
                            break;
                        case 'force':
                            $this->fileManagementService->deletePhysical($child);
                            $child->forceDelete();
                            break;
                        case 'restore':
                            if ($child->trashed()) {
                                $child->restore();
                            }
                            break;
                    }
                }

                switch ($action) {
                    case 'soft':
                        $item->delete();
                        break;
                    case 'force':
                        $this->fileManagementService->deletePhysical($item);
                        $item->forceDelete();
                        break;
                    case 'restore':
                        if ($item->trashed()) {
                            $item->restore();
                        }
                        break;
                }
            }
            DB::commit();
            return response()->json(['message' => 'Success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function emptyTrash()
    {
        // Lấy tất cả các item đang trong thùng rác
        $trashedItems = File::onlyTrashed()->get();

        if ($trashedItems->isEmpty()) {
            return response()->json(['message' => 'Trash is already empty']);
        }

        DB::beginTransaction();
        try {
            foreach ($trashedItems as $item) {
                $this->fileManagementService->processTreeForce($item);
            }

            DB::commit();
            return response()->json(['message' => 'Trash emptied successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
}
