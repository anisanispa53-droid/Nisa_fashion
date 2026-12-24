<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Blog::where('is_published', true);

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('category_name', $request->kategori);
        }

        $blogs = $query->latest()->paginate(6)->withQueryString();
        $recentBlogs = Blog::where('is_published', true)->latest()->take(4)->get();
        $categories = Blog::where('is_published', true)->distinct()->pluck('category_name');

        return view('blogs.index', compact('blogs', 'recentBlogs', 'categories'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentBlogs = Blog::where('is_published', true)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        return view('blogs.show', compact('blog', 'recentBlogs'));
    }
}

