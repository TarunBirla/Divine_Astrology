<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Throwable;

class SetupService extends BaseService
{
    public const REQUIRED_TABLES = [
        'users',
        'roles',
        'permissions',
        'categories',
        'meanings',
        'crystals',
        'gifting_categories',
        'products',
        'product_variants',
        'carts',
        'cart_items',
        'orders',
        'order_items',
        'payments',
        'payment_transactions',
        'coupons',
        'settings',
    ];

    public function isInstalled(): bool
    {
        return file_exists(config('divine.installation.lock_file'));
    }

    public function checkRequirements(): array
    {
        $dbConnected = false;
        $dbMessage = 'Not checked';

        try {
            DB::connection()->getPdo();
            $dbConnected = true;
            $dbMessage = 'Connected (' . config('database.default') . ')';
        } catch (Throwable $e) {
            $dbMessage = 'Connection failed (' . $e->getMessage() . '). Check DB_HOST, DB_DATABASE, DB_USERNAME, and DB_PASSWORD in .env.';
        }

        $extensions = ['pdo_mysql', 'mbstring', 'openssl', 'fileinfo', 'json'];
        $extStatus = [];
        foreach ($extensions as $ext) {
            $extStatus[$ext] = extension_loaded($ext);
        }

        return [
            'php_ok' => version_compare(PHP_VERSION, '8.1.0', '>='),
            'php_version' => PHP_VERSION,
            'extensions' => $extStatus,
            'storage_writable' => is_writable(storage_path()),
            'bootstrap_cache_writable' => is_writable(base_path('bootstrap/cache')),
            'app_key_configured' => trim((string) config('app.key')) !== '',
            'secret_configured' => trim((string) config('divine.installation.secret')) !== '',
            'db_connected' => $dbConnected,
            'db_message' => $dbMessage,
        ];
    }

    public function validateToken(string $providedToken): bool
    {
        $expected = (string) config('divine.installation.secret');

        if (trim($expected) === '' || trim($providedToken) === '') {
            return false;
        }

        return hash_equals($expected, $providedToken);
    }

