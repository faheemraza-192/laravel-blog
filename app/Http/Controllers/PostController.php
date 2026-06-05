<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    protected function menuItems(): array
    {
        return [
            ['label' => 'Home', 'route' => 'home'],
            ['label' => 'Blog', 'route' => 'blog.index'],
            ['label' => 'About', 'route' => 'about'],
            ['label' => 'Contact us', 'route' => 'contact'],
            ['label' => 'Help', 'route' => 'help'],
        ];
    }

    public function index(Request $request): View
    {
        $categories = Category::withCount('posts')->orderBy('name')->get();
        $categoryId = $request->query('category');

        $posts = Post::with('category')
            ->when($categoryId, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderByDesc('id')
            ->paginate(10);

        $activeCategory = $categoryId ? Category::find($categoryId) : null;

        return view('blog.index', [
            'pageTitle' => 'Blog',
            'categories' => $categories,
            'posts' => $posts,
            'latestPost' => $posts->first(),
            'otherPosts' => $posts->getCollection()->slice(1),
            'activeCategory' => $activeCategory,
            'menuItems' => $this->menuItems(),
        ]);
    }

    public function create(): View
    {
        return view('posts.create', [
            'pageTitle' => 'Create Post',
            'categories' => Category::orderBy('name')->get(),
            'menuItems' => $this->menuItems(),
        ]);
    }

    public function edit(Post $post): View
    {
        return view('posts.edit', [
            'pageTitle' => 'Edit Post',
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'menuItems' => $this->menuItems(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category_id' => ['required'],
            'new_category' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->category_id === 'new_category') {
            $request->validate([
                'new_category' => ['required', 'string', 'max:255'],
            ]);

            $category = Category::create([
                'name' => $request->new_category,
            ]);

            $categoryId = $category->id;
            $categoryName = $category->name;
        } else {
            $request->validate([
                'category_id' => ['exists:categories_table,id'],
            ]);

            $categoryId = $request->category_id;
            $categoryName = Category::find($categoryId)?->name;
        }

        $post->update([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $categoryId,
            'categoryName' => $categoryName,
            'time' => now()->toDateString(),
        ]);

        return redirect()->route('posts.show', $post)->with('success', "Post '{$request->title}' updated successfully.");
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category_id' => ['required'],
            'new_category' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->category_id === 'new_category') {
            $request->validate([
                'new_category' => ['required', 'string', 'max:255'],
            ]);

            $category = Category::create([
                'name' => $request->new_category,
            ]);

            $categoryId = $category->id;
            $categoryName = $category->name;
            $successMessage = "Post '{$request->title}' created and category '{$categoryName}' saved successfully.";
        } else {
            $request->validate([
                'category_id' => ['exists:categories_table,id'],
            ]);

            $categoryId = $request->category_id;
            $categoryName = Category::find($categoryId)?->name;
            $successMessage = "Post '{$request->title}' created successfully.";
        }

        Post::create([
            'title' => $request->title,
            'content' => $request->content,
            'category_id' => $categoryId,
            'categoryName' => $categoryName,
            'time' => now()->toDateString(),
        ]);

        return redirect()->route('blog.index')->with('success', $successMessage);
    }

    public function show(Post $post): View
    {
        return view('blog.show', [
            'pageTitle' => $post->title,
            'post' => $post->load('category'),
            'menuItems' => $this->menuItems(),
        ]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('blog.index')->with('success', 'Post deleted successfully.');
    }
}
