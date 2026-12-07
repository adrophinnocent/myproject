<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add Meeting Point & Pickup Location fields to tour_packages.
     *
     * Meeting Point and Pickup Location are deliberately separate concepts:
     * a guest may be picked up from their hotel or airport while the official
     * tour meeting point is somewhere else. All fields are nullable so
     * existing packages are unaffected until an administrator configures them.
     */
    public function up(): void
    {
        if (! Schema::hasTable('tour_packages')) {
            return;
        }

        Schema::table('tour_packages', function (Blueprint $table) {
            // --- Meeting Point ---
            if (! Schema::hasColumn('tour_packages', 'meeting_point_type')) {
                $table->string('meeting_point_type', 50)->nullable()
                    ->comment('Hotel, Airport, Tour Office, Designated Meeting Point, Other')
                    ->after('pickup_instructions');
            }
            if (! Schema::hasColumn('tour_packages', 'meeting_point_name')) {
                $table->string('meeting_point_name', 255)->nullable()
                    ->after('meeting_point_type');
            }
            if (! Schema::hasColumn('tour_packages', 'meeting_point_city')) {
                $table->string('meeting_point_city', 100)->nullable()
                    ->after('meeting_point_name');
            }
            if (! Schema::hasColumn('tour_packages', 'meeting_point_instructions')) {
                $table->text('meeting_point_instructions')->nullable()
                    ->after('meeting_point_city');
            }

            // --- Pickup Details ---
            if (! Schema::hasColumn('tour_packages', 'pickup_available')) {
                $table->boolean('pickup_available')->nullable()->default(false)
                    ->after('meeting_point_instructions');
            }
            if (! Schema::hasColumn('tour_packages', 'pickup_included')) {
                $table->boolean('pickup_included')->nullable()->default(false)
                    ->after('pickup_available');
            }
            if (! Schema::hasColumn('tour_packages', 'pickup_type')) {
                $table->string('pickup_type', 50)->nullable()
                    ->comment('Private, Shared, Group')
                    ->after('pickup_included');
            }
            if (! Schema::hasColumn('tour_packages', 'pickup_coverage_area')) {
                $table->string('pickup_coverage_area', 255)->nullable()
                    ->after('pickup_type');
            }
            if (! Schema::hasColumn('tour_packages', 'pickup_additional_charges')) {
                $table->decimal('pickup_additional_charges', 10, 2)->nullable()
                    ->after('pickup_coverage_area');
            }
            if (! Schema::hasColumn('tour_packages', 'pickup_charge_currency')) {
                $table->string('pickup_charge_currency', 3)->nullable()
                    ->after('pickup_additional_charges');
            }

            // --- Custom Pickup Location ---
            if (! Schema::hasColumn('tour_packages', 'custom_pickup_location_name')) {
                $table->string('custom_pickup_location_name', 255)->nullable()
                    ->after('pickup_charge_currency');
            }
            if (! Schema::hasColumn('tour_packages', 'custom_pickup_address')) {
                $table->text('custom_pickup_address')->nullable()
                    ->after('custom_pickup_location_name');
            }
            if (! Schema::hasColumn('tour_packages', 'custom_pickup_google_maps_url')) {
                $table->text('custom_pickup_google_maps_url')->nullable()
                    ->after('custom_pickup_address');
            }
            if (! Schema::hasColumn('tour_packages', 'custom_pickup_instructions')) {
                $table->text('custom_pickup_instructions')->nullable()
                    ->after('custom_pickup_google_maps_url');
            }

            // --- Airport Pickup Information ---
            if (! Schema::hasColumn('tour_packages', 'airport_name')) {
                $table->string('airport_name', 255)->nullable()
                    ->after('custom_pickup_instructions');
            }
            if (! Schema::hasColumn('tour_packages', 'airport_code')) {
                $table->string('airport_code', 10)->nullable()
                    ->after('airport_name');
            }
            if (! Schema::hasColumn('tour_packages', 'airport_flight_details_required')) {
                $table->boolean('airport_flight_details_required')->nullable()->default(false)
                    ->after('airport_code');
            }
            if (! Schema::hasColumn('tour_packages', 'airport_transfer_included')) {
                $table->boolean('airport_transfer_included')->nullable()->default(false)
                    ->after('airport_flight_details_required');
            }
            if (! Schema::hasColumn('tour_packages', 'airport_transfer_additional_cost')) {
                $table->decimal('airport_transfer_additional_cost', 10, 2)->nullable()
                    ->after('airport_transfer_included');
            }
            if (! Schema::hasColumn('tour_packages', 'arrival_meeting_instructions')) {
                $table->text('arrival_meeting_instructions')->nullable()
                    ->after('airport_transfer_additional_cost');
            }

            // --- Guest Information & Instructions ---
            if (! Schema::hasColumn('tour_packages', 'guest_pickup_information')) {
                $table->text('guest_pickup_information')->nullable()
                    ->after('arrival_meeting_instructions');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('tour_packages')) {
            return;
        }

        Schema::table('tour_packages', function (Blueprint $table) {
            $columns = [
                'meeting_point_type', 'meeting_point_name', 'meeting_point_city',
                'meeting_point_instructions', 'pickup_available', 'pickup_included',
                'pickup_type', 'pickup_coverage_area', 'pickup_additional_charges',
                'pickup_charge_currency', 'custom_pickup_location_name',
                'custom_pickup_address', 'custom_pickup_google_maps_url',
                'custom_pickup_instructions', 'airport_name', 'airport_code',
                'airport_flight_details_required', 'airport_transfer_included',
                'airport_transfer_additional_cost', 'arrival_meeting_instructions',
                'guest_pickup_information',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('tour_packages', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
