<?php

namespace App\Services;

use App\Models\Tour;
use App\Models\TourTranslation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiTranslationService
{
    /**
     * Target languages for automatic translation (excludes Kiswahili).
     * English is the source language.
     */
    public const TARGET_LOCALES = [
        'de' => 'German (Deutsch)',
        'fr' => 'French (Français)',
        'es' => 'Spanish (Español)',
        'it' => 'Italian (Italiano)',
        'zh' => 'Chinese (简体中文)',
        'ru' => 'Russian (Русский)',
        'nl' => 'Dutch (Nederlands)',
    ];

    private string $apiKey;

    private string $model;

    public function __construct()
    {
        $this->apiKey = (string) config('services.openai.key', '');
        $this->model = (string) config('services.openai.model', 'gpt-4o-mini');
    }

    /**
     * Generate translations for a tour from its English content.
     *
     * @param  Tour  $tour  The tour with English source content
     * @param  bool  $force  Overwrite manually edited translations
     * @return array{created: int, updated: int, skipped: int, errors: array<string>}
     */
    public function generateForTour(Tour $tour, bool $force = false): array
    {
        $sourceTitle = trim((string) $tour->title);
        $sourceShort = trim((string) $tour->short_description);
        $sourceDesc = trim((string) $tour->description);

        if ($sourceTitle === '') {
            return ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ['Tour title is empty — cannot translate.']];
        }

        $translations = $this->translateBatch($sourceTitle, $sourceShort, $sourceDesc);

        if ($translations === []) {
            return ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => ['AI translation request failed. Check logs.']];
        }

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $errors = [];

        foreach (self::TARGET_LOCALES as $locale => $languageName) {
            $translated = $translations[$locale] ?? null;

            if ($translated === null || trim($translated['title'] ?? '') === '') {
                $errors[] = "No translation returned for {$languageName}";
                continue;
            }

            $existing = $tour->translations()->where('locale', $locale)->first();

            // Skip manually edited translations unless force is true
            if ($existing && $existing->manually_edited && ! $force) {
                $skipped++;
                continue;
            }

            $data = [
                'title' => $translated['title'],
                'short_description' => $translated['short_description'] ?? null,
                'description' => $translated['description'] ?? null,
                'is_outdated' => false,
                'manually_edited' => $existing?->manually_edited ?? false,
                'generated_at' => now(),
            ];

            try {
                $tour->translations()->updateOrCreate(
                    ['locale' => $locale],
                    $data
                );
                $existing ? $updated++ : $created++;
            } catch (\Throwable $e) {
                Log::error("Failed to save AI translation [{$locale}] for tour {$tour->id}: ".$e->getMessage());
                $errors[] = "Failed to save {$languageName}: ".$e->getMessage();
            }
        }

        return ['created' => $created, 'updated' => $updated, 'skipped' => $skipped, 'errors' => $errors];
    }

    /**
     * Call OpenAI API to translate title, short_description, and description
     * into all target languages in a single request.
     *
     * @return array<string, array{title: string, short_description: ?string, description: ?string}>
     */
    private function translateBatch(string $title, string $shortDesc, string $desc): array
    {
        if ($this->apiKey === '') {
            Log::error('OpenAI API key is not configured.');

            return [];
        }

        $targetList = collect(self::TARGET_LOCALES)
            ->map(fn ($name, $code) => "\"{$code}\": {$name}")
            ->implode(', ');

        $sourceContent = "TITLE: {$title}";
        if ($shortDesc !== '') {
            $sourceContent .= "\nSHORT DESCRIPTION: {$shortDesc}";
        }
        if ($desc !== '') {
            $sourceContent .= "\nFULL DESCRIPTION: {$desc}";
        }

        $prompt = <<<PROMPT
You are a professional tourism translator for a Tanzania safari company (Twina Safaris).
Translate the following English content into these languages: {$targetList}.

Preserve tourism terminology (e.g., "safari", "game drive", "national park", "Ngorongoro Crater", "Serengeti").
Maintain SEO quality — keep titles concise (under 60 characters when possible).
Do not translate proper nouns like place names unless they have a well-known local name.

Return ONLY valid JSON in this exact format:
{
  "de": {"title": "...", "short_description": "...", "description": "..."},
  "fr": {"title": "...", "short_description": "...", "description": "..."},
  "es": {"title": "...", "short_description": "...", "description": "..."},
  "it": {"title": "...", "short_description": "...", "description": "..."},
  "zh": {"title": "...", "short_description": "...", "description": "..."},
  "ru": {"title": "...", "short_description": "...", "description": "..."},
  "nl": {"title": "...", "short_description": "...", "description": "..."}
}

Source content:
{$sourceContent}
PROMPT;

        try {
            $response = Http::withToken($this->apiKey)
                ->timeout(60)
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $this->model,
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are a professional tourism translator. You output only valid JSON.'],
                        ['role' => 'user', 'content' => $prompt],
                    ],
                    'temperature' => 0.3,
                    'response_format' => ['type' => 'json_object'],
                ]);

            if (! $response->successful()) {
                if ($response->status() === 429) {
                    Log::warning('OpenAI API Rate Limit (429): Quota or rate limit exceeded on OpenAI account. Falling back gracefully without breaking application.');
                } else {
                    Log::error('OpenAI API error: '.$response->status().' - '.$response->body());
                }

                return [];
            }

            $content = $response->json('choices.0.message.content');
            $decoded = json_decode($content, true);

            if (! is_array($decoded)) {
                Log::error('OpenAI returned invalid JSON: '.$content);

                return [];
            }

            return $decoded;
        } catch (\Throwable $e) {
            Log::error('OpenAI request failed: '.$e->getMessage());

            return [];
        }
    }

    /**
     * Mark all translations for a tour as outdated.
     * Called when the English source content changes.
     */
    public static function markOutdated(Tour $tour): void
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('tour_translations') && \Illuminate\Support\Facades\Schema::hasColumn('tour_translations', 'is_outdated')) {
                $tour->translations()->where('is_outdated', false)->update(['is_outdated' => true]);
            }
        } catch (\Throwable $e) {
            Log::warning('Could not mark tour translations outdated: '.$e->getMessage());
        }
    }

    /**
     * Check if the API key is configured.
     */
    public function isConfigured(): bool
    {
        return $this->apiKey !== '' && ! str_starts_with($this->apiKey, 'your-');
    }
}
