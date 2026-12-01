<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Persist the guest-facing traveller pricing rules and the exact pricing
     * snapshot used for each booking. Existing bookings keep their totals and
     * are never recalculated by this migration.
     */
    public function up(): void
    {
        if (Schema::hasTable('tour_packages')) {
            Schema::table('tour_packages', function (Blueprint $table) {
                if (! Schema::hasColumn('tour_packages', 'group_discount_enabled')) {
                    $table->boolean('group_discount_enabled')->nullable()->after('group_size_max');
                }
                if (! Schema::hasColumn('tour_packages', 'group_discount_tiers')) {
                    $table->json('group_discount_tiers')->nullable()->after('group_discount_enabled');
                }
                if (! Schema::hasColumn('tour_packages', 'group_discount_combines')) {
                    $table->boolean('group_discount_combines')->nullable()->after('group_discount_tiers');
                }
                if (! Schema::hasColumn('tour_packages', 'child_pricing_enabled')) {
                    $table->boolean('child_pricing_enabled')->nullable()->after('child_age_max');
                }
                if (! Schema::hasColumn('tour_packages', 'child_age_brackets')) {
                    $table->json('child_age_brackets')->nullable()->after('child_pricing_enabled');
                }
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('bookings', 'children_ages')) {
                    $table->json('children_ages')->nullable()->after('number_of_children');
                }
                if (! Schema::hasColumn('bookings', 'adult_subtotal')) {
                    $table->decimal('adult_subtotal', 10, 2)->nullable()->after('total_price');
                }
                if (! Schema::hasColumn('bookings', 'child_subtotal')) {
                    $table->decimal('child_subtotal', 10, 2)->default(0)->after('adult_subtotal');
                }
                if (! Schema::hasColumn('bookings', 'group_discount_percentage')) {
                    $table->decimal('group_discount_percentage', 5, 2)->default(0)->after('child_subtotal');
                }
                if (! Schema::hasColumn('bookings', 'group_discount_amount')) {
                    $table->decimal('group_discount_amount', 10, 2)->default(0)->after('group_discount_percentage');
                }
                if (! Schema::hasColumn('bookings', 'pricing_breakdown')) {
                    $table->json('pricing_breakdown')->nullable()->after('group_discount_amount');
                }
            });
        }

        // Global defaults. Group discounts are enabled with the standard
        // published tiers; child pricing remains off until an administrator
        // configures real age brackets, because guessing a child price is not
        // allowed. Per-package settings can override either value.
        if (Schema::hasTable('settings')) {
            foreach ([
                'group_discount_enabled' => '1',
                'group_discount_combines_children' => '0',
                'child_pricing_enabled' => '0',
            ] as $key => $value) {
                DB::table('settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $value, 'updated_at' => now(), 'created_at' => now()],
                );
            }

            Cache::forget('all_settings');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                foreach ([
                    'pricing_breakdown', 'group_discount_amount', 'group_discount_percentage',
                    'child_subtotal', 'adult_subtotal', 'children_ages',
                ] as $column) {
                    if (Schema::hasColumn('bookings', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('tour_packages')) {
            Schema::table('tour_packages', function (Blueprint $table) {
                foreach ([
                    'child_age_brackets', 'child_pricing_enabled', 'group_discount_combines',
                    'group_discount_tiers', 'group_discount_enabled',
                ] as $column) {
                    if (Schema::hasColumn('tour_packages', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
