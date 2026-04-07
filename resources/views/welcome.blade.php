@extends('layouts.master')
@section('title', config('app.name', 'Laravel'))
@section('content')
    <!-- product section -->
    <div class="product-section mt-100 mb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Our</span> Categories</h3>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet
                            beatae optio.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                @if (!empty($categories))
                    @foreach ($categories as $item)
                        <div class="col-lg-4 col-md-6 text-center">
                            <div class="single-product-item">
                                <div class="product-image">
                                    <a href="#"
                                        onclick="event.preventDefault(); document.getElementById('form-{{ $item['id'] }}').submit();">
                                        <img src="{{ $item['main_image']['full_path'] }}"
                                            alt="{{ $item['name'] ?? 'Product' }}"
                                            style="max-height: 250px; min-height: 250px; object-fit: cover;">
                                    </a>
                                </div>
                                <h3>{{ $item['name'] }}</h3>
                                <p class="product-price"><span>Count Products</span> {{ $item['products_count'] }} </p>
                                <form id="form-{{ $item['id'] }}" action="{{ route('products.index') }}" method="get">
                                    <input type="hidden" name="category_id" value="{{ $item['id'] }}">
                                </form>
                                <a href="#" class="cart-btn"
                                    onclick="event.preventDefault(); document.getElementById('form-{{ $item['id'] }}').submit();">
                                    <i class="fas fa-list"></i> View Products
                                </a>

                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col">
                        <div class="alert alert-danger" role="alert">
                            An error occurred on the server.
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <!-- end product section -->
    
    <!-- testimonail-section -->
    <div class="testimonail-section mt-100 mb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 offset-lg-1 text-center">
                    <div class="testimonial-sliders">
                        @foreach ($reviews as $item)
                            <div class="single-testimonial-slider">
                                <div class="client-avater">
                                    <img src="assets/img/avaters/avatar3.png" alt="">
                                </div>
                                <div class="client-meta">
                                    <h3>{{ $item['name'] }}<span>{{ $item['subject'] }}</span></h3>
                                    <p class="testimonial-body">
                                        {{ $item['message'] }}
                                    </p>
                                    <div class="last-icon">
                                        <i class="fas fa-quote-right"></i>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- end testimonail-section -->
@endsection
