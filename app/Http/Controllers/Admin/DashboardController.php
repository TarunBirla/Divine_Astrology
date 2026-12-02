<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $verifiedRevenue = (float) Payment::where('status', 'paid')->sum('amount');
        $pendingPaymentsCount = Payment::where('status', 'pending')->count();
        $totalOrders = Order::count();
        $pendingOrders = Order::whereIn('status', ['pending', 'confirmed', 'processing', 'packed'])->count();
        $completedOrders = Order::where('status', 'delivered')->count();
        $totalCustomers = User::where('is_admin', false)->count();
        $totalProducts = Product::count();

        $lowStockProducts = Product::where('track_inventory', true)
            ->whereColumn('stock_quantity', '<=', 'low_stock_threshold')
            ->orderBy('stock_quantity')
            ->take(6)
            ->get();

        $recentOrders = Order::with('payment')->latest()->take(6)->get();
        $recentCustomers = User::where('is_admin', false)->latest()->take(5)->get();
        $topProducts = Product::orderByDesc('sales_count')->take(5)->get();

        $pendingBookingsCount = Schema::hasTable('enquiries')
            ? Enquiry::where('type', 'booking')->where('status', 'new')->count()
            : 0;
        $recentBookings = Schema::hasTable('enquiries')
            ? Enquiry::where('type', 'booking')->latest()->take(5)->get()
            : collect();

        // Last 7 days order revenue chart
        $salesSeries = collect();
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dayTotal = (float) Order::whereDate('created_at', $day)
                ->where('status', '!=', 'cancelled')
                ->sum('grand_total');
            $salesSeries->push([
                'label' => $day->format('d M'),
                'amount' => $dayTotal,
            ]);
        }

        return view('admin.dashboard', compact(
            'verifiedRevenue',
            'pendingPaymentsCount',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalCustomers',
            'totalProducts',
            'lowStockProducts',
            'recentOrders',
            'recentCustomers',
            'topProducts',
            'salesSeries',
            'pendingBookingsCount',
            'recentBookings'
        ));
    }
}
