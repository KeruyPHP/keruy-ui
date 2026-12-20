<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components\Form;

use Caelrik\Ui\Components\Form\Field as NativeField;
use Caelrik\Ui\Components\Form\Repeater as NativeRepeater;
use KeruyPHP\KeruyUi\DisplayText;

final readonly class Repeater
{
    private function __construct(private NativeRepeater $native)
    {
    }

    public static function make(string $name, string|object|null $label = null): self
    {
        return new self(NativeRepeater::make($name, DisplayText::optional($label)));
    }

    public function columnSpan(int|string $span): self
    {
        $this->native->columnSpan($span);

        return $this;
    }

    public function columns(int $columns, string $breakpoint = 'md'): self
    {
        $this->native->columns($columns, $breakpoint);

        return $this;
    }

    public function defaultItems(int $count): self
    {
        $this->native->defaultItems($count);

        return $this;
    }

    public function help(string|object|null $help): self
    {
        $this->native->help(DisplayText::optional($help));

        return $this;
    }

    public function labels(
        string|object|null $add = null,
        string|object|null $remove = null,
        string|object|null $up = null,
        string|object|null $down = null,
        string|object|null $item = null,
    ): self {
        $this->native->labels(
            DisplayText::optional($add),
            DisplayText::optional($remove),
            DisplayText::optional($up),
            DisplayText::optional($down),
            DisplayText::optional($item),
        );

        return $this;
    }

    public function max(?int $max): self
    {
        $this->native->max($max);

        return $this;
    }

    public function min(int $min): self
    {
        $this->native->min($min);

        return $this;
    }

    public function native(): NativeRepeater
    {
        return $this->native;
    }

    public function reorderable(bool $reorderable = true): self
    {
        $this->native->reorderable($reorderable);

        return $this;
    }

    public function schema(Field|NativeField ...$fields): self
    {
        $this->native->schema(
            ...
            array_map(
                static fn(Field|NativeField $field): NativeField => $field instanceof Field ? $field->native() : $field,
                $fields
            )
        );

        return $this;
    }

    public function value(array $rows): self
    {
        $this->native->value($rows);

        return $this;
    }
}
