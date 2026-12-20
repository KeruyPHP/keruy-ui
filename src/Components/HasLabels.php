<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use KeruyPHP\KeruyHtml\TextValue;

trait HasLabels
{
    private static function resolveLabels(array $labels): array
    {
        foreach ($labels as $key => $label) {
            if (is_object($label)) {
                $labels[$key] = TextValue::resolve($label);
            }
        }

        return $labels;
    }

    public function labels(array $labels): self
    {
        return $this->forward(__FUNCTION__, [self::resolveLabels($labels)]);
    }
}
