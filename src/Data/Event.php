<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Data;

use Caelrik\Ui\Data\Event as NativeEvent;
use DateTimeImmutable;
use KeruyPHP\KeruyHtml\TextValue;

final class Event
{
    public static function make(
        string|object $title,
        DateTimeImmutable $start,
        ?DateTimeImmutable $end = null,
        bool $allDay = false,
        string|int|null $id = null,
        ?string $color = null,
        ?string $url = null,
        array $extra = [],
    ): NativeEvent {
        return new NativeEvent(TextValue::resolve($title), $start, $end, $allDay, $id, $color, $url, $extra);
    }
}
