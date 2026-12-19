<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Badge as CaelrikBadge;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\TablerIcon;

/**
 * @extends Component<CaelrikBadge>
 * @mixin CaelrikBadge
 */
final class Badge extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikBadge::class;
    }

    public function tablerIcon(?TablerIconName $icon): self
    {
        $this->native->icon(TablerIcon::from($icon));

        return $this;
    }
}
