<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\GalleryItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ShowcaseController extends Controller
{
    public function certificates(): View
    {
        $certificates = Schema::hasTable('certificates')
            ? Certificate::active()->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        return view('pages.certificates', compact('certificates'));
    }

    public function gallery(Request $request): View
    {
        if (! Schema::hasTable('gallery_items')) {
            return view('pages.gallery', [
                'items' => collect(),
                'categories' => collect(),
                'activeCategory' => '',
            ]);
        }

        $activeCategory = trim((string) $request->query('category', ''));

        $categories = GalleryItem::active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $query = GalleryItem::active()->orderBy('sort_order')->orderBy('id');

        if ($activeCategory !== '') {
            $query->where('category', $activeCategory);
        }

        $items = $query->get();

        return view('pages.gallery', compact('items', 'categories', 'activeCategory'));
    }
}
