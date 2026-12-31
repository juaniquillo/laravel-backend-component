<?php

declare(strict_types=1);

namespace Juaniquillo\BackendComponents\Concerns;

use Juaniquillo\BackendComponents\Components\DefaultContentsComponent;
use Juaniquillo\BaseBackendComponent\Concerns\HasSlots as BaseHasSlots;

/**
 * Blade-facing slot processing on top of the base slot storage.
 * Mirrors HasContent/processContent() for the default slot.
 */
trait HasSlots
{
    use BaseHasSlots;

    /**
     * Normalize every slot's content into a contents component.
     *
     * @return array<string, DefaultContentsComponent>
     */
    public function processSlots(): array
    {
        $processed = [];

        foreach ($this->slots as $name => $content) {
            $processed[$name] = new DefaultContentsComponent(
                \is_array($content) ? $content : [$content]
            );
        }

        return $processed;
    }
}
