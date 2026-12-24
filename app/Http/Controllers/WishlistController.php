<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlistIds = session()->get('wishlist', []);
        $products = Product::with('category')
            ->whereIn('id', $wishlistIds)
            ->where('is_active', true)
            ->get();

        return view('wishlist.index', compact('products'));
    }

    public function toggle(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $wishlist = session()->get('wishlist', []);

        if (in_array($id, $wishlist)) {
            $wishlist = array_values(array_diff($wishlist, [$id]));
            session()->put('wishlist', $wishlist);
            $status = 'removed';
            $message = "\"{$product->name}\" dihapus dari daftar impian Anda.";
        } else {
            $wishlist[] = (int) $id;
            session()->put('wishlist', array_unique($wishlist));
            $status = 'added';
            $message = "\"{$product->name}\" berhasil ditambahkan ke daftar impian Anda!";
        }

        if ($request->wantsJson()) {
            return response()->json([
                'status' => $status,
                'message' => $message,
                'count' => count($wishlist),
            ]);
        }

        return back()->with('success', $message);
    }

    public function remove(Request $request, $id)
    {
        $wishlist = session()->get('wishlist', []);
        $wishlist = array_values(array_diff($wishlist, [$id]));
        session()->put('wishlist', $wishlist);

        return back()->with('success', 'Produk berhasil dihapus dari Wishlist.');
    }

    public function clear()
    {
        session()->forget('wishlist');
        return back()->with('success', 'Seluruh isi Wishlist telah dikosongkan.');
    }
}

