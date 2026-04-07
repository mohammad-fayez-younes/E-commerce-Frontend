<?php

namespace App\Http\Controllers;

use App\Http\Requests\Order\StoreOrderRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function myOrders()
    {
        $orders = [];
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->withToken(session('token'))
                ->get($this->getBaseUrl() . '/orders', [
                    'rels' => 'details',
                    'filters' => [
                        [
                            'field'    => 'user_id',
                            'operator' => '=',
                            'value'    => session('user')['id'],
                        ]
                    ],
                    'all' => 1,
                ])->throw();

            $result = $response->json();

            $orders = ($result['status'] ?? false) ? $result['data'] : [];
        } catch (\Throwable $e) {
            Log::error('Orders API Fetch Error', [
                'message' => $e->getMessage(),
                'url' => $this->getBaseUrl() . '/orders'
            ]);

            session()->now('error', 'Unable to load orders. Please try again later.');
        }

        return view('orders.my-orders', compact('orders'));
    }

    public function index()
    {
        $orders = [];

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->withToken(session('token'))
                ->get($this->getBaseUrl() . '/orders', [
                    'rels' => 'user|details',
                    'all'  => true,
                ])->throw();

            $result = $response->json();
            $orders = ($result['status'] ?? false) ? $result['data'] : [];
        } catch (\Throwable $e) {
            Log::error('Orders API Fetch Error', [
                'message' => $e->getMessage(),
                'url' => $this->getBaseUrl() . '/orders'
            ]);

            session()->now('error', 'Unable to load orders. Please try again later.');
        }

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('carts.checkout', ['user' => session('user')]);
    }

    public function store(StoreOrderRequest $request)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->post($this->getBaseUrl() . '/orders', [
                    'name' => $request->name,
                    'email' => $request->email,
                    'address' => $request->address,
                    'phone' => $request->phone,
                    'note' => $request->note,
                    'user_id' => session('user.id'),
                    'products' => $request->products,
                ])->throw();

            $result = $response->json();
            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to add order.'));
            }

            return redirect()->route('welcome')
                ->with('success', __('Order added successfully.'));
        } catch (\Throwable $e) {
            Log::error('Order add API failed', ['error' => $e->getMessage(),]);

            return back()->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function show(string $id)
    {
        return redirect()->route('404');
    }

    public function edit(string $id)
    {
        return redirect()->route('404');
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => 'required|string',
        ]);

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->withToken(session('token'))
                ->patch($this->getBaseUrl() . '/orders/' . $id, [
                    'status' => $validated['status'],
                ])
                ->throw();

            $result = $response->json();

            if (!($result['status'] ?? false)) {
                return back()->with('error', __('Failed to update order status.'));
            }

            return back()->with('success', __('Order status updated successfully.'));
        } catch (\Throwable $e) {
            Log::error('Order status update API failed', [
                'order_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return back()->with('error', __('Connection error. The server is unreachable.'));
        }
    }


    public function destroy(string $id)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->delete($this->getBaseUrl() . '/orders/' . $id)
                ->throw();

            $result = $response->json();
            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to delete order.'));
            }

            return back()->with('success', __('Order deleted successfully.'));
        } catch (\Throwable $e) {
            Log::error('Orders delete API failed', ['orders_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', __('Connection error. The server is unreachable.'));
        }
    }
}
