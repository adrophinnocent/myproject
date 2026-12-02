<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Adds owner-configurable fields for the remaining brief requirements.
     *
     * Every new column is nullable or has a non-pricing default so existing
     * tours, packages, extras and bookings keep their current behaviour and
     * totals. Nothing in this migration recalculates a booking.
     */
    public function up(): void
    {
        if (Schema::hasTable('tour_packages')) {
            Schema::table('tour_packages', function (Blueprint $table) {
                if (! Schema::hasColumn('tour_packages', 'refund_policy')) {
                    $table->text('refund_policy')->nullable()->after('cancellation_policy');
                }
                if (! Schema::hasColumn('tour_packages', 'arrival_accommodation_mode')) {
                    $table->string('arrival_accommodation_mode', 20)->nullable()->after('accommodation_summary');
                }
                if (! Schema::hasColumn('tour_packages', 'arrival_accommodation_label')) {
                    $table->string('arrival_accommodation_label')->nullable()->after('arrival_accommodation_mode');
                }
                if (! Schema::hasColumn('tour_packages', 'arrival_accommodation_price')) {
                    $table->decimal('arrival_accommodation_price', 10, 2)->nullable()->after('arrival_accommodation_label');
                }
                if (! Schema::hasColumn('tour_packages', 'room_sharing_policy')) {
                    $table->text('room_sharing_policy')->nullable()->after('single_supplement');
                }
                if (! Schema::hasColumn('tour_packages', 'child_room_sharing_rule')) {
                    $table->string('child_room_sharing_rule', 30)->nullable()->after('room_sharing_policy');
                }
            });
        }

        if (Schema::hasTable('package_room_options')) {
            Schema::table('package_room_options', function (Blueprint $table) {
                if (! Schema::hasColumn('package_room_options', 'child_sharing_allowed')) {
                    $table->boolean('child_sharing_allowed')->nullable()->after('supplement_price');
                }
                if (! Schema::hasColumn('package_room_options', 'child_supplement_price')) {
                    $table->decimal('child_supplement_price', 10, 2)->nullable()->after('child_sharing_allowed');
                }
                if (! Schema::hasColumn('package_room_options', 'max_occupancy')) {
                    $table->unsignedTinyInteger('max_occupancy')->nullable()->after('child_supplement_price');
                }
                if (! Schema::hasColumn('package_room_options', 'occupancy_notes')) {
                    $table->text('occupancy_notes')->nullable()->after('max_occupancy');
                }
            });
        }

        if (Schema::hasTable('tours')) {
            Schema::table('tours', function (Blueprint $table) {
                if (! Schema::hasColumn('tours', 'refund_policy')) {
                    $table->text('refund_policy')->nullable()->after('cancellation_policy');
                }
            });
        }

        if (Schema::hasTable('safaris')) {
            Schema::table('safaris', function (Blueprint $table) {
                if (! Schema::hasColumn('safaris', 'refund_policy')) {
                    $table->text('refund_policy')->nullable();
                }
            });
        }

        if (Schema::hasTable('tour_extras')) {
            Schema::table('tour_extras', function (Blueprint $table) {
                if (! Schema::hasColumn('tour_extras', 'child_pricing_mode')) {
                    // inherit/full keeps the historical behaviour: a child pays
                    // the same unit price as an adult.
                    $table->string('child_pricing_mode', 20)->default('inherit')->after('price_type');
                }
                if (! Schema::hasColumn('tour_extras', 'child_price')) {
                    $table->decimal('child_price', 10, 2)->nullable()->after('child_pricing_mode');
                }
                if (! Schema::hasColumn('tour_extras', 'description')) {
                    $table->text('description')->nullable()->after('name');
                }
                if (! Schema::hasColumn('tour_extras', 'duration')) {
                    $table->string('duration', 100)->nullable()->after('description');
                }
                if (! Schema::hasColumn('tour_extras', 'image')) {
                    $table->string('image')->nullable()->after('duration');
                }
                if (! Schema::hasColumn('tour_extras', 'inclusions')) {
                    $table->json('inclusions')->nullable()->after('image');
                }
                if (! Schema::hasColumn('tour_extras', 'sort_order')) {
                    $table->integer('sort_order')->default(0)->after('is_active');
                }
            });
        }

        if (! Schema::hasTable('tour_route_stops')) {
            Schema::create('tour_route_stops', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tour_id')->constrained('tours')->cascadeOnDelete();
                $table->string('title');
                $table->text('description')->nullable();
                $table->unsignedSmallInteger('day_number')->nullable();
                $table->string('stop_type', 30)->default('stop');
                // Coordinates stay null until an administrator enters and
                // verifies them. The public map never guesses a location.
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_visible')->default(true);
                $table->timestamps();

                $table->index(['tour_id', 'day_number', 'sort_order']);
            });
        }

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                if (! Schema::hasColumn('bookings', 'arrival_accommodation_amount')) {
                    $table->decimal('arrival_accommodation_amount', 10, 2)->default(0)->after('room_supplement_amount');
                }
                if (! Schema::hasColumn('bookings', 'cancellation_policy_snapshot')) {
                    $table->text('cancellation_policy_snapshot')->nullable()->after('pricing_breakdown');
                }
                if (! Schema::hasColumn('bookings', 'refund_policy_snapshot')) {
                    $table->text('refund_policy_snapshot')->nullable()->after('cancellation_policy_snapshot');
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_route_stops');

        if (Schema::hasTable('bookings')) {
            Schema::table('bookings', function (Blueprint $table) {
                foreach ([
                    'refund_policy_snapshot', 'cancellation_policy_snapshot',
                    'arrival_accommodation_amount',
                ] as $column) {
                    if (Schema::hasColumn('bookings', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('tour_extras')) {
            Schema::table('tour_extras', function (Blueprint $table) {
                foreach ([
                    'sort_order', 'inclusions', 'image', 'duration', 'description',
                    'child_price', 'child_pricing_mode',
                ] as $column) {
                    if (Schema::hasColumn('tour_extras', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('safaris') && Schema::hasColumn('safaris', 'refund_policy')) {
            Schema::table('safaris', function (Blueprint $table) {
                $table->dropColumn('refund_policy');
            });
        }

        if (Schema::hasTable('tours') && Schema::hasColumn('tours', 'refund_policy')) {
            Schema::table('tours', function (Blueprint $table) {
                $table->dropColumn('refund_policy');
            });
        }

        if (Schema::hasTable('package_room_options')) {
            Schema::table('package_room_options', function (Blueprint $table) {
                foreach ([
                    'occupancy_notes', 'max_occupancy', 'child_supplement_price', 'child_sharing_allowed',
                ] as $column) {
                    if (Schema::hasColumn('package_room_options', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }

        if (Schema::hasTable('tour_packages')) {
            Schema::table('tour_packages', function (Blueprint $table) {
                foreach ([
                    'child_room_sharing_rule', 'room_sharing_policy',
                    'arrival_accommodation_price', 'arrival_accommodation_label',
                    'arrival_accommodation_mode', 'refund_policy',
                ] as $column) {
                    if (Schema::hasColumn('tour_packages', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};
