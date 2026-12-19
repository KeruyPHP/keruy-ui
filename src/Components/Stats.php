<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Stat as CaelrikStat;
use Caelrik\Ui\Components\Stats as CaelrikStats;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikStats>
 * @mixin CaelrikStats
 */
final class Stats extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikStats::class;
    }

    public function add(CaelrikStat|Component ...$stats): self
    {
        return $this->forward(__FUNCTION__, $stats);
    }
}
