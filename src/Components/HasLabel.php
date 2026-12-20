<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use KeruyPHP\KeruyHtml\TextValue;

trait HasLabel
{
    public function label(string|object $label): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label)]);
    }
}
