<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The schema.org sameAs list pointed at two profiles that return 404 and
     * an Instagram URL carrying QR tracking parameters. Broken sameAs links
     * weaken entity verification, so remove the known-dead placeholders and
     * store the clean Instagram profile URL. A real profile added later is
     * never touched because the update is conditional on the old value.
     */
    public function up(): void
    {
        if (! Schema::hasTable('settings')) {
            return;
        }

        $instagram = Setting::get('instagram_url');
        if (is_string($instagram) && str_contains($instagram, 'instagram.com/twinasafaris')) {
            Setting::set('instagram_url', 'https://www.instagram.com/twinasafaris');
        }

        $deadProfiles = [
            'youtube_url' => [
                'https://youtube.com/@twinasafaris',
                'https://www.youtube.com/@twinasafaris',
            ],
            'twitter_url' => [
                'https://x.com/twinasafaris',
                'https://twitter.com/twinasafaris',
            ],
        ];

        foreach ($deadProfiles as $key => $urls) {
            if (in_array(trim((string) Setting::get($key)), $urls, true)) {
                Setting::set($key, '');
            }
        }
    }

    public function down(): void
    {
        // Do not restore dead profile URLs.
    }
};
