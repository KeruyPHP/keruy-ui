<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Carousel as CaelrikCarousel;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikCarousel>
 * @mixin CaelrikCarousel
 */
final class Carousel extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikCarousel::class;
    }

    public function slide(string|Stringable|Closure $content, ?string $label = null): self
    {
        return $this->forward(__FUNCTION__, [self::slot($content), $label]);
    }
}
