@extends('layouts.app')

@section('title', 'Categories Table')

@section('content')
    <div class="container-fluid mt-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0 text-primary">Categories Table</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped dt-responsive nowrap" id="dataTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Products Count</th>
                            <th>Options</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($categories as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['description'] }}</td>
                                <td>{{ $item['products_count'] }}</td>

                                <td>
                                    <form id="delete-form-{{ $item['id'] }}"
                                        action="{{ route('categories.destroy', $item['id']) }}" method="post"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    @if ($item['products_count'] === 0)
                                        <a class="btn btn-danger btn-sm"
                                            onclick="event.preventDefault(); if(confirm('Are you sure about deleting it?')) document.getElementById('delete-form-{{ $item['id'] }}').submit();">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    @endif

                                    <a href="{{ route('categories.edit', $item['id']) }}" class="btn btn-success btn-sm">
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
