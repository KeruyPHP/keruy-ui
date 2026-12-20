<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Sparkline as CaelrikSparkline;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikSparkline>
 * @mixin CaelrikSparkline
 */
final class Sparkline extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikSparkline::class;
    }
}
