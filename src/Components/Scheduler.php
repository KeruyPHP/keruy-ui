<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Scheduler as CaelrikScheduler;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikScheduler>
 * @mixin CaelrikScheduler
 */
final class Scheduler extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikScheduler::class;
    }
}
