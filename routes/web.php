<?php

use App\Events\NewMessage;
use App\Http\Controllers\FileManagementController;
use App\Http\Controllers\GeminiController;
use App\Http\Controllers\GenQrCodeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderScannerController;
use App\Imports\UsersImport;
use App\Livewire\FormData;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\OtpController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/otp', [OtpController::class, 'index']);
Route::post('/send-otp', [OtpController::class, 'sendOtp'])->name('send.otp');
Route::post('/verify-otp', [OtpController::class, 'verifyOtp'])->name('verify.otp');


Route::view('form', 'form');

Route::get('public', function () {
    return view('public');
});

Route::get('vietqr', function () {
    $bank = '970422'; // Mã ngân hàng (VD: Agribank)
    $account = '123456789'; // Số tài khoản nhận tiền
    $amount = 50000; // Số tiền cần thanh toán (tùy chọn)
    $content = 'THANHTOAN123'; // Nội dung chuyển khoản

    $qrUrl = "https://img.vietqr.io/image/{$bank}-{$account}-compact.png?amount={$amount}&addInfo={$content}";

    return view('vietqr', compact('qrUrl'));
});

// Route::get('/', function () {
//     return view('master');
// });

Route::view('orders/scan', 'orders.ajax-lookup')->name('orders.scan');
Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
Route::get('/orders/lookup', [OrderController::class, 'lookupForm'])->name('orders.lookupForm');
Route::post('/orders/lookup', [OrderController::class, 'lookup'])->name('orders.lookup');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::post('/orders/ajax-lookup', [OrderController::class, 'ajaxLookup'])->name('orders.ajaxLookup');
Route::get('/download/barcode', [OrderController::class, 'downloadBarcode'])->name('download.barcode');


Route::get('/scan', function () {
    return view('scan_order');
});

Route::get('/barcode-scanner', [OrderScannerController::class, 'index']);
Route::post('/fetch-order', [OrderScannerController::class, 'fetchOrder'])->name('fetch.order');



route::get('/', FormData::class);

route::get('gen-qr-code', [GenQrCodeController::class, 'generateQRCode']);

route::get('ck-editor', function () {
    return view('ck-editor');
})->name('ck-editor');

route::post('ck-editor', function (Request $request) {
    dd($request->all());
});

route::get('tinymcee', function () {
    return view('tinymce');
})->name('tinymcee');
route::post('tinymcee', function (Request $request) {
    dd($request->all());
});

Route::post('/upload-image', function (Request $request) {
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');

        // Kiểm tra nếu file hợp lệ
        if ($file->isValid()) {
            // Tạo tên file mới (có thể thay đổi theo nhu cầu)
            $fileName = time() . '-' . $file->getClientOriginalName();

            // Lưu file vào storage/public hoặc nơi bạn muốn
            $path = $file->storeAs('public/uploads', $fileName);

            // Trả về phản hồi với đường dẫn của file đã tải lên
            return response()->json([
                'file_name' => $fileName,
                'file_path' => Storage::url($path)
            ]);
        } else {
            return response()->json(['error' => 'File is not valid.'], 400);
        }
    }

    return response()->json(['error' => 'No file uploaded.'], 400);
})->name('upload.image');

Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
});

Route::post('upload', function (Request $request) {
    if ($request->hasFile('upload')) {
        $image = $request->file('upload');
        $filename = time() . uniqid() . '.' . $image->getClientOriginalExtension();
        Storage::disk('public')->put('images' . '/' . $filename, file_get_contents($image->getPathName()));
        $path = 'images' . '/' . $filename;
        $url = Storage::url($path);
        $CKEditorFuncNum = $request->input('CKEditorFuncNum');
        $msg = 'Image uploaded successfully';

        return "<script>window.parent.CKEDITOR.tools.callFunction($CKEditorFuncNum, '$url', '$msg');</script>";
    }
})->name('ckeditor.upload');



route::get('filemanager-browse', function () {

    $paths = glob(public_path('storage/images/*'));

    $fileName = [];

    foreach ($paths as $path) {
        $fileName[] = basename($path);
    }
    return view('browser-server', compact('fileName'));
})->name('filemanager.browse');



Route::resource('users', UserController::class);

route::get('send-message', function () {
    return view('real-time');
});

route::post('send-message', function (Request $request) {
    $message = $request->input('message');

    // Phát sự kiện
    broadcast(new NewMessage($message))->toOthers();

    return response()->json(['message' => 'Message sent']);
});


Route::get('/export-users', function () {
    return Excel::download(new App\Exports\ProductExport, 'products.xlsx');
})->name('export');

Route::post('/import-users', function (Request $request) {
    Excel::import(new UsersImport, $request->file('file'));
    return back()->with('success', 'Users imported successfully.');
})->name('import');



Route::get('/payment/create', [PaymentController::class, 'createPaymentRequest'])->name('payment.create');
// Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route::get('/ai/generate-text', function () {
//     return view('ai_form');
// });
// Route::post('/ai/generate-text', function (Request $request) {
//     // Gửi yêu cầu đến API của OpenAI với mô hình GPT-3.5 hoặc GPT-4
//     $response = Http::withHeaders([
//         'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
//     ])->post('https://api.openai.com/v1/chat/completions', [
//         'model' => 'tts-1',  // Hoặc 'gpt-4' nếu bạn muốn sử dụng GPT-4
//         'messages' => [
//             ['role' => 'system', 'content' => 'You are a helpful assistant.'],
//             ['role' => 'user', 'content' => $request->input('prompt')],
//         ],
//         'max_tokens' => 100,
//     ]);

//     // Trả về kết quả trả về từ OpenAI
//     return response()->json($response->json());
// });

Route::get('/gemini', [GeminiController::class, 'index'])->name('gemini.index');
Route::post('/gemini/ask', [GeminiController::class, 'askGemini'])->name('gemini.ask');



Route::controller(FileManagementController::class)->group(function () {
    Route::get('file-management/{id?}',  'index');
    Route::post('upload-from-local',  'uploadFromLocal');
    Route::post('upload-from-url',  'downloadFromUrls');
    Route::post('add-new-folder',  'addNewFolder');
    Route::post('handle-rename',  'handleRename');
    Route::post('handle-donwload',  'handleDonwload');
    Route::post('handle-alt-text',  'handleAltText');
    Route::post('handle-move-or-restore',  'handleMoveOrRestore');
    Route::post('empty-trash',  'emptyTrash');
});
