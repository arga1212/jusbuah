<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Empty application data without removing user accounts or active sessions.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            foreach ([
                'weighing_validations',
                'closing_details',
                'sales_closings',
                'noon_stock_reports',
                'shipment_details',
                'shipments',
                'stock_requests',
                'tenant_stocks',
                'warehouse_stocks',
                'recipes',
                'menus',
                'tenants',
                'fruits',
                'password_reset_tokens',
                'cache_locks',
                'cache',
                'failed_jobs',
                'job_batches',
                'jobs',
            ] as $table) {
                if (Schema::hasTable($table)) {
                    DB::table($table)->truncate();
                }
            }
        } finally {
            Schema::enableForeignKeyConstraints();
        }

        $this->call(MasterDataSeeder::class);
    }
}
