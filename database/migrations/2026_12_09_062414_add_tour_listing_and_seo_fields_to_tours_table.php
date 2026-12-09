<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            // Price basis for card display (base_price, double_room, single_room, shared_room)
            if (!Schema::hasColumn('tours', 'price_basis')) {
                $table->string('price_basis')->default('base_price')->after('price_note');
            }

            // Child discount percentage
            if (!Schema::hasColumn('tours', 'child_discount_percent')) {
                $table->decimal('child_discount_percent', 5, 2)->nullable()->after('price_basis');
            }

            // Deposit required percentage (for display)
            if (!Schema::hasColumn('tours', 'deposit_required_percent')) {
                $table->decimal('deposit_required_percent', 5, 2)->nullable()->after('child_discount_percent');
            }

            // Destination multi-select (JSON array of destination IDs)
            if (!Schema::hasColumn('tours', 'destinations')) {
                $table->json('destinations')->nullable()->after('destination_id');
            }

            // Region, Country
            if (!Schema::hasColumn('tours', 'region')) {
                $table->string('region')->nullable()->after('destinations');
            }
            if (!Schema::hasColumn('tours', 'country')) {
                $table->string('country')->nullable()->after('region');
            }

            // Starts in, Ends in (for tour card facts)
            if (!Schema::hasColumn('tours', 'starts_in')) {
                $table->string('starts_in')->nullable()->after('country');
            }
            if (!Schema::hasColumn('tours', 'ends_in')) {
                $table->string('ends_in')->nullable()->after('starts_in');
            }

            // Nights (separate from duration_nights for clarity)
            if (!Schema::hasColumn('tours', 'nights')) {
                $table->integer('nights')->nullable()->after('duration_nights');
            }

            // Difficulty enum (easy, moderate, challenging)
            if (!Schema::hasColumn('tours', 'difficulty')) {
                $table->string('difficulty')->nullable()->after('difficulty_level');
            }

            // Fitness level
            if (!Schema::hasColumn('tours', 'fitness_level')) {
                $table->string('fitness_level')->nullable()->after('difficulty');
            }

            // Best time to go (months as JSON array)
            if (!Schema::hasColumn('tours', 'best_time_to_go')) {
                $table->json('best_time_to_go')->nullable()->after('fitness_level');
            }

            // Activities (JSON array)
            if (!Schema::hasColumn('tours', 'activities')) {
                $table->json('activities')->nullable()->after('best_time_to_go');
            }

            // Availability
            if (!Schema::hasColumn('tours', 'departure_type')) {
                $table->string('departure_type')->default('every_day')->after('availability_dates');
            }
            if (!Schema::hasColumn('tours', 'spots_per_departure')) {
                $table->integer('spots_per_departure')->nullable()->after('departure_type');
            }
            if (!Schema::hasColumn('tours', 'available_from')) {
                $table->date('available_from')->nullable()->after('spots_per_departure');
            }
            if (!Schema::hasColumn('tours', 'available_until')) {
                $table->date('available_until')->nullable()->after('available_from');
            }
            if (!Schema::hasColumn('tours', 'dates_not_available')) {
                $table->json('dates_not_available')->nullable()->after('available_until');
            }

            // Marketing
            if (!Schema::hasColumn('tours', 'category_label')) {
                $table->string('category_label')->nullable()->after('limited_offer');
            }
            if (!Schema::hasColumn('tours', 'feature_on_home')) {
                $table->boolean('feature_on_home')->default(false)->after('category_label');
            }
            if (!Schema::hasColumn('tours', 'promo_line')) {
                $table->string('promo_line')->nullable()->after('feature_on_home');
            }
            if (!Schema::hasColumn('tours', 'rating')) {
                $table->decimal('rating', 3, 1)->nullable()->after('promo_line');
            }
            if (!Schema::hasColumn('tours', 'number_of_reviews')) {
                $table->integer('number_of_reviews')->default(0)->after('rating');
            }
            if (!Schema::hasColumn('tours', 'customer_quote')) {
                $table->text('customer_quote')->nullable()->after('number_of_reviews');
            }
            if (!Schema::hasColumn('tours', 'customer_quote_author')) {
                $table->string('customer_quote_author')->nullable()->after('customer_quote');
            }

            // SEO - Basic SEO
            if (!Schema::hasColumn('tours', 'seo_title')) {
                $table->string('seo_title')->nullable()->after('meta_title');
            }
            if (!Schema::hasColumn('tours', 'seo_description')) {
                $table->text('seo_description')->nullable()->after('seo_title');
            }
            if (!Schema::hasColumn('tours', 'seo_focus_keyword')) {
                $table->string('seo_focus_keyword')->nullable()->after('seo_description');
            }
            if (!Schema::hasColumn('tours', 'seo_secondary_keywords')) {
                $table->json('seo_secondary_keywords')->nullable()->after('seo_focus_keyword');
            }
            if (!Schema::hasColumn('tours', 'seo_slug')) {
                $table->string('seo_slug')->nullable()->after('seo_secondary_keywords');
            }
            if (!Schema::hasColumn('tours', 'seo_canonical_url')) {
                $table->string('seo_canonical_url')->nullable()->after('seo_slug');
            }
            if (!Schema::hasColumn('tours', 'seo_featured_image')) {
                $table->string('seo_featured_image')->nullable()->after('seo_canonical_url');
            }
            if (!Schema::hasColumn('tours', 'seo_image_alt_text')) {
                $table->string('seo_image_alt_text')->nullable()->after('seo_featured_image');
            }

            // SEO - Social Media SEO
            if (!Schema::hasColumn('tours', 'og_title')) {
                $table->string('og_title')->nullable()->after('seo_image_alt_text');
            }
            if (!Schema::hasColumn('tours', 'og_description')) {
                $table->text('og_description')->nullable()->after('og_title');
            }
            if (!Schema::hasColumn('tours', 'og_image')) {
                $table->string('og_image')->nullable()->after('og_description');
            }
            if (!Schema::hasColumn('tours', 'twitter_title')) {
                $table->string('twitter_title')->nullable()->after('og_image');
            }
            if (!Schema::hasColumn('tours', 'twitter_description')) {
                $table->text('twitter_description')->nullable()->after('twitter_title');
            }
            if (!Schema::hasColumn('tours', 'twitter_image')) {
                $table->string('twitter_image')->nullable()->after('twitter_description');
            }

            // SEO - Search Engine Settings
            if (!Schema::hasColumn('tours', 'robots_indexing')) {
                $table->string('robots_indexing')->default('index, follow')->after('twitter_image');
            }
            if (!Schema::hasColumn('tours', 'canonical_mode')) {
                $table->string('canonical_mode')->default('auto')->after('robots_indexing');
            }
            if (!Schema::hasColumn('tours', 'sitemap_included')) {
                $table->boolean('sitemap_included')->default(true)->after('canonical_mode');
            }

            // SEO - Structured Data toggles
            if (!Schema::hasColumn('tours', 'schema_product')) {
                $table->boolean('schema_product')->default(true)->after('sitemap_included');
            }
            if (!Schema::hasColumn('tours', 'schema_offer')) {
                $table->boolean('schema_offer')->default(true)->after('schema_product');
            }
            if (!Schema::hasColumn('tours', 'schema_tourist_trip')) {
                $table->boolean('schema_tourist_trip')->default(true)->after('schema_offer');
            }
            if (!Schema::hasColumn('tours', 'schema_breadcrumb')) {
                $table->boolean('schema_breadcrumb')->default(true)->after('schema_tourist_trip');
            }
            if (!Schema::hasColumn('tours', 'schema_faq')) {
                $table->boolean('schema_faq')->default(true)->after('schema_breadcrumb');
            }
            if (!Schema::hasColumn('tours', 'schema_organization')) {
                $table->boolean('schema_organization')->default(true)->after('schema_faq');
            }

            // SEO - Multilingual (JSON for each locale)
            if (!Schema::hasColumn('tours', 'seo_translations')) {
                $table->json('seo_translations')->nullable()->after('schema_organization');
            }

            // What to pack, Visa and health, Cancellation policy, Payment terms, Emergency contact (Logistics)
            if (!Schema::hasColumn('tours', 'what_to_pack')) {
                $table->json('what_to_pack')->nullable()->after('seo_translations');
            }
            if (!Schema::hasColumn('tours', 'visa_and_health')) {
                $table->json('visa_and_health')->nullable()->after('what_to_pack');
            }
            if (!Schema::hasColumn('tours', 'cancellation_policy')) {
                $table->text('cancellation_policy')->nullable()->after('visa_and_health');
            }
            if (!Schema::hasColumn('tours', 'payment_terms')) {
                $table->text('payment_terms')->nullable()->after('cancellation_policy');
            }
            if (!Schema::hasColumn('tours', 'emergency_contact')) {
                $table->json('emergency_contact')->nullable()->after('payment_terms');
            }

            // Operator
            if (!Schema::hasColumn('tours', 'operator')) {
                $table->string('operator')->nullable()->after('emergency_contact');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tours', function (Blueprint $table) {
            $columnsToDrop = [
                'price_basis',
                'child_discount_percent',
                'deposit_required_percent',
                'destinations',
                'region',
                'country',
                'starts_in',
                'ends_in',
                'nights',
                'difficulty',
                'fitness_level',
                'best_time_to_go',
                'activities',
                'departure_type',
                'spots_per_departure',
                'available_from',
                'available_until',
                'dates_not_available',
                'category_label',
                'feature_on_home',
                'promo_line',
                'rating',
                'number_of_reviews',
                'customer_quote',
                'customer_quote_author',
                'seo_title',
                'seo_description',
                'seo_focus_keyword',
                'seo_secondary_keywords',
                'seo_slug',
                'seo_canonical_url',
                'seo_featured_image',
                'seo_image_alt_text',
                'og_title',
                'og_description',
                'og_image',
                'twitter_title',
                'twitter_description',
                'twitter_image',
                'robots_indexing',
                'canonical_mode',
                'sitemap_included',
                'schema_product',
                'schema_offer',
                'schema_tourist_trip',
                'schema_breadcrumb',
                'schema_faq',
                'schema_organization',
                'seo_translations',
                'what_to_pack',
                'visa_and_health',
                'cancellation_policy',
                'payment_terms',
                'emergency_contact',
                'operator',
            ];

            foreach ($columnsToDrop as $column) {
                if (Schema::hasColumn('tours', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
