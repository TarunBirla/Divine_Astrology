<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super-admin', 'description' => 'Full access to all Divine Astrology modules'],
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Store administrator with full catalog and order control'],
            ['name' => 'Manager', 'slug' => 'manager', 'description' => 'Manages products, orders, and manual payment verification'],
            ['name' => 'Staff', 'slug' => 'staff', 'description' => 'Handles order packing and customer enquiries'],
        ];

        $roleModels = [];
        foreach ($roles as $roleData) {
            $roleModels[$roleData['slug']] = Role::updateOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }

        $modules = [
            'dashboard' => ['view'],
            'products' => ['view', 'create', 'edit', 'delete'],
            'categories' => ['view', 'create', 'edit', 'delete'],
            'meanings' => ['view', 'create', 'edit', 'delete'],
            'crystals' => ['view', 'create', 'edit', 'delete'],
            'gifting' => ['view', 'create', 'edit', 'delete'],
            'orders' => ['view', 'update', 'export'],
            'payments' => ['view', 'verify', 'refund'],
            'customers' => ['view', 'edit'],
            'coupons' => ['view', 'create', 'edit', 'delete'],
            'reviews' => ['view', 'moderate'],
            'cms' => ['view', 'edit'],
            'enquiries' => ['view', 'update'],
            'reports' => ['view'],
            'settings' => ['view', 'edit'],
            'users' => ['view', 'create', 'edit', 'delete'],
        ];

        $allPermissionIds = [];
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $slug = "{$module}.{$action}";
                $permission = Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => ucfirst($action) . ' ' . ucfirst($module),
                        'module' => $module,
                    ]
                );
                $allPermissionIds[] = $permission->id;
            }
        }

        $roleModels['super-admin']->permissions()->sync($allPermissionIds);
        $roleModels['admin']->permissions()->sync($allPermissionIds);

        $adminEmail = config('divine.installation.default_admin_email', 'admin@divineastrology.com');
        $adminPassword = config('divine.installation.default_admin_password', 'Divine@12345');

        $adminUser = User::firstOrCreate(
            ['email' => $adminEmail],
            [
                'name' => config('divine.installation.default_admin_name', 'Divine Super Admin'),
                'password' => Hash::make($adminPassword),
                'is_admin' => true,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $adminUser->roles()->syncWithoutDetaching([$roleModels['super-admin']->id]);
    }
}
