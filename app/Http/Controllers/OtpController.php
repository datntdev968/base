<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Log;

class OtpController extends Controller
{
    public function index()
    {
        return view('otp');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric',
        ]);

        $otp = rand(100000, 999999);
        $expiresAt = now()->addMinutes(5);

        $user = User::updateOrCreate(
            ['phone' => $request->phone],
            [
                'otp_code' => $otp,
                'otp_expires_at' => $expiresAt,
                'is_verified' => false
            ]
        );

        $this->sendOtpSms($request->phone, $otp);

        return back()->with('success', 'OTP sent to your phone.');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|numeric',
            'otp_code' => 'required|numeric',
        ]);

        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return back()->with('error', 'User not found');
        }

        if ($user->otp_code !== $request->otp_code) {
            return back()->with('error', 'Invalid OTP');
        }

        if (now()->gt($user->otp_expires_at)) {
            return back()->with('error', 'OTP expired');
        }

        $user->update([
            'is_verified' => true,
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        return back()->with('success', 'Phone verified successfully.');
    }

    private function createStringeeJWT()
    {
        $keySid = env('STRINGEE_API_KEY');
        $keySecret = env('STRINGEE_API_SECRET');
        $payload = [
            "jti" => uniqid(),
            "iss" => $keySid,
            "exp" => time() + 3600,
            "rest_api" => true, // THÊM DÒNG NÀY
        ];

        return JWT::encode($payload, $keySecret, 'HS256');
    }

    private function sendOtpSms($phone, $otp)
    {
        $token = $this->createStringeeJWT();

        logger($token);

        $response = Http::withHeaders([
            'X-STRINGEE-AUTH' => $token,
        ])->post('https://api.stringee.com/v1/sms', [
            'from' => env('STRINGEE_SMS_FROM'),
            'to' => $phone,
            'text' => "Your OTP code is: {$otp}",
        ]);

        Log::info('Stringee response', ['response' => $response->body()]);

        if ($response->failed()) {
            Log::error('Send OTP SMS failed', ['response' => $response->body()]);
        }
    }
}
