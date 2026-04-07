<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RegisterAuthController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|min:3|max:50',
            'last_name'  => 'required|string|min:3|max:50',
            'email'      => 'required|string|email',
            'phone'      => 'required|string|digits:10',
            'password'   => 'required|string|confirmed|min:8',
        ]);

        $fields = [
            'first_name'            => $request->first_name,
            'last_name'             => $request->last_name,
            'email'                 => $request->email,
            'phone'                 => $request->phone,
            'password'              => $request->password,
            'password_confirmation' => $request->password_confirmation,
        ];

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->post($this->getBaseUrl() . '/register', $fields);
        } catch (\Exception $e) {
            return back()->withErrors(['api' => 'Failed to connect to authentication server: ' . $e->getMessage()]);
        }

        if ($response->successful() && $response->json('status') === true) {

            session([
                'user'  => $response['data']['user'],
                'image'  => $response['data']['user']['main_image'],
                'token' => $response['data']['token'],
            ]);
            return redirect('/')->with('success', 'Welcome back!');
        }

        $apiMessage = $response->json('message') ?? 'Invalid email or password';
        return back()->withErrors(['login' => $apiMessage]);
    }
}
