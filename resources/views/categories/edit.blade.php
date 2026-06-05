@extends('layouts.landing')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h3 mb-3">Edit category</h1>
                    <p class="text-muted mb-4">Change the category name and keep your posts aligned.</p>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('categories.update', $category) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Category name</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update category</button>
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary ms-2">Back to categories</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
