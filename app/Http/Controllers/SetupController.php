<?php

namespace App\Http\Controllers;

use App\Services\SetupService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class SetupController extends Controller
{
    public function __construct(private readonly SetupService $setupService)
    {
    }

    public function index(): View
    {
        if ($this->setupService->isInstalled()) {
            abort(404);
        }

        return view('setup.index', [
            'checks' => $this->setupService->checkRequirements(),
            'result' => null,
        ]);
    }

    public function run(Request $request): View
    {
        if ($this->setupService->isInstalled()) {
            abort(404);
        }

        $validated = $request->validate([
            'installation_secret' => ['required', 'string'],
            'admin_email' => ['nullable', 'email', 'max:150'],
            'admin_password' => ['nullable', 'string', 'min:8', 'max:100'],
        ]);

        if (! $this->setupService->validateToken($validated['installation_secret'])) {
            return view('setup.index', [
                'checks' => $this->setupService->checkRequirements(),
                'result' => null,
                'errorMessage' => 'Invalid or unconfigured INSTALLATION_SECRET token.',
            ]);
        }

        try {
            $result = $this->setupService->runInstallation(
                $validated['admin_email'] ?? null,
                $validated['admin_password'] ?? null
            );

            return view('setup.index', [
                'checks' => $this->setupService->checkRequirements(),
                'result' => $result,
            ]);
        } catch (Throwable $e) {
            return view('setup.index', [
                'checks' => $this->setupService->checkRequirements(),
                'result' => null,
                'errorMessage' => 'Setup failed: ' . $e->getMessage(),
            ]);
        }
    }
}
