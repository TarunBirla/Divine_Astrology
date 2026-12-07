<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $query = Review::with(['product', 'user'])->latest();

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reviewer_name', 'like', "%{$search}%")
                    ->orWhere('comment', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('is_approved', $request->input('status') === 'approved');
        }

        $reviews = $query->paginate(20)->withQueryString();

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
