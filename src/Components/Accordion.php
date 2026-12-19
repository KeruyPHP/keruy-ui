<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Accordion as CaelrikAccordion;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikAccordion>
 * @mixin CaelrikAccordion
 */
final class Accordion extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikAccordion::class;
    }

    public function panel(
        string $title,
        string|Stringable|Closure $content,
        bool $open = false,
        string|Stringable|null $icon = null,
    ): self {
        return $this->forward(__FUNCTION__, [$title, self::slot($content), $open, $icon]);
    }
}
