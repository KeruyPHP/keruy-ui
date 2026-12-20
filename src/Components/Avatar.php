<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Avatar as CaelrikAvatar;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikAvatar>
 * @mixin CaelrikAvatar
 */
final class Avatar extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikAvatar::class;
    }
}
