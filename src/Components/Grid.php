<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use KeruyPHP\KeruyUi\Data\NewRow;
use KeruyPHP\KeruyUi\Data\CellEdit;
use Caelrik\Ui\Components\Action as CaelrikAction;
use Caelrik\Ui\Components\Grid as CaelrikGrid;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;
use KeruyPHP\KeruyUi\Components\Grid\Column;
use Caelrik\Ui\Components\Grid\Column as NativeColumn;

/**
 * @extends Component<CaelrikGrid>
 * @mixin CaelrikGrid
 */
final class Grid extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikGrid::class;
    }

    public function actions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function addColumn(Column|NativeColumn ...$columns): self
    {
        return $this->forward(
            __FUNCTION__,
            array_map(
                static fn(Column|NativeColumn $column
                ): NativeColumn => $column instanceof Column ? $column->native() : $column,
                $columns,
            )
        );
    }

    public function bulkActions(CaelrikAction|Action ...$actions): self
    {
        return $this->forward(__FUNCTION__, $actions);
    }

    public function caption(string|object $caption, bool $visuallyHidden = false): self
    {
        return $this->forward(__FUNCTION__, [TextValue::resolve($caption), $visuallyHidden]);
    }

    public function cellEdit(array $input): CellEdit
    {
        return new CellEdit($this->native->cellEdit($input));
    }

    /** @param null|callable(Column): mixed $configure */
    public function column(string $field, string|object|null $title = null, ?callable $configure = null): self
    {
        return $this->forward(__FUNCTION__, [
            $field,
            self::resolveOptionalText($title),
            $configure === null ? null : static fn(NativeColumn $column) => $configure(new Column($column)),
        ]);
    }

    public function emptyState(
        string|object $title,
        string|object|null $description = null,
        CaelrikAction|Action|null $action = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            TextValue::resolve($title),
            self::resolveOptionalText($description),
            $action,
        ]);
    }

    public function newRow(array $input): NewRow
    {
        return new NewRow($this->native->newRow($input));
    }
}
