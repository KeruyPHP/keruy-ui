<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Data;

use Caelrik\Ui\Data\CellEdit as NativeCellEdit;
use KeruyPHP\KeruyUi\DisplayText;

final readonly class CellEdit
{
    public string $field;
    public string|int|float|bool|null $value;

    public function __construct(private NativeCellEdit $native)
    {
        $this->field = $native->field;
        $this->value = $native->value;
    }

    /** @return array{value: mixed, message?: string} */
    public function answer(mixed $saved = null, string|object|null $message = null): array
    {
        return func_num_args() === 0
            ? $this->native->answer()
            : $this->native->answer($saved, DisplayText::optional($message));
    }
}
