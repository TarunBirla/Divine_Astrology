<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        $reviews = Review::with(['product', 'user'])->latest()->paginate(20);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function approve(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => true]);
        $this->recalculateProductRating($review->product_id);

        return back()->with('success', 'Review approved.');
    }

    public function reject(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => false]);
        $this->recalculateProductRating($review->product_id);

        return back()->with('success', 'Review hidden.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $productId = $review->product_id;
        $review->delete();
        $this->recalculateProductRating($productId);

        return back()->with('success', 'Review deleted.');
    }

    private function recalculateProductRating(int $productId): void
    {
        $product = Product::find($productId);
        if (! $product) {
            return;
        }

        $approved = Review::where('product_id', $productId)->where('is_approved', true);
        $product->update([
            'reviews_count' => $approved->count(),
            'rating_average' => round((float) ($approved->avg('rating') ?? 0), 2),
        ]);
    }
}
