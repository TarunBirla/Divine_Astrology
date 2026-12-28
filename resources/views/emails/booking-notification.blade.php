<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Consultation Booking — Crystal ऊर्जा</title>
</head>
<body style="margin:0;padding:24px;background:#FAF7F2;font-family:Arial,Helvetica,sans-serif;color:#2A1E2E;">
    <div style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E6DCEB;border-radius:16px;overflow:hidden;">
        <div style="background:#4A2852;color:#FFFFFF;padding:22px 28px;">
            <h1 style="margin:0;font-size:22px;font-weight:600;">Crystal ऊर्जा</h1>
            <p style="margin:4px 0 0;font-size:12px;color:#E6C792;letter-spacing:1px;text-transform:uppercase;">
                {{ $isAdminCopy ? 'New Consultation & Payment Notification' : 'Your Consultation Request Is Confirmed' }}
            </p>
        </div>

        <div style="padding:26px 28px;font-size:14px;line-height:1.6;">
            <p style="margin-top:0;">
                @if ($isAdminCopy)
                    Hello Admin,<br>A new consultation slot has been booked on <strong>Crystal ऊर्जा</strong>. Details below:
                @else
                    Namaste <strong>{{ $booking->name }}</strong>,<br>Thank you for booking your consultation with <strong>Crystal ऊर्जा</strong>. Our team &amp; specialist will connect with you at your scheduled slot.
                @endif
            </p>

            <table style="width:100%;border-collapse:collapse;margin:18px 0;background:#FAF7F2;border:1px solid #E6DCEB;">
                <tr>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;color:#6E5A75;font-size:12px;">Client Name</td>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;font-weight:600;">{{ $booking->name }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;color:#6E5A75;font-size:12px;">Email / Phone</td>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;">{{ $booking->email }} &bull; {{ $booking->phone }}</td>
                </tr>
                <tr>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;color:#6E5A75;font-size:12px;">Session Type</td>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;font-weight:600;">{{ $booking->resolved_practice ?? 'Personal Consultation' }}</td>
                </tr>
                @if ($booking->resolved_date)
                    <tr>
                        <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;color:#6E5A75;font-size:12px;">Date</td>
                        <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;font-weight:600;">{{ $booking->resolved_date }}</td>
                    </tr>
                @endif
                <tr>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;color:#6E5A75;font-size:12px;">Session Duration</td>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;font-weight:600;">
                        {{ $booking->resolved_time ?: ($slot ? ($slot->time_range . ' (' . $slot->duration_minutes . ' min)') : ((((float) ($booking->consultation_price ?? 1100) <= 250) ? '10' : '40') . ' min session')) }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;color:#6E5A75;font-size:12px;">Consultation Fee</td>
                    <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;font-weight:700;color:#4A2852;">
                        ₹{{ number_format((float) ($booking->consultation_price ?? config('divine.consultation_price', 1100)), 2) }}
                    </td>
                </tr>
                @if ($booking->payment_reference)
                    <tr>
                        <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;color:#6E5A75;font-size:12px;">Payment Reference</td>
                        <td style="padding:10px 14px;border-bottom:1px solid #E6DCEB;font-family:monospace;">{{ $booking->payment_reference }}</td>
                    </tr>
                @endif
                @if ($booking->resolved_notes)
                    <tr>
                        <td style="padding:10px 14px;color:#6E5A75;font-size:12px;">Notes</td>
                        <td style="padding:10px 14px;">{{ $booking->resolved_notes }}</td>
                    </tr>
                @endif
            </table>

            <p style="font-size:12px;color:#6E5A75;margin-bottom:0;">
                With warm blessings,<br><strong>Crystal ऊर्जा Team</strong> &bull; WhatsApp: {{ config('divine.whatsapp_display', '+91 9315695557') }}
            </p>
        </div>
    </div>
</body>
</html>
