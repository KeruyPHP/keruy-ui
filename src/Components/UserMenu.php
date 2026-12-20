<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\UserMenu as CaelrikUserMenu;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use Stringable;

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

    public function link(string|object $label, string $url, string|Stringable|null $icon = null): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($label), $url, $icon]);
    }

    public function user(string|object $name, string|object|null $detail = null, ?string $avatar = null): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($name), self::resolveOptionalText($detail), $avatar]);
    }
}
