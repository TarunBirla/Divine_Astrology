<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public const PRACTICES = [
        ['key' => 'Numerology Reading', 'icon' => 'sparkles', 'desc' => 'Discover patterns in your numbers and deeper clarity for your path.'],
        ['key' => 'Tarot Guidance', 'icon' => 'moon', 'desc' => 'Find a fresh, compassionate perspective on life and choices ahead.'],
        ['key' => 'Candle Healing', 'icon' => 'flame', 'desc' => 'Create space for stillness, mindful intentions, and inner calm.'],
        ['key' => 'Pendulum Reading', 'icon' => 'gem', 'desc' => 'Explore your questions through intuitive, grounded reflection.'],
        ['key' => 'Crystal Consultation', 'icon' => 'hexagon', 'desc' => 'Select natural crystals and Rudraksha aligned with your intentions.'],
    ];

    public function create(): View
    {
        return view('pages.book', [
            'practices' => self::PRACTICES,
            'minDate' => now()->format('Y-m-d'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $practiceNames = array_column(self::PRACTICES, 'key');

        $validated = $request->validate([
            'practice' => ['required', 'string', 'in:' . implode(',', $practiceNames)],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'in:Flexible,Morning,Afternoon,Evening'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'message' => ['nullable', 'string', 'max:4000'],
            'consent' => ['accepted'],
        ]);

        $formattedMessage = implode("\n", array_filter([
            "Practice: {$validated['practice']}",
            'Mode: Online (arrangements agreed directly)',
            "Preferred Date: {$validated['preferred_date']}",
            "Preferred Time (IST): {$validated['preferred_time']}",
            ! empty($validated['message']) ? "\nClient Notes:\n{$validated['message']}" : null,
        ]));

        Enquiry::create([
            'type' => 'booking',
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'],
            'subject' => "Appointment Request: {$validated['practice']}",
            'practice' => $validated['practice'],
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'message' => $formattedMessage,
            'status' => 'new',
        ]);

        return redirect()->route('booking.create')
            ->with('success', 'Your appointment request has been received. Ankita Garg & our team will connect with you shortly to confirm timing.');
    }

    public function storeFromAssistant(Request $request): \Illuminate\Http\JsonResponse
    {
        $practiceNames = array_column(self::PRACTICES, 'key');

        $validated = $request->validate([
            'practice' => ['required', 'string', 'in:' . implode(',', $practiceNames)],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'in:Flexible,Morning,Afternoon,Evening'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'message' => ['nullable', 'string', 'max:4000'],
        ]);

        $formattedMessage = implode("\n", array_filter([
            'Source: AI Assistant Chat',
            "Practice: {$validated['practice']}",
            'Mode: Online (arrangements agreed directly)',
            "Preferred Date: {$validated['preferred_date']}",
            "Preferred Time (IST): {$validated['preferred_time']}",
            ! empty($validated['message']) ? "\nClient Notes:\n{$validated['message']}" : null,
        ]));

        $booking = Enquiry::create([
            'type' => 'booking',
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'],
            'subject' => "Appointment Request: {$validated['practice']}",
            'practice' => $validated['practice'],
            'preferred_date' => $validated['preferred_date'],
            'preferred_time' => $validated['preferred_time'],
            'message' => $formattedMessage,
            'status' => 'new',
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Your consultation request has been received! Ankita Garg & our team will connect with you shortly to confirm your slot.',
            'booking' => [
                'id' => $booking->id,
                'practice' => $booking->practice,
                'preferred_date' => $booking->preferred_date?->format('d M Y'),
                'preferred_time' => $booking->preferred_time,
                'name' => $booking->name,
            ],
        ]);
    }
}
