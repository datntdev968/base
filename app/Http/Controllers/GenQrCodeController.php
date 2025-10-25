<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GenQrCodeController extends Controller
{
    public function generateQRCode()
    {
        $code = 'SP' . str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(300)->generate('https://dienmaysgo.com/cach-su-dung-may-phat-dien-chay-dau-tiet-kiem/');
        // <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(400)->generate('Hello')) !!}" alt="">

        return "<img src='data:image/png;base64," . base64_encode($qrCode)  . "' />";
    }
}
