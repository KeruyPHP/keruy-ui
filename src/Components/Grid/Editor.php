<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components\Grid;

use Caelrik\Ui\Components\Grid\Editor as NativeEditor;
use KeruyPHP\KeruyUi\DisplayText;

final class Editor
{
    public static function boolean(): NativeEditor
    {
        return NativeEditor::boolean();
    }

    public static function date(): NativeEditor
    {
        return NativeEditor::date();
    }

    public static function number(
        int|float|null $min = null,
        int|float|null $max = null,
        int|float|null $step = null,
    ): NativeEditor {
        return NativeEditor::number($min, $max, $step);
    }

    public static function select(array $options): NativeEditor
    {
        return NativeEditor::select(DisplayText::values($options));
    }

    public static function text(?int $maxLength = null): NativeEditor
    {
        return NativeEditor::text($maxLength);
    }
}
