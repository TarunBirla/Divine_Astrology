<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\QrCodeService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class QrCodeController extends Controller
{
    private const LIVE_BASE_URL = 'https://astrology.nimadtech.in';

    public function __construct(private readonly QrCodeService $qrCodeService)
    {
    }

    public function index(Request $request): View
    {
        $domainMode = $this->resolveDomainMode($request);
        $baseUrl = $this->resolveBaseUrl($request, $domainMode);
        $currentHostBase = $this->currentServerBaseUrl($request);
        $isAlreadyLiveHost = strcasecmp($currentHostBase, self::LIVE_BASE_URL) === 0;

        $cards = collect($this->buildPageEntries($baseUrl))->map(function (array $entry) use ($domainMode) {
            return array_merge($entry, [
                'svg' => $this->qrCodeService->toSvg($entry['url'], 260),
                'download_png_url' => route('admin.qr-codes.download', [
                    'page' => $entry['key'],
                    'format' => 'png',
                    'domain' => $domainMode,
                ]),
                'download_svg_url' => route('admin.qr-codes.download', [
                    'page' => $entry['key'],
                    'format' => 'svg',
                    'domain' => $domainMode,
                ]),
            ]);
        });

        return view('admin.qr-codes.index', [
            'cards' => $cards,
            'domainMode' => $domainMode,
            'baseUrl' => $baseUrl,
            'currentHostBase' => $currentHostBase,
            'liveBaseUrl' => self::LIVE_BASE_URL,
            'isAlreadyLiveHost' => $isAlreadyLiveHost,
        ]);
    }

    public function download(Request $request, string $page): Response
    {
        $domainMode = $this->resolveDomainMode($request);
        $baseUrl = $this->resolveBaseUrl($request, $domainMode);
        $entries = collect($this->buildPageEntries($baseUrl))->keyBy('key');

        abort_unless($entries->has($page), 404);
        $entry = $entries->get($page);

        $format = strtolower((string) $request->query('format', 'png'));
        abort_unless(in_array($format, ['png', 'svg'], true), 404);

        $filename = $entry['filename'] . '.' . $format;

        if ($format === 'svg') {
            $svg = $this->qrCodeService->toSvg($entry['url'], 512);

            return response($svg, 200, [
                'Content-Type' => 'image/svg+xml; charset=utf-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }

        $png = $this->qrCodeService->toPng($entry['url'], 800);

        return response($png, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }

    private function resolveDomainMode(Request $request): string
    {
        $requested = (string) $request->query('domain', 'current');

        return $requested === 'live' ? 'live' : 'current';
    }

    private function resolveBaseUrl(Request $request, string $domainMode): string
    {
        if ($domainMode === 'live') {
            return self::LIVE_BASE_URL;
        }

        return $this->currentServerBaseUrl($request);
    }

    private function currentServerBaseUrl(Request $request): string
    {
        if (strcasecmp((string) $request->getHost(), 'astrology.nimadtech.in') === 0) {
            return self::LIVE_BASE_URL;
        }

        $schemeAndHost = rtrim((string) $request->getSchemeAndHttpHost(), '/');
        if ($schemeAndHost !== '') {
            if ($request->headers->get('X-Forwarded-Proto') === 'https' && str_starts_with($schemeAndHost, 'http://')) {
                return 'https://' . substr($schemeAndHost, 7);
            }

            return $schemeAndHost;
        }

        return rtrim((string) config('app.url', self::LIVE_BASE_URL), '/');
    }

    private function buildPageEntries(string $baseUrl): array
    {
        $base = rtrim($baseUrl, '/');

        return [
            [
                'key' => 'home',
                'badge' => 'Page 1 • Main Storefront',
                'title' => 'Crystal ऊर्जा — Home Page',
                'subtitle' => 'Opens the main Crystal ऊर्जा storefront & welcome experience directly upon scanning.',
                'url' => $base . '/',
                'filename' => 'crystal-urja-home-qr',
            ],
            [
                'key' => 'book',
                'badge' => 'Page 2 • Consultation Booking',
                'title' => 'Book a Consultation Page',
                'subtitle' => 'Takes visitors directly to the slot calendar & consultation booking page (/book).',
                'url' => $base . '/book',
                'filename' => 'crystal-urja-book-consultation-qr',
            ],
        ];
    }
}
