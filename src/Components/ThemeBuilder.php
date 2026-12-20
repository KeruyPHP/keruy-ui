<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\ThemeBuilder as CaelrikThemeBuilder;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikThemeBuilder>
 * @mixin CaelrikThemeBuilder
 */
final class ThemeBuilder extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikThemeBuilder::class;
    }

    public function preview(string|object ...$items): self
    {
        return $this->forward(__FUNCTION__, array_map(self::slot(...), $items));
    }
}
