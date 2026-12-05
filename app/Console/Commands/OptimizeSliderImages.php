<?php

namespace App\Console\Commands;

use App\Models\Slider;
use App\Services\SliderImageOptimizer;
use Illuminate\Console\Command;

class OptimizeSliderImages extends Command
{
    protected $signature = 'sliders:optimize
                            {--id= : Optimize only this slider ID}
                            {--force : Rebuild variants that already exist}
                            {--mobile-focus=0.5 : Horizontal focal point (0-1) for portrait crops}';

    protected $description = 'Generate responsive AVIF/WebP variants for slider images';

    public function handle(SliderImageOptimizer $optimizer): int
    {
        $query = Slider::query()
            ->whereNotNull('image')
            ->where('image', '!=', '');

        if ($this->option('id')) {
            $query->whereKey((int) $this->option('id'));
        }

        $sliders = $query->orderBy('order')->get();

        if ($sliders->isEmpty()) {
            $this->warn('No slider images found.');

            return self::SUCCESS;
        }

        $focus = max(0.0, min(1.0, (float) $this->option('mobile-focus')));
        $force = (bool) $this->option('force');
        $optimized = 0;

        foreach ($sliders as $slider) {
            if ($slider->type === 'video') {
                $this->line("Skipping video slider #{$slider->id}");

                continue;
            }

            $variants = $optimizer->optimize($slider->image, $force, $focus);

            if ($variants === []) {
                $this->warn("Slider #{$slider->id} ({$slider->image}) produced no variants.");

                continue;
            }

            $optimized++;
            $this->info("Slider #{$slider->id}: ".count($variants).' variants ready.');
        }

        $this->info("Done. {$optimized} slider image(s) optimized.");

        return self::SUCCESS;
    }
}
