<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            SettingsAndShippingSeeder::class,
            CatalogSeeder::class,
            ShowcaseUpgradeSeeder::class,
            ChatbotSeeder::class,
        ]);

        (new ProductTypeSeeder())->seedTypesAndAttachExisting();
    }
}
