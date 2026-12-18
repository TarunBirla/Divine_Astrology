<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\QrCodeService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminQrCodeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_qr_codes_page_requires_admin_and_displays_both_page_cards(): void
    {
        $this->get('/admin/qr-codes')->assertRedirect('/admin/login');

        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/qr-codes')
            ->assertStatus(200)
            ->assertSee('QR Codes')
            ->assertSee('Crystal ऊर्जा — Home Page')
            ->assertSee('Book a Consultation Page')
            ->assertSee('/book')
            ->assertSee('Download PNG (800px)')
            ->assertSee('Download SVG (Print)')
            ->assertSee('<svg', false);
    }

    public function test_admin_qr_codes_live_domain_mode_encodes_live_urls_and_downloads_png_and_svg(): void
    {
        $admin = User::where('email', config('divine.installation.default_admin_email'))->firstOrFail();

        $this->actingAs($admin)
            ->get('/admin/qr-codes?domain=live')
            ->assertStatus(200)
            ->assertSee('https://astrology.nimadtech.in/')
            ->assertSee('https://astrology.nimadtech.in/book');

        $pngResp = $this->actingAs($admin)
            ->get('/admin/qr-codes/download/home?format=png&domain=live')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/png');

        $this->assertStringContainsString(
            'crystal-urja-home-qr.png',
            (string) $pngResp->headers->get('Content-Disposition')
        );

        $img = imagecreatefromstring($pngResp->getContent());
        $this->assertNotFalse($img);
        $this->assertGreaterThanOrEqual(700, imagesx($img));
        $this->assertSame(imagesx($img), imagesy($img));
        imagedestroy($img);

        $svgResp = $this->actingAs($admin)
            ->get('/admin/qr-codes/download/book?format=svg&domain=live')
            ->assertStatus(200);

        $this->assertStringContainsString('image/svg+xml', (string) $svgResp->headers->get('Content-Type'));
        $this->assertStringContainsString(
            'crystal-urja-book-consultation-qr.svg',
            (string) $svgResp->headers->get('Content-Disposition')
        );
        $this->assertStringContainsString('<svg', $svgResp->getContent());
    }

    public function test_qr_service_generates_iso_18004_finder_and_timing_patterns(): void
    {
        $service = app(QrCodeService::class);
        $matrix = $service->encodeMatrix('https://astrology.nimadtech.in/book');

        $size = count($matrix);
        $this->assertSame(29, $size); // 33 bytes at ECC M fits Version 3 (29x29)

        // Top-left 7x7 finder outer ring and center 3x3
        $this->assertTrue($matrix[0][0]);
        $this->assertFalse($matrix[1][1]);
        $this->assertTrue($matrix[3][3]);
        $this->assertFalse($matrix[7][7]); // White separator

        // Top-right & Bottom-left 7x7 finder centers
        $this->assertTrue($matrix[3][$size - 4]);
        $this->assertTrue($matrix[$size - 4][3]);

        // Dark module above bottom-left format strip
        $this->assertTrue($matrix[$size - 8][8]);

        // Timing row/col 6 alternation
        $this->assertTrue($matrix[6][8]);
        $this->assertFalse($matrix[6][9]);
        $this->assertTrue($matrix[8][6]);
        $this->assertFalse($matrix[9][6]);
    }
}
