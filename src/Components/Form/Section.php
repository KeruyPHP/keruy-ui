<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components\Form;

use Caelrik\Ui\Components\Form\Field as NativeField;
use Caelrik\Ui\Components\Form\Repeater as NativeRepeater;
use Caelrik\Ui\Components\Form\Section as NativeSection;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\DisplayText;

final readonly class Section
{
    private function __construct(private NativeSection $native)
    {
    }

    public static function fieldset(string|object $legend): self
    {
        return new self(NativeSection::fieldset(TextValue::resolve($legend)));
    }

    public static function make(string|object $heading): self
    {
        return new self(NativeSection::make(TextValue::resolve($heading)));
    }

    public function add(Field|Section|Repeater|NativeField|NativeSection|NativeRepeater ...$items): self
    {
        $this->native->add(...array_map(static fn($item) => match (true) {
            $item instanceof Field, $item instanceof Section, $item instanceof Repeater => $item->native(),
            default => $item,
        }, $items));

        return $this;
    }

    public function collapsible(bool $collapsed = false): self
    {
        $this->native->collapsible($collapsed);

        return $this;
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

    public function description(string|object|null $description): self
    {
        $this->native->description(DisplayText::optional($description));

        return $this;
    }

    public function id(string $id): self
    {
        $this->native->id($id);

        return $this;
    }

    public function native(): NativeSection
    {
        return $this->native;
    }
}
