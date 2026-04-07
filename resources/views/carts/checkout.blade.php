@extends('layouts.master')
@section('title', 'Check Out')
@section('content')
    <div class="checkout-section mt-100 mb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="checkout-accordion-wrap">
                        <div class="accordion" id="accordionExample">
                            <div class="card single-accordion">
                                <div class="card-header" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn btn-link" type="button" data-toggle="collapse"
                                            data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            Billing Address
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordionExample">
                                    <div class="card-body">
                                        <div class="billing-address-form">
                                            <form id="order_form" name="order_form" action="{{ route('orders.store') }}"
                                                method="POST">
                                                @csrf
                                                <p><input required min="3" max="50" type="text"
                                                        placeholder="Name" name="name"
                                                        value="{{ old('name', session('user.name')) }}">
                                                    @error('name')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </p>
                                                <p><input required min="10" max="50" type="email"
                                                        placeholder="Email" name="email"
                                                        value="{{ old('email', session('user.email')) }}">
                                                    @error('email')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </p>
                                                <p><input required min="10" max="255" type="text"
                                                        placeholder="Address" name="address" value="{{ old('address') }}">
                                                    @error('address')
                                                        <small class="text-danger">{{ $message }}</small>
                                                    @enderror
                                                </p>
                                                <p><input required min="10" max="10" type="text"
                                                        placeholder="Phone" name="phone"
                                                        value="{{ old('phone', session('user.phone')) }}"></p>
                                                @error('phone')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                                <p>
                                                    <textarea required min="10" max="1000" name="note" id="note" cols="30" rows="10"
                                                        placeholder="Say Something">{{ old('note') }}</textarea>
                                                </p>
                                                <p>
                                                    <input type="hidden" name="products" id="products">
                                                </p>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="order-details-wrap">
                        <table class="order-details">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody id="order-details-body">
                            </tbody>
                            <tbody class="checkout-details">
                                <tr>
                                    <td>Subtotal</td>
                                    <td id="subtotal-checkout">$0</td>
                                </tr>
                                <tr>
                                    <td>Shipping</td>
                                    <td id="shipping-checkout">$10</td>
                                </tr>
                                <tr>
                                    <td>Total</td>
                                    <td id="total-checkout">$545</td>
                                </tr>
                            </tbody>
                        </table>
                        <a class="boxed-btn"
                            onclick="event.preventDefault(); document.getElementById('order_form').submit();">
                            Place Order
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
