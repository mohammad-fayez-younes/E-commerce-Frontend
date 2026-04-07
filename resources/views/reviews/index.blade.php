@extends('layouts.app')

@section('title', 'Reviews Table')

@section('content')
    <div class="container-fluid mt-4">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="mb-0 text-primary">Reviews Table</h5>
            </div>
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif
            <div class="card-body">
                <table class="table table-bordered table-striped dt-responsive nowrap" id="dataTable" style="width:100%">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Subject</th>
                            {{-- <th>Message</th> --}}
                            <th style="width: 40%;">Message</th>
                            <th>Options</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($reviews as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['phone'] }}</td>
                                <td>{{ $item['email'] }}</td>
                                <td>{{ $item['subject'] }}</td>
                                <td class="text-wrap" style="min-width: 200px;">
                                    {{ $item['message'] }}
                                </td>

                                <td>
                                    <form id="delete-form-{{ $item['id'] }}"
                                        action="{{ route('reviews.destroy', $item['id']) }}" method="post"
                                        style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <a class="btn btn-danger btn-sm"
                                        onclick="event.preventDefault(); if(confirm('هل أنت متأكد من الحذف؟')) document.getElementById('delete-form-{{ $item['id'] }}').submit();">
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
