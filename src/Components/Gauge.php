<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Gauge as CaelrikGauge;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikGauge>
 * @mixin CaelrikGauge
 */
final class Gauge extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikGauge::class;
    }
}
