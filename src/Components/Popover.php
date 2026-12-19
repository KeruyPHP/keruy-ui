<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Popover as CaelrikPopover;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikPopover>
 * @mixin CaelrikPopover
 */
final class Popover extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikPopover::class;
    }

    public function content(string|Stringable|Closure $content): self
    {
        return $this->forward(__FUNCTION__, [self::slot($content)]);
    }
}
