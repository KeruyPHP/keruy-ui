<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Loader as CaelrikLoader;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikLoader>
 * @mixin CaelrikLoader
 */
final class Loader extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikLoader::class;
    }
}
