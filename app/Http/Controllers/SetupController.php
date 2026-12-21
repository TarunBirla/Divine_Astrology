<?php

namespace App\Http\Controllers;

use App\Services\SetupService;
use Illuminate\View\View;
use Throwable;

class SetupController extends Controller
{
    public function __construct(private readonly SetupService $setupService)
    {
    }

    /**
     * One-hit database installer: runs pending migrations + idempotent seeders
     * on first visit and locks /setup permanently as 404 afterward.
     */
    public function index(): View
    {
        if ($this->setupService->isInstalled()) {
            abort(404);
        }

        try {
            $result = $this->setupService->runInstallation();

            return view('setup.index', [
                'checks' => $this->setupService->checkRequirements(),
                'result' => $result,
                'errorMessage' => null,
            ]);
        } catch (Throwable $e) {
            return view('setup.index', [
                'checks' => $this->setupService->checkRequirements(),
                'result' => null,
                'errorMessage' => 'Setup failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Additive live upgrade route (/db-upgrade): safely runs pending migrations
     * and inserts new showcase records without touching any existing data.
     */
    public function upgrade(): View
    {
        try {
            $result = $this->setupService->runUpgrade();

            return view('setup.upgrade', [
                'result' => $result,
                'errorMessage' => null,
            ]);
        } catch (Throwable $e) {
            return view('setup.upgrade', [
                'result' => null,
                'errorMessage' => 'Upgrade failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Deletes all prior catalog products/categories and seeds only the curated
     * Crystal Urja Product Types, Wellness Categories, Stones (50gm/100gm),
     * Crystal Trees, Rudraksha & 4 Hero Banners with proper images.
     */
    public function catalogReset(): View
    {
        try {
            $result = $this->setupService->runCatalogReset();

            return view('setup.catalog-reset', [
                'result' => $result,
                'errorMessage' => null,
            ]);
        } catch (Throwable $e) {
            return view('setup.catalog-reset', [
                'result' => null,
                'errorMessage' => 'Catalog reset failed: ' . $e->getMessage(),
            ]);
        }
    }
}
