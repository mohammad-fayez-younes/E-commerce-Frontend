@extends('layouts.app')

@section('title', 'Create Category')

@section('content')
    <div class="container-fluid mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header text-center">
                <h4 class="text-primary mb-0">Edit Category</h4>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('categories.update', $category['id']) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    {{-- Name --}}
                    <div class="form-group mb-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $category['name'] }}" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group mb-3">
                        <label>Description</label>
                        <textarea name="description" rows="5" class="form-control">{{ $category['description'] }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div class="form-group mb-4">
                        <label class="form-label fw-bold">Product Image</label>

                        <div class="d-flex align-items-start gap-3 mt-2">
                            {{-- Image Preview --}}
                            @if (!empty($category['main_image']))
                                <div class="border rounded p-2 bg-light">
                                    <img src="{{ $category['main_image']['full_path'] }}" alt="Category Image"
                                        style="width:120px; height:120px; object-fit:cover;">
                                </div>
                            @endif

                            {{-- File Input --}}
                            <div class="flex-grow-1">
                                <input type="file" name="imagepath" class="form-control">

                                <small class="text-muted d-block mt-1">
                                    Leave empty if you don’t want to change the image
                                </small>

                                @error('imagepath')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
