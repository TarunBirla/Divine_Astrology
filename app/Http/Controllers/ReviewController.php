<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'reviewer_name' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:160'],
            'comment' => ['required', 'string', 'max:1500'],
        ]);

        $isVerified = false;
        if (Auth::check()) {
            $isVerified = Order::where('user_id', Auth::id())
                ->where('status', '!=', 'cancelled')
                ->whereHas('items', fn ($q) => $q->where('product_id', $product->id))
                ->exists();
        }

        Review::create([
            'product_id' => $product->id,
            'user_id' => Auth::id(),
            'reviewer_name' => $validated['reviewer_name'],
            'rating' => (int) $validated['rating'],
            'title' => $validated['title'] ?? null,
            'comment' => $validated['comment'],
            'is_verified_purchase' => $isVerified,
            'is_approved' => false, // Moderated by Admin
        ]);

        return back()->with('success', 'Thank you for your review! It will be published after quick moderation.');
    }
}
