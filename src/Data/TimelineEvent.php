<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Data;

use Caelrik\Ui\Data\TimelineEvent as NativeTimelineEvent;
use DateTimeInterface;
use KeruyPHP\KeruyHtml\TextValue;
use KeruyPHP\KeruyUi\Content;
use KeruyPHP\KeruyUi\DisplayText;
use Stringable;

final class TimelineEvent
{
    public static function make(
        string|object $title,
        string|object|null $time = null,
        string|object|null $content = null,
        ?string $color = null,
        string|object|null $marker = null,
        string|Stringable|null $icon = null,
        ?string $url = null,
        bool $current = false,
        ?string $key = null,
    ): NativeTimelineEvent {
        return new NativeTimelineEvent(
            TextValue::resolve($title),
            $time instanceof DateTimeInterface ? $time : DisplayText::optional($time),
            Content::resolve($content),
            $color,
            DisplayText::optional($marker),
            $icon,
            $url,
            $current,
            $key,
        );
    }
}
