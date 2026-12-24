<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\WaClick;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $wishlistIds = session()->get('wishlist', []);
        $wishlistCount = count($wishlistIds);
        
        $userLeadsCount = WaClick::where('customer_name', $user->name)
            ->orWhere('ip_address', request()->ip())
            ->count();

        return view('profile.index', compact('user', 'wishlistCount', 'userLeadsCount'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:6|confirmed',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'current_password.required_with' => 'Password saat ini wajib diisi jika ingin mengganti password.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
            }
            $user->password = Hash::make($request->new_password);
        }

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->save();

        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }

    public function interestHistory()
    {
        $user = Auth::user();

        // Riwayat klik WhatsApp atau pemesanan
        $leads = WaClick::with('product')
            ->where(function ($q) use ($user) {
                $q->where('customer_name', $user->name)
                  ->orWhere('ip_address', request()->ip());
            })
            ->latest()
            ->paginate(10);

        // Produk di Wishlist
        $wishlistIds = session()->get('wishlist', []);
        $wishlistProducts = Product::with('category')
            ->whereIn('id', $wishlistIds)
            ->get();

        return view('profile.history', compact('leads', 'wishlistProducts'));
    }
}

