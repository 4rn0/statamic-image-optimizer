<?php

namespace Arnohoogma\StatamicImageOptimizer\Listeners;

use Arnohoogma\StatamicImageOptimizer\ImageOptimizer;
use Arnohoogma\StatamicImageOptimizer\Report;
use Arnohoogma\StatamicImageOptimizer\Settings;
use Illuminate\Contracts\Queue\ShouldQueue;
use Statamic\Events\AssetUploaded;
use Statamic\Events\AssetReuploaded;
use Statamic\Facades\Asset;

class OptimizeAsset implements ShouldQueue
{

    // Two optimizers of 60 seconds each, plus waiting for the lock.
    public $timeout = 150;

    public function handle(AssetUploaded|AssetReuploaded $event)
    {

        // The event carries a serialized copy; saving it would undo later changes.
        $asset = Asset::find($event->asset->id());

        if (!$asset?->isImage()) {

            return;

        }

        $optimizer = new ImageOptimizer();

        // A reupload is a new file.
        $reset = $event instanceof AssetReuploaded && $asset->get('imageoptimizer');

        if ($reset) {

            $optimizer->deleteOriginal($asset);
            $asset->remove('imageoptimizer');

        }

        if (!Settings::get('assets')) {

            if ($reset) {

                $asset->save();

            }

            Report::touch();

            return;

        }

        try {

            $optimizer->optimizeAsset($asset);

        } catch (\Throwable $e) {

            // The upload itself went fine.
            report($e);

        }

    }

}
