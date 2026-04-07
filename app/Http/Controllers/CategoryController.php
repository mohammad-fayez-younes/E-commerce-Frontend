<?php

namespace App\Http\Controllers;

use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\Pool;

class CategoryController extends Controller
{
    public function allCategories()
    {
        try {
            $responses = Http::retry(2, 200)->timeout(5)->withHeader('Accept', 'application/json')
                ->pool(fn(Pool $pool) => [
                    $pool->as('categories')->get(
                        $this->getBaseUrl() . '/categories',
                        [
                            'cols'  => 'name',
                            'all'   => 1,
                            'count' => 'products',
                            'rels'  => 'mainImage'
                        ]
                    ),
                    $pool->as('reviews')->get(
                        $this->getBaseUrl() . '/reviews',
                        [
                            'cols' => 'name|subject|message',
                            'all' => 1
                        ]
                    ),
                ]);

            foreach (['categories', 'reviews'] as $key) {
                if (
                    ! isset($responses[$key]) ||
                    $responses[$key]->failed() ||
                    ! ($responses[$key]->json()['status'] ?? false)
                ) {
                    throw new \RuntimeException("API failed: {$key}");
                }
            }
            return view('welcome', [
                'categories' => $responses['categories']->json()['data'] ?? [],
                'reviews'    => $responses['reviews']->json()['data'] ?? [],
            ]);
        } catch (\Throwable $e) {
            Log::error('Home API pool failed', [
                'error' => $e->getMessage(),
            ]);

            return view('welcome', [
                'categories' => [],
                'reviews'    => [],
            ])->with('error', __('Something went wrong, please try again.'));
        }
    }
    public function categoriesTable()
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->get($this->getBaseUrl() . '/categories', [
                    'rels'  => 'mainImage',
                    'count' => 'products',
                    'all'   => true,
                ])
                ->throw();

            $apiResponse = $response->json();

            $categories = ($apiResponse['status'] ?? false)
                ? ($apiResponse['data'] ?? [])
                : [];
        } catch (\Throwable $e) {
            Log::error('Categories API fetch failed', [
                'url'   => $this->getBaseUrl() . '/categories',
                'error' => $e->getMessage(),
            ]);

            $categories = [];
            session()->now('error', __('Unable to load categories.'));
        }

        return view('categories.table', compact('categories'));
    }

    public function index(Request $request)
    {
        try {
            $responses = Http::retry(2, 200)->timeout(5)
                ->pool(fn(Pool $pool) => [
                    $pool->as('categories')->get($this->getBaseUrl() . '/categories', ['all' => 1]),
                    $pool->as('products')->get($this->getBaseUrl() . '/products', ['rels' => 'mainImage', 'page' => $request->input('page', 1)]),
                ]);

            foreach (['categories', 'products'] as $key) {
                if (
                    ! isset($responses[$key]) ||
                    $responses[$key]->failed() ||
                    ! ($responses[$key]->json()['status'] ?? false)
                ) {
                    throw new \RuntimeException("API failed: {$key}");
                }
            }

            return view('categories.index', [
                'categories' => $responses['categories']->json()['data'] ?? [],
                'products'    => $responses['products']->json() ?? [],
            ]);
        } catch (\Throwable $e) {
            Log::error('Home API pool failed', [
                'error' => $e->getMessage(),
            ]);

            return view('categories.index', [
                'categories' => [],
                'products' => [],
            ])->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $file = $request->file('imagepath');

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->attach(
                    'imagepath',
                    $file->get(),
                    $file->getClientOriginalName()
                )
                ->post($this->getBaseUrl() . '/categories', [
                    'name'        => $request->name,
                    'description' => $request->description,
                ])->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to add category.'));
            }

            return redirect()->route('categories.table')
                ->with('success', __('category added successfully.'));
        } catch (\Throwable $e) {
            Log::error('category add API failed', ['error' => $e->getMessage(),]);

            return back()->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function show(string $id)
    {
        return redirect()->route('404');
    }

    public function edit(string $id)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->get(
                    $this->getBaseUrl() . "/categories/{$id}",
                    ['rels' => 'mainImage']
                )->throw();

            $categoryResult = $response->json();

            if (! ($categoryResult['status'] ?? false)) {
                return back()->with('error', __('category not found.'));
            }

            $category = $categoryResult['data'] ?? null;

            if (! $category) {
                throw new \Exception('category data is empty');
            }
            return view('categories.edit', compact('category'));
        } catch (\Throwable $e) {
            Log::error('category edit API failed', [
                'category_id' => $id,
                'exception'  => get_class($e),
                'message'    => $e->getMessage(),
            ]);
            return back()->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function update(UpdateCategoryRequest $request, string $id)
    {
        try {
            $http = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'));

            if ($request->hasFile('imagepath')) {
                $file = $request->file('imagepath');

                $http = $http->attach(
                    'imagepath',
                    $file->get(),
                    $file->getClientOriginalName()
                );
            }

            $response = $http->post(
                $this->getBaseUrl() . '/categories/' . $id,
                [
                    '_method'     => 'PUT',
                    'name'        => $request->name,
                    'description' => $request->description,
                ]
            )->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to update category.'));
            }

            return redirect()->route('categories.table')
                ->with('success', __('category updated successfully.'));
        } catch (\Throwable $e) {
            Log::error('category update API failed', ['category_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function destroy(string $id)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->delete($this->getBaseUrl() . '/categories/' . $id)
                ->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to delete category.'));
            }

            return back()->with('success', __('Category deleted successfully.'));
        } catch (\Throwable $e) {
            Log::error('Category delete API failed', ['Category_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', __('Connection error. The server is unreachable.'));
        }
    }
}
