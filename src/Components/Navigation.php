<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Navigation as CaelrikNavigation;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikNavigation>
 * @mixin CaelrikNavigation
 */
final class Navigation extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikNavigation::class;
    }
}
