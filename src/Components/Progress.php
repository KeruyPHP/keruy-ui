<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Progress as CaelrikProgress;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikProgress>
 * @mixin CaelrikProgress
 */
final class Progress extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikProgress::class;
    }
}
