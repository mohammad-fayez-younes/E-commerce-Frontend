@extends('layouts.master')
@section('title', 'Single Product')
@section('content')
    <!-- single product -->
    <div class="single-product mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-md-5">
                    <div class="single-product-img">
                        <img src="{{ $product['main_image']['full_path'] }}" alt="{{ $product['name'] }}"
                            style="width: 100%; height: 450px; max-width: none; border-radius: 50px 100px; border:black 5px">
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="single-product-content">
                        <h3>{{ $product['name'] }}</h3>
                        <p class="single-product-pricing"><span>Per Kg</span> ${{ $product['price'] }}</p>
                        <p>{{ $product['description'] }}</p>
                        <div class="single-product-form">
                            <input type="number" id="qty_{{ $product['id'] }}" value="1" min="1">
                            <br>
                            <a href="javascript:void(0)"
                                onclick='addToCartWithQty( {{ $product['id'] }}, @json($product['main_image']['full_path'] ?? ''), @json($product['name']), {{ $product['price'] }}, 1)'
                                class="cart-btn">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </a>
                            <p><strong>Categories: </strong>{{ $product['category']['name'] }}</p>
                        </div>
                        <h4>Share:</h4>
                        <ul class="product-share">
                            <li><a href=""><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href=""><i class="fab fa-twitter"></i></a></li>
                            <li><a href=""><i class="fab fa-google-plus-g"></i></a></li>
                            <li><a href=""><i class="fab fa-linkedin"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end single product -->

    <!-- more products -->
    <div class="more-products mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Related</span> Products</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                            beatae optio.</p>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($relatedProducts as $item)
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="{{ route('products.show', $item['id']) }}"><img
                                        src="{{ $item['main_image']['full_path'] }}" alt="{{ $item['name'] }}"
                                        style="max-height: 250px; min-height:250px;"></a>
                            </div>
                            <h3>{{ $item['name'] }}</h3>
                            <p class="product-price"><span>Per Kg</span> {{ $item['price'] }}$ </p>
                            <a href="javascript:void(0)"
                                onclick='addCart( {{ $item['id'] }}, @json($item['main_image']['full_path'] ?? ''), @json($item['name']), {{ $item['price'] }}, 1)'
                                class="cart-btn">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <!-- end more products -->
@endsection
