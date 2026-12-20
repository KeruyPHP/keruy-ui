<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components\RecordView;

use Caelrik\Ui\Components\RecordView\Entry as NativeEntry;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\DisplayText;

final readonly class Entry
{
    private function __construct(private NativeEntry $native)
    {
    }

    public static function badge(string $field, string|object $label, array $colors = []): self
    {
        return new self(NativeEntry::badge($field, TextValue::resolve($label), $colors));
    }

    public static function boolean(string $field, string|object $label): self
    {
        return new self(NativeEntry::boolean($field, TextValue::resolve($label)));
    }

    public static function date(string $field, string|object $label, string $format = 'Y-m-d'): self
    {
        return new self(NativeEntry::date($field, TextValue::resolve($label), $format));
    }

    public static function dateTime(string $field, string|object $label, string $format = 'Y-m-d H:i'): self
    {
        return new self(NativeEntry::dateTime($field, TextValue::resolve($label), $format));
    }

    public static function email(string $field, string|object $label): self
    {
        return new self(NativeEntry::email($field, TextValue::resolve($label)));
    }

    public static function image(string $field, string|object $label, string|object $alt = ''): self
    {
        return new self(NativeEntry::image($field, TextValue::resolve($label), TextValue::resolve($alt)));
    }

    public static function list(string $field, string|object $label, bool $badges = false): self
    {
        return new self(NativeEntry::list($field, TextValue::resolve($label), $badges));
    }

    public static function number(
        string $field,
        string|object $label,
        int $decimals = 0,
        string|object $prefix = '',
        string|object $suffix = '',
        string $decimalSeparator = '.',
        string $thousandsSeparator = ',',
    ): self {
        return new self(
            NativeEntry::number(
                $field,
                TextValue::resolve($label),
                $decimals,
                TextValue::resolve($prefix),
                TextValue::resolve($suffix),
                $decimalSeparator,
                $thousandsSeparator,
            )
        );
    }

    public static function phone(string $field, string|object $label): self
    {
        return new self(NativeEntry::phone($field, TextValue::resolve($label)));
    }

    public static function text(string $field, string|object $label): self
    {
        return new self(NativeEntry::text($field, TextValue::resolve($label)));
    }

    public static function url(string $field, string|object $label, string|object|null $text = null): self
    {
        return new self(NativeEntry::url($field, TextValue::resolve($label), DisplayText::optional($text)));
    }

    public function format(callable $format): self
    {
        $this->native->format($format);

        return $this;
    }

    public function help(string|object $help): self
    {
        $this->native->help(TextValue::resolve($help));

        return $this;
    }

    public function native(): NativeEntry
    {
        return $this->native;
    }

    public function placeholder(string|object $placeholder): self
    {
        $this->native->placeholder(TextValue::resolve($placeholder));

        return $this;
    }

    public function span(int $span): self
    {
        $this->native->span($span);

        return $this;
    }
}
