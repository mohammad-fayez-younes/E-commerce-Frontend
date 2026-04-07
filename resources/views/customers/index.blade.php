@extends('layouts.app')

@section('title', 'Customers Table')

@section('content')
    <div class="container-fluid mt-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0 text-primary">Customers Table</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-striped dt-responsive nowrap" id="dataTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Is Admin</th>
                            <th>Options</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($customers as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['email'] }}</td>
                                <td>{{ $item['phone'] }}</td>
                                <td class="text-center align-middle">
                                    <form action="{{ route('customers.update.role', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_admin" value="{{ $item['is_admin'] ? 0 : 1 }}">
                                        <div class="form-check form-switch d-inline-flex align-items-center fs-5">
                                            <input class="form-check-input me-2" type="checkbox" role="switch"
                                                onchange="this.form.submit()" {{ $item['is_admin'] ? 'checked' : '' }}>
                                        </div>
                                    </form>
                                </td>

                                <td>
                                    <form id="delete-form-{{ $item['id'] }}"
                                        action="{{ route('customers.destroy', $item['id']) }}" method="post"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <a class="btn btn-danger btn-sm"
                                        onclick="event.preventDefault(); if(confirm('Are you sure about deleting it?')) document.getElementById('delete-form-{{ $item['id'] }}').submit();">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
