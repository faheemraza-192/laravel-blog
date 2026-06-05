<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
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

    public function index(): View
    {
        $categories = Category::withCount('posts')->orderBy('name')->get();

        return view('categories.index', [
            'pageTitle' => 'Manage Categories',
            'categories' => $categories,
            'menuItems' => $this->menuItems(),
        ]);
    }

    public function create(): View
    {
        return view('categories.create', [
            'pageTitle' => 'Add New Category',
            'menuItems' => $this->menuItems(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        Category::create($request->only('name'));

        return redirect()->back()->with('success', 'Category created successfully.');
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', [
            'pageTitle' => 'Edit Category',
            'category' => $category,
            'menuItems' => $this->menuItems(),
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $category->update(['name' => $request->name]);
        $category->posts()->update(['categoryName' => $category->name]);

        return redirect()->route('categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->posts()->delete();
        $category->delete();

        return redirect()->route('blog.index')->with('success', 'Category and its posts were deleted successfully.');
    }
}
