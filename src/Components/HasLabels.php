<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use KeruyPHP\KeruyUi\DisplayText;

trait HasLabels
{
    /** @param array<array-key, string|object> $labels */
    public function labels(array $labels): self
    {
        return $this->forward(__FUNCTION__, [DisplayText::values($labels)]);
    }
}
