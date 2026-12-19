<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Breadcrumb as CaelrikBreadcrumb;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikBreadcrumb>
 * @mixin CaelrikBreadcrumb
 */
final class Breadcrumb extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikBreadcrumb::class;
    }
}
