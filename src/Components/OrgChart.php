<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\OrgChart as CaelrikOrgChart;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikOrgChart>
 * @mixin CaelrikOrgChart
 */
final class OrgChart extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikOrgChart::class;
    }
}
