<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components\Grid;

use Caelrik\Ui\Components\Grid\Column as NativeColumn;
use Caelrik\Ui\Components\Grid\Editor;
use Caelrik\Ui\Components\Grid\Filter;
use Caelrik\Ui\Data\Aggregate;
use KeruyPHP\KeruyUi\DisplayText;

final readonly class Column
{
    public function __construct(private NativeColumn $native)
    {
    }

    public static function make(string $field, string|object|null $title = null): self
    {
        return new self(NativeColumn::make($field, DisplayText::optional($title)));
    }

    public function className(string $className): self
    {
        $this->native->className($className);

        return $this;
    }

    public function editable(?Editor $editor = null): self
    {
        $this->native->editable($editor);

        return $this;
    }

    public function filter(?Filter $filter): self
    {
        $this->native->filter($filter);

        return $this;
    }

    public function format(?callable $format): self
    {
        $this->native->format($format);

        return $this;
    }

    public function hidden(bool $hidden = true): self
    {
        $this->native->hidden($hidden);

        return $this;
    }

    public function initiallyHidden(bool $initiallyHidden = true): self
    {
        $this->native->initiallyHidden($initiallyHidden);

        return $this;
    }

    public function native(): NativeColumn
    {
        return $this->native;
    }

    public function searchable(bool $searchable = true): self
    {
        $this->native->searchable($searchable);

        return $this;
    }

    public function sortable(bool $sortable = true): self
    {
        $this->native->sortable($sortable);

        return $this;
    }

    public function toggleable(bool $toggleable = true): self
    {
        $this->native->toggleable($toggleable);

        return $this;
    }

    public function total(?string $function = Aggregate::SUM, ?int $decimals = null): self
    {
        $this->native->total($function, $decimals);

        return $this;
    }

    public function width(string $width): self
    {
        $this->native->width($width);

        return $this;
    }
}
