@extends('layouts.landing')

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <h1 class="h2 mb-3">Categories</h1>
            <p class="text-muted">View the category list and create new categories for your blog posts.</p>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="list-group shadow-sm animate-on-scroll animate-fade-up animate-delay-2">
                @forelse ($categories as $category)
                    <div class="list-group-item d-flex justify-content-between align-items-center gap-2 animate-on-scroll animate-fade-up animate-delay-3">
                        <div>
                            <span class="fw-semibold">{{ $category->name }}</span>
                            <div class="small text-muted">
                                Created {{ optional($category->created_at)->format('M j, Y H:i') }}
                                @if ($category->updated_at && $category->updated_at->ne($category->created_at))
                                    · Updated {{ optional($category->updated_at)->format('M j, Y H:i') }}
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <span class="badge bg-secondary rounded-pill">{{ $category->posts_count }} posts</span>
                        </div>
                    </div>
                @empty
                    <div class="list-group-item">No categories found yet.</div>
                @endforelse
            </div>
        </div>

        <aside class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="h5">Add category</h3>
                    <p class="text-muted">Create a new category to organize your blog posts.</p>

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
                    </form>
                </div>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h3 class="h6">Helpful links</h3>
                    <ul class="list-unstyled mb-0">
                        <li><a href="{{ route('blog.index') }}" class="text-decoration-none">View blog posts</a></li>
                        <li><a href="{{ route('posts.create') }}" class="text-decoration-none">Add a new post</a></li>
                    </ul>
                </div>
            </div>
        </aside>
    </div>
@endsection
