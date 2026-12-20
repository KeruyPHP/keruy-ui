<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Barcode as CaelrikBarcode;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikBarcode>
 * @mixin CaelrikBarcode
 */
final class Barcode extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikBarcode::class;
    }
}
