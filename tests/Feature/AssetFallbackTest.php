<?php

namespace Tests\Feature;

use App\Http\Controllers\AssetFallbackController;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class AssetFallbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_hashed_css_from_the_vite_manifest_is_served(): void
    {
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $file = $manifest['resources/css/app.css']['file'];

        $response = $this->get('/build/'.$file);

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/css; charset=utf-8');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame(
            realpath(public_path('build/'.$file)),
            $response->baseResponse->getFile()->getPathname()
        );
    }

    public function test_hashed_javascript_from_the_vite_manifest_is_served(): void
    {
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
        $file = $manifest['resources/js/app.js']['file'];

        $response = $this->get('/build/'.$file);

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/javascript; charset=utf-8');
        $this->assertSame(
            realpath(public_path('build/'.$file)),
            $response->baseResponse->getFile()->getPathname()
        );
    }

    public function test_pwa_manifest_is_served_when_the_document_root_lacks_it(): void
    {
        $response = $this->get('/manifest.json');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/manifest+json; charset=utf-8');
        $this->assertSame(
            realpath(public_path('manifest.json')),
            $response->baseResponse->getFile()->getPathname()
        );
    }

    public function test_pwa_icons_are_served_when_the_document_root_lacks_them(): void
    {
        $response = $this->get('/icons/icon-192.png');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/png');
        $this->assertSame(
            realpath(public_path('icons/icon-192.png')),
            $response->baseResponse->getFile()->getPathname()
        );
    }

    public function test_missing_assets_return_404(): void
    {
        $this->get('/build/assets/does-not-exist.css')->assertNotFound();
        $this->get('/icons/does-not-exist.png')->assertNotFound();
    }

    public function test_asset_routes_do_not_start_a_session(): void
    {
        $response = $this->get('/build/manifest.json');

        $response->assertOk();
        $this->assertSame([], $response->headers->getCookies());
    }

    public function test_controller_blocks_path_traversal(): void
    {
        $this->expectException(NotFoundHttpException::class);

        app(AssetFallbackController::class)->build('../.env');
    }

    public function test_controller_refuses_to_serve_non_asset_extensions(): void
    {
        $temp = public_path('build/assets/fallback-test.php');
        file_put_contents($temp, '<?php echo "should never be served";');

        try {
            $this->expectException(NotFoundHttpException::class);

            app(AssetFallbackController::class)->build('assets/fallback-test.php');
        } finally {
            @unlink($temp);
        }
    }
}
