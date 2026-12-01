<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Blog::published();

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        $blogs = $query->paginate(9)->withQueryString();
        $categories = Blog::published()->whereNotNull('category')->distinct()->pluck('category');

        return view('pages.blog.index', compact('blogs', 'categories'));
    }

    public function show(string $slug): View
    {
        $blog = Blog::with('author')->published()->where('slug', $slug)->firstOrFail();
        $related = Blog::published()->where('id', '!=', $blog->id)->take(3)->get();

        return view('pages.blog.show', compact('blog', 'related'));
    }
}
