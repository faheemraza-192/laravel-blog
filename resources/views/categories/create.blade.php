@extends('layouts.landing')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h3 mb-3">Create Category</h1>
                    <p class="text-muted mb-4">Add a category that can be assigned to new blog posts.</p>

                    <form method="POST" action="{{ route('categories.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Category name</label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Save category</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary ms-2">Back to categories</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
