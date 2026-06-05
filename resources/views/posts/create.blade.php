@extends('layouts.landing')

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h3 mb-3">Add new blog post</h1>
                    <p class="text-muted mb-4">Use this form to create a new post and assign it to a category.</p>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('posts.store') }}">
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
                            <textarea id="content" name="content" rows="6" class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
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
                            <div class="form-text">This value updates automatically from the selected category.</div>
                            @error('categoryName')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4" id="new-category-wrapper" style="display: {{ old('category_id') === 'new_category' ? 'block' : 'none' }};">
                            <label for="new_category" class="form-label fw-semibold">New category name</label>
                            <input id="new_category" name="new_category" type="text" value="{{ old('new_category') }}" class="form-control @error('new_category') is-invalid @enderror" placeholder="Fill this only if you want to create a new category">
                            @error('new_category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Create post</button>
                        <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary ms-2">Back to blog</a>
                    </form>
                </div>
            </div>
        </div>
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
