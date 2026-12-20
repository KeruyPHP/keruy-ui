<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Data;

use Caelrik\Ui\Data\NewRow as NativeNewRow;
use KeruyPHP\KeruyUi\DisplayText;

final readonly class NewRow
{
    /** @var array<string, string|int|float|bool|null> */
    public array $values;

    public function __construct(private NativeNewRow $native)
    {
        $this->values = $native->values;
    }

    /** @return array{data: array<string, mixed>, message?: string} */
    public function answer(?array $row = null, string|object|null $message = null): array
    {
        return $this->native->answer($row, DisplayText::optional($message));
    }
}
