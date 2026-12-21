<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Crystal;
use App\Models\GiftingCategory;
use App\Models\Meaning;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Services\FaqService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly FaqService $faqService)
    {
    }

    public function index(): View
    {
        if (! Schema::hasTable('products')) {
            return view('pages.home', [
                'banners' => collect(),
                'categories' => collect(),
                'meanings' => collect(),
                'crystals' => collect(),
                'giftingCategories' => collect(),
                'bestsellers' => collect(),
                'newArrivals' => collect(),
                'trendingProducts' => collect(),
                'testimonials' => collect(),
                'blogs' => collect(),
                'homeFaqs' => [],
                'announcement' => null,
            ]);
        }

        $banners = Banner::active()->where('placement', 'hero')->get();
        $categories = Category::active()->whereNull('parent_id')->orderBy('sort_order')->take(6)->get();
        $meanings = Meaning::active()->orderBy('sort_order')->take(8)->get();
        $crystals = Crystal::active()->orderBy('sort_order')->take(4)->get();
        $giftingCategories = GiftingCategory::active()->orderBy('sort_order')->take(4)->get();

        $bestsellers = Product::with(['primaryImage', 'category', 'variants'])
            ->active()->where('is_bestseller', true)->latest()->take(8)->get();

        $newArrivals = Product::with(['primaryImage', 'category', 'variants'])
            ->active()->where('is_new_arrival', true)->latest()->take(8)->get();

        $trendingProducts = Product::with(['primaryImage', 'category', 'variants'])
            ->active()->where('is_trending', true)->latest()->take(8)->get();

        if ($bestsellers->isEmpty()) {
            $bestsellers = Product::with(['primaryImage', 'category', 'variants'])->active()->latest()->take(8)->get();
        }
        if ($newArrivals->isEmpty()) {
            $newArrivals = $bestsellers;
        }
        if ($trendingProducts->isEmpty()) {
            $trendingProducts = $bestsellers;
        }

        $testimonials = Review::with('product')->where('is_approved', true)->latest()->take(3)->get();
        $blogs = Blog::published()->take(3)->get();
        $homeFaqs = $this->faqService->getTopFaqs(4);
        $announcement = Setting::getValue('announcement_bar');

        return view('pages.home', compact(
            'banners',
            'categories',
            'meanings',
            'crystals',
            'giftingCategories',
            'bestsellers',
            'newArrivals',
            'trendingProducts',
            'testimonials',
            'blogs',
            'homeFaqs',
            'announcement'
        ));
    }

    public function subscribeNewsletter(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        \App\Models\NewsletterSubscriber::updateOrCreate(
            ['email' => strtolower($validated['email'])],
            ['is_active' => true]
        );

        return back()->with('success', 'Thank you for joining the Crystal ऊर्जा sacred circle.');
    }
}
