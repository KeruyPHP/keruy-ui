<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Map as CaelrikMap;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikMap>
 * @mixin CaelrikMap
 */
final class Map extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikMap::class;
    }
}
