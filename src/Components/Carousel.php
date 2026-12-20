<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Carousel as CaelrikCarousel;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikCarousel>
 * @mixin CaelrikCarousel
 */
final class Carousel extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikCarousel::class;
    }

    public function image(
        string $src,
        string|object $alt,
        string|object|null $caption = null,
        string|object|null $label = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            $src,
            TextValue::resolve($alt),
            self::resolveOptionalText($caption),
            self::resolveOptionalText($label),
        ]);
    }

    public function slide(string|object $content, string|object|null $label = null): self
    {
        return $this->forward(__FUNCTION__, [self::slot($content), self::resolveOptionalText($label)]);
    }
}
