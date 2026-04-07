<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SessionHandler;

class CustomersController extends Controller
{
    public function index()
    {
        $customers = [];

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->get($this->getBaseUrl() . '/users', [
                    'all'  => true,
                ])->throw();

            $result = $response->json();

            $customers = ($result['status'] ?? false) ? $result['data'] : [];
        } catch (\Throwable $e) {
            Log::error('Customers API Fetch Error', [
                'message' => $e->getMessage(),
                'url' => $this->getBaseUrl() . '/users'
            ]);

            session()->now('error', 'Unable to load customers. Please try again later.');
        }

        return view('customers.index', compact('customers'));
    }

    public function show(string $id)
    {
        return redirect()->route('404');
    }

    public function edit(string $id)
    {
        return redirect()->route('404');
    }

    public function update(ProfileRequest $request, string $id)
    {
        try {
            $response = Http::retry(2, 200)->timeout(5)->withToken(session('token'))
                ->put($this->getBaseUrl() . '/users/' . session('user')['id'], $request->validated())->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to update customer.'));
            }
            session()->put('user', $result['data']);

            return back()->with('success', __('Customer updated successfully.'));
        } catch (\Throwable $e) {
            Log::error('Customer role update API failed', ['customer_id' => $id, 'error' => $e->getMessage()]);
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateRole(Request $request, string $id)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->patch($this->getBaseUrl() . '/users/' . $id . '/role', [
                    'is_admin' => $request->is_admin
                ])->throw();

            $result = $response->json();
            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to update customer role.'));
            }

            return back()->with('success', __('Customer role updated successfully.'));
        } catch (\Throwable $e) {
            Log::error('Customer role update API failed', ['customer_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', __('Connection error. The server is unreachable.'));
        }
    }

    public function destroy(string $id)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->delete($this->getBaseUrl() . '/users/' . $id)
                ->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to delete customer.'));
            }

            if (session('user')['is_admin'] && session('user')['id'] != $id) {
                return back()->with('success', __('Customer deleted successfully.'));
            }

            session()->forget(['token', 'user', 'image']);

            return redirect()->route('welcome')->with('success', __('Customer deleted successfully.'));
        } catch (\Throwable $e) {
            Log::error('Customer delete API failed', ['customer_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', __('Connection error. The server is unreachable.'));
        }
    }
}
