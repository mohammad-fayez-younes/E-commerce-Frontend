<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;

class GoogleAuthController extends Controller
{
    // الحصول على كائن المستخدم من Socialite
    //$googleUser = Socialite::driver('google')->stateless()->user();
    // 1. الحصول على التوكن (Access Token)
    //$accessToken = $googleUser->token;
    // 2. الحصول على التوكن الخاص بتجديد الصلاحية (Refresh Token - إن وجد)
    //$refreshToken = $googleUser->refreshToken;
    // 3. الحصول على مدة صلاحية التوكن (Expires In)
    //$expiresIn = $googleUser->expiresIn;
    //    'id'      => $googleUser->getId(),       // ID المستخدم الفريد في جوجل
    //    'name'    => $googleUser->getName(),     // الاسم الكامل
    //    'email'   => $googleUser->getEmail(),    // البريد الإلكتروني
    //    'avatar'  => $googleUser->getAvatar(),   // رابط الصورة الشخصية
    //    'raw'     => $googleUser->getRaw(),      // كافة البيانات الخام القادمة من جوجل (JSON)
    public function redirect()
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();

            $response = Http::post(
                $this->getBaseUrl() . '/auth/google',
                ['access_token' => $googleUser->token]
            );
            // dd($response->json());
            if (!$response->successful()) {
                return redirect('/login')->withErrors('Google login failed');
            }

            session([
                'user'  => $response['data']['user'],
                'image'  => $response['data']['user']['main_image'],
                'token' => $response['data']['token'],
            ]);

            return redirect('/');
        } catch (\Throwable $e) {
            return redirect('/login')->withErrors('Authentication error');
        }
    }
}
