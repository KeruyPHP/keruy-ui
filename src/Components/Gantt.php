<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Gantt as CaelrikGantt;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikGantt>
 * @mixin CaelrikGantt
 */
final class Gantt extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikGantt::class;
    }
}
