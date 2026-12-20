<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Splitter as CaelrikSplitter;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikSplitter>
 * @mixin CaelrikSplitter
 */
final class Splitter extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikSplitter::class;
    }

    public function pane(
        string|object $content,
        ?float $size = null,
        float $min = 10,
        float $max = 90,
        string|object $label = '',
    ): self {
        return $this->forward(__FUNCTION__, [self::slot($content), $size, $min, $max, TextValue::resolve($label)]);
    }
}
