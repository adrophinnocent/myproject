<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Verifies a visitor challenge when the site owner has configured one.
 *
 * Cloudflare Turnstile is preferred. Existing reCAPTCHA v3 settings are used
 * as a fallback so the brochure form keeps working during the transition.
 * When no secret is configured the form stays usable; the site never ships a
 * hardcoded key or silently pretends a configured challenge passed.
 */
class CaptchaService
{
    public const TURNSTILE_VERIFY_URL = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';

    public const RECAPTCHA_VERIFY_URL = 'https://www.google.com/recaptcha/api/siteverify';

    public function provider(): ?string
    {
        // Both halves of a provider must be configured. A half-configured
        // provider would otherwise render no widget while still rejecting
        // every submission, which is worse than no challenge at all.
        if (filled($this->value('turnstile_site_key', 'services.turnstile.site_key'))
            && filled($this->value('turnstile_secret_key', 'services.turnstile.secret_key'))) {
            return 'turnstile';
        }

        if (filled($this->value('recaptcha_site_key', 'services.recaptcha.site_key'))
            && filled($this->value('recaptcha_secret_key', 'services.recaptcha.secret_key'))) {
            return 'recaptcha';
        }

        return null;
    }

    public function siteKey(): ?string
    {
        return match ($this->provider()) {
            'turnstile' => $this->value('turnstile_site_key', 'services.turnstile.site_key'),
            'recaptcha' => $this->value('recaptcha_site_key', 'services.recaptcha.site_key'),
            default => null,
        };
    }

    public function enabled(): bool
    {
        return $this->provider() !== null;
    }

    public function verify(Request $request): bool
    {
        $provider = $this->provider();

        if ($provider === null) {
            return true;
        }

        $token = $provider === 'turnstile'
            ? $request->input('cf-turnstile-response')
            : $request->input('g-recaptcha-response');

        if (! is_string($token) || trim($token) === '') {
            return false;
        }

        $secret = $provider === 'turnstile'
            ? $this->value('turnstile_secret_key', 'services.turnstile.secret_key')
            : $this->value('recaptcha_secret_key', 'services.recaptcha.secret_key');

        if (blank($secret)) {
            return false;
        }

        try {
            $response = Http::asForm()
                ->timeout(10)
                ->post($provider === 'turnstile' ? self::TURNSTILE_VERIFY_URL : self::RECAPTCHA_VERIFY_URL, [
                    'secret' => $secret,
                    'response' => $token,
                    'remoteip' => $request->ip(),
                ]);

            if (! $response->successful() || ! $response->json('success')) {
                return false;
            }

            // reCAPTCHA v3 returns a score. Treat an explicitly low score as a
            // failed challenge; Turnstile responses do not include a score.
            if ($provider === 'recaptcha' && $response->json('score') !== null) {
                return (float) $response->json('score') >= 0.5;
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Captcha verification request failed: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Database settings take precedence so the owner can rotate keys from the
     * admin panel; environment config is a deployment-friendly fallback.
     */
    private function value(string $settingKey, string $configKey): ?string
    {
        $value = Setting::get($settingKey);

        if (filled($value)) {
            return (string) $value;
        }

        $config = config($configKey);

        return filled($config) ? (string) $config : null;
    }
}
