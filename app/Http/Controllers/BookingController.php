<?php

namespace App\Http\Controllers;

use App\Mail\BookingNotificationMail;
use App\Models\ConsultationSlot;
use App\Models\Enquiry;
use App\Models\Setting;
use App\Services\RazorpayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class BookingController extends Controller
{
    public function __construct(private readonly RazorpayService $razorpayService)
    {
    }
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
            'razorpay' => $this->razorpayService->getConfig(),
        ]);
    }

    public function createRazorpayOrder(Request $request): JsonResponse
    {
        $practiceNames = array_column(self::PRACTICES, 'key');

        $validated = $request->validate([
            'consultation_plan' => ['nullable', 'string', 'in:personal_40,crystal_10'],
            'practice' => ['nullable', 'string', 'in:' . implode(',', $practiceNames)],
            'slot_id' => ['nullable', 'integer', 'exists:consultation_slots,id'],
        ]);

        $requestedPlan = $validated['consultation_plan'] ?? null;
        $practice = $validated['practice']
            ?? ($requestedPlan === 'crystal_10' ? 'Crystal Consultation' : 'Personal Consultation');
        $isCrystalPlan = $requestedPlan === 'crystal_10' || ($requestedPlan === null && $practice === 'Crystal Consultation');

        $fee = $isCrystalPlan
            ? (float) config('divine.crystal_consultation_price', 250)
            : (float) config('divine.consultation_price', 1100);

        if (Schema::hasTable('consultation_slots') && ! empty($validated['slot_id'])) {
            $slot = ConsultationSlot::find((int) $validated['slot_id']);
            if (! $slot || $slot->is_booked || ! $slot->is_active) {
                return response()->json([
                    'ok' => false,
                    'message' => 'This time slot is already booked. Please select another available slot.',
                ], 422);
            }
            if (! $isCrystalPlan) {
                $fee = (float) $slot->price;
            }
        }

        try {
            $rzpOrder = $this->razorpayService->createOrder(
                $fee,
                'CON-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                [
                    'type' => 'consultation',
                    'plan' => $requestedPlan ?: ($isCrystalPlan ? 'crystal_10' : 'personal_40'),
                    'brand' => 'Crystal Urja',
                ]
            );

            $demoPaymentId = null;
            $demoSignature = null;
            if (! empty($rzpOrder['is_demo'])) {
                $demoPaymentId = 'pay_demo_' . strtoupper(Str::random(14));
                $demoSignature = $this->razorpayService->signDemoPayment($rzpOrder['order_id'], $demoPaymentId);
            }

            return response()->json([
                'ok' => true,
                'order_id' => $rzpOrder['order_id'],
                'amount' => $rzpOrder['amount_paise'],
                'currency' => $rzpOrder['currency'],
                'key_id' => $rzpOrder['key_id'],
                'is_demo' => (bool) $rzpOrder['is_demo'],
                'demo_payment_id' => $demoPaymentId,
                'demo_signature' => $demoSignature,
            ]);
        } catch (Throwable $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function verifyRazorpayPayment(Request $request): JsonResponse
    {
        $practiceNames = array_column(self::PRACTICES, 'key');

        $validated = $request->validate([
            'consultation_plan' => ['nullable', 'string', 'in:personal_40,crystal_10'],
            'practice' => ['nullable', 'string', 'in:' . implode(',', $practiceNames)],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'slot_id' => ['nullable', 'integer', 'exists:consultation_slots,id'],
            'preferred_time' => ['nullable', 'string', 'max:60'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'message' => ['nullable', 'string', 'max:4000'],
            'consent' => ['accepted'],
            'razorpay_order_id' => ['required', 'string', 'max:120'],
            'razorpay_payment_id' => ['required', 'string', 'max:120'],
            'razorpay_signature' => ['required', 'string', 'max:255'],
        ]);

        $rzpOrderId = trim((string) $validated['razorpay_order_id']);
        $rzpPaymentId = trim((string) $validated['razorpay_payment_id']);
        $rzpSignature = trim((string) $validated['razorpay_signature']);

        if (! $this->razorpayService->verifySignature($rzpOrderId, $rzpPaymentId, $rzpSignature)) {
            return response()->json(['ok' => false, 'message' => 'Razorpay payment signature verification failed.'], 422);
        }

        $rzpConfig = $this->razorpayService->getConfig();
        $gatewayDetails = $this->razorpayService->fetchPaymentDetails($rzpPaymentId);

        $validated['payment_reference'] = $rzpPaymentId;
        $validated['payment_status'] = 'paid';
        $validated['booking_status'] = 'confirmed';
        $validated['razorpay_order_id'] = $rzpOrderId;
        $validated['razorpay_mode'] = ! empty($rzpConfig['is_demo']) ? 'demo' : 'live';
        $validated['gateway_method'] = $gatewayDetails['method'] ?? null;

        [$booking, $slot] = $this->createBookingRecord($validated, 'Website /book (Razorpay)');

        $this->dispatchBookingEmails($booking, $slot);

        session()->flash('success', "Your consultation booking & Razorpay payment ({$rzpPaymentId}) are confirmed! Confirmation email has been sent to you and our team.");

        return response()->json([
            'ok' => true,
            'redirect_url' => route('booking.create'),
            'booking_id' => $booking->id,
            'payment_reference' => $rzpPaymentId,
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
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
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
            ->with('success', 'Your consultation request is confirmed! Confirmation email has been sent to you and our team.');
    }

    public function storeFromAssistant(Request $request): JsonResponse
    {
        $practiceNames = array_column(self::PRACTICES, 'key');

        $validated = $request->validate([
            'consultation_plan' => ['nullable', 'string', 'in:personal_40,crystal_10'],
            'practice' => ['nullable', 'string', 'in:' . implode(',', $practiceNames)],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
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
            'message' => 'Your consultation booking has been confirmed! Email confirmation has been sent to you and our team.',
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
            $preferredDate = ! empty($validated['preferred_date']) ? $validated['preferred_date'] : null;
            $duration = $isCrystalPlan
                ? (int) config('divine.crystal_consultation_duration', 10)
                : (int) config('divine.consultation_duration', 40);
            $fee = $isCrystalPlan
                ? (float) config('divine.crystal_consultation_price', 250)
                : (float) config('divine.consultation_price', 1100);
            $preferredTime = ! empty($validated['preferred_time'])
                ? $validated['preferred_time']
                : ($duration . ' min consultation');

            if (Schema::hasTable('consultation_slots') && ! empty($validated['slot_id'])) {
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
            }

            $formattedMessage = implode("\n", array_filter([
                "Source: {$source}",
                "Practice: {$practice}",
                "Mode: Online Consultation ({$duration} Min)",
                $preferredDate ? "Preferred Date: {$preferredDate}" : null,
                ! empty($validated['preferred_time']) ? "Slot / Time (IST): {$preferredTime}" : null,
                'Fee: ₹' . number_format($fee, 2),
                ! empty($validated['razorpay_order_id']) ? "Razorpay Order ID: {$validated['razorpay_order_id']}" : null,
                ! empty($validated['payment_reference']) ? "Payment Ref / ID: {$validated['payment_reference']}" : null,
                ! empty($validated['gateway_method']) ? 'Payment Channel: ' . strtoupper((string) $validated['gateway_method']) : null,
                ! empty($validated['razorpay_mode']) ? 'Gateway Mode: ' . strtoupper((string) $validated['razorpay_mode']) : null,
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
                'payment_status' => $validated['payment_status'] ?? (! empty($validated['payment_reference']) ? 'submitted' : 'pending'),
                'message' => $formattedMessage,
                'status' => $validated['booking_status'] ?? ($slot ? 'confirmed' : 'new'),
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
        $rawAdmins = (string) config('divine.admin_mail', 'vippul.vasudeva@crystalurja.in,ankita.garg@crystalurja.in');
        $adminEmails = array_values(array_filter(
            array_map('trim', explode(',', $rawAdmins)),
            fn (string $email) => filter_var($email, FILTER_VALIDATE_EMAIL) !== false
        ));

        try {
            if (! empty($booking->email)) {
                Mail::to($booking->email)->send(new BookingNotificationMail($booking, $slot, false));
            }
            if ($adminEmails !== []) {
                Mail::to($adminEmails)->send(new BookingNotificationMail($booking, $slot, true));
            }
        } catch (Throwable $e) {
            Log::warning('Booking email dispatch failed: ' . $e->getMessage(), ['booking_id' => $booking->id]);
        }
    }
}
