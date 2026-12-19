<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\Chart as CaelrikChart;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikChart>
 * @mixin CaelrikChart
 */
final class Chart extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikChart::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }
}
