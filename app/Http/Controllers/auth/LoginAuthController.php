<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LoginAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials  = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string|min:8'
        ]);

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withHeader('Accept', 'application/json')
                ->post($this->getBaseUrl() . '/login', $credentials);
        } catch (\Exception $e) {
            return back()->withErrors('API connection failed');
        }

        if ($response->successful() && $response->json('status') === true) {
            $data = $response->json('data');

            session([
                'user'  => $data['user'],
                'image'  => $data['user']['main_image'],
                'token' => $data['token'],
            ]);

            return redirect('/')->with('success', 'Welcome back!');
        }
        $errors = $response->json('errors') ?? $response->json('message') ?? 'Something went wrong';

        return back()->withErrors($errors);
    }
}
