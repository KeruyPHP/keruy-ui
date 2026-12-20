<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Tooltip as CaelrikTooltip;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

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

    public function text(string|object $text): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($text)]);
    }

    public function trigger(string|object $trigger): self
    {
        return $this->forward(__FUNCTION__, [self::slot($trigger)]);
    }
}
