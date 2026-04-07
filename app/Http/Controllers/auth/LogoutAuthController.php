<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;

class LogoutAuthController extends Controller
{
    public function __invoke()
    {
        if (!session()->has('token')) {
            session()->forget(['token', 'user', 'image']);
            return redirect()->route('login');
        }

        $response = Http::retry(2, 200)
            ->timeout(5)->withToken(session('token'))->post($this->getBaseUrl() . '/logout');

        if (!$response->successful()) {
            return back()->withErrors([
                'logout' => 'An error occurred that was not effective'
            ]);
        }

        session()->forget(['token', 'user', 'image']);

        return redirect('/')->with('success', 'Logged out successfully');
    }
}
