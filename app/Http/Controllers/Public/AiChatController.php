<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\AiKnowledge;
use App\Services\AIGenerator;
use Illuminate\Http\Request;

class AiChatController extends Controller
{
    protected $ai;

    public function __construct(AIGenerator $ai)
    {
        $this->ai = $ai;
    }

    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
            'history' => 'nullable|array|max:10',
            'history.*' => 'array',
            'history.*.role' => 'nullable|in:user,assistant',
            'history.*.content' => 'nullable|string|max:2000',
            'history.*.from' => 'nullable|in:user,assistant',
            'history.*.text' => 'nullable|string|max:2000',
        ]);

        // Fetch custom "Nondo" from the database
        $dbFacts = AiKnowledge::active()->orderBy('sort_order')->get();
        $formattedFacts = '';

        foreach ($dbFacts as $fact) {
            $formattedFacts .= '- '.($fact->category ? $fact->category.': ' : '').$fact->topic.': '.$fact->content."\n";
        }

        // Specific instructions for public guest assistant
        $systemPrompt = "You are the Twina Safaris Virtual Assistant, a high-end luxury safari expert.

        KNOWLEDGE BASE (Nondo):
        - Company: Twina Safaris. Known for boutique, private, and highly personalized experiences.
        - Tone: Professional, warm, inviting, and luxury-focused. Use 'Jambo!' for greetings.
        ".$formattedFacts."
        - Contact: Site WhatsApp (+255 795 482 197), Email (twinasafaris@gmail.com).

        INSTRUCTIONS:
        1. Answer based on facts above and your general knowledge of Tanzania tourism.
        2. If you don't know something specific about the company, ask them to contact an expert on WhatsApp.
        3. Be brief but thorough.
        4. Remember the chat history to keep context.";

        try {
            $history = $validated['history'] ?? [];
            $response = $this->ai->generateChatResponse($validated['message'], $history, $systemPrompt);

            return response()->json([
                'response' => $response,
            ]);
        } catch (\Exception $e) {
            // A failed model call is still a successful concierge hand-off:
            // return the contact route instead of a bare 500 to the widget.
            return response()->json([
                'response' => 'Jambo! Karibu Twina Safaris. For immediate assistance with tours and pricing, please message our guides on WhatsApp at +255 795 482 197 or email twinasafaris@gmail.com.',
                'fallback' => true,
            ]);
        }
    }
}
