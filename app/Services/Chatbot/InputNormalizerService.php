<?php

namespace App\Services\Chatbot;

use Carbon\Carbon;
use Throwable;

class InputNormalizerService
{
    public const MAX_INPUT_LENGTH = 500;

    /**
     * Normalize raw customer text safely without external AI APIs.
     *
     * @return array{
     *     raw: string,
     *     cleaned: string,
     *     normalized: string,
     *     tokens: array<int, string>,
     *     entities: array{
     *         order_number: ?string,
     *         email: ?string,
     *         phone: ?string,
     *         budget_max: ?float,
     *         date: ?string
     *     }
     * }
     */
    public function normalize(string $rawInput): array
    {
        $utf8 = mb_convert_encoding($rawInput, 'UTF-8', 'UTF-8');
        // Remove invisible control chars except normal spaces/newlines
        $withoutControl = (string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $utf8);
        $stripped = trim(strip_tags($withoutControl));
        $cleaned = mb_substr($stripped, 0, self::MAX_INPUT_LENGTH, 'UTF-8');

        $entities = $this->extractEntities($cleaned);

        $lower = mb_strtolower($cleaned, 'UTF-8');
        // Remove thousands separator commas inside numbers (e.g., "2,000" -> "2000")
        $lower = (string) preg_replace('/(?<=\d),(?=\d)/u', '', $lower);
        // Replace currency glyph with spaced word or strip cleanly
        $lower = str_replace('₹', ' rs ', $lower);

        // Preserve hyphens inside order numbers / SKUs, @ and . inside emails; strip decorative punctuation
        $lower = (string) preg_replace('/[^\p{L}\p{N}\s@._-]/u', ' ', $lower);
        $lower = (string) preg_replace('/(?<!\S)[._-]+|[._-]+(?!\S)/u', ' ', $lower);
        $normalized = trim((string) preg_replace('/\s+/u', ' ', $lower));

        $tokens = $normalized === '' ? [] : array_values(array_filter(explode(' ', $normalized)));

        return [
            'raw' => $cleaned,
            'cleaned' => $cleaned,
            'normalized' => $normalized,
            'tokens' => $tokens,
            'entities' => $entities,
        ];
    }

    /**
     * Extract structured rule-based entities (order number, email, phone, budget, date).
     */
    public function extractEntities(string $cleaned): array
    {
        $orderNumber = null;
        if (preg_match('/\b(DA-\d{8}-[A-Z0-9]{4,10})\b/i', $cleaned, $m)) {
            $orderNumber = strtoupper($m[1]);
        }

        $email = null;
        if (preg_match('/([A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,})/i', $cleaned, $m)) {
            $email = strtolower($m[1]);
        }

        $phone = null;
        if ($orderNumber === null && preg_match('/(?<!\d)(?:\+?91[\s\-]?)?([6-9]\d{9})(?!\d)/', $cleaned, $m)) {
            $phone = $m[1];
        } elseif ($orderNumber === null && preg_match('/^\s*\+?[\d\s\-]{7,18}\s*$/', $cleaned)) {
            $digits = preg_replace('/\D+/', '', $cleaned);
            if ($digits !== null && strlen($digits) >= 7 && strlen($digits) <= 15) {
                $phone = $digits;
            }
        }

        $budgetMax = $this->extractBudget($cleaned);
        $date = $this->extractDate($cleaned);

        return [
            'order_number' => $orderNumber,
            'email' => $email,
            'phone' => $phone,
            'budget_max' => $budgetMax,
            'date' => $date,
        ];
    }

    private function extractBudget(string $text): ?float
    {
        $compact = (string) preg_replace('/(?<=\d),(?=\d)/', '', $text);

        if (preg_match('/\b(?:under|below|within|upto|up\s*to|max|maximum|budget(?:\s*is)?|less\s*than|ke\s*andar|tak)\s*(?:rs\.?|inr|₹)?\s*(\d{2,6})\b/i', $compact, $m)) {
            return (float) $m[1];
        }

        if (preg_match('/(?:rs\.?|inr|₹)\s*(\d{2,6})\s*(?:ke\s*andar|tak|under|below|max)?/i', $compact, $m)) {
            return (float) $m[1];
        }

        // Plain numeric reply like "2000" or "1500"
        if (preg_match('/^\s*(\d{3,6})\s*$/', $compact, $m)) {
            return (float) $m[1];
        }

        return null;
    }

    private function extractDate(string $text): ?string
    {
        try {
            if (preg_match('/\b(20\d{2}-\d{2}-\d{2})\b/', $text, $m)) {
                return Carbon::createFromFormat('Y-m-d', $m[1])->format('Y-m-d');
            }

            if (preg_match('/\b(\d{1,2})[\/\-](\d{1,2})[\/\-](20\d{2})\b/', $text, $m)) {
                return Carbon::createFromDate((int) $m[3], (int) $m[2], (int) $m[1])->format('Y-m-d');
            }

            if (preg_match('/\b(\d{1,2})\s+(jan(?:uary)?|feb(?:ruary)?|mar(?:ch)?|apr(?:il)?|may|jun(?:e)?|jul(?:y)?|aug(?:ust)?|sep(?:t(?:ember)?)?|oct(?:ober)?|nov(?:ember)?|dec(?:ember)?)(?:\s+(20\d{2}))?\b/i', $text, $m)) {
                $year = ! empty($m[3]) ? (int) $m[3] : (int) now()->year;
                $parsed = Carbon::parse("{$m[1]} {$m[2]} {$year}");
                if (empty($m[3]) && $parsed->isBefore(now()->startOfDay())) {
                    $parsed->addYear();
                }

                return $parsed->format('Y-m-d');
            }

            $lower = strtolower($text);
            if (preg_match('/\b(today|aaj)\b/', $lower)) {
                return now()->format('Y-m-d');
            }
            if (preg_match('/\b(tomorrow|kal)\b/', $lower)) {
                return now()->addDay()->format('Y-m-d');
            }
        } catch (Throwable $e) {
            return null;
        }

        return null;
    }
}
