<?php

namespace App\Http\Controllers;

use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function productsTable()
    {
        $products = [];

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)
                ->get($this->getBaseUrl() . '/products', [
                    'rels' => 'category|mainImage',
                    'all'  => true,
                ])->throw();

            $result = $response->json();

            $products = ($result['status'] ?? false) ? $result['data'] : [];
        } catch (\Throwable $e) {
            Log::error('Products API Fetch Error', [
                'message' => $e->getMessage(),
                'url' => $this->getBaseUrl() . '/products'
            ]);

            session()->now('error', 'Unable to load products. Please try again later.');
        }

        return view('products.table', compact('products'));
    }

    public function index(Request $request)
    {
        $category_id = $request->input('category_id');
        $products = [];

        $params = [
            'rels' => 'mainImage',
            'cols' => 'name|quantity|price',
            'page' => $request->input('page', 1),
        ];

        if ($category_id) {
            $params['filters'] = [
                [
                    'field'    => 'category_id',
                    'operator' => '=',
                    'value'    => $category_id,
                ],
            ];
        }

        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->get($this->getBaseUrl() . '/products', $params)->throw();

            $result = $response->json();

            $products = ($result['status'] ?? false) ? ($result ?? []) : [];
        } catch (\Throwable $e) {
            Log::error('Products index API failed', [
                'error' => $e->getMessage(),
            ]);

            session()->flash('error', __('Something went wrong, please try again.'));
        }

        return view('products.index', compact('products', 'category_id'));
    }

    public function create()
    {
        $categories = [];
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->get(
                    $this->getBaseUrl() . '/categories',
                    [
                        'cols' => 'name',
                        'all' => 1
                    ]
                )->throw();

            $result = $response->json();

            $categories = ($result['status'] ?? false) ? ($result['data'] ?? []) : [];
        } catch (\Throwable $e) {
            dd($e->getMessage());
            Log::error('Categories API failed while creating product', [
                'error' => $e->getMessage(),
            ]);

            session()->flash('error', __('Something went wrong, please try again.'));
        }

        return view('products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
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
                ->post($this->getBaseUrl() . '/products', [
                    'name'        => $request->name,
                    'quantity'    => $request->quantity,
                    'price'       => $request->price,
                    'description' => $request->description,
                    'category_id' => $request->category_id,
                ])->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to add product.'));
            }

            return redirect()->route('products.table')
                ->with('success', __('Product added successfully.'));
        } catch (\Throwable $e) {
            Log::error('Product add API failed', ['error' => $e->getMessage(),]);

            return back()->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function show(string $id)
    {
        try {
            $productResponse = Http::retry(2, 200)
                ->timeout(5)->get(
                    $this->getBaseUrl() . '/products/' . $id,
                    [
                        'rels'  => 'mainImage|category',
                    ]
                )->throw();

            $productResult = $productResponse->json();

            if (! ($productResult['status'] ?? false)) {
                return back()->with('error', __('Product not found.'));
            }

            $product = $productResult['data'];

            $relatedResponse = Http::retry(2, 200)
                ->timeout(5)->get(
                    $this->getBaseUrl() . '/products',
                    [
                        'rels' => 'mainImage',
                        'all'  => 1,
                        'filters' => [
                            [
                                'field'    => 'category_id',
                                'operator' => '=',
                                'value'    => $product['category_id'],
                            ],
                            [
                                'field'    => 'id',
                                'operator' => '!=',
                                'value'    => $product['id'],
                            ],
                        ],
                    ]
                )->throw();

            $relatedResult = $relatedResponse->json();

            $relatedProducts = ($relatedResult['status'] ?? false)
                ? ($relatedResult['data'] ?? [])
                : [];

            return view('products.show', compact('product', 'relatedProducts'));
        } catch (\Throwable $e) {
            Log::error('Product show API failed', [
                'product_id' => $id,
                'error'      => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                __('Something went wrong, please try again.')
            );
        }
    }
    public function edit(string $id)
    {
        try {
            $productResponse = Http::retry(2, 200)
                ->timeout(5)->get(
                    $this->getBaseUrl() . "/products/{$id}",
                    ['rels' => 'mainImage']
                )->throw();

            $productResult = $productResponse->json();

            if (! ($productResult['status'] ?? false)) {
                return back()->with('error', __('Product not found.'));
            }

            $product = $productResult['data'] ?? null;

            if (! $product) {
                throw new \Exception('Product data is empty');
            }

            $categoriesResponse = Http::retry(2, 200)
                ->timeout(5)
                ->get(
                    $this->getBaseUrl() . '/categories',
                    ['all' => true]
                )->throw();

            $categoriesResult = $categoriesResponse->json();

            if (! ($categoriesResult['status'] ?? false)) {
                throw new \Exception('Failed to load categories');
            }

            $categories = $categoriesResult['data'] ?? [];

            return view('products.edit', compact('product', 'categories'));
        } catch (\Throwable $e) {
            Log::error('Product edit API failed', [
                'product_id' => $id,
                'exception'  => get_class($e),
                'message'    => $e->getMessage(),
            ]);
            return back()->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function update(UpdateProductRequest $request, string $id)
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
                $this->getBaseUrl() . '/products/' . $id,
                [
                    '_method'     => 'PUT',
                    'name'        => $request->name,
                    'quantity'    => $request->quantity,
                    'price'       => $request->price,
                    'description' => $request->description,
                    'category_id' => $request->category_id,
                ]
            )->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to update product.'));
            }

            return redirect()->route('products.table')
                ->with('success', __('Product updated successfully.'));
        } catch (\Throwable $e) {
            Log::error('Product update API failed', ['product_id' => $id, 'error' => $e->getMessage(),]);

            return back()->with('error', __('Something went wrong, please try again.'));
        }
    }

    public function destroy(string $id)
    {
        try {
            $response = Http::retry(2, 200)
                ->timeout(5)->withToken(session('token'))
                ->delete($this->getBaseUrl() . '/products/' . $id)
                ->throw();

            $result = $response->json();

            if (! ($result['status'] ?? false)) {
                return back()->with('error', __('Failed to delete product.'));
            }

            return back()->with('success', __('Product deleted successfully.'));
        } catch (\Throwable $e) {
            Log::error('Product delete API failed', ['product_id' => $id, 'error' => $e->getMessage()]);

            return back()->with('error', __('Connection error. The server is unreachable.'));
        }
    }
}
