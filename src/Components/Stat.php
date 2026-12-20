<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Stat as CaelrikStat;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\TablerIcon;

/**
 * @extends Component<CaelrikStat>
 * @mixin CaelrikStat
 */
final class Stat extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikStat::class;
    }

    public function tablerIcon(?TablerIconName $icon, string $position = 'label'): self
    {
        $this->native->icon(TablerIcon::from($icon), $position);

        return $this;
    }
}
