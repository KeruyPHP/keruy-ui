<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\UserMenu as CaelrikUserMenu;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikUserMenu>
 * @mixin CaelrikUserMenu
 */
final class UserMenu extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikUserMenu::class;
    }

    public function action(CaelrikAction|Action $action): self
    {
        return $this->forward(__FUNCTION__, [$action]);
    }
}
