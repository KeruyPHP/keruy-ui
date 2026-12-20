<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\ContextMenu as CaelrikContextMenu;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikContextMenu>
 * @mixin CaelrikContextMenu
 */
final class ContextMenu extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikContextMenu::class;
    }

    public function action(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }
}
