@extends('layouts.app')

@section('title', 'Products Table')

@section('content')

    <div class="container-fluid mt-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0 text-primary">Products Table</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped dt-responsive nowrap" id="dataTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Category</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Options</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($products as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['description'] }}</td>
                                <td>{{ $item['category']['name'] }}</td>
                                <td>{{ $item['quantity'] }}</td>
                                <td>{{ $item['price'] }}</td>
                                <td>
                                    <form id="delete-form-{{ $item['id'] }}"
                                        action="{{ route('products.destroy', $item['id']) }}" method="post"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>

                                    <a href="#" class="btn btn-danger btn-sm"
                                        onclick="event.preventDefault(); if(confirm('Are you sure about deleting it?')) document.getElementById('delete-form-{{ $item['id'] }}').submit();">
                                        <i class="fas fa-trash"></i>
                                    </a>

                                    <a href="{{ route('products.edit', $item['id']) }}" class="btn btn-success btn-sm">
                                        <i class="fas fa-pen"></i>
                                    </a>

                                    <a href="#" class="btn btn-dark btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#cartModal-{{ $item['id'] }}">
                                        <i class="fas fa-image"></i>
                                    </a>
                                    @include('images.show')

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
