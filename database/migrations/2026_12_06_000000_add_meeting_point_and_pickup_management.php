<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['tours', 'tour_packages'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (! Schema::hasColumn($tableName, 'pickup_options')) {
                        $table->json('pickup_options')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'default_meeting_point_name')) {
                        $table->string('default_meeting_point_name')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'meeting_point_address')) {
                        $table->text('meeting_point_address')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'meeting_point_latitude')) {
                        $table->decimal('meeting_point_latitude', 10, 7)->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'meeting_point_longitude')) {
                        $table->decimal('meeting_point_longitude', 10, 7)->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'meeting_point_google_maps_url')) {
                        $table->text('meeting_point_google_maps_url')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'pickup_pricing_type')) {
                        $table->string('pickup_pricing_type')->default('included');
                    }
                    if (! Schema::hasColumn($tableName, 'pickup_fee')) {
                        $table->decimal('pickup_fee', 10, 2)->default(0.00);
                    }
                    if (! Schema::hasColumn($tableName, 'pickup_area_name')) {
                        $table->string('pickup_area_name')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'pickup_time_info')) {
                        $table->string('pickup_time_info')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'dropoff_arrangements')) {
                        $table->text('dropoff_arrangements')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'pickup_instructions')) {
                        $table->text('pickup_instructions')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'canonical_url')) {
                        $table->string('canonical_url')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'robots_indexing')) {
                        $table->string('robots_indexing')->default('index, follow');
                    }
                    if (! Schema::hasColumn($tableName, 'og_title')) {
                        $table->string('og_title')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'og_description')) {
                        $table->text('og_description')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'og_image')) {
                        $table->string('og_image')->nullable();
                    }
                    if (! Schema::hasColumn($tableName, 'focus_keyword')) {
                        $table->string('focus_keyword')->nullable();
                    }
                });
            }
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('bookings', 'pickup_type')) {
                    $table->string('pickup_type')->default('hotel');
                }
                if (! Schema::hasColumn('bookings', 'pickup_hotel_name')) {
                    $table->string('pickup_hotel_name')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_hotel_address')) {
                    $table->text('pickup_hotel_address')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_hotel_google_maps_url')) {
                    $table->text('pickup_hotel_google_maps_url')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_airport_name')) {
                    $table->string('pickup_airport_name')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_flight_number')) {
                    $table->string('pickup_flight_number')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_flight_arrival_date')) {
                    $table->date('pickup_flight_arrival_date')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_flight_arrival_time')) {
                    $table->string('pickup_flight_arrival_time')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_flight_transfer_type')) {
                    $table->string('pickup_flight_transfer_type')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_other_name')) {
                    $table->string('pickup_other_name')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_other_address')) {
                    $table->text('pickup_other_address')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_other_coordinates')) {
                    $table->string('pickup_other_coordinates')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_other_google_maps_url')) {
                    $table->text('pickup_other_google_maps_url')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_status')) {
                    $table->string('pickup_status')->default('unconfirmed');
                }
                if (! Schema::hasColumn('bookings', 'pickup_time_confirmed')) {
                    $table->string('pickup_time_confirmed')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_instructions_confirmed')) {
                    $table->text('pickup_instructions_confirmed')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'dropoff_type')) {
                    $table->string('dropoff_type')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'dropoff_location_name')) {
                    $table->string('dropoff_location_name')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'dropoff_address')) {
                    $table->text('dropoff_address')->nullable();
                }
                if (! Schema::hasColumn('bookings', 'pickup_fee_charged')) {
                    $table->decimal('pickup_fee_charged', 10, 2)->default(0.00);
                }
            });
        }
    }

    public function down(): void
    {
        // Keep columns safe on down migration
    }
};
