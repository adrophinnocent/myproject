<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Card webhooks are matched to a single payment row by the gateway
     * reference. A unique index makes that guarantee explicit at the database
     * layer as well as in the application's locked transaction.
     */
    public function up(): void
    {
        if (! Schema::hasTable('booking_payments')) {
            return;
        }

        foreach (['gateway_reference', 'gateway', 'status'] as $column) {
            if (! Schema::hasColumn('booking_payments', $column)) {
                throw new RuntimeException("Cannot add card payment indexes: booking_payments.{$column} is missing.");
            }
        }

        $indexes = collect(Schema::getIndexes('booking_payments'))
            ->pluck('name')
            ->filter()
            ->all();

        // Never create a unique index on top of pre-existing duplicate data.
        $hasDuplicateReferences = DB::table('booking_payments')
            ->select('gateway_reference', DB::raw('COUNT(*) as occurrences'))
            ->whereNotNull('gateway_reference')
            ->groupBy('gateway_reference')
            ->having('occurrences', '>', 1)
            ->exists();

        Schema::table('booking_payments', function (Blueprint $table) use ($indexes, $hasDuplicateReferences): void {
            if (! $hasDuplicateReferences && ! in_array('booking_payments_gateway_reference_unique', $indexes, true)) {
                $table->unique('gateway_reference', 'booking_payments_gateway_reference_unique');
            }

            if (! in_array('booking_payments_gateway_status_index', $indexes, true)) {
                $table->index(['gateway', 'status'], 'booking_payments_gateway_status_index');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('booking_payments')) {
            return;
        }

        $indexes = collect(Schema::getIndexes('booking_payments'))
            ->pluck('name')
            ->filter()
            ->all();

        Schema::table('booking_payments', function (Blueprint $table) use ($indexes): void {
            if (in_array('booking_payments_gateway_reference_unique', $indexes, true)) {
                $table->dropUnique('booking_payments_gateway_reference_unique');
            }

            if (in_array('booking_payments_gateway_status_index', $indexes, true)) {
                $table->dropIndex('booking_payments_gateway_status_index');
            }
        });
    }
};
