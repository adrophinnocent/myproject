<?php

namespace App\Services\Seo;

use App\Helpers\AssetHelper;
use App\Helpers\SeoHelper;
use App\Models\Setting;

class OrganizationSchema
{
    /**
     * Build standard Schema.org Organization structured data graph.
     *
     * @return array<string, mixed>
     */
    public static function make(): array
    {
        $siteUrl = SeoHelper::siteUrl();
        $logoUrl = asset('icons/icon-512.png');

        $socialLinks = array_values(array_filter([
            SeoHelper::cleanSocialUrl(Setting::get('facebook_url', 'https://facebook.com/TwinaSafaris')),
            SeoHelper::cleanSocialUrl(Setting::get('instagram_url', 'https://instagram.com/TwinaSafaris')),
            SeoHelper::cleanSocialUrl(Setting::get('youtube_url', 'https://youtube.com/@TwinaSafaris')),
            SeoHelper::cleanSocialUrl(Setting::get('tripadvisor_url', '')),
        ]));

        return [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'TravelAgency', 'LocalBusiness'],
            '@id' => $siteUrl.'/#organization',
            'name' => 'Twina Safaris',
            'legalName' => 'Twina Safaris & Tours Limited',
            'url' => $siteUrl,
            'logo' => [
                '@type' => 'ImageObject',
                '@id' => $siteUrl.'/#logo',
                'url' => $logoUrl,
                'caption' => 'Twina Safaris Logo',
            ],
            'image' => [
                '@type' => 'ImageObject',
                'id' => $siteUrl.'/#image',
                'url' => $logoUrl,
            ],
            'description' => 'Twina Safaris is a locally owned tour operator based in Moshi, Kilimanjaro, Tanzania, specializing in private wildlife safaris, Mount Kilimanjaro climbing expeditions, and Zanzibar beach holidays.',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Boma Road',
                'addressLocality' => 'Moshi',
                'addressRegion' => 'Kilimanjaro',
                'postalCode' => '25101',
                'addressCountry' => 'TZ',
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => -3.3333,
                'longitude' => 37.3333,
            ],
            'telephone' => Setting::get('site_phone', '+255 795 482 197'),
            'email' => Setting::get('contact_email', 'twinasafaris@gmail.com'),
            'priceRange' => '$$ - $$$',
            'currenciesAccepted' => 'USD, EUR, GBP, TZS',
            'paymentAccepted' => 'Bank transfer, M-Pesa, Tigo Pesa, Airtel Money, Cash',
            'foundingDate' => '2010',
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => Setting::get('site_phone', '+255 795 482 197'),
                'contactType' => 'customer service',
                'availableLanguage' => ['English'],
            ],
            'sameAs' => $socialLinks,
            'knowsAbout' => [
                'Tanzania Safaris',
                'Serengeti National Park',
                'Ngorongoro Conservation Area',
                'Tarangire National Park',
                'Lake Manyara',
                'Mount Kilimanjaro Trekking',
                'Tanzania Honeymoon Safaris',
                'Zanzibar Holidays',
            ],
        ];
    }
}
