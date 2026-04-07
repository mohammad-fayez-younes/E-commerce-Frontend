@extends('layouts.app')

@section('title', 'Orders Table')

@section('content')
    <div class="container-fluid mt-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0 text-primary">Orders Table</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped dt-responsive nowrap" id="dataTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Customer Name</th>
                            <th>Customer Address</th>
                            <th>Customer Phone</th>
                            <th>Status</th>
                            <th>Delivery Date</th>
                            <th>Note</th>
                            <th>Total</th>
                            <th>Options</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($orders as $item)
                            <tr>
                                <td>{{ $item['customer_name'] }}</td>
                                <td>{{ $item['customer_address'] }}</td>
                                <td>{{ $item['customer_phone'] }}</td>
                                @php
                                    $colors = [
                                        'pending' => 'bg-warning',
                                        'shipped' => 'bg-info',
                                        'completed' => 'bg-success',
                                        'canceled' => 'bg-danger',
                                    ];
                                @endphp
                                @php
                                    $status =
                                        $item['status'] == 'pending'
                                            ? ['shipped', 'canceled']
                                            : ($item['status'] == 'shipped'
                                                ? ['completed']
                                                : []);
                                @endphp
                                <td>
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
                                                            <button class="dropdown-item" type="submit" name="status"
                                                                value="{{ $i }}">
                                                                {{ $i }}
                                                            </button>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                    </form>
                                </td>
                                <td>{{ $item['delivery_date'] }}</td>
                                <td>{{ $item['note'] }}</td>
                                <td class="fw-bold text-success">{{ $item['total'] }}</td>

                                <td>
                                    <a href="#" class="btn btn-primary btn-smal" data-bs-toggle="modal"
                                        data-bs-target="#cartModal-{{ $item['id'] }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form id="delete-form-{{ $item['id'] }}"
                                        action="{{ route('orders.destroy', $item['id']) }}" method="post"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <a class="btn btn-danger btn-sm"
                                        onclick="event.preventDefault(); if(confirm('Are you sure about deleting it?')) document.getElementById('delete-form-{{ $item['id'] }}').submit();">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    @include('orders.show', ['order' => $item])
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
