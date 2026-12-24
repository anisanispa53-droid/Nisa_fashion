<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::latest()->paginate(10);
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('admin.blogs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_name' => 'nullable|string|max:100',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'author' => 'nullable|string|max:100',
            'read_time' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url',
        ], [
            'title.required' => 'Judul artikel blog wajib diisi.',
            'excerpt.required' => 'Ringkasan artikel wajib diisi.',
            'content.required' => 'Konten lengkap artikel wajib diisi.',
        ]);

        $imagePath = $request->input('image_url');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blogs'), $fileName);
            $imagePath = 'uploads/blogs/' . $fileName;
        }

        if (empty($imagePath)) {
            $imagePath = 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';
        }

        Blog::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']) . '-' . Str::random(4),
            'category_name' => $validated['category_name'] ?? 'Fashion Tips',
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'author' => $validated['author'] ?? 'Nisa',
            'read_time' => $validated['read_time'] ?? '3 min read',
            'image' => $imagePath,
            'is_published' => $request->boolean('is_published', true),
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel blog tips fashion berhasil diterbitkan!');
    }

    public function edit(Blog $blog)
    {
        return view('admin.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_name' => 'nullable|string|max:100',
            'excerpt' => 'required|string',
            'content' => 'required|string',
            'author' => 'nullable|string|max:100',
            'read_time' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url',
        ]);

        $imagePath = $blog->image;
        if ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/blogs'), $fileName);
            $imagePath = 'uploads/blogs/' . $fileName;
        }

        $blog->update([
            'title' => $validated['title'],
            'category_name' => $validated['category_name'] ?? $blog->category_name,
            'excerpt' => $validated['excerpt'],
            'content' => $validated['content'],
            'author' => $validated['author'] ?? $blog->author,
            'read_time' => $validated['read_time'] ?? $blog->read_time,
            'image' => $imagePath,
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()->route('admin.blogs.index')->with('success', 'Artikel blog berhasil diperbarui!');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Artikel blog berhasil dihapus!');
    }
}

