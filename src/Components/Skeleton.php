<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Skeleton as CaelrikSkeleton;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikSkeleton>
 * @mixin CaelrikSkeleton
 */
final class Skeleton extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikSkeleton::class;
    }
}
