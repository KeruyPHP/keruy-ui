<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use KeruyPHP\KeruyUi\DisplayText;
use KeruyPHP\KeruyUi\Components\Form\{Field, Repeater, Section};
use Caelrik\Ui\Components\Form\{Field as NativeField, Repeater as NativeRepeater, Section as NativeSection};
use Caelrik\Ui\Components\Form as CaelrikForm;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Component;

/**
 * @extends Component<CaelrikForm>
 * @mixin CaelrikForm
 */
final class Form extends Component
{
    use HasLabels;

    protected static function nativeClass(): string
    {
        return CaelrikForm::class;
    }

    public function add(Field|Section|Repeater|NativeField|NativeSection|NativeRepeater ...$items): self
    {
        return $this->forward(
            __FUNCTION__,
            array_map(
                static fn($item) => match (true) {
                    $item instanceof Field, $item instanceof Section, $item instanceof Repeater => $item->native(),
                    default => $item,
                },
                $items,
            )
        );
    }

    public function errorSummary(bool $enabled = true, string|object $title = 'There is a problem'): self
    {
        return $this->forward(__FUNCTION__, [$enabled, TextValue::resolve($title)]);
    }

    public function errors(array $errors): self
    {
        return $this->forward(__FUNCTION__, [
            array_map(
                static fn($error) => is_array($error) ? DisplayText::values($error) : DisplayText::value($error),
                $errors,
            )
        ]);
    }

    public function submit(string|object|null $label): self
    {
        return $this->forward(__FUNCTION__, [self::resolveOptionalText($label)]);
    }

    public function wizard(
        string|object $next = 'Next',
        string|object $previous = 'Back',
        string|object $progress = 'Progress',
        string|object $stepOf = 'Step %d of %d: ',
        string|object $completed = 'completed',
    ): self {
        return $this->forward(__FUNCTION__, [
            TextValue::resolve($next),
            TextValue::resolve($previous),
            TextValue::resolve($progress),
            TextValue::resolve($stepOf),
            TextValue::resolve($completed),
        ]);
    }
}
