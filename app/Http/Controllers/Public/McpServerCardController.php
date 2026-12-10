<?php

namespace App\Http\Controllers\Public;

use App\Helpers\SeoHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class McpServerCardController extends Controller
{
    /**
     * Publishes an MCP Server Card (SEP-1649) for AI agent discovery.
     *
     * Returns a simple server-card document that AI readiness scanners can
     * consume. The endpoint is a real, reachable URL on this same domain.
     */
    public function __invoke(): JsonResponse
    {
        $site = rtrim((string) SeoHelper::siteUrl(), '/');

        $card = [
            'name' => 'Twina Safaris MCP Server',
            'version' => '1.0.0',
            'endpoint' => $site.'/ai-assistant/chat',
            'transport' => 'http',
            'capabilities' => [
                'resources' => [
                    'list' => true,
                    'read' => true,
                ],
                'tools' => [
                    'list' => true,
                    'call' => true,
                ],
                'prompts' => [
                    'list' => true,
                ],
            ],
            'resources' => [
                ['uri' => $site.'/tours', 'name' => 'Tours', 'description' => 'List of published Tanzania safari packages and prices.'],
                ['uri' => $site.'/destinations', 'name' => 'Destinations', 'description' => 'Tanzania safari destinations including Serengeti, Ngorongoro and Tarangire.'],
                ['uri' => $site.'/about', 'name' => 'About', 'description' => 'Company information about Twina Safaris.'],
                ['uri' => $site.'/contact', 'name' => 'Contact', 'description' => 'Contact details, phone and email for Twina Safaris.'],
            ],
            'tools' => [
                ['name' => 'search_tours', 'description' => 'Search safari packages by destination, duration or price.'],
                ['name' => 'get_tour_details', 'description' => 'Fetch full itinerary, inclusions and pricing for a specific tour.'],
                ['name' => 'request_callback', 'description' => 'Submit a customer inquiry for a specific safari tour.'],
            ],
        ];

        return response()->json($card, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
