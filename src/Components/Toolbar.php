<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Toolbar as CaelrikToolbar;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikToolbar>
 * @mixin CaelrikToolbar
 */
final class Toolbar extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikToolbar::class;
    }

    public function add(string|Stringable|Closure ...$items): self
    {
        return $this->forward(__FUNCTION__, array_map(self::slot(...), $items));
    }
}
