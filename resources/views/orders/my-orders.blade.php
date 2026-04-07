@extends('layouts.master')

@section('title', 'My Orders')

@section('content')
    <div class="cart-section mt-100 mb-100">
        <div class="container">
            <div class="row">
                <div class="accordion" id="ordersAccordion">
                    @if (empty($orders))
                        <div class="alert alert-info text-center">
                            No orders yet
                        </div>
                    @else
                        @php
                            $colors = [
                                'pending' => 'bg-warning',
                                'shipped' => 'bg-info',
                                'completed' => 'bg-success',
                                'canceled' => 'bg-danger',
                            ];
                        @endphp
                        @foreach ($orders as $item)
                            @php
                                $status =
                                    $item['status'] == 'pending'
                                        ? ['canceled']
                                        : ($item['status'] == 'shipped'
                                            ? ['completed']
                                            : []);
                            @endphp
                            <div class="accordion-item mb-3">
                                <h2 class="accordion-header" id="heading{{ $loop->iteration }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#order{{ $loop->iteration }}">
                                        <div class="w-100 d-flex justify-content-between align-items-center">
                                            <span>
                                                <strong>#ORD-{{ $loop->iteration }}</strong>
                                                {{ !empty($item['delivery_date']) ? $item['delivery_date'] : '' }}
                                            </span>
                                            <span class="badge {{ $colors[$item['status']] }}">
                                                {{ $item['status'] }}
                                            </span>
                                        </div>
                                    </button>
                                </h2>

                                <div id="order{{ $loop->iteration }}" class="accordion-collapse collapse"
                                    data-bs-parent="#ordersAccordion">
                                    <div class="accordion-body">

                                        <ul class="list-group mb-3">
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>name</span>
                                                <strong>{{ $item['customer_name'] }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Address</span>
                                                <strong>{{ $item['customer_address'] }}</strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Status</span>
                                                <strong>
                                                    <form action="{{ route('orders.update', $item['id']) }}" method="post">
                                                        @csrf
                                                        @method('PATCH')

                                                        <div class="dropdown">
                                                            <span
                                                                class="badge {{ $colors[$item['status']] }} {{ !empty($status) ? 'dropdown-toggle' : '' }}"
                                                                style="cursor:pointer" data-bs-toggle="dropdown">
                                                                {{ $item['status'] }}
                                                            </span>
                                                            @if (!empty($status))
                                                                <ul class="dropdown-menu">
                                                                    @foreach ($status as $i)
                                                                        <li>
                                                                            <button class="dropdown-item" type="submit"
                                                                                name="status" value="{{ $i }}">
                                                                                {{ $i }}
                                                                            </button>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @endif
                                                        </div>
                                                    </form>
                                                </strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Total</span>
                                                <strong class="fw-bold text-success">{{ $item['total'] }}</strong>
                                            </li>
                                        </ul>

                                        <div class="text-center">
                                            <a href="#" class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#cartModal-{{ $item['id'] }}">
                                                View Details
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @include('orders.show', ['order' => $item])
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
