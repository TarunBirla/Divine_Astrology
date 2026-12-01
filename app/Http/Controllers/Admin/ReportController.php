<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        $verifiedRevenue = (float) Payment::where('status', 'paid')->sum('amount');
        $pendingPaymentAmount = (float) Payment::where('status', 'pending')->sum('amount');
        $totalOrders = Order::count();
        $averageOrderValue = $totalOrders > 0 ? round((float) Order::where('status', '!=', 'cancelled')->avg('grand_total'), 2) : 0;

        $ordersByStatus = Order::select('status', DB::raw('count(*) as total_count'), DB::raw('sum(grand_total) as total_amount'))
            ->groupBy('status')
            ->get();

        $topSellingProducts = Product::orderByDesc('sales_count')->take(10)->get();
        $topCustomers = User::where('is_admin', false)
            ->withCount('orders')
            ->withSum('orders', 'grand_total')
            ->orderByDesc('orders_sum_grand_total')
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'verifiedRevenue',
            'pendingPaymentAmount',
            'totalOrders',
            'averageOrderValue',
            'ordersByStatus',
            'topSellingProducts',
            'topCustomers'
        ));
    }
}
