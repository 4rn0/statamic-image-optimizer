<?php

namespace Arnohoogma\StatamicImageOptimizer\Listeners;

use Arnohoogma\StatamicImageOptimizer\ImageOptimizer;
use Arnohoogma\StatamicImageOptimizer\Settings;
use Illuminate\Contracts\Queue\ShouldQueue;
use Statamic\Events\GlideImageGenerated;

class OptimizeGlide implements ShouldQueue
{

    // Two optimizers of 60 seconds each.
    public $timeout = 150;

    public function handle(GlideImageGenerated $event)
    {

        if (Settings::get('glide')) {

            try {

                $optimizer = new ImageOptimizer();
                $optimizer->optimizeGlide($event->path);

            } catch (\Throwable $e) {

                // The image itself was generated fine.
                report($e);

            }

        }

    }

}
