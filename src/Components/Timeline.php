<?php

declare(strict_types=1);

namespace KeruyPHP\KeruyUi\Components;

use Caelrik\Ui\Components\Timeline as CaelrikTimeline;
use Closure;
use DateTimeInterface;
use KeruyPHP\KeruyUi\Component;
use Stringable;

/**
 * @extends Component<CaelrikTimeline>
 * @mixin CaelrikTimeline
 */
final class Timeline extends Component
{
    protected static function nativeClass(): string
    {
        return CaelrikTimeline::class;
    }

    public function event(
        string $title,
        DateTimeInterface|string|null $time = null,
        string|Stringable|Closure|null $content = null,
        ?string $color = null,
        ?string $marker = null,
        ?string $url = null,
        bool $current = false,
        string|Stringable|null $icon = null,
        ?string $key = null,
    ): self {
        return $this->forward(__FUNCTION__, [
            $title,
            $time,
            self::slot($content),
            $color,
            $marker,
            $url,
            $current,
            $icon,
            $key,
        ]);
    }
}
