<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $data = [];

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->get($this->getBaseUrl() . '/dashboard')->throw();

            $result = $response->json();
            $data = ($result['status'] ?? false) ? $result['data'] : [];
        } catch (\Throwable $e) {
            Log::error('Dashboard API Fetch Error', [
                'message' => $e->getMessage(),
                'url' => $this->getBaseUrl() . '/dashboard'
            ]);

            session()->now('error', 'Unable to load dashboard. Please try again later.');
        }

        return view('dashboard', compact('data'));
    }
}
