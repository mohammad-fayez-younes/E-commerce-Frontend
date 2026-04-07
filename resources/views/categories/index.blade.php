@extends('layouts.master')
@section('title', 'Shop')
@section('content')
    <div class="product-section mt-100 mb-100">
        <div class="container">

            <div class="row">
                <div class="col-md-12">
                    <div class="product-filters">
                        <ul>
                            <li class="active" data-filter="*">All</li>
                            @foreach ($categories as $item)
                                <li data-filter="._{{ $item['id'] }}">{{ $item['name'] }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row product-lists">
                @foreach ($products['data'] as $item)
                    <div class="col-lg-4 col-md-6 text-center _{{ $item['category_id'] }}">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="{{ route('products.show', $item['id']) }}">
                                    <img src="{{ $item['main_image']['full_path'] }}" alt="{{ $item['name'] }}"
                                        style="max-height: 250px; min-height: 250px; object-fit: cover;">
                                </a>
                            </div>
                            <h3>{{ $item['name'] }}</h3>
                            <p class="product-price"><span>Price:</span> {{ $item['price'] }}$ </p>
                            <a href="javascript:void(0)"
                                onclick='addCart( {{ $item['id'] }}, @json($item['main_image']['full_path'] ?? ''), @json($item['name']), {{ $item['price'] }}, 1)'
                                class="cart-btn">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </a>
                            <p class="mt-3">
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
                        <form id="paginationForm" action="{{ route('categories.index') }}" method="get">
                            <input type="hidden" name="page" id="pageInput">
                        </form>
                        <ul>
                            @foreach ($products['links'] as $item)
                                <li>
                                    <a onclick="event.preventDefault(); document.getElementById('pageInput').value='{{ $item['page'] ?? 1 }}'; document.getElementById('paginationForm').submit();"
                                        class="{{ $item['active'] ? 'active' : '' }}">{!! $item['label'] !!}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
