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

    /**
     * One-hit route (/certificates-sync) to add/sync all verified diplomas,
     * Myastro, Divine Jyottish & H.R.C. lab identification certificates safely.
     */
    public function certificatesSync(): View
    {
        try {
            $result = $this->setupService->runCertificatesSync();

            return view('setup.certificates-sync', [
                'result' => $result,
                'errorMessage' => null,
            ]);
        } catch (Throwable $e) {
            return view('setup.certificates-sync', [
                'result' => null,
                'errorMessage' => 'Certificates sync failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * One-hit route (/gateway-shipping-sync) to run pending migrations for
     * Delhivery shipping logs/fields & Razorpay transaction tracking columns on live.
     */
    public function gatewayShippingSync(): View
    {
        try {
            $result = $this->setupService->runGatewayShippingSync();

            return view('setup.gateway-shipping-sync', [
                'result' => $result,
                'errorMessage' => null,
            ]);
        } catch (Throwable $e) {
            return view('setup.gateway-shipping-sync', [
                'result' => null,
                'errorMessage' => 'Gateway & shipping sync failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * One-hit route (/product-types-sync) to create product_types + product_type_product tables,
     * seed the 4 Product Types & PDF catalogue products with images (zero categories touched).
     */
    public function productTypesSync(): View
    {
        try {
            $result = $this->setupService->runProductTypesSync();

            return view('setup.product-types-sync', [
                'result' => $result,
                'errorMessage' => null,
            ]);
        } catch (Throwable $e) {
            return view('setup.product-types-sync', [
                'result' => null,
                'errorMessage' => 'Product types sync failed: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Browser helper route (/clear-cache) for shared hosting without SSH:
     * clears Laravel config, route, view & application caches after .env edits.
     */
    public function clearCache(): \Illuminate\Http\JsonResponse
    {
        $result = $this->setupService->clearApplicationCaches();

        return response()->json($result);
    }
}
