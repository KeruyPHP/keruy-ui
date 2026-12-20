<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Tooltip as CaelrikTooltip;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikTooltip>
 * @mixin CaelrikTooltip
 */
final class Tooltip extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikTooltip::class;
    }

    public function trigger(string|Stringable|Closure $trigger): self
    {
        return $this->forward(__FUNCTION__, [self::slot($trigger)]);
    }
}
