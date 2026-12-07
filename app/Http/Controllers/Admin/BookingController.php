<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Enquiry::where('type', 'booking')->latest();

        if ($status = trim((string) $request->input('status'))) {
            $query->where('status', $status);
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $bookings = $query->with('slot')->paginate(20)->withQueryString();
        $counts = [
            'all' => Enquiry::where('type', 'booking')->count(),
            'new' => Enquiry::where('type', 'booking')->where('status', 'new')->count(),
            'confirmed' => Enquiry::where('type', 'booking')->where('status', 'confirmed')->count(),
            'in_review' => Enquiry::where('type', 'booking')->where('status', 'in_review')->count(),
            'resolved' => Enquiry::where('type', 'booking')->where('status', 'resolved')->count(),
        ];

        return view('admin.bookings.index', compact('bookings', 'counts'));
    }

    public function update(Request $request, Enquiry $booking): RedirectResponse
    {
        abort_unless($booking->type === 'booking', 404);

        $validated = $request->validate([
            'status' => ['required', 'in:new,confirmed,in_review,resolved'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking->update($validated);

        return back()->with('success', 'Consultation booking updated.');
    }
}
