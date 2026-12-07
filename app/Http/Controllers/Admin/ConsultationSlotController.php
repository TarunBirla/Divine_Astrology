<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ConsultationSlot;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConsultationSlotController extends Controller
{
    public const DEFAULT_TIMES = [
        '10:00 AM',
        '11:00 AM',
        '12:00 PM',
        '02:00 PM',
        '03:30 PM',
        '05:00 PM',
        '06:30 PM',
    ];

    public function index(Request $request): View
    {
        $query = ConsultationSlot::with('booking')->orderBy('slot_date')->orderBy('id');

        if ($date = trim((string) $request->input('date'))) {
            $query->whereDate('slot_date', $date);
        }

        if ($status = trim((string) $request->input('status'))) {
            if ($status === 'booked') {
                $query->where('is_booked', true);
            } elseif ($status === 'available') {
                $query->where('is_booked', false)->where('is_active', true);
            } elseif ($status === 'hidden') {
                $query->where('is_active', false);
            }
        }

        if ($search = trim((string) $request->input('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('start_time', 'like', "%{$search}%")
                    ->orWhere('slot_date', 'like', "%{$search}%")
                    ->orWhereHas('booking', fn ($bq) => $bq->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"));
            });
        }

        $slots = $query->paginate(20)->withQueryString();

        return view('admin.slots.index', compact('slots'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slot_date' => ['required', 'date'],
            'start_time' => ['required', 'string', 'max:32'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:240'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        ConsultationSlot::updateOrCreate(
            [
                'slot_date' => $validated['slot_date'],
                'start_time' => trim($validated['start_time']),
            ],
            [
                'duration_minutes' => (int) ($validated['duration_minutes'] ?? 50),
                'price' => (float) $validated['price'],
                'is_active' => true,
            ]
        );

        return back()->with('success', 'Consultation slot saved.');
    }

    public function bulkGenerate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_date' => ['required', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
            'duration_minutes' => ['nullable', 'integer', 'min:15', 'max:240'],
            'price' => ['required', 'numeric', 'min:0'],
        ]);

        $start = Carbon::parse($validated['from_date'])->startOfDay();
        $end = ! empty($validated['to_date']) ? Carbon::parse($validated['to_date'])->startOfDay() : $start->copy();

        if ($start->diffInDays($end) > 31) {
            return back()->with('error', 'Please generate at most 31 days at a time.');
        }

        $created = 0;
        for ($day = $start->copy(); $day->lte($end); $day->addDay()) {
            foreach (self::DEFAULT_TIMES as $time) {
                $slot = ConsultationSlot::firstOrCreate(
                    [
                        'slot_date' => $day->format('Y-m-d'),
                        'start_time' => $time,
                    ],
                    [
                        'duration_minutes' => (int) ($validated['duration_minutes'] ?? 50),
                        'price' => (float) $validated['price'],
                        'is_booked' => false,
                        'is_active' => true,
                    ]
                );
                if ($slot->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        return back()->with('success', "{$created} consultation slot(s) generated successfully.");
    }

    public function update(Request $request, ConsultationSlot $slot): RedirectResponse
    {
        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:240'],
            'is_active' => ['nullable', 'boolean'],
            'is_booked' => ['nullable', 'boolean'],
        ]);

        $slot->update([
            'price' => (float) $validated['price'],
            'duration_minutes' => (int) $validated['duration_minutes'],
            'is_active' => $request->boolean('is_active'),
            'is_booked' => $request->boolean('is_booked'),
        ]);

        return back()->with('success', 'Slot updated.');
    }

    public function destroy(ConsultationSlot $slot): RedirectResponse
    {
        if ($slot->is_booked) {
            return back()->with('error', 'Cannot delete an already booked slot. Mark it unbooked first if cancelled.');
        }

        $slot->delete();

        return back()->with('success', 'Slot removed.');
    }
}
