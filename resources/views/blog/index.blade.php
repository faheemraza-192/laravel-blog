@extends('layouts.landing')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-4 mb-4 animate-on-scroll animate-left animate-delay-1">
        <div>
            <h1 class="h2">Blog</h1>
            <p class="text-muted">Add posts and categories from one clean blog screen. The page saves data directly into your database.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="row g-4">
                <div class="col-12 animate-on-scroll animate-right animate-delay-2">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h3 class="h5 mb-3">Create a Post</h3>
                            <p class="text-muted mb-4">Add a blog post with title, content, and category selection.</p>

                            <form method="POST" action="{{ route('blog.store') }}">
                                @csrf

                                <div class="mb-3">
                                    <label for="title" class="form-label fw-semibold">Title</label>
                                    <input id="title" name="title" type="text" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label fw-semibold">Content</label>
                                    <textarea id="content" name="content" rows="5" class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="category_id" class="form-label fw-semibold">Category</label>
                                    <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                        <option value="">Choose a category</option>
                                        <option value="new_category" {{ old('category_id') == 'new_category' ? 'selected' : '' }}>+ Create a new category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="category_name" class="form-label fw-semibold">Category name</label>
                                    <input id="category_name" name="categoryName" type="text" value="{{ old('categoryName') }}" readonly class="form-control @error('categoryName') is-invalid @enderror">
                                    <div class="form-text">This value is filled automatically from the selected category.</div>
                                    @error('categoryName')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4" id="new-category-wrapper" style="display: {{ old('category_id') === 'new_category' ? 'block' : 'none' }};">
                                    <label for="new_category" class="form-label fw-semibold">New category name</label>
                                    <input id="new_category" name="new_category" type="text" value="{{ old('new_category') }}" class="form-control @error('new_category') is-invalid @enderror">
                                    @error('new_category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-primary">Save post</button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12 animate-on-scroll animate-left animate-delay-3">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h3 class="h5 mb-3">Latest posts</h3>

                            @php use Illuminate\Support\Str; @endphp

                            <div class="posts-scroll-area" style="max-height: 67vh; min-height: 67vh; overflow-y: auto; overflow-x: hidden; padding-right: .5rem;">
                                @if ($latestPost)
                                    <div class="card border-primary mb-4 shadow-sm">
                                        <div class="card-body p-4">
                                            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                                                <div>
                                                    <h4 class="h5 mb-2">Latest post</h4>
                                                    <p class="mb-1 text-muted small">{{ optional($latestPost->time)->format('F j, Y') }} · {{ $latestPost->category?->name ?? 'Uncategorized' }}</p>
                                                    <h3 class="h6 mb-2"><a href="{{ route('posts.show', $latestPost) }}" class="text-decoration-none text-dark">{{ $latestPost->title }}</a></h3>
                                                </div>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('posts.edit', $latestPost) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                                    <form method="POST" action="{{ route('posts.destroy', $latestPost) }}" class="m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                            <p class="mb-0 text-body-secondary">{{ Str::limit($latestPost->content, 220) }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($otherPosts->isEmpty())
                                    <div class="alert alert-secondary mb-0">No other posts yet. Add one using the form above.</div>
                                @endif

                                @foreach ($otherPosts as $post)
                                    <article class="card mb-3 border-0 shadow-sm">
                                        <div class="card-body p-4">
                                            <h4 class="h6 mb-2"><a href="{{ route('posts.show', $post) }}" class="text-decoration-none text-dark">{{ $post->title }}</a></h4>
                                            <p class="mb-1 text-muted small">{{ optional($post->time)->format('F j, Y') }} · {{ $post->category?->name ?? 'Uncategorized' }}</p>
                                            <p class="mb-0 text-body-secondary">{{ Str::limit($post->content, 160) }}</p>
                                            <div class="mt-3 d-flex justify-content-between gap-2 align-items-center flex-wrap">
                                                <small class="text-muted">ID: {{ $post->id }}</small>
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                                    <form method="POST" action="{{ route('posts.destroy', $post) }}" class="m-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete post</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>

                            <div class="mt-3">
                                {{ $posts->withQueryString()->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <aside class="col-lg-4">
            <div class="card shadow-sm mb-4 animate-on-scroll animate-right animate-delay-4">
                <div class="card-body">
                    <h3 class="h5 mb-3 fw-semibold">Add a Category</h3>
                    <p class="text-muted mb-4">Create a category and then select it while adding a post.</p>

                    <form method="POST" action="{{ route('categories.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="sidebar_category_name" class="form-label fw-semibold">Category name</label>
                            <input id="sidebar_category_name" name="name" type="text" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-outline-primary">Save category</button>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm animate-on-scroll animate-fade-up animate-delay-4">
                <div class="card-body">
                    <h3 class="h5 mb-3">Categories</h3>
                    <div class="list-group list-group-flush">
                        @foreach ($categories as $category)
                            <div class="list-group-item d-flex justify-content-between align-items-center gap-2 animate-on-scroll animate-fade-up animate-delay-3">
                                <div>
                                    <span class="fw-semibold">{{ $category->name }}</span>
                                    <div class="small text-muted">
                                        {{ $category->posts_count }} posts · Updated {{ optional($category->updated_at)->format('M j, Y H:i') }}
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}" class="m-0" onsubmit="return confirm('Deleting this category will also delete all posts inside it. Are you sure you want to continue?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categorySelect = document.getElementById('category_id');
            const newCategoryWrapper = document.getElementById('new-category-wrapper');
            const newCategoryInput = document.getElementById('new_category');
            const categoryNameInput = document.getElementById('category_name');

            function updateCategoryName() {
                if (!categorySelect || !categoryNameInput) {
                    return;
                }

                if (categorySelect.value === 'new_category') {
                    categoryNameInput.value = newCategoryInput?.value ?? '';
                } else {
                    const selectedOption = categorySelect.options[categorySelect.selectedIndex];
                    categoryNameInput.value = selectedOption?.text?.trim() ?? '';
                }
            }

            if (categorySelect && newCategoryWrapper) {
                categorySelect.addEventListener('change', function () {
                    newCategoryWrapper.style.display = categorySelect.value === 'new_category' ? 'block' : 'none';
                    updateCategoryName();
                });
            }

            if (newCategoryInput) {
                newCategoryInput.addEventListener('input', updateCategoryName);
            }

            updateCategoryName();
        });
    </script>
@endsection
