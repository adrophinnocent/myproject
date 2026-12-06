<?php

namespace App\Http\Controllers\Public;

use App\Helpers\SeoHelper;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class McpServerCardController extends Controller
{
    /**
     * Publishes an MCP Server Card (SEP-1649) for AI agent discovery.
     */
    public function __invoke(): JsonResponse
    {
        $site = SeoHelper::siteUrl();

        $card = [
            '$schema' => 'https://raw.githubusercontent.com/modelcontextprotocol/specification/main/schema/2024-11-05/schema.json',
            'name' => 'Twina Safaris Tourism Booking Platform',
            'description' => 'Public tourism discovery platform providing real-time Tanzania safari search, day trip quotes, Kilimanjaro trekking routes, and itinerary planning tools.',
            'version' => '1.0.0',
            'url' => $site.'/',
            'homepage' => $site.'/',
            'capabilities' => [
                'tools' => [
                    'listChanged' => false,
                ],
                'resources' => [
                    'subscribe' => false,
                    'listChanged' => false,
                ],
                'prompts' => [
                    'listChanged' => false,
                ],
            ],
            'endpoints' => [
                'llms' => $site.'/llms.txt',
                'sitemap' => $site.'/sitemap.xml',
                'skill' => $site.'/skills/twinasafaris-safari-planning/SKILL.md',
            ],
            'contact' => [
                'name' => 'Twina Safaris Support',
                'email' => 'info@twinasafaris.com',
                'url' => $site.'/contact',
            ],
        ];

        return response()->json($card, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
