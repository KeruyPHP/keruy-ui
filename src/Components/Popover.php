<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Popover as CaelrikPopover;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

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

    public function button(string|object $text, string|object|null $label = null): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($text), self::resolveOptionalText($label)]);
    }

    public function content(string|object $content): self
    {
        return $this->forward(__FUNCTION__, [self::slot($content)]);
    }

    public function title(string|object|null $title): self
    {
        return $this->forward(__FUNCTION__, [self::resolveOptionalText($title)]);
    }
}
