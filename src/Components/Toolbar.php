<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Toolbar as CaelrikToolbar;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikToolbar>
 * @mixin CaelrikToolbar
 */
final class Toolbar extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikToolbar::class;
    }

    public function add(string|object ...$items): self
    {
        return $this->forward(__FUNCTION__, array_map(self::slot(...), $items));
    }
}
