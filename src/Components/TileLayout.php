<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\TileLayout as CaelrikTileLayout;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikTileLayout>
 * @mixin CaelrikTileLayout
 */
final class TileLayout extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikTileLayout::class;
    }

    public function tile(
        string $key,
        string|object $title,
        string|object $content,
        int $cols = 1,
        int $rows = 1,
        bool $titleVisible = true,
    ): self {
        return $this->forward(__FUNCTION__, [
            $key,
            TextValue::resolve($title),
            self::slot($content),
            $cols,
            $rows,
            $titleVisible,
        ]);
    }
}
