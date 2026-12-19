<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\TileLayout as CaelrikTileLayout;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikTileLayout>
 * @mixin CaelrikTileLayout
 */
final class TileLayout extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikTileLayout::class;
    }

    public function tile(
        string $key,
        string $title,
        string|Stringable|Closure $content,
        int $cols = 1,
        int $rows = 1,
        bool $titleVisible = true,
    ): self {
        return $this->forward(__FUNCTION__, [$key, $title, self::slot($content), $cols, $rows, $titleVisible]);
    }
}
