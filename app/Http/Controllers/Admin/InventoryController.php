<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryTransaction;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InventoryController extends Controller
{
    public function index(Request $request): View
    {
        $lowStockProducts = Product::where('track_inventory', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->get();

        $txQuery = InventoryTransaction::with(['product', 'variant', 'order'])->latest();

        if ($search = trim((string) $request->input('q'))) {
            $txQuery->where(function ($q) use ($search) {
                $q->where('note', 'like', "%{$search}%")
                    ->orWhere('reason', 'like', "%{$search}%")
                    ->orWhereHas('product', fn ($pq) => $pq->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"));
            });
        }

        if ($reason = trim((string) $request->input('reason'))) {
            $txQuery->where('reason', $reason);
        }

        $transactions = $txQuery->paginate(25)->withQueryString();

        $products = Product::orderBy('name')->get(['id', 'name', 'sku', 'stock_quantity']);

        return view('admin.inventory.index', compact('lowStockProducts', 'transactions', 'products'));
    }

    public function adjust(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity_change' => ['required', 'integer', 'not_in:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $newStock = max(0, $product->stock_quantity + (int) $validated['quantity_change']);
        $actualDelta = $newStock - $product->stock_quantity;

        $product->update(['stock_quantity' => $newStock]);

        InventoryTransaction::create([
            'product_id' => $product->id,
            'quantity_change' => $actualDelta,
            'stock_after' => $newStock,
            'reason' => 'admin_adjustment',
            'note' => $validated['note'] ?: 'Manual stock adjustment',
            'acted_by' => Auth::id(),
        ]);

        return back()->with('success', "Inventory updated for {$product->name} (New stock: {$newStock}).");
    }
}
