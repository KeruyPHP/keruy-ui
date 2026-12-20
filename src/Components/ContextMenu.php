<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\ContextMenu as CaelrikContextMenu;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikContextMenu>
 * @mixin CaelrikContextMenu
 */
final class ContextMenu extends Component
{
    use HasLabel;

    protected static function nativeClass(): string
    {
        return CaelrikContextMenu::class;
    }

    public function action(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }

    public function link(string|object $label, string $url, string|Stringable|null $icon = null): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $url, $icon]);
    }
}
