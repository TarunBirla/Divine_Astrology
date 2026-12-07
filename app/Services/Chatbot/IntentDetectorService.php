<?php

namespace App\Services\Chatbot;

use App\Models\ChatbotIntent;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class IntentDetectorService
{
    public const CACHE_KEY = 'chatbot.active_intents_with_keywords';

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Detect best matching intent using configurable MySQL keywords, synonyms, weights, and priorities.
     *
     * @param  array{normalized: string, tokens: array<int, string>, entities: array}  $normalizedInput
     * @return array{
     *     intent: ?ChatbotIntent,
     *     intent_slug: string,
     *     score: float,
     *     matched_keywords: array<int, string>,
     *     candidates: array<int, array{slug: string, score: float, priority: int, rank: float}>
     * }
     */
    public function detect(array $normalizedInput): array
    {
        $normalized = $normalizedInput['normalized'] ?? '';
        $entities = $normalizedInput['entities'] ?? [];

        if ($normalized === '' || ! Schema::hasTable('chatbot_intents')) {
            return $this->unknownResult(null);
        }

        $intents = $this->getActiveIntents();
        $unknownIntent = $intents->firstWhere('slug', 'unknown');
        $candidates = [];

        foreach ($intents as $intent) {
            if ($intent->slug === 'unknown') {
                continue;
            }

            $matchedHits = [];
            $matchedKeywords = [];
            $matchedNormalizedSet = [];

            foreach ($intent->activeKeywords as $kw) {
                $kwNormalized = trim((string) $kw->normalized_keyword);
                if ($kwNormalized === '') {
                    continue;
                }

                $hitMultiplier = $this->evaluateKeywordMatch(
                    $normalized,
                    $kwNormalized,
                    (string) $kw->match_type
                );

                if ($hitMultiplier > 0 && ! isset($matchedNormalizedSet[$kwNormalized])) {
                    $matchedNormalizedSet[$kwNormalized] = true;
                    $matchedHits[] = round($hitMultiplier * (float) $kw->weight, 4);
                    $matchedKeywords[] = $kw->keyword;
                }
            }

            // Deterministic entity boost without external AI
            if ($intent->slug === 'order_tracking' && ! empty($entities['order_number'])) {
                $matchedHits[] = 3.5;
                $matchedKeywords[] = 'entity:order_number';
            }

            $score = 0.0;
            if ($matchedHits !== []) {
                rsort($matchedHits);
                $bestHit = array_shift($matchedHits);
                $score = $bestHit + (0.25 * array_sum($matchedHits));
            }

            if ($score >= max(0.1, (float) $intent->confidence_threshold)) {
                $rank = round($score + ($intent->priority / 30), 4);
                $candidates[] = [
                    'intent' => $intent,
                    'slug' => $intent->slug,
                    'score' => round($score, 2),
                    'priority' => (int) $intent->priority,
                    'rank' => $rank,
                    'matched_keywords' => $matchedKeywords,
                ];
            }
        }

        if ($candidates === []) {
            return $this->unknownResult($unknownIntent);
        }

        usort($candidates, function (array $a, array $b) {
            if ($a['rank'] !== $b['rank']) {
                return $b['rank'] <=> $a['rank'];
            }
            if ($a['priority'] !== $b['priority']) {
                return $b['priority'] <=> $a['priority'];
            }

            return $b['score'] <=> $a['score'];
        });

        $winner = $candidates[0];

        return [
            'intent' => $winner['intent'],
            'intent_slug' => $winner['slug'],
            'score' => $winner['score'],
            'matched_keywords' => $winner['matched_keywords'],
            'candidates' => array_map(fn (array $c) => [
                'slug' => $c['slug'],
                'score' => $c['score'],
                'priority' => $c['priority'],
                'rank' => $c['rank'],
            ], array_slice($candidates, 0, 5)),
        ];
    }

    private function evaluateKeywordMatch(string $text, string $keyword, string $matchType): float
    {
        return match ($matchType) {
            'exact' => $text === $keyword ? 3.0 : 0.0,
            'phrase' => $this->matchesBoundary($text, $keyword)
                ? (str_contains($keyword, ' ') ? 2.2 : 1.7)
                : 0.0,
            'regex' => $this->matchesSafeRegex($text, $keyword) ? 2.2 : 0.0,
            default => $this->evaluateContains($text, $keyword),
        };
    }

    private function evaluateContains(string $text, string $keyword): float
    {
        if ($this->matchesBoundary($text, $keyword)) {
            return str_contains($keyword, ' ') ? 1.8 : 1.35;
        }

        if (mb_strlen($keyword, 'UTF-8') >= 4 && str_contains($text, $keyword)) {
            return 1.0;
        }

        return 0.0;
    }

    private function matchesBoundary(string $text, string $keyword): bool
    {
        $quoted = preg_quote($keyword, '/');

        return (bool) preg_match('/(?<!\p{L}|\p{N})' . $quoted . '(?!\p{L}|\p{N})/u', $text);
    }

    private function matchesSafeRegex(string $text, string $pattern): bool
    {
        if (mb_strlen($pattern, 'UTF-8') > 120) {
            return false;
        }

        $delimited = '/' . str_replace('/', '\/', $pattern) . '/iu';
        if (@preg_match($delimited, '') === false) {
            return false;
        }

        return @preg_match($delimited, $text) === 1;
    }

    private function getActiveIntents(): Collection
    {
        return Cache::remember(self::CACHE_KEY, 300, function () {
            return ChatbotIntent::active()
                ->with(['activeKeywords'])
                ->orderedByPriority()
                ->get();
        });
    }

    private function unknownResult(?ChatbotIntent $unknownIntent): array
    {
        return [
            'intent' => $unknownIntent,
            'intent_slug' => 'unknown',
            'score' => 0.0,
            'matched_keywords' => [],
            'candidates' => [],
        ];
    }
}
