<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Tabs as CaelrikTabs;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikTabs>
 * @mixin CaelrikTabs
 */
final class Tabs extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikTabs::class;
    }

    public function tab(
        string $id,
        string $label,
        string|Stringable|Closure $content,
        string|Stringable|null $icon = null,
    ): self {
        return $this->forward(__FUNCTION__, [$id, $label, self::slot($content), $icon]);
    }
}
