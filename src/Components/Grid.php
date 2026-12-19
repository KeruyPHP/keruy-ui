<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\Grid as CaelrikGrid;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikGrid>
 * @mixin CaelrikGrid
 */
final class Grid extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikGrid::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function bulkActions(CaelrikAction|Action ...$actions): self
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
}
