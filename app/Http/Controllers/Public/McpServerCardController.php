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
            'endpoint' => $site.'/.well-known/mcp/server-card.json',
            'capabilities' => [
                'read_business_information',
                'read_tour_information',
                'read_destination_information',
                'read_contact_information',
            ],
        ];

        return response()->json($card, 200, [
            'Content-Type' => 'application/json; charset=utf-8',
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    }
}
