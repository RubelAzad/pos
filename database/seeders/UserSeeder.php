<?php

namespace Database\Seeders;

use App\Business;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Flush Spatie cache before any changes
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Ensure superadmin permission exists
        Permission::firstOrCreate(['name' => 'superadmin', 'guard_name' => 'web']);

        // Create or update admin user
        $user = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'surname'    => 'Mr',
                'first_name' => 'Admin',
                'last_name'  => 'User',
                'email'      => 'admin@example.com',
                'password'   => Hash::make('admin123'),
                'user_type'  => 'superadmin',
                'language'   => 'en',
            ]
        );

        // Create or get business
        $business = Business::firstOrCreate(
            ['name' => 'My Business'],
            [
                'currency_id'            => 1,
                'start_date'             => now()->format('Y-m-d'),
                'tax_number_1'           => '',
                'tax_label_1'            => 'TAX',
                'default_profit_percent' => 25,
                'owner_id'               => $user->id,
                'time_zone'              => 'Asia/Dhaka',
                'fy_start_month'         => 1,
                'accounting_method'      => 'fifo',
                'sell_price_tax'         => 'includes',
            ]
        );

        // Enable all core modules
        $business->enabled_modules = [
            'purchases', 'add_sale', 'pos_sale',
            'stock_transfers', 'stock_adjustment',
            'expenses', 'account',
        ];
        $business->save();

        // Link user to business
        $user->business_id = $business->id;
        $user->save();

        // -------------------------------------------------------------------
        // Create Admin role via DB directly (bypasses Spatie fillable issues)
        // This role is required for $is_admin menu checks in the sidebar
        // -------------------------------------------------------------------
        $roleName = 'Admin#' . $business->id;
        $roleId   = DB::table('roles')
            ->where('name', $roleName)
            ->where('guard_name', 'web')
            ->value('id');

        if (! $roleId) {
            $roleId = DB::table('roles')->insertGetId([
                'name'        => $roleName,
                'guard_name'  => 'web',
                'business_id' => $business->id,
                'is_default'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        // -------------------------------------------------------------------
        // Assign role directly in model_has_roles (bypasses Spatie cache)
        // model_type is the fully-qualified User class name
        // -------------------------------------------------------------------
        $modelType = (new User)->getMorphClass();

        DB::table('model_has_roles')->updateOrInsert(
            [
                'role_id'    => $roleId,
                'model_id'   => $user->id,
                'model_type' => $modelType,
            ]
        );

        // Flush Spatie cache so hasRole() reads fresh data on next request
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
