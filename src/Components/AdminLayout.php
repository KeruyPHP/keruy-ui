<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Breadcrumb as CaelrikBreadcrumb;
use Caelrik\Ui\Components\Navigation as CaelrikNavigation;
use Caelrik\Ui\Components\UserMenu as CaelrikUserMenu;
use Caelrik\Ui\Components\AdminLayout as CaelrikAdminLayout;
use Closure;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikAdminLayout>
 * @mixin CaelrikAdminLayout
 */
final class AdminLayout extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikAdminLayout::class;
    }

    public function appBar(string|Stringable|Closure ...$items): self
    {
        return $this->forward(__FUNCTION__, array_map(self::slot(...), $items));
    }

    public function breadcrumb(CaelrikBreadcrumb|Component|null $breadcrumb): self
    {
        return $this->forward(__FUNCTION__, [$breadcrumb]);
    }

    public function content(string|Stringable|Closure $content): self
    {
        return $this->forward(__FUNCTION__, [self::slot($content)]);
    }

    public function navigation(CaelrikNavigation|Component|null $navigation): self
    {
        return $this->forward(__FUNCTION__, [$navigation]);
    }

    public function userMenu(CaelrikUserMenu|Component|null $userMenu): self
    {
        return $this->forward(__FUNCTION__, [$userMenu]);
    }
}
