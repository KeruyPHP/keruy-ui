<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components\Form;

use Caelrik\Ui\Components\Form\Field as NativeField;
use Caelrik\Ui\Upload\UploadRules;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\DisplayText;

final readonly class Field
{
    private function __construct(private NativeField $native)
    {
    }

    public static function checkbox(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::checkbox($name, DisplayText::optional($label)));
    }

    public static function checkboxes(string $name, array $choices, string|object|null $label = null): self
    {
        return new self(NativeField::checkboxes($name, DisplayText::values($choices), DisplayText::optional($label)));
    }

    public static function code(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::code($name, DisplayText::optional($label)));
    }

    public static function color(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::color($name, DisplayText::optional($label)));
    }

    public static function date(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::date($name, DisplayText::optional($label)));
    }

    public static function dateRange(string $name, string|object|null $label = null, string $type = 'date'): self
    {
        return new self(NativeField::dateRange($name, DisplayText::optional($label), $type));
    }

    public static function datetime(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::datetime($name, DisplayText::optional($label)));
    }

    public static function editor(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::editor($name, DisplayText::optional($label)));
    }

    public static function email(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::email($name, DisplayText::optional($label)));
    }

    public static function file(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::file($name, DisplayText::optional($label)));
    }

    public static function hidden(string $name, string|int|float $value): self
    {
        return new self(NativeField::hidden($name, $value));
    }

    public static function input(string $type, string $name, string|object|null $label = null): self
    {
        return new self(NativeField::input($type, $name, DisplayText::optional($label)));
    }

    public static function keyValue(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::keyValue($name, DisplayText::optional($label)));
    }

    public static function markdown(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::markdown($name, DisplayText::optional($label)));
    }

    public static function number(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::number($name, DisplayText::optional($label)));
    }

    public static function otp(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::otp($name, DisplayText::optional($label)));
    }

    public static function password(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::password($name, DisplayText::optional($label)));
    }

    public static function radio(string $name, array $choices, string|object|null $label = null): self
    {
        return new self(NativeField::radio($name, DisplayText::values($choices), DisplayText::optional($label)));
    }

    public static function range(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::range($name, DisplayText::optional($label)));
    }

    public static function rating(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::rating($name, DisplayText::optional($label)));
    }

    public static function select(string $name, array $choices, string|object|null $label = null): self
    {
        return new self(NativeField::select($name, DisplayText::values($choices), DisplayText::optional($label)));
    }

    public static function signature(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::signature($name, DisplayText::optional($label)));
    }

    public static function switch(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::switch($name, DisplayText::optional($label)));
    }

    public static function tags(string $name, array $suggestions = [], string|object|null $label = null): self
    {
        return new self(NativeField::tags($name, $suggestions, DisplayText::optional($label)));
    }

    public static function tel(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::tel($name, DisplayText::optional($label)));
    }

    public static function text(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::text($name, DisplayText::optional($label)));
    }

    public static function textarea(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::textarea($name, DisplayText::optional($label)));
    }

    public static function time(string $name, string|object|null $label = null): self
    {
        return new self(NativeField::time($name, DisplayText::optional($label)));
    }

    public function addText(string|object $text): self
    {
        $this->native->addText(TextValue::resolve($text));

        return $this;
    }

    public function alphanumeric(bool $alphanumeric = true): self
    {
        $this->native->alphanumeric($alphanumeric);

        return $this;
    }

    public function attribute(string $name, string|int|float|bool|null $value = true): self
    {
        $this->native->attribute($name, $value);

        return $this;
    }

    public function codeLabels(array $labels): self
    {
        $this->native->codeLabels(DisplayText::values($labels));

        return $this;
    }

    public function codeLength(int $length): self
    {
        $this->native->codeLength($length);

        return $this;
    }

    public function columnSpan(int|string $span): self
    {
        $this->native->columnSpan($span);

        return $this;
    }

    public function equalTo(string $fieldName): self
    {
        $this->native->equalTo($fieldName);

        return $this;
    }

    public function help(string|object $help): self
    {
        $this->native->help(TextValue::resolve($help));

        return $this;
    }

    public function imageEditor(array $ratios = ['free', '1:1', '4:3', '16:9'], ?int $maxSize = null): self
    {
        $this->native->imageEditor($ratios, $maxSize);

        return $this;
    }

    public function imageEditorLabels(array $labels): self
    {
        $this->native->imageEditorLabels(DisplayText::values($labels));

        return $this;
    }

    public function inline(bool $inline = true): self
    {
        $this->native->inline($inline);

        return $this;
    }

    public function keySuggestions(array $keys): self
    {
        $this->native->keySuggestions($keys);

        return $this;
    }

    public function keyValueLabels(
        string|object|null $key = null,
        string|object|null $value = null,
        string|object|null $add = null,
        string|object|null $remove = null,
        string|object|null $missing = null,
        string|object|null $duplicate = null,
    ): self {
        $this->native->keyValueLabels(
            DisplayText::optional($key),
            DisplayText::optional($value),
            DisplayText::optional($add),
            DisplayText::optional($remove),
            DisplayText::optional($missing),
            DisplayText::optional($duplicate),
        );

        return $this;
    }

    public function labels(string|object $start, string|object $end): self
    {
        $this->native->labels(TextValue::resolve($start), TextValue::resolve($end));

        return $this;
    }

    public function language(string $language): self
    {
        $this->native->language($language);

        return $this;
    }

    public function markdownLabels(array $labels): self
    {
        $this->native->markdownLabels(DisplayText::values($labels));

        return $this;
    }

    public function mask(string $mask): self
    {
        $this->native->mask($mask);

        return $this;
    }

    public function max(int|float|string $max): self
    {
        $this->native->max($max);

        return $this;
    }

    public function maxLength(int $length): self
    {
        $this->native->maxLength($length);

        return $this;
    }

    public function maxTags(int $max): self
    {
        $this->native->maxTags($max);

        return $this;
    }

    public function message(string|object $message): self
    {
        $this->native->message(TextValue::resolve($message));

        return $this;
    }

    public function min(int|float|string $min): self
    {
        $this->native->min($min);

        return $this;
    }

    public function minLength(int $length): self
    {
        $this->native->minLength($length);

        return $this;
    }

    public function minTags(int $min): self
    {
        $this->native->minTags($min);

        return $this;
    }

    public function multiple(bool $multiple = true): self
    {
        $this->native->multiple($multiple);

        return $this;
    }

    public function native(): NativeField
    {
        return $this->native;
    }

    public function pattern(string $pattern): self
    {
        $this->native->pattern($pattern);

        return $this;
    }

    public function placeholder(string|object $placeholder): self
    {
        $this->native->placeholder(TextValue::resolve($placeholder));

        return $this;
    }

    public function ratingLabels(string|object|null $star = null, string|object|null $clear = null): self
    {
        $this->native->ratingLabels(DisplayText::optional($star), DisplayText::optional($clear));

        return $this;
    }

    public function remote(
        string $url,
        string $value = 'id',
        string $label = 'name',
        int $limit = 20,
    ): self {
        $this->native->remote($url, $value, $label, $limit);

        return $this;
    }

    public function required(bool $required = true): self
    {
        $this->native->required($required);

        return $this;
    }

    public function rules(UploadRules $rules): self
    {
        $this->native->rules($rules);

        return $this;
    }

    public function searchable(bool $searchable = true): self
    {
        $this->native->searchable($searchable);

        return $this;
    }

    public function signatureLabels(array $labels): self
    {
        $this->native->signatureLabels(DisplayText::values($labels));

        return $this;
    }

    public function stars(int $count): self
    {
        $this->native->stars($count);

        return $this;
    }

    public function step(int|float|string $step): self
    {
        $this->native->step($step);

        return $this;
    }

    public function tabIndents(bool $indents = true): self
    {
        $this->native->tabIndents($indents);

        return $this;
    }

    public function toolbar(string|array $toolbar): self
    {
        $this->native->toolbar($toolbar);

        return $this;
    }

    public function upload(string $url): self
    {
        $this->native->upload($url);

        return $this;
    }

    public function value(mixed $value): self
    {
        $this->native->value($value);

        return $this;
    }
}
