<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function index(): View
    {
        $items = Wishlist::with(['product.primaryImage', 'product.category', 'product.variants'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->pluck('product')
            ->filter();

        return view('pages.wishlist', compact('items'));
    }

    public function toggle(Request $request): JsonResponse|RedirectResponse
    {
        $userId = Auth::id();
        if (! $userId || ! User::whereKey($userId)->exists()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your session expired. Please sign in again.',
                ], 401);
            }

            return redirect()->route('login')->with('error', 'Your session expired. Please sign in again.');
        }

        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $existing = Wishlist::where('user_id', $userId)
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
            $message = 'Removed from your wishlist.';
        } else {
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $validated['product_id'],
            ]);
            $wishlisted = true;
            $message = 'Saved to your wishlist.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'wishlisted' => $wishlisted,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
