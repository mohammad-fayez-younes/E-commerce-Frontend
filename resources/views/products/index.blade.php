@extends('layouts.master')
@section('title', 'Products')
@section('content')
    <div class="product-section mt-100 mb-100">
        <div class="container">
            <div class="row">
                @foreach ($products['data'] as $item)
                    <div class="col-lg-4 col-md-6 offset-md-3 offset-lg-0 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                @if ($item['main_image'] != null)
                                    <a href="{{ route('products.show', $item['id']) }}">
                                        <img src="{{ $item['main_image']['full_path'] }}" alt="{{ $item['name'] }}"
                                            style="max-height: 250px; min-height: 250px; object-fit: cover;">
                                    </a>
                                @endif
                            </div>
                            <h3>{{ $item['name'] }}</h3>
                            <p class="product-price"><span>{{ $item['quantity'] }}</span> {{ $item['price'] }}$ </p>
                            @if ($item['quantity'] > 0)
                                <a href="javascript:void(0)"
                                    onclick='addCart( {{ $item['id'] }}, @json($item['main_image']['full_path'] ?? ''), @json($item['name']), {{ $item['price'] }}, 1)'
                                    class="cart-btn">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="pagination-wrap">
                        <form id="paginationForm" action="{{ route('products.index') }}" method="get">
                            @if (!empty($category_id))
                                <input type="hidden" name="category_id" value="{{ $category_id }}">
                            @endif
                            <input type="hidden" name="page" id="pageInput">
                        </form>
                        <ul>
                            @foreach ($products['links'] as $item)
                                <li>
                                    <a href=""
                                        onclick="event.preventDefault(); document.getElementById('pageInput').value='{{ $item['page'] ?? 1 }}'; document.getElementById('paginationForm').submit();"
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
