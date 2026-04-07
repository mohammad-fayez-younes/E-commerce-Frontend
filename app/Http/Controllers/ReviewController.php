<?php

namespace App\Http\Controllers;

use App\Http\Requests\Review\StoreReviewRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = [];

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->get($this->getBaseUrl() . '/reviews', [
                    'all'  => true,
                ])->throw();

            $result = $response->json();
            $reviews = ($result['status'] ?? false) ? $result['data'] : [];
        } catch (\Throwable $e) {
            Log::error('Reviews API Fetch Error', [
                'message' => $e->getMessage(),
                'url' => $this->getBaseUrl() . '/reviews'
            ]);

            session()->now('error', 'Unable to load reviews. Please try again later.');
        }

        return view('reviews.index', compact('reviews'));
    }

    public function create()
    {
        return view('reviews.create', ['user' => session('user')]);
    }

    public function store(StoreReviewRequest $request)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->post($this->getBaseUrl() . '/reviews', $request->validated())->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to add review. Please try again later.'));
            }

            return redirect()->route('welcome')->with('success', __('Your review has been submitted successfully. Thank you for your feedback!'));
        } catch (\Throwable $e) {
            Log::error('Review add API failed', ['payload' => $request->validated(), 'error' => $e->getMessage(),]);

            return redirect()->route('welcome')->with('error', __('Something went wrong, please try again.'));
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
        return redirect()->route('404');
    }

    public function destroy(string $id)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->delete($this->getBaseUrl() . '/reviews/' . $id)
                ->throw();

            $result = $response->json();
            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to delete review.'));
            }

            return back()->with('success', __('Reviews deleted successfully.'));
        } catch (\Throwable $e) {
            Log::error('Reviews delete API failed', ['reviews_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', __('Connection error. The server is unreachable.'));
        }
    }
}
