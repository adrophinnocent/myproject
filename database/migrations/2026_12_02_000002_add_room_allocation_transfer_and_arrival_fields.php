<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 2/3: TourRadar-style room allocation, airport transfer and
     * pre-tour accommodation options.
     *
     * Every new column is nullable or defaults to the historical behaviour so
     * existing packages, room options and bookings keep their current totals.
     * No row is recalculated here.
     */
    public function up(): void
    {
        // Room allocation pricing basis + natural occupancy per package option.
        if (Schema::hasTable('package_room_options')) {
            Schema::table('package_room_options', function (Blueprint $table) {
                if (! Schema::hasColumn('package_room_options', 'supplement_basis')) {
                    // per_person: supplement x adults (children use the child
                    // supplement when sharing is allowed).
                    // per_room: supplement x number of rooms.
                    // per_booking: flat supplement once (historical behaviour).
                    $table->string('supplement_basis', 20)->default('per_person')->after('supplement_price');
                }
                if (! Schema::hasColumn('package_room_options', 'base_occupancy')) {
                    $table->unsignedTinyInteger('base_occupancy')->nullable()->after('supplement_basis');
                }
            });
        }

        // Airport transfer and pre-tour accommodation configuration.
        if (Schema::hasTable('tour_packages')) {
            Schema::table('tour_packages', function (Blueprint $table) {
                if (! Schema::hasColumn('tour_packages', 'transfer_mode')) {
                    // included | optional | not_included
                    $table->string('transfer_mode', 20)->nullable()->after('arrival_accommodation_price');
                }
                if (! Schema::hasColumn('tour_packages', 'transfer_label')) {
                    $table->string('transfer_label')->nullable()->after('transfer_mode');
                }
                if (! Schema::hasColumn('tour_packages', 'transfer_price')) {
                    $table->decimal('transfer_price', 10, 2)->nullable()->after('transfer_label');
                }
                if (! Schema::hasColumn('tour_packages', 'transfer_price_unit')) {
                    // per_group (one vehicle) or per_person.
                    $table->string('transfer_price_unit', 20)->default('per_group')->after('transfer_price');
                }
                if (! Schema::hasColumn('tour_packages', 'arrival_accommodation_price_unit')) {
                    // night (price per night) or stay (flat per stay).
                    $table->string('arrival_accommodation_price_unit', 20)->default('night')->after('arrival_accommodation_price');
                }
                if (! Schema::hasColumn('tour_packages', 'arrival_accommodation_basis')) {
                    // per_booking (historical flat add), per_room or per_person.
                    $table->string('arrival_accommodation_basis', 20)->default('per_booking')->after('arrival_accommodation_price_unit');
                }
            });
        }

        // Booking-level snapshot of the guest's room allocation, transfer and
        // pre-tour arrival selections.
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('bookings', 'room_selections')) {
                    // [{room_type_id, room_type_name, room_count, adults,
                    //   children, supplement_total}]
                    $table->json('room_selections')->nullable()->after('room_supplement_amount');
                }
                if (! Schema::hasColumn('bookings', 'arrival_date')) {
                    $table->date('arrival_date')->nullable()->after('travel_date');
                }
                if (! Schema::hasColumn('bookings', 'arrival_nights')) {
                    $table->unsignedTinyInteger('arrival_nights')->default(0)->after('arrival_date');
                }
                if (! Schema::hasColumn('bookings', 'arrival_accommodation_label')) {
                    $table->string('arrival_accommodation_label')->nullable()->after('arrival_accommodation_amount');
                }
                if (! Schema::hasColumn('bookings', 'airport_transfer_label')) {
                    $table->string('airport_transfer_label')->nullable()->after('arrival_accommodation_label');
                }
                if (! Schema::hasColumn('bookings', 'airport_transfer_amount')) {
                    $table->decimal('airport_transfer_amount', 10, 2)->default(0)->after('airport_transfer_label');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                foreach ([
                    'airport_transfer_amount', 'airport_transfer_label',
                    'arrival_accommodation_label', 'arrival_nights', 'arrival_date',
                    'room_selections',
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
                    'arrival_accommodation_basis', 'arrival_accommodation_price_unit',
                    'transfer_price_unit', 'transfer_price', 'transfer_label',
                    'transfer_mode',
                ] as $column) {
                    if (Schema::hasColumn('tour_packages', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('package_room_options')) {
            Schema::table('package_room_options', function (Blueprint $table) {
                foreach (['base_occupancy', 'supplement_basis'] as $column) {
                    if (Schema::hasColumn('package_room_options', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
