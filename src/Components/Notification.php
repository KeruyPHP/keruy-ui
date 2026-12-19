<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Notification as CaelrikNotification;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikNotification>
 * @mixin CaelrikNotification
 */
final class Notification extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikNotification::class;
    }
}
