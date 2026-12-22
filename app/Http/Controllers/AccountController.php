<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\PaymentTransaction;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function __construct(private readonly OrderService $orderService)
    {
    }
    public function dashboard(): View
    {
        $user = Auth::user();
        $recentOrders = $user->orders()->with('payment')->latest()->take(5)->get();
        $ordersCount = $user->orders()->count();
        $wishlistCount = $user->wishlists()->count();
        $addressesCount = $user->addresses()->count();

        return view('pages.account.dashboard', compact('user', 'recentOrders', 'ordersCount', 'wishlistCount', 'addressesCount'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
        ]);

        Auth::user()->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    public function orders(): View
    {
        $orders = Auth::user()->orders()->with(['payment', 'items'])->latest()->paginate(10);

        return view('pages.account.orders', compact('orders'));
    }

    public function transactions(Request $request): View
    {
        $userId = Auth::id();

        $query = PaymentTransaction::with(['payment.order'])
            ->whereHas('payment.order', fn ($q) => $q->where('user_id', $userId));

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('transaction_reference', 'like', "%{$search}%")
                    ->orWhere('note', 'like', "%{$search}%")
                    ->orWhereHas('payment.order', fn ($oq) => $oq->where('order_number', 'like', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('new_status', $status);
        }

        if ($method = $request->input('payment_method')) {
            $query->whereHas('payment', fn ($pq) => $pq->where('payment_method', $method));
        }

        if ($fromDate = $request->input('from_date')) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        if ($toDate = $request->input('to_date')) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $transactions = $query->latest()->paginate(12)->withQueryString();

        $userPaymentsQuery = \App\Models\Payment::whereHas('order', fn ($q) => $q->where('user_id', $userId));
        $stats = [
            'total_transactions' => PaymentTransaction::whereHas('payment.order', fn ($q) => $q->where('user_id', $userId))->count(),
            'paid_total' => (float) (clone $userPaymentsQuery)->where('status', 'paid')->sum('amount'),
            'paid_count' => (clone $userPaymentsQuery)->where('status', 'paid')->count(),
            'pending_count' => (clone $userPaymentsQuery)->where('status', 'pending')->count(),
        ];

        return view('pages.account.transactions', compact('transactions', 'stats'));
    }

    public function showOrder(string $orderNumber): View
    {
        $order = Auth::user()->orders()
            ->with(['items', 'payment.transactions'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        app(\App\Services\DelhiveryService::class)->refreshTrackingIfStale($order);

        return view('pages.account.order-detail', compact('order'));
    }

    public function cancelOrder(string $orderNumber): RedirectResponse
    {
        $order = Auth::user()->orders()
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if ($order->status !== 'pending') {
            return back()->with('error', 'Only pending orders can be cancelled online. Please contact support for assistance.');
        }

        $this->orderService->updateOrder(
            $order,
            'cancelled',
            null,
            null,
            'Cancelled by customer from My Account.',
            Auth::id()
        );

        return back()->with('success', "Order {$order->order_number} has been cancelled.");
    }

    public function addresses(): View
    {
        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->latest()->get();

        return view('pages.account.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'label' => ['nullable', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address_line_1' => ['required', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'country' => ['required', 'string', 'max:100'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $isDefault = $request->boolean('is_default') || $user->addresses()->count() === 0;

        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create($validated + ['is_default' => $isDefault]);

        return back()->with('success', 'Address saved to your address book.');
    }

    public function setDefaultAddress(Address $address): RedirectResponse
    {
        abort_if($address->user_id !== Auth::id(), 403);

        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return back()->with('success', 'Default shipping address updated.');
    }

    public function destroyAddress(Address $address): RedirectResponse
    {
        abort_if($address->user_id !== Auth::id(), 403);
        $address->delete();

        return back()->with('success', 'Address removed.');
    }
}
