<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Tabs as CaelrikTabs;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikTabs>
 * @mixin CaelrikTabs
 */
final class Tabs extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikTabs::class;
    }

    public function tab(
        string $id,
        string|object $label,
        string|object $content,
        string|Stringable|null $icon = null,
    ): self {
        return $this->forward(__FUNCTION__, [$id, TextValue::resolve($label), self::slot($content), $icon]);
    }
}
