<?php

namespace App\Http\Controllers;

use App\Mail\BookingNotificationMail;
use App\Models\ConsultationSlot;
use App\Models\Enquiry;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class BookingController extends Controller
{
    public const PLANS = [
        'personal_40' => [
            'key' => 'personal_40',
            'label' => 'Personal & Astrology Consultation',
            'badge' => '40 Min Session',
            'practice' => 'Personal Consultation',
        ],
        'crystal_10' => [
            'key' => 'crystal_10',
            'label' => 'Crystal Consultation',
            'badge' => '10 Min Quick Session',
            'practice' => 'Crystal Consultation',
        ],
    ];

    public const PRACTICES = [
        ['key' => 'Personal Consultation', 'icon' => 'sparkles', 'desc' => 'Holistic energy, crystal alignment, and spiritual reflection session.'],
        ['key' => 'Numerology Reading', 'icon' => 'sparkles', 'desc' => 'Discover patterns in your numbers and deeper clarity for your path.'],
        ['key' => 'Tarot Guidance', 'icon' => 'moon', 'desc' => 'Find a fresh, compassionate perspective on life and choices ahead.'],
        ['key' => 'Candle Healing', 'icon' => 'flame', 'desc' => 'Create space for stillness, mindful intentions, and inner calm.'],
        ['key' => 'Pendulum Reading', 'icon' => 'gem', 'desc' => 'Explore your questions through intuitive, grounded reflection.'],
        ['key' => 'Crystal Consultation', 'icon' => 'hexagon', 'desc' => 'Select natural crystals and Rudraksha aligned with your intentions.'],
    ];

    public function create(Request $request): View
    {
        $minDate = now()->format('Y-m-d');
        $defaultDate = $minDate;
        $initialSlots = collect();
        $upcomingDates = collect();

        if (Schema::hasTable('consultation_slots')) {
            $firstAvailable = ConsultationSlot::available()
                ->whereDate('slot_date', '>=', $minDate)
                ->orderBy('slot_date')
                ->first();

            if ($firstAvailable) {
                $defaultDate = $firstAvailable->slot_date->format('Y-m-d');
            }

            $initialSlots = $this->formatSlotsForDate($defaultDate);
            $upcomingDates = ConsultationSlot::active()
                ->whereDate('slot_date', '>=', $minDate)
                ->select('slot_date')
                ->distinct()
                ->orderBy('slot_date')
                ->take(10)
                ->pluck('slot_date')
                ->map(fn ($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'));
        }

        $upiId = Schema::hasTable('settings') ? Setting::getValue('manual_upi_id', 'divineastrology@upi') : 'divineastrology@upi';
        $bankDetails = Schema::hasTable('settings') ? Setting::getValue('manual_bank_details', '') : '';

        $defaultFee = (float) config('divine.consultation_price', 1100);
        $defaultDuration = (int) config('divine.consultation_duration', 40);
        $crystalFee = (float) config('divine.crystal_consultation_price', 250);
        $crystalDuration = (int) config('divine.crystal_consultation_duration', 10);

        $plans = [
            [
                'key' => 'personal_40',
                'label' => 'Astrology & Personal Consultation',
                'subtitle' => 'Full 1-on-1 spiritual, astrology & life guidance session',
                'duration' => $defaultDuration,
                'price' => $defaultFee,
                'practice' => 'Personal Consultation',
            ],
            [
                'key' => 'crystal_10',
                'label' => 'Crystal Consultation',
                'subtitle' => 'Focused session to select your right natural crystal or bracelet',
                'duration' => $crystalDuration,
                'price' => $crystalFee,
                'practice' => 'Crystal Consultation',
            ],
        ];

        $defaultPlan = $request->query('plan') === 'crystal_10' ? 'crystal_10' : 'personal_40';

        return view('pages.book', [
            'practices' => self::PRACTICES,
            'plans' => $plans,
            'defaultPlan' => $defaultPlan,
            'minDate' => $minDate,
            'defaultDate' => $defaultDate,
            'initialSlots' => $initialSlots,
            'upcomingDates' => $upcomingDates,
            'defaultFee' => $defaultFee,
            'defaultDuration' => $defaultDuration,
            'crystalFee' => $crystalFee,
            'crystalDuration' => $crystalDuration,
            'upiId' => $upiId,
            'bankDetails' => $bankDetails,
        ]);
    }

    public function slotsByDate(Request $request): JsonResponse
    {
        $date = trim((string) $request->query('date', now()->format('Y-m-d')));

        return response()->json([
            'date' => $date,
            'slots' => $this->formatSlotsForDate($date),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $practiceNames = array_column(self::PRACTICES, 'key');

        $validated = $request->validate([
            'consultation_plan' => ['nullable', 'string', 'in:personal_40,crystal_10'],
            'practice' => ['nullable', 'string', 'in:' . implode(',', $practiceNames)],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'slot_id' => ['nullable', 'integer', 'exists:consultation_slots,id'],
            'preferred_time' => ['nullable', 'string', 'max:60'],
            'payment_reference' => ['nullable', 'string', 'max:150'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'message' => ['nullable', 'string', 'max:4000'],
            'consent' => ['accepted'],
        ]);

        [$booking, $slot] = $this->createBookingRecord($validated, 'Website /book');

        $this->dispatchBookingEmails($booking, $slot);

        return redirect()->route('booking.create')
            ->with('success', 'Your consultation slot is booked! Confirmation email has been sent to you and our team.');
    }

    public function storeFromAssistant(Request $request): JsonResponse
    {
        $practiceNames = array_column(self::PRACTICES, 'key');

        $validated = $request->validate([
            'consultation_plan' => ['nullable', 'string', 'in:personal_40,crystal_10'],
            'practice' => ['nullable', 'string', 'in:' . implode(',', $practiceNames)],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'slot_id' => ['nullable', 'integer', 'exists:consultation_slots,id'],
            'preferred_time' => ['nullable', 'string', 'max:60'],
            'payment_reference' => ['nullable', 'string', 'max:150'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'message' => ['nullable', 'string', 'max:4000'],
        ]);

        [$booking, $slot] = $this->createBookingRecord($validated, 'AI Assistant Chat');

        $this->dispatchBookingEmails($booking, $slot);

        return response()->json([
            'ok' => true,
            'message' => 'Your consultation slot has been confirmed! Email confirmation has been sent to you and our team.',
            'booking' => [
                'id' => $booking->id,
                'practice' => $booking->practice,
                'preferred_date' => $booking->preferred_date?->format('d M Y'),
                'preferred_time' => $booking->preferred_time,
                'price' => (float) $booking->consultation_price,
                'name' => $booking->name,
            ],
        ]);
    }

    private function formatSlotsForDate(string $date): \Illuminate\Support\Collection
    {
        if (! Schema::hasTable('consultation_slots') || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return collect();
        }

        return ConsultationSlot::active()
            ->whereDate('slot_date', $date)
            ->orderBy('id')
            ->get()
            ->map(fn (ConsultationSlot $slot) => [
                'id' => $slot->id,
                'slot_date' => $slot->slot_date->format('Y-m-d'),
                'start_time' => $slot->start_time,
                'time_range' => $slot->time_range,
                'duration_minutes' => $slot->duration_minutes,
                'price' => (float) $slot->price,
                'is_booked' => (bool) $slot->is_booked,
            ])
            ->values();
    }

    private function createBookingRecord(array $validated, string $source): array
    {
        $requestedPlan = $validated['consultation_plan'] ?? null;
        $practice = $validated['practice']
            ?? ($requestedPlan === 'crystal_10' ? 'Crystal Consultation' : 'Personal Consultation');

        $isCrystalPlan = $requestedPlan === 'crystal_10' || ($requestedPlan === null && $practice === 'Crystal Consultation');

        return DB::transaction(function () use ($validated, $practice, $source, $isCrystalPlan) {
            $slot = null;
            $preferredDate = $validated['preferred_date'];
            $preferredTime = $validated['preferred_time'] ?? 'Flexible';
            $duration = $isCrystalPlan
                ? (int) config('divine.crystal_consultation_duration', 10)
                : (int) config('divine.consultation_duration', 40);
            $fee = $isCrystalPlan
                ? (float) config('divine.crystal_consultation_price', 250)
                : (float) config('divine.consultation_price', 1100);

            if (Schema::hasTable('consultation_slots')) {
                $dateHasAdminSlots = ConsultationSlot::active()
                    ->whereDate('slot_date', $preferredDate)
                    ->exists();

                if (! empty($validated['slot_id'])) {
                    $slot = ConsultationSlot::where('id', (int) $validated['slot_id'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($slot->is_booked || ! $slot->is_active) {
                        throw ValidationException::withMessages([
                            'slot_id' => 'This time slot is already booked. Please select another available slot.',
                        ]);
                    }

                    $preferredDate = $slot->slot_date->format('Y-m-d');
                    if ($isCrystalPlan) {
                        $duration = (int) config('divine.crystal_consultation_duration', 10);
                        $fee = (float) config('divine.crystal_consultation_price', 250);
                        $preferredTime = $slot->start_time . " ({$duration} min)";
                    } else {
                        $duration = (int) $slot->duration_minutes;
                        $fee = (float) $slot->price;
                        $preferredTime = $slot->time_range . " ({$duration} min)";
                    }
                } elseif ($dateHasAdminSlots) {
                    throw ValidationException::withMessages([
                        'slot_id' => 'Please select an available time slot for the chosen date.',
                    ]);
                }
            }

            $formattedMessage = implode("\n", array_filter([
                "Source: {$source}",
                "Practice: {$practice}",
                "Mode: Online Consultation ({$duration} Min)",
                "Preferred Date: {$preferredDate}",
                "Slot / Time (IST): {$preferredTime}",
                'Fee: ₹' . number_format($fee, 2),
                ! empty($validated['payment_reference']) ? "Payment Ref / UTR: {$validated['payment_reference']}" : null,
                ! empty($validated['message']) ? "\nClient Notes:\n{$validated['message']}" : null,
            ]));

            $booking = Enquiry::create([
                'type' => 'booking',
                'name' => $validated['name'],
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'],
                'subject' => "Appointment Request: {$practice}",
                'practice' => $practice,
                'preferred_date' => $preferredDate,
                'preferred_time' => $preferredTime,
                'consultation_slot_id' => $slot?->id,
                'consultation_price' => $fee,
                'payment_reference' => $validated['payment_reference'] ?? null,
                'payment_status' => ! empty($validated['payment_reference']) ? 'submitted' : 'pending',
                'message' => $formattedMessage,
                'status' => $slot ? 'confirmed' : 'new',
            ]);

            if ($slot) {
                $slot->update([
                    'is_booked' => true,
                    'booked_booking_id' => $booking->id,
                ]);
            }

            return [$booking, $slot];
        });
    }

    private function dispatchBookingEmails(Enquiry $booking, ?ConsultationSlot $slot): void
    {
        $adminEmail = trim((string) config('divine.admin_mail', 'infoharry@nimadtech.in'));

        try {
            if (! empty($booking->email)) {
                Mail::to($booking->email)->send(new BookingNotificationMail($booking, $slot, false));
            }
            if ($adminEmail !== '') {
                Mail::to($adminEmail)->send(new BookingNotificationMail($booking, $slot, true));
            }
        } catch (Throwable $e) {
            Log::warning('Booking email dispatch failed: ' . $e->getMessage(), ['booking_id' => $booking->id]);
        }
    }
}
