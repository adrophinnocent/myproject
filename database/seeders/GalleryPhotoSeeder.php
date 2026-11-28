<?php

namespace Database\Seeders;

use App\Models\GalleryAlbum;
use App\Models\GalleryImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Attaches photographs that are already present in storage/app/public/gallery.
 * No images are generated or downloaded here: each entry below was visually
 * checked against the album it is assigned to. Re-running is safe; existing
 * records, captions and editorial description edits are never overwritten.
 */
class GalleryPhotoSeeder extends Seeder
{
    /**
     * @var array<string, array{description: string, cover_alt_text: string, photos: array<int, array{path: string, alt_text: string, caption: string}>}>
     */
    private const ALBUMS = [
        'tarangire' => [
            'description' => 'Elephants feeding in acacia woodland, a leopard in a tree and zebra herds photographed on game drives in Tarangire National Park.',
            'cover_alt_text' => 'Zebra herd and giraffes with a visitor photographing from a safari vehicle in Tarangire',
            'photos' => [
                [
                    'path' => 'gallery/i21mUIZGUk4KTuz4SD7ukgQJYkYuk7am7sW9GzFA.jpg',
                    'alt_text' => 'African elephant feeding on green acacia leaves',
                    'caption' => 'Elephant browsing in the woodland',
                ],
                [
                    'path' => 'gallery/rIfu0PKsbiPNmEU8pfaBHuWyPLlokJDt3rQcPyhd.png',
                    'alt_text' => 'Close-up of an African elephant facing the camera in tall grass',
                    'caption' => 'Elephant portrait in tall grass',
                ],
                [
                    'path' => 'gallery/4hVFMUPWjB7l9lRxPtEwnqzREa6DWpbJgTpyZwKP.jpg',
                    'alt_text' => 'Leopard resting along a broad acacia branch against a blue sky',
                    'caption' => 'Leopard resting in an acacia tree',
                ],
                [
                    'path' => 'gallery/taDALymlyHG9x4v1Rjg0X0kdUhRDVVkOrwrtgu43.webp',
                    'alt_text' => 'Lioness sitting in dry golden grass in warm evening light',
                    'caption' => 'Lioness in the dry-season grass',
                ],
            ],
        ],
        'ngorongoro' => [
            'description' => 'Lions, a hippo in a sunlit pool and Maasai dancers photographed during a safari in the Ngorongoro Conservation Area.',
            'cover_alt_text' => 'Hikers crossing a snow-covered mountain ridge beneath a red sunrise sky',
            'photos' => [
                [
                    'path' => 'gallery/0fQR80dbvUpcZzKpUYIQDdKsYbP5jlexfqcmFsdB.webp',
                    'alt_text' => 'Male lion sitting beside two lionesses in green acacia woodland',
                    'caption' => 'Lion pride in the woodland',
                ],
                [
                    'path' => 'gallery/B7ZoJ1xOrlqqot8N5b1GcbinxbwCbb1Y6EUwypWe.jpg',
                    'alt_text' => 'Two lion cubs resting together on a fallen tree trunk',
                    'caption' => 'Lion cubs on a fallen trunk',
                ],
                [
                    'path' => 'gallery/dAU3is2rtQYUnTvHoZjJltNtcpHBg3LpXgH1Nbn6.jpg',
                    'alt_text' => 'Hippopotamus yawning in a sunlit watering hole',
                    'caption' => 'Hippo in a crater pool',
                ],
                [
                    'path' => 'gallery/bbNvdFquE3IqjrBpyLppSoMR7Ov0h2rVgVM3zj7l.jpg',
                    'alt_text' => 'Maasai dancers in red shuka cloth performing a traditional jumping dance',
                    'caption' => 'Maasai dancers performing a traditional jump',
                ],
            ],
        ],
    ];

    public function run(): void
    {
        foreach (self::ALBUMS as $slug => $content) {
            $album = GalleryAlbum::where('slug', $slug)->first();

            if (! $album) {
                continue;
            }

            if ($this->isPlaceholderDescription($album->description)) {
                $album->description = $content['description'];
            }

            if (! $album->cover_alt_text) {
                // Describe what the uploaded file actually shows, not what the
                // album is named after.
                $album->cover_alt_text = $content['cover_alt_text'];
            }

            $album->save();

            $sortOrder = 0;

            foreach ($content['photos'] as $photo) {
                $sortOrder++;

                // Some deployments mount the public disk outside the project
                // (config/filesystems.php). Accept any real location so the
                // seeder works both locally and on the production host.
                if (! $this->photoExists($photo['path'])) {
                    continue;
                }

                $exists = GalleryImage::where('album_id', $album->id)
                    ->where('image', $photo['path'])
                    ->exists();

                if ($exists) {
                    continue;
                }

                GalleryImage::create([
                    'album_id' => $album->id,
                    'image' => $photo['path'],
                    'caption' => $photo['caption'],
                    'alt_text' => $photo['alt_text'],
                    'sort_order' => $sortOrder,
                    'is_published' => true,
                ]);
            }
        }
    }

    private function photoExists(string $path): bool
    {
        return Storage::disk('public')->exists($path)
            || file_exists(storage_path('app/public/'.$path))
            || file_exists(public_path('storage/'.$path));
    }

    private function isPlaceholderDescription(?string $description): bool
    {
        $description = trim((string) $description);

        return $description === ''
            || (mb_strlen($description) < 20 && ! str_contains($description, ' '));
    }
}
