@extends('layouts.landing')

@section('content')
    <article class="row g-4">
        <div class="col-12">
            <div class="mb-4 d-flex flex-wrap gap-2 align-items-center justify-content-between">
                <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to blog</a>
                <a href="{{ route('posts.edit', $post) }}" class="btn btn-secondary btn-sm">Edit post</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-4">{{ session('success') }}</div>
            @endif

            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h3">{{ $post->title }}</h1>
                    <p class="text-muted mb-2">Published: {{ optional($post->time)->format('F j, Y') }}</p>
                    <p class="text-muted mb-4">Category: <strong>{{ $post->category?->name ?? 'Uncategorized' }}</strong></p>
                    <div>{!! nl2br(e($post->content)) !!}</div>
                </div>
            </div>
        </div>
    </article>
@endsection
