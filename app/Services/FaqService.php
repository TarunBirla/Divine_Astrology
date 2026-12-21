<?php

namespace App\Services;

use App\Models\ChatbotFaq;
use App\Models\Page;
use DOMDocument;
use DOMElement;
use Illuminate\Support\Facades\Schema;

class FaqService
{
    /**
     * Build grouped FAQ sections dynamically from the active 'faq' CMS page
     * (falling back to ChatbotFaq records, then static defaults).
     *
     * @return array<int, array{title: string, items: array<int, array{q: string, a: string}>}>
     */
    public function getFaqGroups(?Page $faqPage = null): array
    {
        if ($faqPage === null && Schema::hasTable('pages')) {
            $faqPage = Page::where('slug', 'faq')->where('is_active', true)->first();
        }

        if ($faqPage && trim(strip_tags((string) $faqPage->content)) !== '') {
            $parsed = $this->parseHtmlIntoGroups((string) $faqPage->content);
            if ($parsed !== []) {
                return $parsed;
            }
        }

        if (Schema::hasTable('chatbot_faqs')) {
            $dbFaqs = ChatbotFaq::active()->ordered()->get();
            if ($dbFaqs->isNotEmpty()) {
                return [
                    [
                        'title' => 'Frequently Asked Questions',
                        'items' => $dbFaqs->map(fn (ChatbotFaq $faq) => [
                            'q' => (string) $faq->question,
                            'a' => '<p>' . nl2br(e((string) $faq->answer)) . '</p>',
                        ])->values()->all(),
                    ],
                ];
            }
        }

        return $this->fallbackGroups();
    }

    /**
     * Return top N FAQs flattened in exact display order for the homepage preview.
     *
     * @return array<int, array{q: string, a: string}>
     */
    public function getTopFaqs(int $limit = 4, ?Page $faqPage = null): array
    {
        $items = [];

        foreach ($this->getFaqGroups($faqPage) as $group) {
            foreach ($group['items'] ?? [] as $item) {
                $items[] = $item;
                if (count($items) >= $limit) {
                    return $items;
                }
            }
        }

        return $items;
    }

    /**
     * Parse structured CMS HTML (<h3> section groups, <h4> questions, sibling nodes as answer)
     * into grouped FAQ items.
     *
     * @return array<int, array{title: string, items: array<int, array{q: string, a: string}>}>
     */
    public function parseHtmlIntoGroups(string $html): array
    {
        $trimmed = trim($html);
        if ($trimmed === '') {
            return [];
        }

        $previousState = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="da-faq-root">' . $trimmed . '</div></body></html>';
        $dom->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $root = $dom->getElementById('da-faq-root');
        if (! $root) {
            return [];
        }

        $groups = [];
        $currentGroupTitle = 'Frequently Asked Questions';
        $currentItems = [];
        $currentQuestion = null;
        $currentAnswerHtml = '';

        $flushItem = static function () use (&$currentQuestion, &$currentAnswerHtml, &$currentItems): void {
            if ($currentQuestion !== null && trim(strip_tags($currentAnswerHtml)) !== '') {
                $currentItems[] = [
                    'q' => $currentQuestion,
                    'a' => trim($currentAnswerHtml),
                ];
            }
            $currentQuestion = null;
            $currentAnswerHtml = '';
        };

        $flushGroup = static function () use (&$currentGroupTitle, &$currentItems, &$groups, $flushItem): void {
            $flushItem();
            if ($currentItems !== []) {
                $groups[] = [
                    'title' => $currentGroupTitle,
                    'items' => $currentItems,
                ];
            }
            $currentItems = [];
        };

        foreach ($root->childNodes as $node) {
            if ($node instanceof DOMElement) {
                $tag = strtolower($node->tagName);

                if ($tag === 'h3') {
                    $flushGroup();
                    $titleText = trim(preg_replace('/\s+/', ' ', (string) $node->textContent));
                    if ($titleText !== '') {
                        $currentGroupTitle = $titleText;
                    }
                    continue;
                }

                if ($tag === 'h4') {
                    $flushItem();
                    $qText = trim(preg_replace('/\s+/', ' ', (string) $node->textContent));
                    $currentQuestion = $qText !== '' ? $qText : null;
                    continue;
                }

                if ($currentQuestion !== null) {
                    $currentAnswerHtml .= $dom->saveHTML($node);
                }
            } elseif ($currentQuestion !== null && trim((string) $node->textContent) !== '') {
                $currentAnswerHtml .= '<p>' . e(trim((string) $node->textContent)) . '</p>';
            }
        }

        $flushGroup();

        return $groups;
    }

    /**
     * @return array<int, array{title: string, items: array<int, array{q: string, a: string}>}>
     */
    private function fallbackGroups(): array
    {
        return [
            [
                'title' => 'Frequently Asked Questions',
                'items' => [
                    [
                        'q' => 'Are Crystal ऊर्जा crystals natural and authentic?',
                        'a' => '<p>Yes. Every stone and Rudraksha bead is ethically sourced, quality-checked, and left natural without synthetic enhancement.</p>',
                    ],
                    [
                        'q' => 'Can I place an order without creating an account?',
                        'a' => '<p>Yes. Both guest checkout and registered customer accounts are supported, and every guest receives a secure order tracking link.</p>',
                    ],
                    [
                        'q' => 'How are crystals prepared before shipping?',
                        'a' => '<p>Each piece is carefully inspected, gently cleansed, and packed in protective keepsake packaging prior to dispatch.</p>',
                    ],
                    [
                        'q' => 'Do you offer bulk or corporate spiritual gifting?',
                        'a' => '<p>Yes, we curate custom hampers for festivals, weddings, and corporate teams through our dedicated Gifting enquiry page.</p>',
                    ],
                ],
            ],
        ];
    }
}
