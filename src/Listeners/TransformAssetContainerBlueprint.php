<?php

namespace Arnohoogma\StatamicImageOptimizer\Listeners;

use Statamic\Events\AssetContainerBlueprintFound;
use Statamic\Facades\User;

class TransformAssetContainerBlueprint
{

    public function handle(AssetContainerBlueprintFound $event)
    {

        if (request()->route()?->getName() === 'statamic.cp.assets.show' && $event->asset?->isImage())
        {

            // Computed, so saving the editor cannot write stale statistics back.
            $event->blueprint->ensureField('imageoptimizer', [

                'type' => 'image_optimizer',
                'visibility' => 'computed',
                // Statamic labels a computed field "Read Only"; the panel shows its own title.
                'hide_display' => true,
                'asset' => $event->asset->id(),
                'editable' => User::current()->can('edit', $event->asset),

            ]);

        }

    }

}
