<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Enforce HTTPS in production
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }

        // Auto Schema Migrations Guard for Live Environment
        try {
            if (! Schema::hasTable('accommodations')) {
                Schema::create('accommodations', function ($table) {
                    $table->id();
                    $table->string('name');
                    $table->string('slug')->unique();
                    $table->string('type')->default('lodge');
                    $table->string('category_level')->default('standard');
                    $table->unsignedBigInteger('destination_id')->nullable();
                    $table->string('location_name')->nullable();
                    $table->text('description')->nullable();
                    $table->json('images')->nullable();
                    $table->decimal('star_rating', 3, 1)->default(4.0);
                    $table->decimal('supplier_cost_per_night', 10, 2)->nullable();
                    $table->json('amenities')->nullable();
                    $table->boolean('is_active')->default(true);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('room_types')) {
                Schema::create('room_types', function ($table) {
                    $table->id();
                    $table->string('name');
                    $table->string('slug')->unique();
                    $table->string('description')->nullable();
                    $table->integer('max_occupants')->default(2);
                    $table->decimal('default_supplement_price', 10, 2)->default(0.00);
                    $table->boolean('is_active')->default(true);
                    $table->integer('sort_order')->default(0);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('tour_packages')) {
                Schema::create('tour_packages', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id')->nullable();
                    $table->unsignedBigInteger('safari_id')->nullable();
                    $table->string('name');
                    $table->string('slug')->nullable();
                    $table->text('description')->nullable();
                    $table->decimal('selling_price', 10, 2)->default(0.00);
                    $table->decimal('adult_price', 10, 2)->nullable();
                    $table->decimal('child_price', 10, 2)->nullable();
                    $table->decimal('single_supplement', 10, 2)->default(0.00);
                    $table->decimal('deposit_percentage', 5, 2)->default(30.00);
                    $table->string('currency', 10)->default('USD');
                    $table->json('images')->nullable();
                    $table->integer('sort_order')->default(0);
                    $table->boolean('is_active')->default(true);
                    $table->decimal('supplier_hotel_cost', 10, 2)->default(0.00);
                    $table->decimal('park_fees_cost', 10, 2)->default(0.00);
                    $table->decimal('transport_cost', 10, 2)->default(0.00);
                    $table->decimal('guide_cost', 10, 2)->default(0.00);
                    $table->decimal('meals_cost', 10, 2)->default(0.00);
                    $table->decimal('transfers_cost', 10, 2)->default(0.00);
                    $table->decimal('other_costs', 10, 2)->default(0.00);
                    $table->boolean('is_published')->default(true);
                    $table->timestamps();
                });
            }

            if (Schema::hasTable('tour_packages') && ! Schema::hasColumn('tour_packages', 'is_published')) {
                Schema::table('tour_packages', function ($table) {
                    $table->boolean('is_published')->default(true);
                });
            }

            if (Schema::hasTable('tour_packages')) {
                Schema::table('tour_packages', function ($table) {
                    if (! Schema::hasColumn('tour_packages', 'transfer_mode')) {
                        $table->string('transfer_mode', 20)->nullable();
                    }
                    if (! Schema::hasColumn('tour_packages', 'transfer_label')) {
                        $table->string('transfer_label')->nullable();
                    }
                    if (! Schema::hasColumn('tour_packages', 'transfer_price')) {
                        $table->decimal('transfer_price', 10, 2)->nullable();
                    }
                    if (! Schema::hasColumn('tour_packages', 'transfer_price_unit')) {
                        $table->string('transfer_price_unit', 20)->default('per_group');
                    }
                    if (! Schema::hasColumn('tour_packages', 'arrival_accommodation_price_unit')) {
                        $table->string('arrival_accommodation_price_unit', 20)->default('night');
                    }
                    if (! Schema::hasColumn('tour_packages', 'arrival_accommodation_basis')) {
                        $table->string('arrival_accommodation_basis', 20)->default('per_booking');
                    }
                });
            }

            if (! Schema::hasTable('package_itinerary_days')) {
                Schema::create('package_itinerary_days', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_package_id');
                    $table->integer('day_number')->default(1);
                    $table->string('title')->nullable();
                    $table->text('description')->nullable();
                    $table->unsignedBigInteger('accommodation_id')->nullable();
                    $table->text('accommodation_notes')->nullable();
                    $table->string('meals')->nullable();
                    $table->integer('sort_order')->default(0);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('package_room_options')) {
                Schema::create('package_room_options', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_package_id');
                    $table->unsignedBigInteger('room_type_id');
                    $table->decimal('supplement_price', 10, 2)->default(0.00);
                    $table->boolean('is_available')->default(true);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('tour_route_stops')) {
                Schema::create('tour_route_stops', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id');
                    $table->string('title');
                    $table->text('description')->nullable();
                    $table->unsignedSmallInteger('day_number')->nullable();
                    $table->string('stop_type', 30)->default('stop');
                    $table->decimal('latitude', 10, 7)->nullable();
                    $table->decimal('longitude', 10, 7)->nullable();
                    $table->integer('sort_order')->default(0);
                    $table->boolean('is_visible')->default(true);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('tour_price_tiers')) {
                Schema::create('tour_price_tiers', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id');
                    $table->integer('min_people')->default(1);
                    $table->integer('max_people')->default(999);
                    $table->decimal('discount_percent', 5, 2)->default(0.00);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('tour_itinerary_stops')) {
                Schema::create('tour_itinerary_stops', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id');
                    $table->string('time', 20)->nullable();
                    $table->string('title');
                    $table->text('description')->nullable();
                    $table->integer('sort_order')->default(0);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('tour_inclusions')) {
                Schema::create('tour_inclusions', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id');
                    $table->string('type', 20)->default('include');
                    $table->string('text');
                    $table->integer('sort_order')->default(0);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('tour_extras')) {
                Schema::create('tour_extras', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id');
                    $table->string('name');
                    $table->text('description')->nullable();
                    $table->string('duration', 100)->nullable();
                    $table->string('image', 2048)->nullable();
                    $table->json('inclusions')->nullable();
                    $table->decimal('price', 10, 2)->default(0.00);
                    $table->string('price_type', 20)->default('per_person');
                    $table->string('child_pricing_mode', 20)->default('inherit');
                    $table->decimal('child_price', 10, 2)->default(0.00);
                    $table->integer('max_qty')->default(10);
                    $table->boolean('is_active')->default(true);
                    $table->integer('sort_order')->default(0);
                    $table->timestamps();
                });
            } else {
                Schema::table('tour_extras', function ($table) {
                    if (! Schema::hasColumn('tour_extras', 'description')) {
                        $table->text('description')->nullable()->after('name');
                    }
                    if (! Schema::hasColumn('tour_extras', 'duration')) {
                        $table->string('duration', 100)->nullable()->after('description');
                    }
                    if (! Schema::hasColumn('tour_extras', 'image')) {
                        $table->string('image', 2048)->nullable()->after('duration');
                    }
                    if (! Schema::hasColumn('tour_extras', 'inclusions')) {
                        $table->json('inclusions')->nullable()->after('image');
                    }
                    if (! Schema::hasColumn('tour_extras', 'child_pricing_mode')) {
                        $table->string('child_pricing_mode', 20)->default('inherit')->after('price_type');
                    }
                    if (! Schema::hasColumn('tour_extras', 'child_price')) {
                        $table->decimal('child_price', 10, 2)->default(0.00)->after('child_pricing_mode');
                    }
                    if (! Schema::hasColumn('tour_extras', 'sort_order')) {
                        $table->integer('sort_order')->default(0)->after('is_active');
                    }
                });
            }

            if (! Schema::hasTable('tour_availabilities')) {
                Schema::create('tour_availabilities', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id');
                    $table->tinyInteger('weekday');
                    $table->boolean('is_open')->default(true);
                    $table->timestamps();
                });
            }

            if (! Schema::hasTable('tour_blackout_dates')) {
                Schema::create('tour_blackout_dates', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('tour_id');
                    $table->date('date');
                    $table->string('reason')->nullable();
                    $table->timestamps();
                });
            }

            if (Schema::hasTable('package_room_options')) {
                Schema::table('package_room_options', function ($table) {
                    if (! Schema::hasColumn('package_room_options', 'supplement_basis')) {
                        $table->string('supplement_basis', 20)->default('per_person');
                    }
                    if (! Schema::hasColumn('package_room_options', 'base_occupancy')) {
                        $table->unsignedTinyInteger('base_occupancy')->nullable();
                    }
                    if (! Schema::hasColumn('package_room_options', 'child_sharing_allowed')) {
                        $table->boolean('child_sharing_allowed')->nullable();
                    }
                    if (! Schema::hasColumn('package_room_options', 'child_supplement_price')) {
                        $table->decimal('child_supplement_price', 10, 2)->nullable();
                    }
                    if (! Schema::hasColumn('package_room_options', 'max_occupancy')) {
                        $table->unsignedTinyInteger('max_occupancy')->nullable();
                    }
                    if (! Schema::hasColumn('package_room_options', 'occupancy_notes')) {
                        $table->text('occupancy_notes')->nullable();
                    }
                });
            }

            if (Schema::hasTable('faqs') && ! Schema::hasColumn('faqs', 'tour_id')) {
                Schema::table('faqs', function ($table) {
                    if (! Schema::hasColumn('faqs', 'tour_id')) {
                        $table->unsignedBigInteger('tour_id')->nullable();
                    }
                    if (! Schema::hasColumn('faqs', 'destination_id')) {
                        $table->unsignedBigInteger('destination_id')->nullable();
                    }
                    if (! Schema::hasColumn('faqs', 'category_id')) {
                        $table->unsignedBigInteger('category_id')->nullable();
                    }
                    if (! Schema::hasColumn('faqs', 'primary_keyword')) {
                        $table->string('primary_keyword')->nullable();
                    }
                    if (! Schema::hasColumn('faqs', 'is_verified_traveler')) {
                        $table->boolean('is_verified_traveler')->default(true);
                    }
                });
            }

            if (Schema::hasTable('tours')) {
                Schema::table('tours', function ($table) {
                    if (! Schema::hasColumn('tours', 'tour_type_enum')) {
                        $table->string('tour_type_enum', 50)->nullable()->default('multi_day');
                    }
                    if (! Schema::hasColumn('tours', 'duration_type')) {
                        $table->string('duration_type', 50)->nullable()->default('full_day');
                    }
                    if (! Schema::hasColumn('tours', 'pricing_mode')) {
                        $table->string('pricing_mode', 50)->nullable()->default('per_person');
                    }
                    if (! Schema::hasColumn('tours', 'net_cost')) {
                        $table->decimal('net_cost', 10, 2)->nullable()->default(0.00);
                    }
                    if (! Schema::hasColumn('tours', 'capacity_per_day')) {
                        $table->integer('capacity_per_day')->nullable()->default(20);
                    }
                    if (! Schema::hasColumn('tours', 'cutoff_hours')) {
                        $table->integer('cutoff_hours')->nullable()->default(12);
                    }
                    if (! Schema::hasColumn('tours', 'confirmation_mode')) {
                        $table->string('confirmation_mode', 50)->nullable()->default('instant');
                    }
                    if (! Schema::hasColumn('tours', 'start_time')) {
                        $table->string('start_time', 50)->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'end_time')) {
                        $table->string('end_time', 50)->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'departure_location')) {
                        $table->string('departure_location')->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'return_location')) {
                        $table->string('return_location')->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'difficulty_level')) {
                        $table->string('difficulty_level', 50)->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'cancellation_policy')) {
                        $table->text('cancellation_policy')->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'refund_policy')) {
                        $table->text('refund_policy')->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'weather_policy')) {
                        $table->text('weather_policy')->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'resident_price')) {
                        $table->decimal('resident_price', 10, 2)->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'group_price')) {
                        $table->decimal('group_price', 10, 2)->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'infant_price')) {
                        $table->decimal('infant_price', 10, 2)->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'deposit_percent')) {
                        $table->decimal('deposit_percent', 5, 2)->nullable()->default(30.00);
                    }
                    if (! Schema::hasColumn('tours', 'published_at')) {
                        $table->timestamp('published_at')->nullable();
                    }
                    if (! Schema::hasColumn('tours', 'faqs')) {
                        $table->json('faqs')->nullable();
                    }
                });
            }

            if (Schema::hasTable('bookings')) {
                Schema::table('bookings', function ($table) {
                    if (! Schema::hasColumn('bookings', 'tour_package_id')) {
                        $table->unsignedBigInteger('tour_package_id')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'room_type_id')) {
                        $table->unsignedBigInteger('room_type_id')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'package_name')) {
                        $table->string('package_name')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'room_type_name')) {
                        $table->string('room_type_name')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'room_supplement_amount')) {
                        $table->decimal('room_supplement_amount', 10, 2)->default(0.00);
                    }
                    if (! Schema::hasColumn('bookings', 'selected_hotels_summary')) {
                        $table->json('selected_hotels_summary')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'token')) {
                        $table->string('token', 64)->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'country')) {
                        $table->string('country', 100)->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'currency')) {
                        $table->string('currency', 10)->default('USD');
                    }
                    if (! Schema::hasColumn('bookings', 'deposit_percentage')) {
                        $table->decimal('deposit_percentage', 5, 2)->default(30.00);
                    }
                    if (! Schema::hasColumn('bookings', 'deposit_required')) {
                        $table->decimal('deposit_required', 10, 2)->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'deposit_paid')) {
                        $table->decimal('deposit_paid', 10, 2)->default(0.00);
                    }
                    if (! Schema::hasColumn('bookings', 'balance_amount')) {
                        $table->decimal('balance_amount', 10, 2)->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'balance_due_date')) {
                        $table->date('balance_due_date')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'approved_at')) {
                        $table->timestamp('approved_at')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'cancellation_reason')) {
                        $table->text('cancellation_reason')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'room_selections')) {
                        $table->json('room_selections')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'arrival_date')) {
                        $table->date('arrival_date')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'arrival_nights')) {
                        $table->unsignedTinyInteger('arrival_nights')->default(0);
                    }
                    if (! Schema::hasColumn('bookings', 'arrival_accommodation_label')) {
                        $table->string('arrival_accommodation_label')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'airport_transfer_label')) {
                        $table->string('airport_transfer_label')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'airport_transfer_amount')) {
                        $table->decimal('airport_transfer_amount', 10, 2)->default(0.00);
                    }
                    if (! Schema::hasColumn('bookings', 'cancellation_policy_snapshot')) {
                        $table->text('cancellation_policy_snapshot')->nullable();
                    }
                    if (! Schema::hasColumn('bookings', 'refund_policy_snapshot')) {
                        $table->text('refund_policy_snapshot')->nullable();
                    }
                });
            }

            if (Schema::hasTable('settings')) {
                try {
                    $fb = \App\Models\Setting::get('facebook_url');
                    if (empty($fb) || $fb === '#') {
                        \App\Models\Setting::set('facebook_url', 'https://www.facebook.com/twinasafaris');
                    }
                    $tt = \App\Models\Setting::get('tiktok_url');
                    if (empty($tt) || $tt === '#') {
                        \App\Models\Setting::set('tiktok_url', 'https://www.tiktok.com/@twinasafaris3');
                    }
                } catch (\Throwable $e) {
                    // Ignore if settings table unready
                }
            }

            if (Schema::hasTable('sliders')) {
                try {
                    \App\Models\Slider::where('page', 'home')->where('order', 1)->update([
                        'image' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1920&q=80',
                    ]);
                } catch (\Throwable $e) {
                    // Ignore if sliders unready
                }
            }

            if (Schema::hasTable('users')) {
                if (! Schema::hasColumn('users', 'is_admin')) {
                    Schema::table('users', function ($table) {
                        $table->boolean('is_admin')->default(false)->after('email_verified_at');
                    });
                }

                User::whereIn('email', [
                    'twinasafaris@gmail.com',
                    'admin@twinasafaris.com',
                    'info@twinasafaris.com',
                    'admin@tourism.com',
                    'bellainnos@gmail.com',
                ])->where('is_admin', false)->update(['is_admin' => true]);
            }

            if (! Schema::hasTable('booking_payments')) {
                Schema::create('booking_payments', function ($table) {
                    $table->id();
                    $table->unsignedBigInteger('booking_id');
                    $table->string('transaction_reference')->unique();
                    $table->string('gateway');
                    $table->string('payment_type');
                    $table->decimal('amount', 10, 2);
                    $table->string('currency', 10)->default('USD');
                    $table->string('status')->default('pending');
                    $table->string('payer_name')->nullable();
                    $table->string('payer_email')->nullable();
                    $table->string('gateway_reference')->nullable();
                    $table->text('gateway_response')->nullable();
                    $table->text('notes')->nullable();
                    $table->timestamp('paid_at')->nullable();
                    $table->timestamps();
                });
            }
        } catch (\Throwable $e) {
            // Ignore if schema checks fail
        }

        // Prevent N+1 queries during development
        Model::preventLazyLoading(! app()->isProduction());
    }
}