    public function runInstallation(?string $adminEmail = null, ?string $adminPassword = null): array
    {
        if ($this->isInstalled()) {
            throw new RuntimeException('Application is already installed.');
        }

        $lock = Cache::lock('divine_astrology_setup_lock', 120);

        if (! $lock->get()) {
            throw new RuntimeException('Installation is already in progress. Please wait a moment.');
        }

        try {
            if ($this->isInstalled()) {
                throw new RuntimeException('Application is already installed.');
            }

            // 1. Verify database connectivity (and attempt CREATE DATABASE if missing & permitted)
            $this->ensureDatabaseExists();
            DB::connection()->getPdo();

            // 2. Run pending migrations safely (never migrate:fresh or db:wipe)
            Artisan::call('migrate', ['--force' => true]);
            $migrationOutput = trim(Artisan::output());

            // 3. Run idempotent initial seeders + full catalog products with photos
            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\DatabaseSeeder',
                '--force' => true,
            ]);
            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\FullCatalogProductsSeeder',
                '--force' => true,
            ]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\DivineAuraCatalogUpgradeSeeder',
                '--force' => true,
            ]);

            // 4. Create or update Super Admin account if custom email/password was supplied
            $effectiveEmail = $adminEmail ?: config('divine.installation.default_admin_email');
            $usedCustomPassword = $adminPassword !== null && trim($adminPassword) !== '';
            $effectivePassword = $usedCustomPassword
                ? $adminPassword
                : config('divine.installation.default_admin_password');

            if ($adminEmail || $usedCustomPassword) {
                $superAdminRole = Role::where('slug', 'super-admin')->first();
                $admin = User::updateOrCreate(
                    ['email' => strtolower($effectiveEmail)],
                    [
                        'name' => config('divine.installation.default_admin_name', 'Divine Super Admin'),
                        'password' => Hash::make($effectivePassword),
                        'is_admin' => true,
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]
                );
                if ($superAdminRole) {
                    $admin->roles()->syncWithoutDetaching([$superAdminRole->id]);
                }
            }

            // 5. Verify required tables exist
            $missingTables = [];
            foreach (self::REQUIRED_TABLES as $table) {
                if (! Schema::hasTable($table)) {
                    $missingTables[] = $table;
                }
            }

            if ($missingTables !== []) {
                throw new RuntimeException('Migration completed, but required tables are missing: ' . implode(', ', $missingTables));
            }

            // 6. Attempt storage symlink safely (shared hosting may disable symlink)
            $storageLinked = false;
            try {
                if (! file_exists(public_path('storage'))) {
                    Artisan::call('storage:link');
                }
                $storageLinked = file_exists(public_path('storage'));
            } catch (Throwable $e) {
                $storageLinked = false;
            }

            // 7. Write secure installation marker lock file
            $lockPath = config('divine.installation.lock_file');
            $dir = dirname($lockPath);
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            file_put_contents($lockPath, json_encode([
                'installed_at' => now()->toIso8601String(),
                'tables_verified' => count(self::REQUIRED_TABLES),
            ], JSON_PRETTY_PRINT));

            return [
                'migration_output' => $migrationOutput,
                'tables_verified' => count(self::REQUIRED_TABLES),
                'storage_linked' => $storageLinked,
                'admin_email' => strtolower($effectiveEmail),
                'used_default_password' => ! $usedCustomPassword,
            ];
        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Non-destructive additive live upgrade: creates any new tables/columns
     * and pushes only missing Certificates & Gallery records without modifying
     * or deleting any existing store data.
     */
    public function runUpgrade(): array
    {
        $lock = Cache::lock('divine_astrology_upgrade_lock', 120);

        if (! $lock->get()) {
            throw new RuntimeException('Database upgrade is already in progress. Please wait a moment.');
        }

        try {
            DB::connection()->getPdo();

            $existingProducts = Schema::hasTable('products') ? (int) DB::table('products')->count() : 0;
            $existingOrders = Schema::hasTable('orders') ? (int) DB::table('orders')->count() : 0;
            $existingUsers = Schema::hasTable('users') ? (int) DB::table('users')->count() : 0;
            $existingEnquiries = Schema::hasTable('enquiries') ? (int) DB::table('enquiries')->count() : 0;

            Artisan::call('migrate', ['--force' => true]);
            $migrationOutput = trim(Artisan::output());

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\ShowcaseUpgradeSeeder',
                '--force' => true,
            ]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\FullCatalogProductsSeeder',
                '--force' => true,
            ]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\DivineAuraCatalogUpgradeSeeder',
                '--force' => true,
            ]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\ChatbotSeeder',
                '--force' => true,
            ]);

            foreach ([
                'certificates',
                'gallery_items',
                'navigation_items',
                'consultation_slots',
                'newsletter_subscribers',
                'chatbot_intents',
                'chatbot_intent_keywords',
                'chatbot_conversations',
                'chatbot_messages',
                'chatbot_faqs',
                'chatbot_product_intentions',
                'chatbot_product_mappings',
            ] as $newTable) {
                if (! Schema::hasTable($newTable)) {
                    throw new RuntimeException("Expected upgraded table missing: {$newTable}");
                }
            }

            if (Schema::hasTable('enquiries')) {
                foreach (['practice', 'preferred_date', 'preferred_time'] as $col) {
                    if (! Schema::hasColumn('enquiries', $col)) {
                        throw new RuntimeException("Expected booking column missing on enquiries: {$col}");
                    }
                }
            }

            if (Schema::hasTable('crystals') && ! Schema::hasColumn('crystals', 'element')) {
                throw new RuntimeException('Expected column missing on crystals: element');
            }

            try {
                if (! file_exists(public_path('storage'))) {
                    Artisan::call('storage:link');
                }
            } catch (Throwable $e) {
                // Ignore if symlink restricted on shared hosting
            }

            Artisan::call('view:clear');

            return [
                'migration_output' => $migrationOutput !== '' ? $migrationOutput : 'Schema checked and up to date.',
                'certificates_count' => (int) DB::table('certificates')->count(),
                'gallery_count' => (int) DB::table('gallery_items')->count(),
                'crystals_count' => Schema::hasTable('crystals')
                    ? (int) DB::table('crystals')->whereNull('deleted_at')->count()
                    : 0,
                'navigation_roots_count' => Schema::hasTable('navigation_items')
                    ? (int) DB::table('navigation_items')->whereNull('parent_id')->count()
                    : 0,
                'navigation_items_count' => Schema::hasTable('navigation_items')
                    ? (int) DB::table('navigation_items')->count()
                    : 0,
                'products_count' => Schema::hasTable('products')
                    ? (int) DB::table('products')->whereNull('deleted_at')->count()
                    : 0,
                'product_images_count' => Schema::hasTable('product_images')
                    ? (int) DB::table('product_images')->count()
                    : 0,
                'bookings_count' => Schema::hasTable('enquiries')
                    ? (int) DB::table('enquiries')->where('type', 'booking')->count()
                    : 0,
                'slots_count' => Schema::hasTable('consultation_slots')
                    ? (int) DB::table('consultation_slots')->count()
                    : 0,
                'variants_count' => Schema::hasTable('product_variants')
                    ? (int) DB::table('product_variants')->count()
                    : 0,
                'chatbot_intents_count' => Schema::hasTable('chatbot_intents')
                    ? (int) DB::table('chatbot_intents')->count()
                    : 0,
                'chatbot_intentions_count' => Schema::hasTable('chatbot_product_intentions')
                    ? (int) DB::table('chatbot_product_intentions')->count()
                    : 0,
                'chatbot_faqs_count' => Schema::hasTable('chatbot_faqs')
                    ? (int) DB::table('chatbot_faqs')->count()
                    : 0,
                'products_preserved' => $existingProducts,
                'orders_preserved' => $existingOrders,
                'users_preserved' => $existingUsers,
                'enquiries_preserved' => $existingEnquiries,
            ];
        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Deletes all prior catalog products/categories/navigation and seeds only the curated
     * Product Types, Wellness Categories, Crystal Bracelets, Crystal Trees, Rudraksha,
     * Weight-Based Crystal Stones (50gm/100gm), and 4 Theme Hero Banners.
     */
    public function runCatalogReset(): array
    {
        $lock = Cache::lock('crystal_urja_catalog_reset_lock', 120);

        if (! $lock->get()) {
            throw new RuntimeException('Catalog reset is already in progress. Please wait a moment.');
        }

        try {
            DB::connection()->getPdo();

            Artisan::call('migrate', ['--force' => true]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\ChatbotSeeder',
                '--force' => true,
            ]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\CuratedCatalogResetSeeder',
                '--force' => true,
            ]);

            Artisan::call('view:clear');

            return [
                'categories_count' => (int) DB::table('categories')->whereNull('deleted_at')->count(),
                'products_count' => (int) DB::table('products')->whereNull('deleted_at')->count(),
                'product_images_count' => (int) DB::table('product_images')->count(),
                'variants_count' => (int) DB::table('product_variants')->count(),
                'meanings_count' => (int) DB::table('meanings')->count(),
                'banners_count' => (int) DB::table('banners')->where('is_active', true)->count(),
            ];
        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Safely syncs all official diplomas & lab identification certificates into `certificates`
     * without resetting products, orders, users, or bookings.
     */
    public function runCertificatesSync(): array
    {
        $lock = Cache::lock('crystal_urja_certificates_sync_lock', 60);

        if (! $lock->get()) {
            throw new RuntimeException('Certificates sync is already in progress. Please wait a moment.');
        }

        try {
            DB::connection()->getPdo();
            Artisan::call('migrate', ['--force' => true]);

            $definitions = \Database\Seeders\ShowcaseUpgradeSeeder::certificateDefinitions();
            $synced = [];

            foreach ($definitions as $cert) {
                $record = \App\Models\Certificate::updateOrCreate(
                    ['slug' => $cert['slug']],
                    $cert
                );
                $synced[] = $record;
            }

            Artisan::call('view:clear');

            return [
                'synced_count' => count($synced),
                'certificates_count' => (int) DB::table('certificates')->where('is_active', true)->count(),
                'certificates' => collect($synced)->map(fn ($c) => [
                    'title' => $c->title,
                    'issuing_institute' => $c->issuing_institute,
                    'issued_date' => $c->issued_date,
                    'certificate_number' => $c->certificate_number ?: $c->student_id,
                ])->all(),
            ];
        } finally {
            optional($lock)->release();
        }
    }

    /**
     * Runs pending migrations for Razorpay gateway + Delhivery shipping integration
     * and initializes Delhivery & Razorpay settings safely without overwriting custom live keys.
     */
    public function runGatewayShippingSync(): array
    {
        $lock = Cache::lock('crystal_urja_gateway_shipping_sync_lock', 60);

        if (! $lock->get()) {
            throw new RuntimeException('Gateway & shipping sync is already in progress. Please wait a moment.');
        }

        try {
            DB::connection()->getPdo();

            Artisan::call('migrate', ['--force' => true]);
            $migrationOutput = trim(Artisan::output());

            if (Schema::hasTable('settings')) {
                $defaults = [
                    'delhivery_enabled' => ['1', 'shipping'],
                    'delhivery_mode' => ['production', 'shipping'],
                    'delhivery_api_token' => ['fbaa767886731b5a848c15460eb4a421718c1ccf', 'shipping'],
                    'delhivery_pickup_location' => ['Crystal Urja', 'shipping'],
                    'delhivery_origin_pincode' => ['302001', 'shipping'],
                    'razorpay_enabled' => ['1', 'payment'],
                ];

                foreach ($defaults as $key => [$val, $group]) {
                    if (trim((string) \App\Models\Setting::getValue($key, '')) === '') {
                        \App\Models\Setting::setValue($key, $val, $group);
                    }
                }
            }

            foreach (['orders', 'payments', 'payment_transactions', 'delhivery_logs'] as $table) {
                if (! Schema::hasTable($table)) {
                    throw new RuntimeException("Required table missing after migration: {$table}");
                }
            }

            foreach (['delhivery_waybill', 'delhivery_status', 'manifested_at'] as $col) {
                if (! Schema::hasColumn('orders', $col)) {
                    throw new RuntimeException("Missing column orders.{$col}");
                }
            }

            foreach (['gateway_name', 'gateway_mode', 'gateway_order_id', 'gateway_payment_id'] as $col) {
                if (! Schema::hasColumn('payments', $col)) {
                    throw new RuntimeException("Missing column payments.{$col}");
                }
            }

            Artisan::call('config:clear');
            Artisan::call('cache:clear');
            Artisan::call('view:clear');

            return [
                'migration_output' => $migrationOutput !== '' ? $migrationOutput : 'Gateway & Delhivery schema synced.',
                'delhivery_enabled' => trim((string) \App\Models\Setting::getValue('delhivery_api_token', '')) !== '',
                'delhivery_mode' => \App\Models\Setting::getValue('delhivery_mode', 'production'),
                'razorpay_mode' => app(RazorpayService::class)->getConfig()['mode'],
                'payments_count' => (int) DB::table('payments')->count(),
                'transactions_count' => (int) DB::table('payment_transactions')->count(),
                'delhivery_logs_count' => (int) DB::table('delhivery_logs')->count(),
            ];
        } finally {
            optional($lock)->release();
        }
    }

    public function runProductTypesSync(): array
    {
        $lock = Cache::lock('crystal_urja_product_types_sync_lock', 90);

        if (! $lock->get()) {
            throw new RuntimeException('Product types sync is already in progress. Please wait a moment.');
        }

        try {
            DB::connection()->getPdo();
            Artisan::call('migrate', ['--force' => true]);

            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\ProductTypeSeeder',
                '--force' => true,
            ]);

            Artisan::call('view:clear');
            Artisan::call('cache:clear');

            return [
                'product_types_count' => Schema::hasTable('product_types') ? (int) DB::table('product_types')->whereNull('deleted_at')->count() : 0,
                'links_count' => Schema::hasTable('product_type_product') ? (int) DB::table('product_type_product')->count() : 0,
                'products_count' => (int) DB::table('products')->whereNull('deleted_at')->count(),
                'categories_count' => (int) DB::table('categories')->whereNull('deleted_at')->count(),
                'product_types' => Schema::hasTable('product_types')
                    ? \App\Models\ProductType::withCount('products')->orderBy('sort_order')->get()
                    : collect(),
            ];
        } finally {
            optional($lock)->release();
        }
    }

    public function clearApplicationCaches(): array
    {
        Artisan::call('config:clear');
        Artisan::call('route:clear');
        Artisan::call('view:clear');
        Artisan::call('cache:clear');

        // Re-read .env in the current process so diagnostics & DB sync reflect newly edited .env values immediately
        if (! app()->environment('testing') && file_exists(base_path('.env'))) {
            \Dotenv\Dotenv::createMutable(base_path())->safeLoad();
            config(['divine' => require config_path('divine.php')]);
        }

        // If .env specifies active Razorpay keys in live mode, clear stale placeholder/demo DB lockouts
        $envMode = trim((string) config('divine.razorpay.mode', 'demo'));
        $envKey = trim((string) config('divine.razorpay.key_id', ''));
        $envSecret = trim((string) config('divine.razorpay.key_secret', ''));
        $envHasRealKeys = $envMode === 'live'
            && (str_starts_with($envKey, 'rzp_live_') || str_starts_with($envKey, 'rzp_test_'))
            && stripos($envKey, 'YOUR_') === false
            && stripos($envKey, 'CrystalUrjaDemo') === false
            && strlen($envSecret) >= 12
            && stripos($envSecret, 'YOUR_') === false
            && stripos($envSecret, 'demo_secret') === false;

        if ($envHasRealKeys && Schema::hasTable('settings')) {
            \App\Models\Setting::setValue('razorpay_enabled', '1', 'payment');
            \App\Models\Setting::setValue('razorpay_mode', 'live', 'payment');

            $dbKey = trim((string) \App\Models\Setting::getValue('razorpay_key_id', ''));
            if ($dbKey !== '' && (stripos($dbKey, 'YOUR_') !== false || stripos($dbKey, 'CrystalUrjaDemo') !== false)) {
                \App\Models\Setting::setValue('razorpay_key_id', '', 'payment');
                \App\Models\Setting::setValue('razorpay_key_secret', '', 'payment');
            }
        }

        $rzp = app(RazorpayService::class)->getConfig();
        $dlv = app(DelhiveryService::class)->getConfig();

        return [
            'ok' => true,
            'message' => 'Config, route, view, and application caches cleared successfully.',
            'razorpay_mode' => $rzp['mode'],
            'razorpay_is_demo' => $rzp['is_demo'],
            'razorpay_is_test_key' => (bool) ($rzp['is_test_key'] ?? false),
            'razorpay_is_placeholder' => $rzp['is_placeholder'],
            'razorpay_source' => $rzp['source'],
            'razorpay_fallback_reason' => $rzp['fallback_reason'],
            'razorpay_key_prefix' => substr((string) $rzp['key_id'], 0, 12) . '...',
            'delhivery_enabled' => $dlv['enabled'],
        ];
    }

    private function ensureDatabaseExists(): void
    {
        try {
            DB::connection()->getPdo();

            return;
        } catch (Throwable $e) {
            if (config('database.default') !== 'mysql') {
                throw $e;
            }

            $host = config('database.connections.mysql.host', '127.0.0.1');
            $port = config('database.connections.mysql.port', '3306');
            $database = (string) config('database.connections.mysql.database');
            $username = (string) config('database.connections.mysql.username');
            $password = (string) config('database.connections.mysql.password');

            if ($database === '' || ! preg_match('/^[A-Za-z0-9_]+$/', $database)) {
                throw $e;
            }

            $pdo = new \PDO("mysql:host={$host};port={$port};charset=utf8mb4", $username, $password, [
                \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            DB::purge('mysql');
        }
    }
}
