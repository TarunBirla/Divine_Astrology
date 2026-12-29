<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use App\Models\Page;
use App\Models\Setting;
use App\Services\FaqService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __construct(private readonly FaqService $faqService)
    {
    }

    public function show(string $slug): View
    {
        if ($slug === 'ritual') {
            $page = Page::where('slug', 'ritual')->where('is_active', true)->first();

            return view('pages.cms.ritual', compact('page'));
        }

        $page = Page::where('slug', $slug)->where('is_active', true)->firstOrFail();

        if ($slug === 'about-us') {
            return view('pages.cms.about', compact('page'));
        }

        if ($slug === 'faq') {
            $faqGroups = $this->faqService->getFaqGroups($page);

            return view('pages.cms.faq', compact('page', 'faqGroups'));
        }

        return view('pages.cms.show', compact('page'));
    }

    public function contact(): View
    {
        return view('pages.cms.contact', [
            'supportEmail' => Setting::getValue('support_email', 'support@crystalurja.in'),
            'supportPhone' => Setting::getValue('support_phone', '+91 9315695557'),
            'storeAddress' => Setting::getValue('store_address', 'Mohan Garden, Uttam Nagar, 110059, New Delhi'),
        ]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:25'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Enquiry::create([
            'type' => 'contact',
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'new',
        ]);

        return back()->with('success', 'Thank you for reaching out! Our team will respond shortly.');
    }
}
