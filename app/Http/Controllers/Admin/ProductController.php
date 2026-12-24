<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|lt:price',
            'sizes' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'rating' => 'nullable|numeric|between:1,5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.required' => 'Harga normal wajib diisi.',
            'discount_price.lt' => 'Harga diskon harus lebih kecil dari harga normal.',
            'stock.required' => 'Stok produk wajib diisi.',
        ]);

        $imagePath = $request->input('image_url');
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $fileName);
            $imagePath = 'uploads/products/' . $fileName;
        }

        if (empty($imagePath)) {
            $imagePath = 'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=800&auto=format&fit=crop&q=80';
        }

        $sizes = $request->input('sizes', 'S,M,L,XL');
        if (is_array($request->sizes_array)) {
            $sizes = implode(',', $request->sizes_array);
        }

        Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(5),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'sizes' => $sizes ?: 'S,M,L,XL',
            'image' => $imagePath,
            'rating' => $validated['rating'] ?? 5.0,
            'stock' => $validated['stock'],
            'is_trending' => $request->boolean('is_trending'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk busana baru berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|lt:price',
            'sizes' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'rating' => 'nullable|numeric|between:1,5',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'image_url' => 'nullable|url',
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'discount_price.lt' => 'Harga diskon harus lebih kecil dari harga normal.',
        ]);

        $imagePath = $product->image;
        if ($request->filled('image_url')) {
            $imagePath = $request->input('image_url');
        }
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($request->name) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/products'), $fileName);
            $imagePath = 'uploads/products/' . $fileName;
        }

        $sizes = $request->input('sizes', $product->sizes);
        if (is_array($request->sizes_array)) {
            $sizes = implode(',', $request->sizes_array);
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'sizes' => $sizes,
            'image' => $imagePath,
            'rating' => $validated['rating'] ?? $product->rating,
            'stock' => $validated['stock'],
            'is_trending' => $request->boolean('is_trending'),
            'is_bestseller' => $request->boolean('is_bestseller'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function toggleTrending($id)
    {
        $product = Product::findOrFail($id);
        $product->is_trending = !$product->is_trending;
        $product->save();

        $status = $product->is_trending ? 'ditandai sebagai Trending' : 'dihapus dari Trending';
        return back()->with('success', "Produk {$product->name} berhasil {$status}.");
    }

    public function toggleBestseller($id)
    {
        $product = Product::findOrFail($id);
        $product->is_bestseller = !$product->is_bestseller;
        $product->save();

        $status = $product->is_bestseller ? 'ditandai sebagai Bestseller' : 'dihapus dari Bestseller';
        return back()->with('success', "Produk {$product->name} berhasil {$status}.");
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus!');
    }
}

