<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use KeruyPHP\KeruyHtml\TextValue;
use Caelrik\Ui\Components\Gauge as CaelrikGauge;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikGauge>
 * @mixin CaelrikGauge
 */
final class Gauge extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikGauge::class;
    }

    public function band(int|float $from, int|float $to, string $color, string|object|null $label = null): self
    {
        return $this->forward(__FUNCTION__, [$from, $to, $color, self::resolveOptionalText($label)]);
    }

    public function format(string|object $format): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($format)]);
    }
}
