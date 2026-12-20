<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Breadcrumb as CaelrikBreadcrumb;
use Caelrik\Ui\Components\Navigation as CaelrikNavigation;
use Caelrik\Ui\Components\UserMenu as CaelrikUserMenu;
use Caelrik\Ui\Components\AdminLayout as CaelrikAdminLayout;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikAdminLayout>
 * @mixin CaelrikAdminLayout
 */
final class AdminLayout extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikAdminLayout::class;
    }

    public function appBar(string|object ...$items): self
    {
        return $this->forward(__FUNCTION__, array_map(self::slot(...), $items));
    }

    public function brand(string|object $name, ?string $url = null, ?string $logo = null): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($name), $url, $logo]);
    }

    public function breadcrumb(CaelrikBreadcrumb|Component|null $breadcrumb): self
    {
        return $this->forward(__FUNCTION__, [$breadcrumb]);
    }

    public function content(string|object $content): self
    {
        return $this->forward(__FUNCTION__, [self::slot($content)]);
    }

    public function navigation(CaelrikNavigation|Component|null $navigation): self
    {
        return $this->forward(__FUNCTION__, [$navigation]);
    }

    public function title(string|object|null $title): self
    {
        return $this->forward(__FUNCTION__, [self::resolveOptionalText($title)]);
    }

    public function userMenu(CaelrikUserMenu|Component|null $userMenu): self
    {
        return $this->forward(__FUNCTION__, [$userMenu]);
    }
}
