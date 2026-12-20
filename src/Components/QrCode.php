<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\QrCode as CaelrikQrCode;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikQrCode>
 * @mixin CaelrikQrCode
 */
final class QrCode extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikQrCode::class;
    }
}
