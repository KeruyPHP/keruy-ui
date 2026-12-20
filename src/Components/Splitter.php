<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Splitter as CaelrikSplitter;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikSplitter>
 * @mixin CaelrikSplitter
 */
final class Splitter extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikSplitter::class;
    }

    public function pane(
        string|Stringable|Closure $content,
        ?float $size = null,
        float $min = 10,
        float $max = 90,
        string $label = '',
    ): self {
        return $this->forward(__FUNCTION__, [self::slot($content), $size, $min, $max, $label]);
    }
}
