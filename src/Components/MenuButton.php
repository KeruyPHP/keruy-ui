<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\MenuButton as CaelrikMenuButton;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\TablerIcon;
use Stringable;

/**
 * @extends Component<CaelrikMenuButton>
 * @mixin CaelrikMenuButton
 */
final class MenuButton extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikMenuButton::class;
    }

    public function action(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }

    public function link(
        string|object $label,
        string $url,
        bool $disabled = false,
        string|Stringable|null $icon = null,
    ): self {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $url, $disabled, $icon]);
    }

    public function tablerIcon(?TablerIconName $icon): self
    {
        $this->native->icon(TablerIcon::from($icon));

        return $this;
    }
}
