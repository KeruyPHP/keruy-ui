<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\ListView as CaelrikListView;
use KeruyPHP\KeruyTablerIcon\TablerIconName;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\TablerIcon;

/**
 * @extends Component<CaelrikListView>
 * @mixin CaelrikListView
 */
final class ListView extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikListView::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function emptyState(
        string $title,
        ?string $description = null,
        CaelrikAction|Action|null $action = null
    ): self {
        return $this->forward(__FUNCTION__, [$title, $description, $action]);
    }

    public function tablerIcon(
        ?TablerIconName $icon = null,
        ?string $field = null,
        string $color = 'primary',
        ?string $colorField = null,
    ): self {
        $this->native->icon(TablerIcon::from($icon), $field, $color, $colorField);

        return $this;
    }
}
