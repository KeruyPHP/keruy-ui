<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi;

use KeruyPHP\KeruyHtml\TextValue;

/** @internal */
final class DisplayText
{
    public static function optional(string|object|null $value): ?string
    {
        return $value === null ? null : TextValue::resolve($value);
    }

    public static function value(mixed $value): mixed
    {
        return is_object($value) ? TextValue::resolve($value) : $value;
    }

    public static function values(array $values): array
    {
        foreach ($values as $key => $value) {
            $values[$key] = self::value($value);
        }

        return $values;
    }
}
