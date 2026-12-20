<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Avatar as CaelrikAvatar;
use Caelrik\Ui\Components\Chip as CaelrikChip;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikChip>
 * @mixin CaelrikChip
 */
final class Chip extends Component
{
    use HasLabel;
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikChip::class;
    }

    public function avatar(CaelrikAvatar|Component|null $avatar): self
    {
        return $this->forward(__FUNCTION__, [$avatar]);
    }
}
