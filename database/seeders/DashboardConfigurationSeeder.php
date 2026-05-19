<?php

namespace Database\Seeders;

use App\Business;
use App\DashboardConfiguration;
use App\User;
use Illuminate\Database\Seeder;

class DashboardConfigurationSeeder extends Seeder
{
    public function run()
    {
        $business = Business::first();
        $user     = User::first();

        if (! $business) {
            return;
        }

        $configs = [
            [
                'name'          => 'Sales Overview',
                'color'         => '#3c8dbc',
                'configuration' => json_encode([
                    'widgets' => ['total_sales', 'total_purchase', 'profit', 'stock_alert'],
                ]),
            ],
            [
                'name'          => 'Expense Tracker',
                'color'         => '#00a65a',
                'configuration' => json_encode([
                    'widgets' => ['total_expense', 'expense_by_category'],
                ]),
            ],
        ];

        foreach ($configs as $config) {
            DashboardConfiguration::firstOrCreate(
                ['name' => $config['name'], 'business_id' => $business->id, 'created_by' => $user->id],
                [
                    'color'         => $config['color'],
                    'configuration' => $config['configuration'],
                ]
            );
        }
    }
}
