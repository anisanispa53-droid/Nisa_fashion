<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create()
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_or_city' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|between:1,5',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'photo_url' => 'nullable|url',
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'content.required' => 'Isi testimoni wajib diisi.',
        ]);

        $photoPath = $request->input('photo_url');
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/testimonials'), $fileName);
            $photoPath = 'uploads/testimonials/' . $fileName;
        }

        if (empty($photoPath)) {
            $photoPath = 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=400&auto=format&fit=crop&q=80';
        }

        Testimonial::create([
            'name' => $validated['name'],
            'role_or_city' => $validated['role_or_city'] ?? null,
            'content' => $validated['content'],
            'rating' => $validated['rating'],
            'photo' => $photoPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni pelanggan berhasil ditambahkan!');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role_or_city' => 'nullable|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|between:1,5',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'photo_url' => 'nullable|url',
        ]);

        $photoPath = $testimonial->photo;
        if ($request->filled('photo_url')) {
            $photoPath = $request->input('photo_url');
        }
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/testimonials'), $fileName);
            $photoPath = 'uploads/testimonials/' . $fileName;
        }

        $testimonial->update([
            'name' => $validated['name'],
            'role_or_city' => $validated['role_or_city'] ?? null,
            'content' => $validated['content'],
            'rating' => $validated['rating'],
            'photo' => $photoPath,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni pelanggan berhasil diperbarui!');
    }

    public function destroy(Testimonial $testimonial)
    {
        $testimonial->delete();
        return redirect()->route('admin.testimonials.index')->with('success', 'Testimoni berhasil dihapus!');
    }
}

